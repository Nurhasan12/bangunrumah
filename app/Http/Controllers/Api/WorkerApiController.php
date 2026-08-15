<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Kasbon;
use App\Models\Payroll;
use App\Models\PayrollDetail;
use App\Models\Worker;
use Illuminate\Http\Request;

class WorkerApiController extends Controller
{
    // ── PEKERJA / TENAGA KERJA ─────────────────────────────────────────────
    public function index()
    {
        $workers = Worker::where('is_active', true)->get()->map(fn($w) => $this->formatWorker($w));
        return response()->json(['success' => true, 'data' => $workers]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'jabatan' => 'nullable|string',
            'daily_rate' => 'nullable|numeric',
        ]);

        $w = Worker::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['jabatan'] ?? 'tukang',
            'daily_rate' => $validated['daily_rate'] ?? 150000,
            'is_active' => true,
        ]);

        return response()->json(['success' => true, 'data' => $this->formatWorker($w)]);
    }

    public function update(Request $request, $id)
    {
        $w = Worker::find($id);
        if (!$w) {
            return response()->json(['success' => false, 'message' => 'Pekerja tidak ditemukan'], 404);
        }

        $w->update($request->only(['name', 'phone', 'role', 'daily_rate', 'is_active']));
        return response()->json(['success' => true, 'data' => $this->formatWorker($w)]);
    }

    public function destroy($id)
    {
        $w = Worker::find($id);
        if ($w) $w->update(['is_active' => false]);
        return response()->json(['success' => true, 'message' => 'Pekerja berhasil dinonaktifkan']);
    }

    // ── ABSENSI ────────────────────────────────────────────────────────────
    public function getAttendances(Request $request, $projectId)
    {
        $query = Attendance::where('project_id', $projectId);
        if ($request->has('date')) {
            $query->where('date', $request->date);
        }

        $atts = $query->get()->map(fn($a) => [
            'id' => (string) $a->id,
            'worker_id' => (string) $a->worker_id,
            'project_id' => (string) $a->project_id,
            'date' => $a->date ? $a->date->format('Y-m-d') : null,
            'status' => $a->status,
            'overtime_hours' => (float) $a->overtime_hours,
            'notes' => $a->notes,
        ]);

        return response()->json(['success' => true, 'data' => $atts]);
    }

    public function saveAttendanceBatch(Request $request)
    {
        $attendances = $request->input('attendances', []);
        $userId = $request->user() ? $request->user()->id : 1;

        foreach ($attendances as $item) {
            if (empty($item['worker_id']) || empty($item['project_id']) || empty($item['date'])) {
                continue;
            }

            Attendance::updateOrCreate(
                [
                    'worker_id' => $item['worker_id'],
                    'project_id' => $item['project_id'],
                    'date' => $item['date'],
                ],
                [
                    'status' => $item['status'] ?? 'hadir',
                    'overtime_hours' => $item['overtime_hours'] ?? 0,
                    'notes' => $item['notes'] ?? null,
                    'recorded_by' => $userId,
                ]
            );
        }

        return response()->json(['success' => true, 'message' => 'Absensi berhasil disimpan']);
    }

    // ── KASBON ─────────────────────────────────────────────────────────────
    public function getKasbons(Request $request)
    {
        $query = Kasbon::query();
        if ($request->has('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        $kasbons = $query->latest('date')->get()->map(fn($k) => [
            'id' => (string) $k->id,
            'worker_id' => (string) $k->worker_id,
            'project_id' => (string) $k->project_id,
            'date' => $k->date ? $k->date->format('Y-m-d') : null,
            'amount' => (float) $k->amount,
            'reason' => $k->reason,
            'status' => $k->status,
            'remaining_amount' => (float) ($k->amount - $k->totalPaid()),
        ]);

        return response()->json(['success' => true, 'data' => $kasbons]);
    }

    public function storeKasbon(Request $request)
    {
        $validated = $request->validate([
            'worker_id' => 'required',
            'project_id' => 'required',
            'amount' => 'required|numeric',
            'reason' => 'nullable|string',
            'date' => 'nullable|date',
        ]);

        $k = Kasbon::create([
            'worker_id' => $validated['worker_id'],
            'project_id' => $validated['project_id'],
            'amount' => $validated['amount'],
            'reason' => $validated['reason'] ?? 'Kasbon',
            'date' => $validated['date'] ?? now(),
            'status' => 'belum_lunas',
        ]);

        return response()->json(['success' => true, 'data' => [
            'id' => (string) $k->id,
            'worker_id' => (string) $k->worker_id,
            'project_id' => (string) $k->project_id,
            'date' => $k->date ? $k->date->format('Y-m-d') : null,
            'amount' => (float) $k->amount,
            'reason' => $k->reason,
            'status' => $k->status,
            'remaining_amount' => (float) $k->amount,
        ]]);
    }

    // ── PAYROLL / PENGGAJIAN ───────────────────────────────────────────────
    public function getPayrolls($projectId)
    {
        $payrolls = Payroll::where('project_id', $projectId)->latest()->get()->map(fn($p) => [
            'id' => (string) $p->id,
            'project_id' => (string) $p->project_id,
            'period_start' => $p->period_start ? $p->period_start->format('Y-m-d') : null,
            'period_end' => $p->period_end ? $p->period_end->format('Y-m-d') : null,
            'status' => $p->status,
            'total_net_amount' => (float) $p->total_net_amount,
        ]);

        return response()->json(['success' => true, 'data' => $payrolls]);
    }

    public function getPayrollDetails($payrollId)
    {
        $details = PayrollDetail::where('payroll_id', $payrollId)->get()->map(fn($d) => [
            'id' => (string) $d->id,
            'payroll_id' => (string) $d->payroll_id,
            'worker_id' => (string) $d->worker_id,
            'worker_name' => $d->worker ? $d->worker->name : 'Pekerja',
            'total_hari_hadir' => (float) $d->total_hari_hadir,
            'daily_rate' => (float) $d->daily_rate,
            'gross_amount' => (float) $d->gross_amount,
            'overtime_amount' => (float) $d->overtime_amount,
            'kasbon_deduction' => (float) $d->kasbon_deduction,
            'net_amount' => (float) $d->net_amount,
            'status' => $d->status,
        ]);

        return response()->json(['success' => true, 'data' => $details]);
    }

    public function generatePayroll(Request $request, $projectId)
    {
        $validated = $request->validate([
            'period_start' => 'nullable|date',
            'period_end'   => 'nullable|date',
        ]);

        $project = Project::find($projectId);
        if (!$project) {
            return response()->json(['success' => false, 'message' => 'Proyek tidak ditemukan'], 404);
        }

        // Tentukan periode Sabtu minggu ini jika tidak diisi (Minggu -> Sabtu)
        if (!empty($validated['period_end'])) {
            $end = \Carbon\Carbon::parse($validated['period_end']);
        } else {
            $end = now()->endOfWeek(\Carbon\Carbon::SATURDAY);
        }

        if (!empty($validated['period_start'])) {
            $start = \Carbon\Carbon::parse($validated['period_start']);
        } else {
            $start = $end->copy()->startOfWeek(\Carbon\Carbon::SUNDAY);
        }

        $existing = Payroll::where('project_id', $project->id)
            ->where('period_start', $start->toDateString())
            ->where('period_end', $end->toDateString())
            ->first();

        if ($existing) {
            $details = PayrollDetail::where('payroll_id', $existing->id)->get()->map(fn($d) => [
                'id' => (string) $d->id,
                'payroll_id' => (string) $d->payroll_id,
                'worker_id' => (string) $d->worker_id,
                'worker_name' => $d->worker ? $d->worker->name : 'Pekerja',
                'total_hari_hadir' => (float) $d->total_hari_hadir,
                'daily_rate' => (float) $d->daily_rate,
                'gross_amount' => (float) $d->gross_amount,
                'overtime_amount' => (float) $d->overtime_amount,
                'kasbon_deduction' => (float) $d->kasbon_deduction,
                'net_amount' => (float) $d->net_amount,
                'status' => $d->status,
            ]);

            return response()->json([
                'success' => true,
                'payroll' => [
                    'id' => (string) $existing->id,
                    'project_id' => (string) $existing->project_id,
                    'period_start' => $existing->period_start ? $existing->period_start->format('Y-m-d') : null,
                    'period_end' => $existing->period_end ? $existing->period_end->format('Y-m-d') : null,
                    'status' => $existing->status,
                    'total_net_amount' => (float) $existing->total_net_amount,
                ],
                'details' => $details
            ]);
        }

        $payroll = Payroll::create([
            'project_id'   => $project->id,
            'period_start' => $start->toDateString(),
            'period_end'   => $end->toDateString(),
            'status'       => 'draft',
            'generated_by' => $request->user() ? $request->user()->id : 1,
            'generated_at' => now(),
            'total_net_amount' => 0,
        ]);

        $projectWorkers = $project->projectWorkers()->with('worker')->where('is_active', true)->get();
        $totalNetPayroll = 0;

        foreach ($projectWorkers as $pw) {
            $worker = $pw->worker;
            if (!$worker) continue;

            $attendances = Attendance::where('worker_id', $worker->id)
                ->where('project_id', $project->id)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->get();

            $totalHari = $attendances->where('status', 'hadir')->count()
                + ($attendances->where('status', 'setengah_hari')->count() * 0.5);

            $overtimeAmount = 0;
            foreach ($attendances as $att) {
                if ($att->overtime_hours > 0) {
                    $ratePerHour = (int) round($worker->daily_rate / 8);
                    $overtimeAmount += (int) ($att->overtime_hours * $ratePerHour);
                }
            }

            $grossAmount = (int) ($totalHari * $worker->daily_rate) + $overtimeAmount;

            $pendingKasbons = Kasbon::where('worker_id', $worker->id)
                ->where('project_id', $project->id)
                ->whereIn('status', ['belum_lunas', 'dicicil'])
                ->get();
            $kasbonTotal = $pendingKasbons->sum(fn($kb) => $kb->sisaKasbon());
            $kasbonDeduction = min($grossAmount, $kasbonTotal);
            $netAmount = max(0, $grossAmount - $kasbonDeduction);

            PayrollDetail::create([
                'payroll_id'       => $payroll->id,
                'worker_id'        => $worker->id,
                'total_hari_hadir' => $totalHari,
                'daily_rate'       => $worker->daily_rate,
                'gross_amount'     => $grossAmount,
                'overtime_amount'  => $overtimeAmount,
                'kasbon_deduction' => $kasbonDeduction,
                'net_amount'       => $netAmount,
                'status'           => 'pending',
            ]);

            $totalNetPayroll += $netAmount;
        }

        $payroll->update(['total_net_amount' => $totalNetPayroll]);

        $details = PayrollDetail::where('payroll_id', $payroll->id)->get()->map(fn($d) => [
            'id' => (string) $d->id,
            'payroll_id' => (string) $d->payroll_id,
            'worker_id' => (string) $d->worker_id,
            'worker_name' => $d->worker ? $d->worker->name : 'Pekerja',
            'total_hari_hadir' => (float) $d->total_hari_hadir,
            'daily_rate' => (float) $d->daily_rate,
            'gross_amount' => (float) $d->gross_amount,
            'overtime_amount' => (float) $d->overtime_amount,
            'kasbon_deduction' => (float) $d->kasbon_deduction,
            'net_amount' => (float) $d->net_amount,
            'status' => $d->status,
        ]);

        return response()->json([
            'success' => true,
            'payroll' => [
                'id' => (string) $payroll->id,
                'project_id' => (string) $payroll->project_id,
                'period_start' => $payroll->period_start ? $payroll->period_start->format('Y-m-d') : null,
                'period_end' => $payroll->period_end ? $payroll->period_end->format('Y-m-d') : null,
                'status' => $payroll->status,
                'total_net_amount' => (float) $payroll->total_net_amount,
            ],
            'details' => $details
        ]);
    }

    private function formatWorker(Worker $w)
    {
        return [
            'id' => (string) $w->id,
            'name' => $w->name,
            'role' => $w->role ?? 'tukang',
            'jabatan' => $w->role ?? 'tukang',
            'daily_rate' => (float) $w->daily_rate,
            'overtime_rate' => (float) ($w->overtime_rate ?? 0),
            'phone' => $w->phone,
            'is_active' => (bool) $w->is_active,
        ];
    }
}
