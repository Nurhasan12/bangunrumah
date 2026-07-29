<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Attendance;
use App\Models\Worker;
use App\Models\Kasbon;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function globalIndex(Request $request)
    {
        $projects = Project::orderBy('name')->get();
        $selectedProjectId = $request->input('project_id', $projects->first()?->id);
        $date = $request->input('date', today()->toDateString());

        $project = $selectedProjectId ? Project::find($selectedProjectId) : null;

        $projectWorkers = collect();
        $existing = collect();
        $weeklySummary = collect();
        $weekStart = null;
        $weekEnd = null;

        if ($project) {
            $projectWorkers = $project->projectWorkers()->with('worker')->where('is_active', true)->get();

            $existing = Attendance::where('project_id', $project->id)
                ->where('date', $date)
                ->get()->keyBy('worker_id');

            $currentDate = Carbon::parse($date);
            $weekStart = $currentDate->copy()->startOfWeek(Carbon::SUNDAY);
            $weekEnd   = $weekStart->copy()->addDays(6);

            $weeklyAttendances = Attendance::where('project_id', $project->id)
                ->whereBetween('date', [$weekStart->toDateString(), $weekEnd->toDateString()])
                ->get()->groupBy('worker_id');

            $activeKasbons = Kasbon::where('project_id', $project->id)
                ->whereIn('status', ['belum_lunas', 'dicicil'])
                ->get()->groupBy('worker_id');

            foreach ($projectWorkers as $pw) {
                $w = $pw->worker;
                $recs = $weeklyAttendances->get($w->id, collect());
                $hadir = $recs->where('status', 'hadir')->count();
                $half  = $recs->where('status', 'setengah_hari')->count();
                $totalDays = $hadir + ($half * 0.5);
                $otHours = $recs->sum('overtime_hours');
                $otPay = (int) ($otHours * ($w->daily_rate / 8));
                $grossPay = (int) ($totalDays * $w->daily_rate) + $otPay;

                $wKasbons = $activeKasbons->get($w->id, collect());
                $kasbonTotal = $wKasbons->sum(fn($k) => $k->sisaKasbon());

                $weeklySummary->put($w->id, [
                    'worker'         => $w,
                    'hadir'          => $hadir,
                    'setengah_hari'  => $half,
                    'total_days'     => $totalDays,
                    'overtime_hours' => $otHours,
                    'gross_pay'      => $grossPay,
                    'kasbon'         => $kasbonTotal,
                    'net_pay'        => max(0, $grossPay - $kasbonTotal),
                ]);
            }
        }

        return view('pages.admin.attendances.index', compact(
            'projects', 'project', 'selectedProjectId', 'date', 'projectWorkers', 'existing', 'weeklySummary', 'weekStart', 'weekEnd'
        ));
    }

    /**
     * Store 7-day weekly grid attendance (Minggu -> Sabtu)
     */
    public function storeWeekly(Request $request, Project $project)
    {
        $request->validate([
            'week_start'         => 'required|date',
            'weekly_attendances' => 'required|array',
        ]);

        $weekStart    = Carbon::parse($request->week_start);
        $minWeekStart = Carbon::parse($project->start_date)->startOfWeek(Carbon::SUNDAY);

        // Cegah simpan absensi sebelum proyek dimulai
        if ($weekStart->lt($minWeekStart)) {
            return redirect()->route('admin.projects.show', [
                $project,
                'tab'        => 'absensi',
                'week_start' => $minWeekStart->toDateString(),
            ])->with('error', 'Tidak dapat mengisi absensi sebelum tanggal mulai proyek (' . $project->start_date->format('d M Y') . ').');
        }

        foreach ($request->weekly_attendances as $workerId => $dates) {
            foreach ($dates as $dateStr => $status) {
                // Pastikan format tanggal selalu Y-m-d
                $cleanDate = \Carbon\Carbon::parse($dateStr)->format('Y-m-d');
                $dateObj   = \Carbon\Carbon::parse($cleanDate);

                // Skip tanggal sebelum proyek dimulai
                if ($dateObj->lt(\Carbon\Carbon::parse($project->start_date)->startOfDay())) {
                    continue;
                }

                if (empty($status)) {
                    // Delete attendance if left blank
                    Attendance::where('worker_id', $workerId)
                        ->where('project_id', $project->id)
                        ->where('date', $cleanDate)
                        ->delete();
                    continue;
                }

                $dbStatus = match ($status) {
                    'hadir'         => 'hadir',
                    'setengah_hari' => 'setengah_hari',
                    'tidak_hadir'   => 'alpha',
                    default         => 'alpha',
                };

                Attendance::updateOrCreate(
                    [
                        'worker_id'  => $workerId,
                        'project_id' => $project->id,
                        'date'       => $cleanDate,
                    ],
                    [
                        'status'      => $dbStatus,
                        'recorded_by' => auth()->id(),
                    ]
                );
            }
        }

        return redirect()->route('admin.projects.show', [
            $project,
            'tab'        => 'absensi',
            'week_start' => $weekStart->toDateString()
        ])->with('success', 'Absensi 7 Hari berhasil disimpan!');
    }

    public function store(Request $request, Project $project)
    {
        $request->validate(['date' => 'required|date']);
        $date = $request->input('date');

        foreach ($request->input('attendances', []) as $workerId => $data) {
            Attendance::updateOrCreate(
                ['worker_id' => $workerId, 'project_id' => $project->id, 'date' => $date],
                [
                    'status'         => $data['status'] ?? 'alpha',
                    'overtime_hours' => $data['overtime_hours'] ?? 0,
                    'notes'          => $data['notes'] ?? null,
                    'recorded_by'    => auth()->id(),
                ]
            );
        }

        return back()->with('success', 'Absensi proyek (' . $project->name . ') tanggal ' . Carbon::parse($date)->format('d M Y') . ' berhasil disimpan!');
    }

    public function index(Project $project, Request $request)
    {
        return redirect()->route('admin.attendances.index', ['project_id' => $project->id, 'date' => $request->input('date', today()->toDateString())]);
    }
}
