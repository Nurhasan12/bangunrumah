<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Worker;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $projects = Project::with(['workCategories.workItems', 'workCategories.materials'])
            ->latest()
            ->get();

        $totalProyekAktif = $projects->where('status', 'berjalan')->count();
        $totalAnggaran = $projects->sum('total_budget_estimate');
        $totalPekerjaAktif = Worker::where('is_active', true)->count();

        // Calculate total terpakai across all projects
        $totalJasaTerpakai = $projects->sum(fn($p) => $p->totalJasaTerpakai());

        return view('pages.admin.dashboard', compact(
            'projects',
            'totalProyekAktif',
            'totalAnggaran',
            'totalPekerjaAktif',
            'totalJasaTerpakai',
        ));
    }
}
