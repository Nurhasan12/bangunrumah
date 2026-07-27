<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Payroll;
use App\Models\PayrollDetail;
use App\Models\Attendance;
use App\Models\Kasbon;
use App\Models\Worker;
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
                ->whereIn('status', ['belum_lunas', 'dicicil'])->get();

            $customDeductions = $request->input('kasbon_deduction', []);
            $kasbonTotal     = $pendingKasbons->sum('amount');

            if (isset($customDeductions[$worker->id])) {
                // Jika ada custom input dari form (cicilan), gunakan nilai itu, tapi tidak melebihi kasbon total
                $kasbonDeduction = min((int) $customDeductions[$worker->id], $kasbonTotal);
            } else {
                // Default: potong sebesar gaji kotor (tidak bisa lebih dari total kasbon maupun gaji)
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

            // Kurangi kasbon per-kasbon secara FIFO (terlama dulu)
            $remainingDeduction = $kasbonDeduction;
            foreach ($pendingKasbons->sortBy('date') as $kb) {
                if ($remainingDeduction <= 0) break;

                if ($remainingDeduction >= $kb->amount) {
                    // Kasbon terlunasi penuh
                    $remainingDeduction -= $kb->amount;
                    $kb->update([
                        'status'                 => 'lunas',
                        'deducted_in_payroll_id' => $payroll->id,
                    ]);
                } else {
                    // Kasbon hanya terbayar sebagian — kurangi amount, tandai 'dicicil'
                    $kb->update([
                        'amount'                 => $kb->amount - $remainingDeduction,
                        'status'                 => 'dicicil',
                        'deducted_in_payroll_id' => $payroll->id,
                    ]);
                    $remainingDeduction = 0;
                }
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
        $payroll->update(['status' => $request->status]);

        return back()->with('success', 'Status payroll diperbarui ke ' . ucfirst($request->status) . '.');
    }

    public function destroy(Project $project, Payroll $payroll)
    {
        // Rollback kasbon: kembalikan status ke 'belum_lunas'
        // Kasbon 'lunas' di-restore sepenuhnya, kasbon 'dicicil' sudah menyimpan sisa amount yang benar
        Kasbon::where('deducted_in_payroll_id', $payroll->id)
            ->update(['status' => 'belum_lunas', 'deducted_in_payroll_id' => null]);

        $payroll->delete();

        return back()->with('success', 'Payroll dihapus dan kasbon dikembalikan ke status belum lunas.');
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
