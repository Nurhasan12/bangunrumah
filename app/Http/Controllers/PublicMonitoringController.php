<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class PublicMonitoringController extends Controller
{
    public function index()
    {
        return view('pages.public.monitoring-index');
    }

    public function check(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $code = strtoupper(trim($request->code));
        $project = Project::where('public_code', $code)->first();

        if (!$project) {
            return back()->withInput()->withErrors([
                'code' => 'Kode proyek tidak ditemukan. Silakan periksa kembali kode akses dari mandor/admin.',
            ]);
        }

        return redirect()->route('public.monitoring.show', $project->public_code);
    }

    public function show(string $code)
    {
        $code = strtoupper(trim($code));
        $project = Project::where('public_code', $code)
            ->with([
                'workCategories.workItems.progressLogs',
                'workCategories.materials.allocations',
                'workCategories.materials.kasbonAllocations',
                'disbursements',
                'mandorWithdrawals',
                'materialPurchases',
                'projectWorkers.worker',
                'attendances',
            ])
            ->firstOrFail();

        return view('pages.public.monitoring-show', compact('project'));
    }
}
