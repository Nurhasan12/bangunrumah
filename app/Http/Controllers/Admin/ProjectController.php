<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Kasbon;
use App\Models\Payroll;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Project::with([
            'workCategories.workItems',
            'workCategories.materials.allocations',
            'workCategories.materials.kasbonAllocations',
            'disbursements',
            'mandorWithdrawals',
            'materialPurchases',
            'mandors',
        ])->latest();

        // Mandor hanya melihat proyek yang di-assign ke dia
        if ($user->isMandor()) {
            $query->whereHas('mandors', fn($q) => $q->where('users.id', $user->id));
        }

        $projects = $query->get();
        return view('pages.admin.projects.index', compact('projects'));
    }

    public function create()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat membuat proyek.');
        }
        $mandors = User::where('role', 'mandor')->get();
        return view('pages.admin.projects.create', compact('mandors'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat membuat proyek.');
        }
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'client_name'     => 'required|string|max:255',
            'location'        => 'required|string|max:255',
            'start_date'      => 'required|date',
            'target_end_date' => 'nullable|date|after_or_equal:start_date',
            'status'          => 'required|in:persiapan,berjalan,selesai,ditunda',
            'budget_jasa'     => 'required|integer|min:0',
            'budget_bahan'    => 'required|integer|min:0',
            'description'     => 'nullable|string',
            'mandor_ids'      => 'nullable|array',
            'mandor_ids.*'    => 'exists:users,id',
        ]);

        // Total = jasa + bahan
        $validated['total_budget_estimate'] = $validated['budget_jasa'] + $validated['budget_bahan'];

        $project = Project::create([
            ...$validated,
            'created_by' => auth()->id(),
        ]);

        if (! empty($validated['mandor_ids'])) {
            $project->mandors()->sync($validated['mandor_ids']);
        }

        return redirect()->route('admin.projects.show', $project)
            ->with('success', 'Proyek berhasil dibuat!');
    }

    public function show(Project $project, Request $request)
    {
        // Mandor hanya bisa lihat proyek yang di-assign ke dia
        if (!auth()->user()->canAccessProject($project)) {
            abort(403, 'Anda tidak memiliki akses ke proyek ini.');
        }

        $project->load([
            'workCategories.workItems.progressLogs.updatedBy',
            'workCategories.materials.allocations',
            'workCategories.materials.kasbonAllocations',
            'purchaseCategories.purchases',
            'projectWorkers.worker.histories',
            'kasbons.worker',
            'kasbons.payments.payroll',
            'kasbons.allocations.workItem',
            'kasbons.allocations.material',
            'payrolls.details.worker',
            'payrolls.details.allocations.workItem',
            'payrolls.generatedBy',
            'mandors',
            'disbursements.createdBy',
            'disbursements.workCategory',
            'mandorWithdrawals.recordedBy',
            'mandorWithdrawals.allocations.workItem',
            'mandorWithdrawals.allocations.material',
            'materialPurchases.category',
            'materialPurchases.allocations.material',
            'attendances.worker',
        ]);

        $allWorkers = \App\Models\Worker::where('is_active', true)->orderBy('name')->get();

        $chartData = $this->buildChartData($project);

        // Calculate 7-Day Weekly Grid (Sunday -> Saturday)
        if ($project->start_date) {
            $minWeekStart = Carbon::parse($project->start_date)->startOfWeek(Carbon::SUNDAY);
        } else {
            $minWeekStart = Carbon::parse('2020-01-01')->startOfWeek(Carbon::SUNDAY);
        }

        $inputWeekStart = $request->input('week_start');
        if ($inputWeekStart) {
            $weekStart = Carbon::parse($inputWeekStart)->startOfDay();
        } else {
            $weekStart = today()->startOfWeek(Carbon::SUNDAY);
        }

        // Clamp: cannot go before the project start week (hanya jika start_date ada)
        if ($project->start_date && $weekStart->lt($minWeekStart)) {
            $weekStart = $minWeekStart->copy();
        }

        $weekEnd = $weekStart->copy()->addDays(6); // Saturday

        // Prev / Next week navigation boundaries
        $prevWeekStart = $weekStart->copy()->subDays(7);
        $nextWeekStart = $weekStart->copy()->addDays(7);
        $isAtMinWeek   = $project->start_date ? ($weekStart->toDateString() === $minWeekStart->toDateString()) : false;

        $weekDays = [];
        for ($i = 0; $i < 7; $i++) {
            $weekDays[] = $weekStart->copy()->addDays($i);
        }

        // Check if payroll already exists for this exact week (regular attendance-based payroll)
        $existingPayroll = Payroll::with('details')->where('project_id', $project->id)
            ->where('period_start', $weekStart->toDateString())
            ->where('period_end', $weekEnd->toDateString())
            ->where('type', '!=', 'khusus')
            ->where('include_attendance', true)
            ->first();

        // Fetch attendances for 7 days
        $attendancesWeek = Attendance::where('project_id', $project->id)
            ->whereBetween('date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->get()->groupBy('worker_id');

        $activeKasbons = Kasbon::with('payments')->where('project_id', $project->id)
            ->whereIn('status', ['belum_lunas', 'dicicil'])
            ->get()->groupBy('worker_id');

        $weeklyGridData = collect();
        foreach ($project->projectWorkers->where('is_active', true) as $pw) {
            $w = $pw->worker;
            if (!$w) continue;

            $wAtts = $attendancesWeek->get($w->id, collect())->keyBy(fn($item) => Carbon::parse($item->date)->toDateString());

            $daysStatus    = [];
            $overtimeHours = [];
            $overtimeRates = [];
            $totalDays     = 0;
            $totalOtAmount = 0;

            foreach ($weekDays as $dayObj) {
                $dStr = $dayObj->toDateString();
                $rec  = $wAtts->get($dStr);

                if ($rec) {
                    $stKey = match ($rec->status) {
                        'hadir'         => 'hadir',
                        'setengah_hari' => 'setengah_hari',
                        'alpha', 'tidak_hadir' => 'tidak_hadir',
                        default         => null,
                    };

                    if ($stKey === 'hadir') {
                        $totalDays += 1.0;
                    } elseif ($stKey === 'setengah_hari') {
                        $totalDays += 0.5;
                    }

                    // Overtime per hari
                    $otH = (float) $rec->overtime_hours;
                    $otR = $rec->overtime_rate_per_hour > 0
                        ? (int) $rec->overtime_rate_per_hour
                        : (int) round($w->daily_rate / 8);

                    $overtimeHours[$dStr] = $otH > 0 ? $otH : null;
                    $overtimeRates[$dStr] = ($otH > 0 && $rec->overtime_rate_per_hour > 0)
                        ? (int) $rec->overtime_rate_per_hour
                        : null;

                    $totalOtAmount += (int) ($otH * $otR);
                } else {
                    $stKey                = null;
                    $overtimeHours[$dStr] = null;
                    $overtimeRates[$dStr] = null;
                }

                $daysStatus[$dStr] = $stKey;
            }

            $grossPay        = $w->effectiveGross((float) $totalDays, $totalOtAmount);
            if (isset($existingPayroll) && $existingPayroll) {
                $extDet = $existingPayroll->details->firstWhere('worker_id', $w->id);
                if ($extDet) {
                    $grossPay = $extDet->gross_amount;
                }
            }
            $wKasbons        = $activeKasbons->get($w->id, collect());
            $kasbonTotal     = $wKasbons->sum(fn($k) => $k->sisaKasbon());
            $defaultDeduction = min($grossPay, $kasbonTotal);

            $weeklyGridData->put($w->id, [
                'worker'            => $w,
                'days_status'       => $daysStatus,
                'overtime_hours'    => $overtimeHours,
                'overtime_rates'    => $overtimeRates,
                'total_days'        => $totalDays,
                'gross_pay'         => $grossPay,
                'kasbon_total'      => $kasbonTotal,
                'default_deduction' => $defaultDeduction,
                'net_pay'           => max(0, $grossPay - $defaultDeduction),
            ]);
        }

        return view('pages.admin.projects.show', compact(
            'project',
            'chartData',
            'weekStart',
            'weekEnd',
            'weekDays',
            'weeklyGridData',
            'existingPayroll',
            'minWeekStart',
            'prevWeekStart',
            'nextWeekStart',
            'isAtMinWeek',
            'allWorkers'
        ));
    }

    public function edit(Project $project)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat mengedit proyek.');
        }
        $mandors = User::where('role', 'mandor')->get();
        $selectedMandors = $project->mandors->pluck('id')->toArray();

        return view('pages.admin.projects.edit', compact('project', 'mandors', 'selectedMandors'));
    }

    public function update(Request $request, Project $project)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat memperbarui proyek.');
        }
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'client_name'     => 'required|string|max:255',
            'location'        => 'required|string|max:255',
            'start_date'      => 'required|date',
            'target_end_date' => 'nullable|date',
            'status'          => 'required|in:persiapan,berjalan,selesai,ditunda',
            'budget_jasa'     => 'required|integer|min:0',
            'budget_bahan'    => 'required|integer|min:0',
            'description'     => 'nullable|string',
            'mandor_ids'      => 'nullable|array',
        ]);

        // Total = jasa + bahan
        $validated['total_budget_estimate'] = $validated['budget_jasa'] + $validated['budget_bahan'];

        $project->update($validated);
        $project->mandors()->sync($validated['mandor_ids'] ?? []);

        return redirect()->route('admin.projects.show', $project)
            ->with('success', 'Proyek berhasil diperbarui!');
    }

    public function destroy(Project $project)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Hanya admin yang dapat menghapus proyek.');
        }
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }

    private function buildChartData(Project $project): array
    {
        $floors = ['lantai_1' => 'Lantai 1', 'lantai_2' => 'Lantai 2', 'umum' => 'Umum', 'lantai_3' => 'Lantai 3', 'halaman' => 'Halaman', 'finishing' => 'Finishing', 'garasi' => 'Garasi'];
        $labels = [];
        $budgetData = [];
        $terpakaiData = [];

        foreach ($floors as $key => $label) {
            $categories = $project->workCategories->where('floor', $key);
            if ($categories->isEmpty()) {
                continue;
            }

            $budget = $categories->sum(fn($c) => $c->totalBudgetJasa() + $c->totalBudgetBahan());
            $terpakai = $categories->sum(fn($c) => $c->totalJasaTerpakai() + $c->totalBahanTerpakai());

            $labels[] = $label;
            $budgetData[] = $budget;
            $terpakaiData[] = $terpakai;
        }

        return compact('labels', 'budgetData', 'terpakaiData');
    }
}
