<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectDisbursement;
use App\Models\MaterialPurchase;
use App\Models\PayrollDetail;
use App\Models\Payroll;
use App\Models\Kasbon;
use App\Models\MandorWithdrawal;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class CashflowController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // 1. Base Project Query for User
        $baseProjectQuery = Project::with([
            'mandorWithdrawals',
            'materialPurchases',
            'payrolls.details',
            'kasbons',
            'disbursements',
            'workCategories.workItems',
            'workCategories.materials'
        ]);

        if ($user->isMandor()) {
            $baseProjectQuery->whereHas('mandors', fn($q) => $q->where('users.id', $user->id));
        }

        $allUserProjects = $baseProjectQuery->orderBy('name')->get();

        // Status Tab counts
        $countBerjalan = $allUserProjects->whereIn('status', ['berjalan', 'persiapan'])->count();
        $countSelesai  = $allUserProjects->where('status', 'selesai')->count();
        $countAll      = $allUserProjects->count();

        // 2. Active Status Tab Filter ('berjalan', 'selesai', 'all')
        $statusTab = $request->get('status_tab', 'berjalan');
        if (!in_array($statusTab, ['berjalan', 'selesai', 'all'])) {
            $statusTab = 'berjalan';
        }

        // Filter projects by active tab
        $tabProjects = match ($statusTab) {
            'berjalan' => $allUserProjects->whereIn('status', ['berjalan', 'persiapan'])->values(),
            'selesai'  => $allUserProjects->where('status', 'selesai')->values(),
            default    => $allUserProjects,
        };

        // If 'berjalan' has 0 projects but 'all' has projects, fallback gracefully
        if ($tabProjects->isEmpty() && $allUserProjects->isNotEmpty() && $statusTab !== 'selesai') {
            $tabProjects = $allUserProjects;
            $statusTab = 'all';
        }

        $allowedProjectIds = $tabProjects->pluck('id')->toArray();

        // Selected Specific Project Filter
        $selectedProjectId = $request->get('project_id', 'all');
        $targetProjectIds = ($selectedProjectId === 'all' || !in_array($selectedProjectId, $allowedProjectIds))
            ? $allowedProjectIds
            : [(int) $selectedProjectId];

        // 3. Period & Date Range Filter
        $period = $request->get('period', 'all_time');
        $now = Carbon::now();

        switch ($period) {
            case 'today':
                $startDate = $now->copy()->startOfDay();
                $endDate   = $now->copy()->endOfDay();
                break;
            case 'last_7_days':
                $startDate = $now->copy()->subDays(6)->startOfDay();
                $endDate   = $now->copy()->endOfDay();
                break;
            case 'this_month':
                $startDate = $now->copy()->startOfMonth();
                $endDate   = $now->copy()->endOfMonth();
                break;
            case 'last_30_days':
                $startDate = $now->copy()->subDays(29)->startOfDay();
                $endDate   = $now->copy()->endOfDay();
                break;
            case 'this_year':
                $startDate = $now->copy()->startOfYear();
                $endDate   = $now->copy()->endOfYear();
                break;
            case 'custom':
                $startDate = $request->filled('start_date')
                    ? Carbon::parse($request->get('start_date'))->startOfDay()
                    : $now->copy()->startOfMonth();
                $endDate   = $request->filled('end_date')
                    ? Carbon::parse($request->get('end_date'))->endOfDay()
                    : $now->copy()->endOfDay();
                break;
            case 'all_time':
            default:
                $period = 'all_time';
                $startDate = Carbon::create(2020, 1, 1);
                $endDate   = $now->copy()->endOfDay();
                break;
        }

        $typeFilter = $request->get('type', 'all');
        $search = $request->get('search', '');

        // 4. Fetch Transactions for Target Projects in Date Range
        $disbursements = ProjectDisbursement::with(['project', 'createdBy'])
            ->whereIn('project_id', $targetProjectIds)
            ->whereBetween('disbursement_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get();

        $materialPurchases = MaterialPurchase::with(['project'])
            ->whereIn('project_id', $targetProjectIds)
            ->whereBetween('purchase_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get();

        $payrolls = Payroll::with(['project', 'details.worker'])
            ->whereIn('project_id', $targetProjectIds)
            ->whereBetween('period_end', [$startDate->toDateString(), $endDate->toDateString()])
            ->get();

        $kasbons = Kasbon::with(['project', 'worker'])
            ->whereIn('project_id', $targetProjectIds)
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get();

        $mandorWithdrawals = MandorWithdrawal::with(['project', 'recordedBy', 'user'])
            ->whereIn('project_id', $targetProjectIds)
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get();

        // 5. Calculate Financial Metrics
        $totalIncome = $disbursements->sum('amount');

        $totalExpenseMaterial = $materialPurchases->sum(fn($p) => $p->grossTotal());
        $totalExpensePayroll  = $payrolls->flatMap(fn($p) => $p->details)
            ->whereIn('status', ['dibayar', 'lunas'])
            ->sum('net_amount');
        $totalExpenseKasbon   = $kasbons->sum('amount');
        
        $totalPriveOperasional = $mandorWithdrawals->whereIn('fund_source', ['bahan', 'jasa'])->sum('amount');
        $totalPriveProfit      = $mandorWithdrawals->where('fund_source', 'profit')->sum('amount');
        $totalPriveProfitKas   = $mandorWithdrawals->where('fund_source', 'profit_kas')->sum('amount');

        $totalProfitBelanja    = $materialPurchases->sum(fn($p) => $p->totalProfit());
        $totalProfitGabungan   = $totalProfitBelanja + $totalPriveProfitKas;

        // Real Fisik Kas Keluar
        $totalExpenseReal      = $totalExpenseMaterial + $totalExpensePayroll + $totalExpenseKasbon + $totalPriveOperasional + $totalPriveProfit;

        // Total Semua Pengeluaran (+ Profit Proyek)
        $totalSemuaPengeluaran = $totalExpenseMaterial + $totalExpensePayroll + $totalExpenseKasbon + $totalPriveOperasional + $totalProfitGabungan;
        
        // Sisa Kas
        $sisaKasTangan         = $totalIncome - $totalExpenseReal;
        $netCashflow           = $totalIncome - $totalSemuaPengeluaran;

        // 6. Data Laporan Khusus Proyek Selesai (Jika tab selesai dibuka)
        $completedProjectsReport = $allUserProjects->where('status', 'selesai')->map(function ($p) {
            $rab = $p->totalBudgetEstimate();
            $real = $p->totalPengeluaranReal();
            $profit = $p->totalProfitGabungan();
            $pengeluaranSemua = $p->totalPengeluaranNett();
            $danaCair = $p->totalDanaCair();
            $sisaNett = $danaCair - $pengeluaranSemua;
            $marginPct = $rab > 0 ? round(($profit / $rab) * 100, 1) : 0;

            return (object)[
                'id'               => $p->id,
                'name'             => $p->name,
                'client_name'      => $p->client_name,
                'start_date'       => $p->start_date,
                'end_date'         => $p->end_date,
                'rab'              => $rab,
                'dana_cair'        => $danaCair,
                'real_biaya'       => $real,
                'total_profit'     => $profit,
                'pengeluaran_nett' => $pengeluaranSemua,
                'sisa_nett'        => $sisaNett,
                'margin_pct'       => $marginPct,
            ];
        });

        // 7. Build Unified Ledger Items
        $ledger = collect();

        foreach ($disbursements as $d) {
            $ledger->push((object)[
                'id'           => 'disbursement_' . $d->id,
                'date'         => $d->disbursement_date ? Carbon::parse($d->disbursement_date) : $d->created_at,
                'type'         => 'income',
                'type_label'   => 'Pencairan Termin',
                'category'     => $d->targetTypeLabel(),
                'project_name' => $d->project?->name ?? 'Proyek',
                'project_id'   => $d->project_id,
                'title'        => $d->title,
                'description'  => $d->notes ?: ($d->targetTypeLabel() . ' (' . ($d->project?->name ?? '') . ')'),
                'amount'       => (int) $d->amount,
                'is_income'    => true,
                'recorded_by'  => $d->createdBy?->name ?? 'Admin',
                'badge_color'  => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
            ]);
        }

        foreach ($materialPurchases as $mp) {
            $gross = $mp->grossTotal();
            $ledger->push((object)[
                'id'           => 'material_' . $mp->id,
                'date'         => $mp->purchase_date ? Carbon::parse($mp->purchase_date) : $mp->created_at,
                'type'         => 'material',
                'type_label'   => 'Belanja Bahan',
                'category'     => 'Material / Toko: ' . ($mp->toko ?: 'Umum'),
                'project_name' => $mp->project?->name ?? 'Proyek',
                'project_id'   => $mp->project_id,
                'title'        => $mp->item_name . ($mp->quantity ? ' (' . (float)$mp->quantity . ' ' . $mp->satuan . ')' : ''),
                'description'  => $mp->purpose ?: ('Belanja material ' . ($mp->toko ? 'di ' . $mp->toko : '')),
                'amount'       => (int) $gross,
                'is_income'    => false,
                'recorded_by'  => $mp->created_by ?? 'Admin',
                'badge_color'  => 'bg-blue-100 text-blue-800 border border-blue-200',
            ]);
        }

        foreach ($payrolls as $pr) {
            $paidDetails = $pr->details->whereIn('status', ['dibayar', 'lunas']);
            if ($paidDetails->isNotEmpty()) {
                $totalPayrollNet = $paidDetails->sum('net_amount');
                $workerNames = $paidDetails->map(fn($d) => $d->worker?->name)->filter()->take(3)->implode(', ');
                $moreCount = $paidDetails->count() > 3 ? ' +' . ($paidDetails->count() - 3) . ' lainnya' : '';

                $ledger->push((object)[
                    'id'           => 'payroll_' . $pr->id,
                    'date'         => $pr->period_end ? Carbon::parse($pr->period_end) : $pr->created_at,
                    'type'         => 'payroll',
                    'type_label'   => 'Gaji Pekerja (Payroll)',
                    'category'     => 'Payroll Mingguan',
                    'project_name' => $pr->project?->name ?? 'Proyek',
                    'project_id'   => $pr->project_id,
                    'title'        => 'Gaji Pekerja (' . $paidDetails->count() . ' Orang)',
                    'description'  => $workerNames ? $workerNames . $moreCount : 'Pembayaran gaji upah tukang',
                    'amount'       => (int) $totalPayrollNet,
                    'is_income'    => false,
                    'recorded_by'  => 'Payroll System',
                    'badge_color'  => 'bg-sky-100 text-sky-800 border border-sky-200',
                ]);
            }
        }

        foreach ($kasbons as $kb) {
            $ledger->push((object)[
                'id'           => 'kasbon_' . $kb->id,
                'date'         => $kb->date ? Carbon::parse($kb->date) : $kb->created_at,
                'type'         => 'kasbon',
                'type_label'   => 'Kasbon Pekerja',
                'category'     => 'Pinjaman (' . strtoupper($kb->fund_source) . ')',
                'project_name' => $kb->project?->name ?? 'Proyek',
                'project_id'   => $kb->project_id,
                'title'        => 'Kasbon ' . ($kb->worker?->name ?? 'Pekerja'),
                'description'  => $kb->notes ?: ('Pinjaman kasbon ' . ($kb->worker?->name ?? '')),
                'amount'       => (int) $kb->amount,
                'is_income'    => false,
                'recorded_by'  => 'Admin',
                'badge_color'  => 'bg-amber-100 text-amber-800 border border-amber-200',
            ]);
        }

        foreach ($mandorWithdrawals as $mw) {
            $isProfit = in_array($mw->fund_source, ['profit', 'profit_kas']);
            $ledger->push((object)[
                'id'           => 'prive_' . $mw->id,
                'date'         => $mw->date ? Carbon::parse($mw->date) : $mw->created_at,
                'type'         => 'prive',
                'type_label'   => $isProfit ? 'Penarikan Profit' : 'Prive Mandor',
                'category'     => $mw->fundSourceLabel(),
                'project_name' => $mw->project?->name ?? 'Proyek',
                'project_id'   => $mw->project_id,
                'title'        => ($isProfit ? 'Profit Mandor: ' : 'Prive Mandor: ') . $mw->fundSourceLabel(),
                'description'  => $mw->notes ?: ('Penarikan dana ' . $mw->fundSourceLabel()),
                'amount'       => (int) $mw->amount,
                'is_income'    => false,
                'recorded_by'  => $mw->recordedBy?->name ?? 'Admin',
                'badge_color'  => $isProfit
                    ? 'bg-purple-100 text-purple-800 border border-purple-200'
                    : 'bg-orange-100 text-orange-800 border border-orange-200',
            ]);
        }

        // Filter Type
        if ($typeFilter !== 'all') {
            $ledger = $ledger->filter(fn($item) => $item->type === $typeFilter);
        }

        // Search in title, description, project_name
        if (!empty($search)) {
            $s = strtolower($search);
            $ledger = $ledger->filter(function ($item) use ($s) {
                return str_contains(strtolower($item->title), $s)
                    || str_contains(strtolower($item->description), $s)
                    || str_contains(strtolower($item->project_name), $s)
                    || str_contains(strtolower($item->type_label), $s);
            });
        }

        $sortedLedger = $ledger->sortByDesc(fn($item) => $item->date->timestamp)->values();

        $page = $request->get('page', 1);
        $perPage = 15;
        $paginatedLedger = new LengthAwarePaginator(
            $sortedLedger->forPage($page, $perPage),
            $sortedLedger->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // 8. Smart Dynamic Chart Aggregation (Daily vs Weekly vs Monthly)
        $chartStartDate = $startDate->copy();
        $chartEndDate = $endDate->copy();

        // If all_time, detect actual date range of transactions to fit the chart nicely
        if ($period === 'all_time') {
            $earliestTransaction = $ledger->min(fn($item) => $item->date);
            $latestTransaction = $ledger->max(fn($item) => $item->date);

            $chartStartDate = $earliestTransaction ? $earliestTransaction->copy()->startOfMonth() : $now->copy()->subMonths(2)->startOfMonth();
            $chartEndDate = $latestTransaction ? $latestTransaction->copy()->endOfMonth() : $now->copy()->endOfMonth();
        }

        $totalDays = $chartStartDate->diffInDays($chartEndDate);

        // Grouping Strategy
        $groupingMode = 'daily';
        if ($totalDays > 120) {
            $groupingMode = 'monthly';
        } elseif ($totalDays > 35) {
            $groupingMode = 'weekly';
        }

        $chartLabels = [];
        $chartIncomeData = [];
        $chartExpenseData = [];

        if ($groupingMode === 'monthly') {
            $current = $chartStartDate->copy()->startOfMonth();
            while ($current->lte($chartEndDate)) {
                $mLabel = $current->format('M Y');
                $chartLabels[] = $mLabel;

                $mStart = $current->copy()->startOfMonth();
                $mEnd = $current->copy()->endOfMonth();

                $inc = $disbursements->filter(fn($d) => Carbon::parse($d->disbursement_date)->between($mStart, $mEnd))->sum('amount');
                $mat = $materialPurchases->filter(fn($p) => Carbon::parse($p->purchase_date)->between($mStart, $mEnd))->sum(fn($p) => $p->grossTotal());
                $pay = $payrolls->filter(fn($p) => Carbon::parse($p->period_end)->between($mStart, $mEnd))->flatMap(fn($p) => $p->details)->whereIn('status', ['dibayar', 'lunas'])->sum('net_amount');
                $kas = $kasbons->filter(fn($k) => Carbon::parse($k->date)->between($mStart, $mEnd))->sum('amount');
                $prv = $mandorWithdrawals->filter(fn($w) => Carbon::parse($w->date)->between($mStart, $mEnd))->sum('amount');

                $chartIncomeData[] = (int) $inc;
                $chartExpenseData[] = (int) ($mat + $pay + $kas + $prv);

                $current->addMonth();
            }
        } elseif ($groupingMode === 'weekly') {
            $current = $chartStartDate->copy()->startOfWeek();
            while ($current->lte($chartEndDate)) {
                $wLabel = 'M' . $current->weekOfMonth . ' ' . $current->format('M');
                $chartLabels[] = $wLabel;

                $wStart = $current->copy()->startOfWeek();
                $wEnd = $current->copy()->endOfWeek();

                $inc = $disbursements->filter(fn($d) => Carbon::parse($d->disbursement_date)->between($wStart, $wEnd))->sum('amount');
                $mat = $materialPurchases->filter(fn($p) => Carbon::parse($p->purchase_date)->between($wStart, $wEnd))->sum(fn($p) => $p->grossTotal());
                $pay = $payrolls->filter(fn($p) => Carbon::parse($p->period_end)->between($wStart, $wEnd))->flatMap(fn($p) => $p->details)->whereIn('status', ['dibayar', 'lunas'])->sum('net_amount');
                $kas = $kasbons->filter(fn($k) => Carbon::parse($k->date)->between($wStart, $wEnd))->sum('amount');
                $prv = $mandorWithdrawals->filter(fn($w) => Carbon::parse($w->date)->between($wStart, $wEnd))->sum('amount');

                $chartIncomeData[] = (int) $inc;
                $chartExpenseData[] = (int) ($mat + $pay + $kas + $prv);

                $current->addWeek();
            }
        } else {
            // Daily Grouping
            $periodDays = CarbonPeriod::create($chartStartDate->toDateString(), $chartEndDate->toDateString());
            $groupedDisbursements = $disbursements->groupBy(fn($d) => Carbon::parse($d->disbursement_date)->toDateString());
            $groupedPurchases = $materialPurchases->groupBy(fn($p) => Carbon::parse($p->purchase_date)->toDateString());
            $groupedKasbons = $kasbons->groupBy(fn($k) => Carbon::parse($k->date)->toDateString());
            $groupedWithdrawals = $mandorWithdrawals->groupBy(fn($w) => Carbon::parse($w->date)->toDateString());
            $groupedPayrolls = $payrolls->groupBy(fn($p) => Carbon::parse($p->period_end)->toDateString());

            foreach ($periodDays as $day) {
                $dateStr = $day->toDateString();
                $chartLabels[] = $day->format('d M');

                $dayIncome = (int) ($groupedDisbursements->get($dateStr)?->sum('amount') ?? 0);
                $chartIncomeData[] = $dayIncome;

                $dayMaterial = (int) ($groupedPurchases->get($dateStr)?->sum(fn($p) => $p->grossTotal()) ?? 0);
                $dayKasbon = (int) ($groupedKasbons->get($dateStr)?->sum('amount') ?? 0);
                $dayWithdrawals = (int) ($groupedWithdrawals->get($dateStr)?->sum('amount') ?? 0);
                $dayPayroll = 0;
                if ($dayPr = $groupedPayrolls->get($dateStr)) {
                    $dayPayroll = (int) $dayPr->flatMap(fn($p) => $p->details)->whereIn('status', ['dibayar', 'lunas'])->sum('net_amount');
                }

                $chartExpenseData[] = (int) ($dayMaterial + $dayKasbon + $dayWithdrawals + $dayPayroll);
            }
        }

        $chartData = [
            'grouping'    => $groupingMode,
            'labels'      => $chartLabels,
            'incomeData'  => $chartIncomeData,
            'expenseData' => $chartExpenseData,
        ];

        return view('pages.admin.cashflow.index', [
            'statusTab'               => $statusTab,
            'countBerjalan'           => $countBerjalan,
            'countSelesai'            => $countSelesai,
            'countAll'                => $countAll,
            'projects'                => $tabProjects,
            'selectedProjectId'       => $selectedProjectId,
            'period'                  => $period,
            'startDate'               => $startDate,
            'endDate'                 => $endDate,
            'typeFilter'              => $typeFilter,
            'search'                  => $search,
            'totalIncome'             => $totalIncome,
            'totalSemuaPengeluaran'   => $totalSemuaPengeluaran,
            'totalExpenseReal'        => $totalExpenseReal,
            'totalExpenseMaterial'    => $totalExpenseMaterial,
            'totalExpensePayroll'     => $totalExpensePayroll,
            'totalExpenseKasbon'      => $totalExpenseKasbon,
            'totalPriveOperasional'   => $totalPriveOperasional,
            'totalPriveProfit'        => $totalPriveProfit,
            'totalPriveProfitKas'     => $totalPriveProfitKas,
            'totalProfitBelanja'      => $totalProfitBelanja,
            'totalProfitGabungan'     => $totalProfitGabungan,
            'sisaKasTangan'           => $sisaKasTangan,
            'netCashflow'             => $netCashflow,
            'completedProjectsReport' => $completedProjectsReport,
            'paginatedLedger'         => $paginatedLedger,
            'chartData'               => $chartData,
        ]);
    }
}
