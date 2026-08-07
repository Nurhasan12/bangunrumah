<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\PayrollDetail;
use Illuminate\Http\Request;

class ProjectReportController extends Controller
{
    /**
     * Laporan 1: Executive Overview & Keuangan
     */
    public function pdfOverview(Project $project)
    {
        $project->load([
            'workCategories.workItems',
            'workCategories.materials',
            'disbursements',
            'materialPurchases',
            'mandorWithdrawals',
            'creator',
        ]);

        $stats = [
            'budget_jasa'       => $project->totalBudgetJasa(),
            'jasa_terpakai'     => $project->totalJasaTerpakai(),
            'sisa_jasa'         => $project->sisaBudgetJasa(),
            'budget_bahan'      => $project->totalBudgetBahan(),
            'bahan_terpakai'    => $project->totalBahanTerpakai(),
            'sisa_bahan'        => $project->sisaBudgetBahan(),
            'total_estimate'    => $project->total_budget_estimate,
            'total_terpakai'    => $project->totalJasaTerpakai() + $project->totalBahanTerpakai(),
            'sisa_total'        => $project->sisaBudgetTotal(),
            'total_cair'        => $project->totalDanaCair(),
            'total_pengeluaran' => $project->totalPengeluaranReal(),
            'sisa_kas'          => $project->sisaKasTangan(),
            'progress'          => $project->overallProgress(),
        ];

        return view('pages.admin.projects.reports.overview', compact('project', 'stats'));
    }

    /**
     * Laporan 2: Tracking Jasa & Work Items
     */
    public function pdfJasa(Project $project)
    {
        $project->load(['workCategories.workItems']);

        $categories = $project->workCategories;
        $totalItems = $categories->flatMap->workItems->count();
        $grandBudgetJasa = $categories->flatMap->workItems->sum('budget_jasa');
        $grandJasaTerpakai = $categories->flatMap->workItems->sum('jasa_terpakai');
        $overallProgress = $project->overallProgress();

        return view('pages.admin.projects.reports.jasa', compact(
            'project', 'categories', 'totalItems', 'grandBudgetJasa', 'grandJasaTerpakai', 'overallProgress'
        ));
    }

    /**
     * Laporan 3: Detail Bahan & Material RAB
     */
    public function pdfBahan(Project $project)
    {
        $project->load(['workCategories.materials']);

        $categories = $project->workCategories;
        $totalMaterials = $categories->flatMap->materials->count();
        $grandBudgetBahan = $project->totalBudgetBahan();
        $grandBahanTerpakai = $project->totalBahanTerpakai();

        return view('pages.admin.projects.reports.bahan', compact(
            'project', 'categories', 'totalMaterials', 'grandBudgetBahan', 'grandBahanTerpakai'
        ));
    }

    /**
     * Laporan 4: Belanja Material & Pembelian Store
     */
    public function pdfBelanja(Project $project)
    {
        $purchases = $project->materialPurchases()
            ->with(['category', 'allocations.material'])
            ->latest('purchase_date')
            ->get();

        $totalBelanjaWithProfit = $purchases->sum(fn($p) => $p->grossTotal());
        $totalBelanjaNormal = $purchases->sum('total_price');
        $totalProfitBelanja = $purchases->sum(fn($p) => $p->totalProfit());

        return view('pages.admin.projects.reports.belanja', compact(
            'project', 'purchases', 'totalBelanjaWithProfit', 'totalBelanjaNormal', 'totalProfitBelanja'
        ));
    }

    /**
     * Laporan 8: Audit Perbandingan Harga Asli vs Profit Belanja Material
     */
    public function pdfProfitMargin(Project $project)
    {
        $purchases = $project->materialPurchases()
            ->with(['category', 'allocations.material'])
            ->latest('purchase_date')
            ->get();

        $profitKasWithdrawals = $project->mandorWithdrawals()
            ->where('fund_source', 'profit_kas')
            ->with(['recordedBy', 'allocations.workItem', 'allocations.material'])
            ->latest('date')
            ->get();

        $totalNormal = $purchases->sum('total_price');
        $totalWithProfit = $purchases->sum(fn($p) => $p->grossTotal());
        $totalProfitBelanja = $purchases->sum(fn($p) => $p->totalProfit());
        $totalProfitKas = $project->totalProfitKas();
        $totalProfitGabungan = $totalProfitBelanja + $totalProfitKas;

        return view('pages.admin.projects.reports.profit-margin', compact(
            'project', 'purchases', 'profitKasWithdrawals', 'totalNormal', 'totalWithProfit', 'totalProfitBelanja', 'totalProfitKas', 'totalProfitGabungan'
        ));
    }

