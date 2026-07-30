<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Payroll;
use App\Models\PayrollDetail;
use App\Models\Attendance;
use App\Models\Kasbon;
use App\Models\KasbonPayment;
use App\Models\Worker;
use App\Models\WorkItem;
use App\Models\PayrollWorkItemAllocation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Project $project)
    {
        $payrolls = $project->payrolls()->with(['details.worker', 'generatedBy'])->latest()->get();
        $allWorkers = Worker::where('is_active', true)->get();
        $projectWorkerIds = $project->projectWorkers()->where('is_active', true)->pluck('worker_id');

        return view('pages.admin.projects.payroll', compact('project', 'payrolls', 'allWorkers', 'projectWorkerIds'));
    }

    public function generate(Request $request, Project $project)
    {
        $request->validate([
            'period_start' => 'required|date',
            'period_end'   => 'required|date|after_or_equal:period_start',
        ]);

        $start = Carbon::parse($request->period_start);
        $end   = Carbon::parse($request->period_end);

        $existing = Payroll::where('project_id', $project->id)
            ->where('period_start', $start->toDateString())
            ->where('period_end', $end->toDateString())->first();

        if ($existing) {
            return back()->with('error', 'Minggu / periode ini sudah di-payroll! Tidak dapat membuat payroll ganda untuk periode yang sama.');
        }

        $payroll = Payroll::create([
            'project_id'   => $project->id,
            'period_start' => $start->toDateString(),
            'period_end'   => $end->toDateString(),
            'status'       => 'draft',
            'generated_by' => auth()->id(),
            'generated_at' => now(),
        ]);

        $projectWorkers = $project->projectWorkers()->with('worker')->where('is_active', true)->get();

        foreach ($projectWorkers as $pw) {
            $worker = $pw->worker;

            $attendances = Attendance::where('worker_id', $worker->id)
                ->where('project_id', $project->id)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->get();

            $totalHari = $attendances->where('status', 'hadir')->count()
                       + ($attendances->where('status', 'setengah_hari')->count() * 0.5);

            $overtimeHours  = $attendances->sum('overtime_hours');
            $overtimeAmount = (int) ($overtimeHours * ($worker->daily_rate / 8));
            $grossAmount    = (int) ($totalHari * $worker->daily_rate) + $overtimeAmount;

            $pendingKasbons = Kasbon::where('worker_id', $worker->id)
                ->where('project_id', $project->id)
                ->whereIn('status', ['belum_lunas', 'dicicil'])
                ->with('payments')
                ->get();

            $customDeductions = $request->input('kasbon_deduction', []);
            $kasbonTotal     = $pendingKasbons->sum(fn($kb) => $kb->sisaKasbon());

            if (array_key_exists($worker->id, $customDeductions) && $customDeductions[$worker->id] !== null && $customDeductions[$worker->id] !== '') {
                $kasbonDeduction = min((int) $customDeductions[$worker->id], $kasbonTotal);
            } else {
                $kasbonDeduction = min($grossAmount, $kasbonTotal);
            }

            $netAmount = max(0, $grossAmount - $kasbonDeduction);

            PayrollDetail::create([
                'payroll_id'       => $payroll->id,
                'worker_id'        => $worker->id,
                'total_hari_hadir' => (int) $totalHari,
                'daily_rate'       => $worker->daily_rate,
                'gross_amount'     => $grossAmount,
                'overtime_amount'  => $overtimeAmount,
                'kasbon_deduction' => $kasbonDeduction,
                'net_amount'       => $netAmount,
            ]);

            // Catat pemotongan kasbon per-kasbon secara FIFO (terlama dulu)
            $remainingDeduction = $kasbonDeduction;
            $periodLabel = $start->format('d M Y') . ' – ' . $end->format('d M Y');
            foreach ($pendingKasbons->sortBy('date') as $kb) {
                if ($remainingDeduction <= 0) break;

                $sisa = $kb->sisaKasbon();
                if ($sisa <= 0) continue;

                $payAmount = min($remainingDeduction, $sisa);

                KasbonPayment::create([
                    'kasbon_id'    => $kb->id,
                    'payroll_id'   => $payroll->id,
                    'payment_date' => $end->toDateString(),
                    'amount'       => $payAmount,
                    'notes'        => "Dipotong dari Payroll Periode {$periodLabel}",
                ]);

                $kb->update(['deducted_in_payroll_id' => $payroll->id]);
                $kb->updateStatus();

                $remainingDeduction -= $payAmount;
            }
        }

        return redirect()->route('admin.projects.show', [
            'project'    => $project,
            'tab'        => 'absensi',
            'week_start' => $start->toDateString(),
        ])->with('success', 'Payroll ' . $start->format('d M') . ' – ' . $end->format('d M Y') . ' berhasil digenerate!');
    }

    public function updateStatus(Request $request, Project $project, Payroll $payroll)
    {
        $request->validate(['status' => 'required|in:draft,final,dibayar']);
        $newStatus = $request->status;

        if ($newStatus === 'dibayar') {
            foreach ($payroll->details as $detail) {
                if (!$detail->isPaid()) {
                    $this->allocatePayrollDetailToWorkItems($project, $detail, 'otomatis');
                    $detail->update([
                        'status'  => 'dibayar',
                        'paid_at' => now(),
                    ]);
                }
            }
            $this->adjustKasbonFundSourceOnPayment($project, $payroll, true);
        } elseif ($newStatus === 'draft') {
            foreach ($payroll->details as $detail) {
                if ($detail->isPaid()) {
                    $this->rollbackPayrollDetailAllocations($detail);
                    $detail->update([
                        'status'  => 'belum_dibayar',
                        'paid_at' => null,
                    ]);
                }
            }
            $this->adjustKasbonFundSourceOnPayment($project, $payroll, false);
        }

        $payroll->load('details');
        $payroll->syncStatus();

        return back()->with('success', 'Status payroll diperbarui ke ' . ucfirst($newStatus) . '.');
    }

    public function updateDetailStatus(Request $request, Project $project, Payroll $payroll, PayrollDetail $detail)
    {
        $request->validate([
            'status'      => 'required|in:belum_dibayar,dibayar',
            'mode'        => 'nullable|in:otomatis,manual',
            'allocations' => 'nullable|array',
        ]);

        $status = $request->status;

        if ($status === 'dibayar') {
            $mode = $request->input('mode', 'otomatis');
            $allocations = $request->input('allocations', []);
            $this->allocatePayrollDetailToWorkItems($project, $detail, $mode, $allocations);

            $detail->update([
                'status'  => 'dibayar',
                'paid_at' => now(),
            ]);
            $this->adjustKasbonFundSourceOnPayment($project, $payroll, true);
        } else {
            $this->rollbackPayrollDetailAllocations($detail);

            $detail->update([
                'status'  => 'belum_dibayar',
                'paid_at' => null,
            ]);
            $this->adjustKasbonFundSourceOnPayment($project, $payroll, false);
        }

        $payroll->load('details');
        $payroll->syncStatus();

        $workerName = $detail->worker ? $detail->worker->name : 'Pekerja';
        $msg = $status === 'dibayar'
            ? 'Gaji ' . $workerName . ' berhasil dibayarkan dan dipotongkan ke Anggaran Jasa!'
            : 'Status gaji ' . $workerName . ' dibatalkan & pemotongan Anggaran Jasa dikembalikan.';

        return back()->with('success', $msg);
    }

    public function payAll(Request $request, Project $project, Payroll $payroll)
    {
        $request->validate([
            'mode'        => 'nullable|in:otomatis,manual',
            'allocations' => 'nullable|array',
        ]);

        $mode = $request->input('mode', 'otomatis');
        $allocations = $request->input('allocations', []);

        $unpaidDetails = $payroll->details->filter(fn($d) => !$d->isPaid());

        if ($mode === 'manual' && !empty($allocations)) {
            foreach ($unpaidDetails as $detail) {
                $this->rollbackPayrollDetailAllocations($detail);
            }

            $firstDetail = $unpaidDetails->first();
            if ($firstDetail) {
                foreach ($allocations as $workItemId => $amount) {
                    $amount = (int) $amount;
                    if ($amount <= 0) continue;

                    $workItem = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))
                        ->find($workItemId);

                    if ($workItem) {
                        PayrollWorkItemAllocation::create([
                            'payroll_detail_id' => $firstDetail->id,
                            'work_item_id'      => $workItem->id,
                            'amount'            => $amount,
                        ]);
                        $workItem->increment('jasa_terpakai', $amount);
                    }
                }
            }

            foreach ($unpaidDetails as $detail) {
                $detail->update([
                    'status'  => 'dibayar',
                    'paid_at' => now(),
                ]);
            }
        } else {
            foreach ($unpaidDetails as $detail) {
                $this->allocatePayrollDetailToWorkItems($project, $detail, 'otomatis');
                $detail->update([
                    'status'  => 'dibayar',
                    'paid_at' => now(),
                ]);
            }
        }

        $this->adjustKasbonFundSourceOnPayment($project, $payroll, true);

        $payroll->load('details');
        $payroll->syncStatus();

        return back()->with('success', 'Semua gaji pekerja dalam periode ini telah dibayarkan & memotong Anggaran Jasa.');
    }

    public function destroy(Project $project, Payroll $payroll)
    {
        foreach ($payroll->details as $detail) {
            $this->rollbackPayrollDetailAllocations($detail);
        }

        $this->adjustKasbonFundSourceOnPayment($project, $payroll, false);

        $affectedKasbonIds = KasbonPayment::where('payroll_id', $payroll->id)->pluck('kasbon_id')->unique();
        KasbonPayment::where('payroll_id', $payroll->id)->delete();

        foreach (Kasbon::whereIn('id', $affectedKasbonIds)->get() as $kb) {
            $kb->update(['deducted_in_payroll_id' => null]);
            $kb->updateStatus();
        }

        $payroll->delete();

        return back()->with('success', 'Payroll dihapus, pemotongan anggaran jasa & kasbon dikembalikan.');
    }

    private function adjustKasbonFundSourceOnPayment(Project $project, Payroll $payroll, bool $isPaid): void
    {
        $kasbonBahanIds = KasbonPayment::where('payroll_id', $payroll->id)
            ->whereHas('kasbon', fn($q) => $q->where('fund_source', 'bahan'))
            ->pluck('kasbon_id')
            ->unique();

        $kasbonBahan = Kasbon::whereIn('id', $kasbonBahanIds)->get();

        $kasbonController = new KasbonController();

        foreach ($kasbonBahan as $kb) {
            if ($isPaid) {
                $kasbonController->rollbackKasbonFromBahan($project, $kb->amount);
            } else {
                $kasbonController->allocateKasbonToBahan($project, $kb->amount);
            }
        }
    }

    private function allocatePayrollDetailToWorkItems(Project $project, PayrollDetail $detail, string $mode, array $manualAllocations = []): void
    {
        $this->rollbackPayrollDetailAllocations($detail);

        $amountToAllocate = $detail->gross_amount;
        if ($amountToAllocate <= 0) return;

        if ($mode === 'manual' && !empty($manualAllocations)) {
            foreach ($manualAllocations as $workItemId => $amount) {
                $amount = (int) $amount;
                if ($amount <= 0) continue;

                $workItem = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))
                    ->find($workItemId);

                if ($workItem) {
                    PayrollWorkItemAllocation::create([
                        'payroll_detail_id' => $detail->id,
                        'work_item_id'      => $workItem->id,
                        'amount'            => $amount,
                    ]);

                    $workItem->increment('jasa_terpakai', $amount);
                }
            }
        } else {
            $remainingToAllocate = $amountToAllocate;

            $workItems = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))
                ->get()
                ->filter(fn($wi) => $wi->sisaDana() > 0)
                ->sortBy('sort_order');

            foreach ($workItems as $wi) {
                if ($remainingToAllocate <= 0) break;

                $available = $wi->sisaDana();
                $allocAmount = min($remainingToAllocate, $available);

                PayrollWorkItemAllocation::create([
                    'payroll_detail_id' => $detail->id,
                    'work_item_id'      => $wi->id,
                    'amount'            => $allocAmount,
                ]);

                $wi->increment('jasa_terpakai', $allocAmount);
                $remainingToAllocate -= $allocAmount;
            }

            if ($remainingToAllocate > 0) {
                $firstWorkItem = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))->first();
                if ($firstWorkItem) {
                    PayrollWorkItemAllocation::create([
                        'payroll_detail_id' => $detail->id,
                        'work_item_id'      => $firstWorkItem->id,
                        'amount'            => $remainingToAllocate,
                    ]);
                    $firstWorkItem->increment('jasa_terpakai', $remainingToAllocate);
                }
            }
        }
    }

    private function rollbackPayrollDetailAllocations(PayrollDetail $detail): void
    {
        $allocations = PayrollWorkItemAllocation::where('payroll_detail_id', $detail->id)->get();

        foreach ($allocations as $alloc) {
            $wi = WorkItem::find($alloc->work_item_id);
            if ($wi) {
                $wi->decrement('jasa_terpakai', min($wi->jasa_terpakai, $alloc->amount));
            }
            $alloc->delete();
        }
    }

    public function addWorker(Request $request, Project $project)
    {
        if ($request->filled('new_worker_name')) {
            $validated = $request->validate([
                'new_worker_name' => 'required|string|max:255',
                'jabatan'         => 'required|in:tukang,kepala_tukang,laden,lainnya',
                'daily_rate'      => 'required|integer|min:0',
                'phone'           => 'nullable|string|max:20',
            ]);

            $worker = Worker::create([
                'name'       => $validated['new_worker_name'],
                'jabatan'    => $validated['jabatan'],
                'daily_rate' => $validated['daily_rate'],
                'phone'      => $validated['phone'] ?? null,
                'is_active'  => true,
            ]);

            $workerId = $worker->id;
        } else {
            $request->validate(['worker_id' => 'required|exists:workers,id']);
            $workerId = $request->worker_id;
        }

        $pw = $project->projectWorkers()->where('worker_id', $workerId)->first();
        if ($pw) {
            $pw->update(['is_active' => true]);
        } else {
            $project->projectWorkers()->create([
                'worker_id'     => $workerId,
                'assigned_date' => today()->toDateString(),
                'is_active'     => true,
            ]);
        }

        return back()->with('success', 'Pekerja berhasil ditambahkan ke proyek!');
    }

    public function removeWorker(Project $project, $workerId)
    {
        $project->projectWorkers()->where('worker_id', $workerId)->update(['is_active' => false]);

        return back()->with('success', 'Pekerja dinonaktifkan dari proyek.');
    }
}
