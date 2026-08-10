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
        $user = auth()->user();

        // Mandor hanya melihat proyek yang di-assign ke dia
        $query = Project::with([
            'workCategories.workItems',
            'workCategories.materials.allocations',
            'workCategories.materials.kasbonAllocations',
            'disbursements',
            'mandorWithdrawals',
            'materialPurchases',
            'mandors',
        ])->latest();

        if ($user->isMandor()) {
            $query->whereHas('mandors', fn($q) => $q->where('users.id', $user->id));
        }

        $projects = $query->get();

        $totalProyekAktif    = $projects->where('status', 'berjalan')->count();
        $totalAnggaran       = $projects->sum('total_budget_estimate');
        $totalJasaTerpakai   = $projects->sum(fn($p) => $p->totalJasaTerpakai());
        $totalBahanTerpakai  = $projects->sum(fn($p) => $p->totalBahanTerpakai());
        // agar total pengeluaran sama dihitung yang sudah di ambil mandor juga
        $totalPriveMandor = $projects->sum(
            fn($p) => $p->mandorWithdrawals
                ->whereIn('fund_source', ['bahan', 'jasa', 'profit'])
                ->sum('amount')
        );
        $totalBahanPriveMandor = $totalBahanTerpakai + $totalPriveMandor;

        // Total pekerja aktif: admin lihat semua, mandor lihat pekerja di proyeknya saja
        if ($user->isAdmin()) {
            $totalPekerjaAktif = Worker::where('is_active', true)->count();
        } else {
            // Pekerja dari semua proyek yang di-assign ke mandor ini
            $projectIds = $projects->pluck('id');
            $totalPekerjaAktif = \App\Models\ProjectWorker::whereIn('project_id', $projectIds)
                ->where('is_active', true)
                ->distinct('worker_id')
                ->count('worker_id');
        }

        return view('pages.admin.dashboard', compact(
            'projects',
            'totalProyekAktif',
            'totalAnggaran',
            'totalPekerjaAktif',
            'totalJasaTerpakai',
            'totalBahanTerpakai',
            'totalBahanPriveMandor',
        ));
    }
}