    /**
     * Laporan 5: Pencairan Dana Termin & Kasflow
     */
    public function pdfPencairan(Project $project)
    {
        $disbursements = $project->disbursements()
            ->latest('disbursement_date')
            ->get();

        $withdrawals = $project->mandorWithdrawals()
            ->latest('date')
            ->get();

        $totalCair = $project->totalDanaCair();
        $totalPengeluaran = $project->totalPengeluaranReal();
        $sisaKas = $project->sisaKasTangan();

        return view('pages.admin.projects.reports.pencairan', compact(
            'project', 'disbursements', 'withdrawals', 'totalCair', 'totalPengeluaran', 'sisaKas'
        ));
    }

    /**
     * Laporan 6: Rekap Absensi & Manpower
     */
    public function pdfAbsensi(Project $project)
    {
        $projectWorkers = $project->projectWorkers()->with('worker')->get();
        $attendances = $project->attendances()->get();

        $workerStats = $projectWorkers->map(function ($pw) use ($attendances) {
            $w = $pw->worker;
            if (!$w) return null;

            $wAtts = $attendances->where('worker_id', $w->id);
            $hadir = $wAtts->where('status', 'hadir')->count();
            $setengah = $wAtts->where('status', 'setengah_hari')->count();
            $izin = $wAtts->where('status', 'izin')->count();
            $alpa = $wAtts->where('status', 'alpa')->count();

            $totalWorkDays = $hadir + ($setengah * 0.5);
            $grossWage = (int) round($totalWorkDays * $w->daily_rate);

            return [
                'worker'          => $w,
                'is_active'       => $pw->is_active,
                'hadir'           => $hadir,
                'setengah'        => $setengah,
                'izin'            => $izin,
                'alpa'            => $alpa,
                'total_work_days' => $totalWorkDays,
                'daily_rate'      => $w->daily_rate,
                'gross_wage'      => $grossWage,
            ];
        })->filter();

        $totalDaysRecorded = $attendances->groupBy(fn($a) => \Carbon\Carbon::parse($a->date)->toDateString())->count();
        $grandGrossWage = $workerStats->sum('gross_wage');

        return view('pages.admin.projects.reports.absensi', compact(
            'project', 'workerStats', 'totalDaysRecorded', 'grandGrossWage'
        ));
    }

    /**
     * Laporan 7: Evaluasi Finansial & Ringkasan Eksekutif Proyek
     */
    public function pdfEvaluasi(Project $project)
    {
        $project->load([
            'workCategories.workItems',
            'workCategories.materials',
            'disbursements',
            'materialPurchases',
            'mandorWithdrawals.recordedBy',
            'creator',
        ]);

        $disbursements = $project->disbursements()
            ->latest('disbursement_date')
            ->get();

        $mandorWithdrawals = $project->mandorWithdrawals()
            ->with(['recordedBy', 'user'])
            ->latest('date')
            ->get();

        $stats = [
            'budget_total'     => $project->total_budget_estimate,
            'budget_jasa'      => $project->totalBudgetJasa(),
            'budget_bahan'     => $project->totalBudgetBahan(),

            'terpakai_jasa'    => $project->totalJasaTerpakai(),
            'terpakai_bahan'   => $project->totalBahanTerpakai(),
            'total_terpakai'   => $project->totalJasaTerpakai() + $project->totalBahanTerpakai(),

            'sisa_budget_jasa' => $project->sisaBudgetJasa(),
            'sisa_budget_bahan'=> $project->sisaBudgetBahan(),
            'sisa_budget_total'=> $project->sisaBudgetTotal(),

            'total_cair'       => $project->totalDanaCair(),
            'total_prive'      => $project->totalMandorWithdrawals(),
            'total_pengeluaran'=> $project->totalPengeluaranReal(),
            'sisa_kas'         => $project->sisaKasTangan(),
            'overall_progress' => $project->overallProgress(),
        ];

        return view('pages.admin.projects.reports.evaluasi', compact(
            'project', 'disbursements', 'mandorWithdrawals', 'stats'
        ));
    }
}

