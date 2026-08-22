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
        $totalJasaReal       = $projects->sum(fn($p) => $p->totalJasaTerpakai());
        $totalBahanReal      = $projects->sum(fn($p) => $p->totalBahanTerpakai());
        $totalRealFisik      = $totalJasaReal + $totalBahanReal;

        // Prive operasional (jasa & bahan) + Total Profit Proyek (belanja + profit kas)
        $totalPriveJasa        = $projects->sum(fn($p) => $p->mandorWithdrawals->where('fund_source', 'jasa')->sum('amount'));
        $totalPriveBahan       = $projects->sum(fn($p) => $p->mandorWithdrawals->where('fund_source', 'bahan')->sum('amount'));
        $totalProfitGabungan   = $projects->sum(fn($p) => $p->totalProfitGabungan());

        $totalJasaSemua      = $totalJasaReal + $totalPriveJasa;
        $totalBahanSemua     = $totalBahanReal + $totalPriveBahan + $totalProfitGabungan;
        $totalSemuaTerpakai  = $totalJasaSemua + $totalBahanSemua;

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
            $budgetJasa = (int) $p->totalBudgetJasa();
            $budgetBahan = (int) $p->totalBudgetBahan();

            $jasaReal = (int) $p->totalJasaTerpakai();
            $bahanReal = (int) $p->totalBahanTerpakai();
            $realTotal = $jasaReal + $bahanReal;

            // Prive & profit dialokasikan ke masing-masing pos Jasa dan Bahan
            $priveJasa = (int) $p->mandorWithdrawals->where('fund_source', 'jasa')->sum('amount');
            $priveBahan = (int) $p->mandorWithdrawals->where('fund_source', 'bahan')->sum('amount');
            $profitGabungan = (int) $p->totalProfitGabungan();

            $jasaSemua = $jasaReal + $priveJasa;
            $bahanSemua = $bahanReal + $priveBahan + $profitGabungan;
            $totalTerpakai = $jasaSemua + $bahanSemua;

            $sisaPagu = (int) max(0, $budget - $totalTerpakai);
            $sisaPaguReal = (int) max(0, $budget - $realTotal);

            $pctJasaReal = $budgetJasa > 0 ? min(100, round(($jasaReal / $budgetJasa) * 100)) : 0;
            $pctJasaSemua = $budgetJasa > 0 ? min(100, round(($jasaSemua / $budgetJasa) * 100)) : 0;
            $pctBahanReal = $budgetBahan > 0 ? min(100, round(($bahanReal / $budgetBahan) * 100)) : 0;
            $pctBahanSemua = $budgetBahan > 0 ? min(100, round(($bahanSemua / $budgetBahan) * 100)) : 0;

            $persenTerpakai = $budget > 0 ? min(100, round(($totalTerpakai / $budget) * 100)) : 0;
            $persenReal = $budget > 0 ? min(100, round(($realTotal / $budget) * 100)) : 0;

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
                    'budget_jasa' => $budgetJasa,
                    'budget_bahan' => $budgetBahan,
                    'jasa_real' => $jasaReal,
                    'bahan_real' => $bahanReal,
                    'jasa_semua' => $jasaSemua,
                    'bahan_semua' => $bahanSemua,
                    'real_total' => $realTotal,
                    'total_terpakai' => $totalTerpakai,
                    'pct_jasa_real' => (int) $pctJasaReal,
                    'pct_jasa_semua' => (int) $pctJasaSemua,
                    'pct_bahan_real' => (int) $pctBahanReal,
                    'pct_bahan_semua' => (int) $pctBahanSemua,
                    'sisa_pagu' => $sisaPagu,
                    'sisa_pagu_real' => $sisaPaguReal,
                    'persen_terpakai' => (int) $persenTerpakai,
                    'persen_real' => (int) $persenReal,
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
            'jasa_real' => (int) $totalJasaReal,
            'bahan_real' => (int) $totalBahanReal,
            'jasa_semua' => (int) $totalJasaSemua,
            'bahan_semua' => (int) $totalBahanSemua,
            'real_total' => (int) $totalRealFisik,
            'total_terpakai' => (int) $totalSemuaTerpakai,
            'sisa_pagu' => (int) max(0, $totalAnggaran - $totalSemuaTerpakai),
            'sisa_pagu_real' => (int) max(0, $totalAnggaran - $totalRealFisik),
            'persen_terpakai' => $totalAnggaran > 0 ? min(100, round(($totalSemuaTerpakai / $totalAnggaran) * 100)) : 0,
            'persen_real' => $totalAnggaran > 0 ? min(100, round(($totalRealFisik / $totalAnggaran) * 100)) : 0,
            'workers_count' => (int) $totalPekerjaAktif,
            'progress' => 0,
        ];

        $totalJasaTerpakai = $totalJasaReal;
        $totalBahanTerpakai = $totalBahanReal;

        return view('pages.admin.dashboard', compact(
            'projects',
            'totalProyekAktif',
            'totalAnggaran',
            'totalPekerjaAktif',
            'totalJasaReal',
            'totalBahanReal',
            'totalJasaSemua',
            'totalBahanSemua',
            'totalJasaTerpakai',
            'totalBahanTerpakai',
            'totalRealFisik',
            'totalSemuaTerpakai',
            'projectStats',
            'overallStats',
        ));
    }
}
