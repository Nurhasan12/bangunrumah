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
use App\Models\ProjectWorker;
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
            'period_start'       => 'required|date',
            'period_end'         => 'required|date|after_or_equal:period_start',
            'payroll_type'       => 'nullable|in:mingguan,khusus',
            'title'              => 'nullable|string|max:255',
            'include_attendance' => 'nullable|boolean',
            'selected_workers'   => 'nullable|array',
            'custom_gross'       => 'nullable|array',
            'custom_days'        => 'nullable|array',
            'kasbon_deduction'   => 'nullable|array',
            'other_deduction'    => 'nullable|array',
            'other_deduction_reason' => 'nullable|array',
        ]);

        $start = Carbon::parse($request->period_start);
        $end   = Carbon::parse($request->period_end);

        $payrollType = $request->input('payroll_type', 'mingguan');
        if ($request->has('include_attendance')) {
            $includeAttendance = $request->boolean('include_attendance');
        } else {
            $includeAttendance = ($payrollType !== 'khusus');
        }

        $title = trim($request->input('title', ''));
        $title = $title !== '' ? $title : null;

        // Cek duplikasi hanya untuk payroll reguler mingguan berbasis absensi
        if ($payrollType === 'mingguan' && $includeAttendance) {
            $existing = Payroll::where('project_id', $project->id)
                ->where('period_start', $start->toDateString())
                ->where('period_end', $end->toDateString())
                ->where('type', 'mingguan')
                ->where('include_attendance', true)
                ->first();

            if ($existing) {
                return back()->with('error', 'Minggu / periode absensi ini sudah di-payroll! Tidak dapat membuat payroll mingguan ganda untuk periode yang sama.');
            }
        }

        $payroll = Payroll::create([
            'project_id'         => $project->id,
            'period_start'       => $start->toDateString(),
            'period_end'         => $end->toDateString(),
            'title'              => $title,
            'type'               => $payrollType,
            'include_attendance' => $includeAttendance,
            'status'             => 'draft',
            'generated_by'       => auth()->id(),
            'generated_at'       => now(),
        ]);

        // Filter pekerja jika ada pilihan pekerja tertentu pada custom payroll
        $selectedWorkers = $request->input('selected_workers');
        $pwQuery = $project->projectWorkers()->with('worker')->where('is_active', true);
        if ($selectedWorkers !== null && is_array($selectedWorkers) && count($selectedWorkers) > 0) {
            $pwQuery->whereIn('worker_id', $selectedWorkers);
        }
        $projectWorkers = $pwQuery->get();

        $customGrosses     = $request->input('custom_gross', []);
        $customDays        = $request->input('custom_days', []);
        $customDeductions  = $request->input('kasbon_deduction', []);
        $otherDeductions   = $request->input('other_deduction', []);
        $otherReasons      = $request->input('other_deduction_reason', []);

        foreach ($projectWorkers as $pw) {
            $worker = $pw->worker;
            if (!$worker) continue;

            $totalHari = 0;
            $overtimeAmount = 0;

            if ($includeAttendance) {
                $attendances = Attendance::where('worker_id', $worker->id)
                    ->where('project_id', $project->id)
                    ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                    ->get();

                // Hitung total hari hadir dari rekap absensi
                $totalHari = $attendances->where('status', 'hadir')->count()
                    + ($attendances->where('status', 'setengah_hari')->count() * 0.5);

                // Hitung lemburan
                foreach ($attendances as $att) {
                    if ($att->overtime_hours > 0) {
                        $ratePerHour = $att->overtime_rate_per_hour > 0
                            ? $att->overtime_rate_per_hour
                            : (int) round($worker->daily_rate / 8);
                        $overtimeAmount += (int) ($att->overtime_hours * $ratePerHour);
                    }
                }

                $grossAmount = $worker->effectiveGross((float) $totalHari, $overtimeAmount);
            } else {
                // Payroll Khusus (Tanpa Absensi): Misal Upah Cor 1 Hari / Borongan Langsung
                if (isset($customDays[$worker->id]) && is_numeric($customDays[$worker->id])) {
                    $totalHari = (float) $customDays[$worker->id];
                } else {
                    $totalHari = 1.0;
                }

                $grossAmount = $worker->isHarian() ? (int) $worker->daily_rate : (int) ($worker->fixed_salary ?: 0);
            }

            // Override nominal gross jika diisi manual di form
            if (array_key_exists($worker->id, $customGrosses) && $customGrosses[$worker->id] !== null && $customGrosses[$worker->id] !== '') {
                $grossAmount = max(0, (int) $customGrosses[$worker->id]);
            }

            $pendingKasbons = Kasbon::where('worker_id', $worker->id)
                ->where('project_id', $project->id)
                ->whereIn('status', ['belum_lunas', 'dicicil'])
                ->with('payments')
                ->get();

            $kasbonTotal = $pendingKasbons->sum(fn($kb) => $kb->sisaKasbon());

            // Untuk payroll khusus (misal cor bayar hari itu juga), default kasbon adalah 0 kecuali sengaja diisi
            if (array_key_exists($worker->id, $customDeductions) && $customDeductions[$worker->id] !== null && $customDeductions[$worker->id] !== '') {
                $kasbonDeduction = min((int) $customDeductions[$worker->id], $kasbonTotal);
            } else {
                $kasbonDeduction = $includeAttendance ? min($grossAmount, $kasbonTotal) : 0;
            }

            // Potongan gaji tambahan (opsional)
            $otherDeduction = isset($otherDeductions[$worker->id]) ? (int) $otherDeductions[$worker->id] : 0;
            $otherReason    = isset($otherReasons[$worker->id]) ? trim($otherReasons[$worker->id]) : null;

            $netAmount = max(0, $grossAmount - $kasbonDeduction - $otherDeduction);

            PayrollDetail::create([
                'payroll_id'              => $payroll->id,
                'worker_id'              => $worker->id,
                'total_hari_hadir'       => (float) $totalHari,
                'daily_rate'             => $worker->daily_rate,
                'salary_type'            => $worker->salary_type ?? 'harian',
                'gross_amount'           => $grossAmount,
                'overtime_amount'        => $overtimeAmount,
                'kasbon_deduction'       => $kasbonDeduction,
                'other_deduction'        => $otherDeduction,
                'other_deduction_reason' => $otherReason ?: null,
                'net_amount'             => $netAmount,
            ]);

            // Catat pemotongan kasbon per-kasbon secara FIFO jika ada potongan kasbon
            if ($kasbonDeduction > 0) {
                $remainingDeduction = $kasbonDeduction;
                $periodLabel = $title ? "{$title} ({$start->format('d M')} – {$end->format('d M Y')})" : $start->format('d M Y') . ' – ' . $end->format('d M Y');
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
                    $kb->unsetRelation('payments');
                    $kb->updateStatus();

                    $remainingDeduction -= $payAmount;
                }
            }
        }

        // Tentukan redirect & pesan sukses berdasarkan tipe payroll
        if (!$includeAttendance || $payrollType === 'khusus') {
            $msg = $title
                ? "Payroll Khusus '{$title}' ({$start->format('d M')} – {$end->format('d M Y')}) berhasil dibuat tanpa mempengaruhi absensi!"
                : "Payroll Khusus (" . $start->format('d M') . ' – ' . $end->format('d M Y') . ") berhasil dibuat!";

            return redirect()->route('admin.projects.show', [
                'project' => $project,
                'tab'     => 'payroll',
            ])->with('success', $msg);
        }

        return redirect()->route('admin.projects.show', [
            'project'    => $project,
            'tab'        => 'absensi',
            'week_start' => $start->toDateString(),
        ])->with('success', 'Payroll ' . $start->format('d M') . ' – ' . $end->format('d M Y') . ' berhasil digenerate dari rekap absensi!');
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
            $this->adjustKasbonFundSourceOnPayment($project, $payroll, true, $detail);
        } else {
            $this->rollbackPayrollDetailAllocations($detail);

            $detail->update([
                'status'  => 'belum_dibayar',
                'paid_at' => null,
            ]);
            $this->adjustKasbonFundSourceOnPayment($project, $payroll, false, $detail);
        }

        $payroll->load('details');
        $payroll->syncStatus();

        $workerName = $detail->worker ? $detail->worker->name : 'Pekerja';
        $msg = $status === 'dibayar'
            ? 'Gaji ' . $workerName . ' berhasil dibayarkan dan dipotongkan ke Anggaran Jasa!'
            : 'Status gaji ' . $workerName . ' dibatalkan & pemotongan Anggaran Jasa dikembalikan.';

        return back()->with('success', $msg);
    }

    public function updateDetail(Request $request, Project $project, Payroll $payroll, PayrollDetail $detail)
    {
        $v = $request->validate([
            'gross_amount'           => 'required|integer|min:0',
            'kasbon_deduction'       => 'nullable|integer|min:0',
            'other_deduction'        => 'nullable|integer|min:0',
            'other_deduction_reason' => 'nullable|string|max:255',
        ]);

        $kasbonDed = (int) ($v['kasbon_deduction'] ?? 0);
        $otherDed  = (int) ($v['other_deduction'] ?? 0);
        $net       = max(0, $v['gross_amount'] - $kasbonDed - $otherDed);

        $wasPaid = $detail->isPaid();
        if ($wasPaid) {
            $this->rollbackPayrollDetailAllocations($detail);
        }

        $detail->update([
            'gross_amount'           => $v['gross_amount'],
            'kasbon_deduction'       => $kasbonDed,
            'other_deduction'        => $otherDed,
            'other_deduction_reason' => $v['other_deduction_reason'] ?? null,
            'net_amount'             => $net,
        ]);

        if ($wasPaid) {
            $this->allocatePayrollDetailToWorkItems($project, $detail, 'otomatis');
            $this->adjustKasbonFundSourceOnPayment($project, $payroll, true, $detail);
        }

        $payroll->load('details');
        $payroll->syncStatus();

        return back()->with('success', 'Detail gaji ' . ($detail->worker ? $detail->worker->name : 'Pekerja') . ' berhasil diperbarui!');
    }

    public function addExtraDetail(Request $request, Project $project, Payroll $payroll)
    {
        $v = $request->validate([
            'worker_id'        => 'nullable|exists:workers,id',
            'custom_name'      => 'required_without:worker_id|nullable|string|max:255',
            'jabatan'          => 'nullable|string|max:255',
            'gross_amount'     => 'required|integer|min:0',
            'kasbon_deduction' => 'nullable|integer|min:0',
            'other_deduction'  => 'nullable|integer|min:0',
            'notes'            => 'nullable|string|max:255',
        ]);

        if (!empty($v['worker_id'])) {
            $worker = Worker::findOrFail($v['worker_id']);
        } else {
            $name = trim($v['custom_name']);
            $jabatan = trim($v['jabatan'] ?? 'Pihak Ketiga / Non-Karyawan');
            if (empty($jabatan)) $jabatan = 'Pihak Ketiga / Non-Karyawan';

            $worker = Worker::create([
                'name'        => $name,
                'jabatan'      => $jabatan,
                'salary_type'  => 'harian',
                'daily_rate'   => 0,
                'fixed_salary' => 0,
                'is_active'    => true,
            ]);
        }

        ProjectWorker::firstOrCreate([
            'project_id' => $project->id,
            'worker_id'  => $worker->id,
        ], [
            'is_active' => true,
        ]);

        $existingDetail = PayrollDetail::where('payroll_id', $payroll->id)
            ->where('worker_id', $worker->id)
            ->first();

        $kasbonDed = (int) ($v['kasbon_deduction'] ?? 0);
        $otherDed  = (int) ($v['other_deduction'] ?? 0);
        $gross     = (int) $v['gross_amount'];
        $net       = max(0, $gross - $kasbonDed - $otherDed);
        $notes     = $v['notes'] ?? null;

        if ($existingDetail) {
            $existingDetail->update([
                'gross_amount'     => $gross,
                'kasbon_deduction' => $kasbonDed,
                'other_deduction'  => $otherDed,
                'net_amount'       => $net,
                'notes'            => $notes,
            ]);
        } else {
            PayrollDetail::create([
                'payroll_id'       => $payroll->id,
                'worker_id'        => $worker->id,
                'total_hari_hadir' => 0,
                'daily_rate'       => 0,
                'salary_type'      => 'harian',
                'gross_amount'     => $gross,
                'overtime_amount'  => 0,
                'kasbon_deduction' => $kasbonDed,
                'other_deduction'  => $otherDed,
                'net_amount'       => $net,
                'notes'            => $notes,
                'status'           => 'belum_dibayar',
            ]);
        }

        $payroll->load('details');
        $payroll->syncStatus();

        return back()->with('success', 'Berhasil menambahkan pembayaran/gaji ' . $worker->name . ' ke periode payroll ini!');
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
            // Mode manual: alokasi input user (net amount) dialokasikan ke worker pertama.
            // kasbon_deduction akan ditambahkan otomatis ke work item oleh allocatePayrollDetailToWorkItems.
            $firstDetail = $unpaidDetails->first();
            if ($firstDetail) {
                $this->allocatePayrollDetailToWorkItems($project, $firstDetail, 'manual', $allocations);
                $firstDetail->update([
                    'status'  => 'dibayar',
                    'paid_at' => now(),
                ]);
            }

            // Worker lainnya pakai mode otomatis
            foreach ($unpaidDetails->skip(1) as $detail) {
                $this->allocatePayrollDetailToWorkItems($project, $detail, 'otomatis');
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

    private function adjustKasbonFundSourceOnPayment(Project $project, Payroll $payroll, bool $isPaid, ?PayrollDetail $detail = null): void
    {
        $query = KasbonPayment::where('payroll_id', $payroll->id);
        if ($detail) {
            $query->whereHas('kasbon', fn($q) => $q->where('worker_id', $detail->worker_id));
        }

        $payments = $query->with('kasbon')->get();
        $kasbonController = new KasbonController();

        foreach ($payments as $payment) {
            $kasbon = $payment->kasbon;
            if (! $kasbon) continue;

            // Refresh kasbon agar sisaKasbon() tidak pakai cache lama
            $kasbon->unsetRelation('payments');

            if ($isPaid) {
                // Jika kasbon sudah lunas (sisa <= 0), rollback seluruh alokasi kasbon
                // karena kasbon tidak perlu lagi dibebankan ke anggaran
                if ($kasbon->sisaKasbon() <= 0) {
                    $kasbonController->rollbackKasbonAllocations($kasbon);
                } else {
                    // Kasbon belum lunas: rollback hanya sebagian (sebesar payment ini)
                    // dari sumber dana yang sesuai
                    if ($kasbon->fund_source === 'bahan') {
                        $kasbonController->rollbackKasbonFromBahan($project, (int) $payment->amount);
                    } else {
                        $kasbonController->rollbackKasbonFromJasa($project, (int) $payment->amount);
                    }
                }
            } else {
                // Payroll dibatalkan: kembalikan alokasi kasbon jika belum ada
                if ($kasbon->allocations()->count() === 0) {
                    $kasbonController->allocateKasbon($kasbon, $project, $kasbon->allocation_mode ?? 'otomatis');
                }
            }
        }
    }

    private function allocatePayrollDetailToWorkItems(Project $project, PayrollDetail $detail, string $mode, array $manualAllocations = []): void
    {
        $this->rollbackPayrollDetailAllocations($detail);

        // Selalu gunakan gross_amount sebagai basis alokasi ke work item.
        // Logikanya: gross (600k) dialokasikan ke work item, lalu kasbon_allocation
        // di-rollback (-100k) oleh adjustKasbonFundSourceOnPayment → net effect = 500k di jasa_terpakai.
        // totalKasbonKeluar() tetap menghitung 100k kasbon secara terpisah di arus kas.
        $amountToAllocate = $detail->gross_amount;
        if ($amountToAllocate <= 0) return;

        if ($mode === 'manual' && !empty($manualAllocations)) {
            // Filter input manual yang bernilai > 0
            $validAllocations = [];
            foreach ($manualAllocations as $workItemId => $amount) {
                $amount = (int) $amount;
                if ($amount > 0) {
                    $validAllocations[$workItemId] = $amount;
                }
            }

            $totalUserNetInput = array_sum($validAllocations);
            $targetGross = (int) $detail->gross_amount;

            if ($totalUserNetInput > 0 && $targetGross > 0) {
                // Skalakan input Net dari user secara proporsional ke nominal Gross (Net + Potongan Kasbon),
                // sehingga potongan kasbon otomatis ikut menempel di item-item pekerjaan yang dipilih oleh user.
                $allocatedGrossSum = 0;
                $keys = array_keys($validAllocations);
                $lastKey = end($keys);

                foreach ($validAllocations as $workItemId => $netAmount) {
                    $workItem = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))
                        ->find($workItemId);

                    if (!$workItem) continue;

                    if ($workItemId === $lastKey) {
                        $grossForThisItem = max(0, $targetGross - $allocatedGrossSum);
                    } else {
                        $grossForThisItem = (int) round(($netAmount / $totalUserNetInput) * $targetGross);
                        $allocatedGrossSum += $grossForThisItem;
                    }

                    if ($grossForThisItem > 0) {
                        PayrollWorkItemAllocation::create([
                            'payroll_detail_id' => $detail->id,
                            'work_item_id'      => $workItem->id,
                            'amount'            => $grossForThisItem,
                        ]);

                        $workItem->increment('jasa_terpakai', $grossForThisItem);
                    }
                }
            } elseif ($targetGross > 0) {
                // Fallback jika user input net 0 (misal gaji habis untuk bayar kasbon)
                $firstWorkItem = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))
                    ->orderBy('sort_order')
                    ->first();
                if ($firstWorkItem) {
                    PayrollWorkItemAllocation::create([
                        'payroll_detail_id' => $detail->id,
                        'work_item_id'      => $firstWorkItem->id,
                        'amount'            => $targetGross,
                    ]);
                    $firstWorkItem->increment('jasa_terpakai', $targetGross);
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
                'jabatan'         => 'required',
                'salary_type'     => 'nullable|in:harian,mingguan,bulanan',
                'daily_rate'      => 'nullable|integer|min:0',
                'fixed_salary'    => 'nullable|integer|min:0',
                'phone'           => 'nullable|string|max:20',
            ]);

            $salaryType = $validated['salary_type'] ?? 'harian';

            // Harian: daily_rate wajib
            if ($salaryType === 'harian' && empty($validated['daily_rate'])) {
                return back()->withErrors(['daily_rate' => 'Upah/Hari wajib diisi untuk tipe gaji Harian.'])->withInput();
            }

            $worker = Worker::create([
                'name'         => $validated['new_worker_name'],
                'jabatan'      => $validated['jabatan'],
                'salary_type'  => $salaryType,
                'daily_rate'   => $validated['daily_rate'] ?? 0,
                'fixed_salary' => $salaryType !== 'harian' ? ($validated['fixed_salary'] ?? null) : null,
                'phone'        => $validated['phone'] ?? null,
                'is_active'    => true,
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
