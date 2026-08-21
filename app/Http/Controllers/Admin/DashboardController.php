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
            'projectWorkers',
        ])->latest();

        if ($user->isMandor()) {
            $query->whereHas('mandors', fn($q) => $q->where('users.id', $user->id));
        }

        $projects = $query->get();

        $totalProyekAktif    = $projects->where('status', 'berjalan')->count();
        $totalAnggaran       = $projects->sum(fn($p) => $p->total_budget_estimate ?: ($p->totalBudgetJasa() + $p->totalBudgetBahan()));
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

        // Siapkan statistik per-proyek untuk filtering reaktif Alpine.js
        $projectStats = $projects->mapWithKeys(function ($p) {
            $budget = (int) ($p->total_budget_estimate ?: ($p->totalBudgetJasa() + $p->totalBudgetBahan()));
            $jasaTerpakai = (int) $p->totalJasaTerpakai();
            $bahanTerpakai = (int) $p->totalBahanTerpakai();
            $priveMandor = (int) $p->mandorWithdrawals
                ->whereIn('fund_source', ['bahan', 'jasa', 'profit'])
                ->sum('amount');
            $bahanPriveMandor = $bahanTerpakai + $priveMandor;
            $totalTerpakai = $jasaTerpakai + $bahanPriveMandor;
            $sisaPagu = (int) max(0, $budget - $totalTerpakai);
            $persenTerpakai = $budget > 0 ? min(100, round(($totalTerpakai / $budget) * 100)) : 0;

            return [
                $p->id => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'client_name' => $p->client_name,
                    'location' => $p->location,
                    'status' => $p->status,
                    'status_label' => $p->statusLabel(),
                    'status_color' => $p->statusColor(),
                    'budget' => $budget,
                    'jasa_terpakai' => $jasaTerpakai,
                    'bahan_terpakai' => $bahanTerpakai,
                    'prive_mandor' => $priveMandor,
                    'bahan_prive_mandor' => $bahanPriveMandor,
                    'total_terpakai' => $totalTerpakai,
                    'sisa_pagu' => $sisaPagu,
                    'persen_terpakai' => (int) $persenTerpakai,
                    'workers_count' => (int) $p->activeWorkersCount(),
                    'progress' => (int) $p->overallProgress(),
                ]
            ];
        });

        $overallStats = [
            'id' => 'all',
            'name' => 'Semua Proyek',
            'status' => 'all',
            'status_label' => $totalProyekAktif . ' Proyek Berjalan',
            'total_projects' => $projects->count(),
            'active_projects' => $totalProyekAktif,
            'budget' => (int) $totalAnggaran,
            'jasa_terpakai' => (int) $totalJasaTerpakai,
            'bahan_terpakai' => (int) $totalBahanTerpakai,
            'prive_mandor' => (int) $totalPriveMandor,
            'bahan_prive_mandor' => (int) $totalBahanPriveMandor,
            'total_terpakai' => (int) ($totalJasaTerpakai + $totalBahanPriveMandor),
            'sisa_pagu' => (int) max(0, $totalAnggaran - ($totalJasaTerpakai + $totalBahanPriveMandor)),
            'persen_terpakai' => $totalAnggaran > 0 ? min(100, round((($totalJasaTerpakai + $totalBahanPriveMandor) / $totalAnggaran) * 100)) : 0,
            'workers_count' => (int) $totalPekerjaAktif,
            'progress' => 0,
        ];

        return view('pages.admin.dashboard', compact(
            'projects',
            'totalProyekAktif',
            'totalAnggaran',
            'totalPekerjaAktif',
            'totalJasaTerpakai',
            'totalBahanTerpakai',
            'totalBahanPriveMandor',
            'projectStats',
            'overallStats',
        ));
    }
}
