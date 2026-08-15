<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'client_name',
        'location',
        'start_date',
        'target_end_date',
        'status',
        'public_code',
        'budget_jasa',
        'budget_bahan',
        'total_budget_estimate',
        'description',
        'created_by',
    ];

    protected static function booted()
    {
        static::creating(function ($project) {
            if (empty($project->public_code)) {
                $project->public_code = 'PRJ-' . strtoupper(\Illuminate\Support\Str::random(6));
            }
        });
    }

    public function publicUrl(): string
    {
        return route('public.monitoring.show', $this->public_code);
    }

    protected $casts = [
        'start_date'            => 'date',
        'target_end_date'       => 'date',
        'budget_jasa'           => 'integer',
        'budget_bahan'          => 'integer',
        'total_budget_estimate' => 'integer',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function mandors()
    {
        return $this->belongsToMany(User::class, 'project_user');
    }

    public function workCategories()
    {
        return $this->hasMany(WorkCategory::class);
    }

    public function projectWorkers()
    {
        return $this->hasMany(ProjectWorker::class);
    }

    public function workers()
    {
        return $this->belongsToMany(Worker::class, 'project_workers')
            ->withPivot('assigned_date', 'is_active')
            ->withTimestamps();
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function kasbons()
    {
        return $this->hasMany(Kasbon::class);
    }

    public function materialPurchases()
    {
        return $this->hasMany(MaterialPurchase::class);
    }

    public function purchaseCategories()
    {
        return $this->hasMany(PurchaseCategory::class);
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    public function disbursements()
    {
        return $this->hasMany(ProjectDisbursement::class);
    }

    public function mandorWithdrawals()
    {
        return $this->hasMany(MandorWithdrawal::class);
    }

    // === OPTIMIZED COMPUTED HELPERS (Use in-memory collections if loaded to prevent N+1) ===

    public function totalDanaCair(): int
    {
        if ($this->relationLoaded('disbursements')) {
            return (int) $this->disbursements->sum('amount');
        }
        return (int) $this->disbursements()->sum('amount');
    }

    public function totalDanaCairJasa(): int
    {
        if ($this->relationLoaded('disbursements')) {
            return (int) $this->disbursements->where('target_type', 'jasa')->sum('amount');
        }
        return (int) $this->disbursements()->where('target_type', 'jasa')->sum('amount');
    }

    public function totalDanaCairBahan(): int
    {
        if ($this->relationLoaded('disbursements')) {
            return (int) $this->disbursements->where('target_type', 'bahan')->sum('amount');
        }
        return (int) $this->disbursements()->where('target_type', 'bahan')->sum('amount');
    }

    public function totalDanaCairUmum(): int
    {
        if ($this->relationLoaded('disbursements')) {
            return (int) $this->disbursements->where('target_type', 'umum')->sum('amount');
        }
        return (int) $this->disbursements()->where('target_type', 'umum')->sum('amount');
    }

    public function totalMandorWithdrawals(): int
    {
        if ($this->relationLoaded('mandorWithdrawals')) {
            return (int) $this->mandorWithdrawals->where('fund_source', '!=', 'profit_kas')->sum('amount');
        }
        return (int) $this->mandorWithdrawals()->where('fund_source', '!=', 'profit_kas')->sum('amount');
    }

    public function totalMandorWithdrawalsJasa(): int
    {
        if ($this->relationLoaded('mandorWithdrawals')) {
            return (int) $this->mandorWithdrawals->where('fund_source', 'jasa')->sum('amount');
        }
        return (int) $this->mandorWithdrawals()->where('fund_source', 'jasa')->sum('amount');
    }

    public function totalMandorWithdrawalsBahan(): int
    {
        if ($this->relationLoaded('mandorWithdrawals')) {
            return (int) $this->mandorWithdrawals->where('fund_source', 'bahan')->sum('amount');
        }
        return (int) $this->mandorWithdrawals()->where('fund_source', 'bahan')->sum('amount');
    }

    public function totalMandorWithdrawalsProfit(): int
    {
        if ($this->relationLoaded('mandorWithdrawals')) {
            return (int) $this->mandorWithdrawals->where('fund_source', 'profit')->sum('amount');
        }
        return (int) $this->mandorWithdrawals()->where('fund_source', 'profit')->sum('amount');
    }

    public function totalMandorWithdrawalsProfitKas(): int
    {
        if ($this->relationLoaded('mandorWithdrawals')) {
            return (int) $this->mandorWithdrawals->where('fund_source', 'profit_kas')->sum('amount');
        }
        return (int) $this->mandorWithdrawals()->where('fund_source', 'profit_kas')->sum('amount');
    }

    public function totalProfitKas(): int
    {
        return $this->totalMandorWithdrawalsProfitKas();
    }

    public function totalProfitBelanja(): int
    {
        if ($this->relationLoaded('materialPurchases')) {
            return (int) $this->materialPurchases->sum(fn($p) => $p->totalProfit());
        }
        return (int) $this->materialPurchases()->get()->sum(fn($p) => $p->totalProfit());
    }

    public function totalProfitGabungan(): int
    {
        return $this->totalProfitBelanja() + $this->totalProfitKas();
    }

    public function sisaProfitBelanja(): int
    {
        return max(0, $this->totalProfitBelanja() - $this->totalMandorWithdrawalsProfit());
    }

    public function sisaProfitGabungan(): int
    {
        return max(0, $this->totalProfitGabungan() - $this->totalMandorWithdrawalsProfit());
    }

    public function totalKasbonKeluar(): int
    {
        if ($this->relationLoaded('kasbons')) {
            return (int) $this->kasbons->sum('amount');
        }
        return (int) $this->kasbons()->sum('amount');
    }

    public function totalMandorWithdrawalsOperational(): int
    {
        if ($this->relationLoaded('mandorWithdrawals')) {
            return (int) $this->mandorWithdrawals->whereIn('fund_source', ['jasa', 'bahan'])->sum('amount');
        }
        return (int) $this->mandorWithdrawals()->whereIn('fund_source', ['jasa', 'bahan'])->sum('amount');
    }

    public function totalPayrollNetPaid(): int
    {
        if ($this->relationLoaded('payrolls') && $this->payrolls->every(fn($p) => $p->relationLoaded('details'))) {
            return (int) $this->payrolls->flatMap(fn($p) => $p->details)
                ->whereIn('status', ['dibayar', 'lunas'])
                ->sum('net_amount');
        }
        return (int) PayrollDetail::whereHas('payroll', fn($q) => $q->where('project_id', $this->id))
            ->whereIn('status', ['dibayar', 'lunas'])
            ->sum('net_amount');
    }

    public function totalPengeluaranFisikPekerjaan(): int
    {
        return $this->totalBahanTerpakai() + $this->totalKasbonKeluar() + $this->totalPayrollNetPaid();
    }

    public function totalPengeluaranReal(): int
    {
        return $this->totalPengeluaranFisikPekerjaan() + $this->totalMandorWithdrawals();
    }

    public function sisaKasTangan(): int
    {
        return $this->totalDanaCair() - $this->totalPengeluaranReal();
    }

    /** Total pengeluaran real + prive mandor + sisa profit gabungan belum ditarik */
    public function totalPengeluaranNett(): int
    {
        $sisaProfitUnwithdrawn = max(0, $this->totalProfitGabungan() - $this->totalMandorWithdrawalsProfit());
        return $this->totalPengeluaranReal() + $sisaProfitUnwithdrawn;
    }

    /** Sisa kas bersih (Dana cair dikurangi real pekerjaan, prive mandor, dan profit) */
    public function sisaKasNett(): int
    {
        return $this->totalDanaCair() - $this->totalPengeluaranNett();
    }

    /** Total anggaran estimasi (atau gabungan budget_jasa + budget_bahan) */
    public function totalBudgetEstimate(): int
    {
        if ($this->total_budget_estimate > 0) {
            return $this->total_budget_estimate;
        }
        return $this->totalBudgetJasa() + $this->totalBudgetBahan();
    }

    /** Total anggaran jasa dari database proyek (atau kalkulasi work_items) */
    public function totalBudgetJasa(): int
    {
        if ($this->budget_jasa > 0) {
            return $this->budget_jasa;
        }

        $categories = $this->relationLoaded('workCategories')
            ? $this->workCategories
            : $this->workCategories()->with('workItems')->get();

        return (int) $categories->flatMap(fn($cat) => $cat->workItems ?? collect())->sum('budget_jasa');
    }

    /** Total jasa terpakai (Murni dari alokasi plotting pembayaran gaji / payroll) */
    public function totalJasaTerpakai(): int
    {
        $categories = $this->relationLoaded('workCategories')
            ? $this->workCategories
            : $this->workCategories()->with('workItems')->get();

        return (int) $categories->flatMap(fn($cat) => $cat->workItems ?? collect())->sum('jasa_terpakai');
    }

    /** Total anggaran bahan dari database proyek (atau kalkulasi materials) */
    public function totalBudgetBahan(): int
    {
        if ($this->budget_bahan > 0) {
            return $this->budget_bahan;
        }

        $categories = $this->relationLoaded('workCategories')
            ? $this->workCategories
            : $this->workCategories()->with('materials')->get();

        return (int) $categories->flatMap(fn($cat) => $cat->materials ?? collect())->sum(fn($m) => (int) ($m->volume * $m->unit_price));
    }

    /** Total bahan terpakai / pengeluaran bahan (dalam Rp) */
    public function totalBahanTerpakai(): int
    {
        $hasPurchases = $this->relationLoaded('materialPurchases')
            ? $this->materialPurchases->isNotEmpty()
            : $this->materialPurchases()->exists();

        if ($hasPurchases) {
            return (int) ($this->relationLoaded('materialPurchases')
                ? $this->materialPurchases->sum(fn($p) => $p->grossTotal())
                : $this->materialPurchases()->get()->sum(fn($p) => $p->grossTotal()));
        }

        $categories = $this->relationLoaded('workCategories')
            ? $this->workCategories
            : $this->workCategories()->with('materials')->get();

        return (int) $categories->flatMap(fn($cat) => $cat->materials ?? collect())
            ->sum(fn($m) => $m->totalUangTerpakai());
    }

    // total bahan plus prive mandor
    public function totalBahanPriveMandor(): int
    {
        return $this->totalBahanTerpakai() + $this->totalMandorWithdrawalsBahan() + $this->totalMandorWithdrawalsJasa();
    }

    /** Sisa anggaran jasa setelah dikurangi terpakai & prive mandor jasa */
    public function sisaBudgetJasa(): int
    {
        return $this->totalBudgetJasa() - ($this->totalJasaTerpakai() + $this->totalMandorWithdrawalsJasa());
    }

    /** Sisa anggaran bahan setelah dikurangi terpakai & prive mandor bahan */
    public function sisaBudgetBahan(): int
    {
        return $this->totalBudgetBahan() - ($this->totalBahanTerpakai() + $this->totalMandorWithdrawalsBahan());
    }

    /** Sisa anggaran total setelah dikurangi terpakai & prive mandor total */
    public function sisaBudgetTotal(): int
    {
        return $this->totalBudgetEstimate() - ($this->totalJasaTerpakai() + $this->totalBahanTerpakai() + $this->totalMandorWithdrawals());
    }

    /** Rata-rata progress semua work_items */
    public function overallProgress(): int
    {
        $categories = $this->relationLoaded('workCategories')
            ? $this->workCategories
            : $this->workCategories()->with('workItems')->get();

        $items = $categories->flatMap(fn($cat) => $cat->workItems ?? collect());

        if ($items->isEmpty()) {
            return 0;
        }

        return (int) round($items->avg('progress_percent'));
    }

    // === PAYROLL RUNWAY HELPERS ===

    /** Jumlah pekerja aktif terdaftar di proyek */
    public function activeWorkersCount(): int
    {
        if ($this->relationLoaded('projectWorkers')) {
            return $this->projectWorkers->where('is_active', true)->count();
        }
        return $this->projectWorkers()->where('is_active', true)->count();
    }

    /** Total beban upah harian jika 100% tim aktif hadir */
    public function activeWorkersDailyBurnRate(): int
    {
        $workers = $this->relationLoaded('projectWorkers')
            ? $this->projectWorkers->where('is_active', true)
            : $this->projectWorkers()->where('is_active', true)->with('worker')->get();

        return (int) $workers->sum(fn($pw) => $pw->worker ? (int) $pw->worker->daily_rate : 0);
    }

    /** Beban upah harian rata-rata berdasarkan histori kehadiran aktual */
    public function realizedAverageDailyBurnRate(): int
    {
        $fullRate = $this->activeWorkersDailyBurnRate();
        if ($fullRate <= 0) {
            return 0;
        }

        $attendances = $this->relationLoaded('attendances')
            ? $this->attendances
            : $this->attendances()->with('worker')->get();

        if ($attendances->isEmpty()) {
            return $fullRate;
        }

        $groupedByDate = $attendances->groupBy(fn($item) => \Carbon\Carbon::parse($item->date)->toDateString());
        $totalDaysRecorded = $groupedByDate->count();
        if ($totalDaysRecorded <= 0) {
            return $fullRate;
        }

        $totalPayRecorded = 0;
        foreach ($attendances as $att) {
            $w = $att->worker;
            if (!$w) continue;
            if ($att->status === 'hadir') {
                $totalPayRecorded += $w->daily_rate;
            } elseif ($att->status === 'setengah_hari') {
                $totalPayRecorded += ($w->daily_rate * 0.5);
            }
        }

        $avgPerDay = (int) round($totalPayRecorded / $totalDaysRecorded);
        return $avgPerDay > 0 ? $avgPerDay : $fullRate;
    }

    /** Proyeksi ketahanan Kas Tangan (dalam hari) */
    public function payrollRunwayDaysKas(string $mode = 'real'): int
    {
        $burnRate = $mode === 'full' ? $this->activeWorkersDailyBurnRate() : $this->realizedAverageDailyBurnRate();
        $sisaKas = $this->sisaKasTangan();
        if ($burnRate <= 0 || $sisaKas <= 0) {
            return 0;
        }

        return (int) floor($sisaKas / $burnRate);
    }

    /** Proyeksi ketahanan Plafon Budget Jasa (dalam hari) */
    public function payrollRunwayDaysBudgetJasa(string $mode = 'real'): int
    {
        $burnRate = $mode === 'full' ? $this->activeWorkersDailyBurnRate() : $this->realizedAverageDailyBurnRate();
        $sisaBudget = $this->sisaBudgetJasa();
        if ($burnRate <= 0 || $sisaBudget <= 0) {
            return 0;
        }

        return (int) floor($sisaBudget / $burnRate);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'persiapan' => 'Persiapan',
            'berjalan'  => 'Berjalan',
            'selesai'   => 'Selesai',
            'ditunda'   => 'Ditunda',
            default     => ucfirst($this->status),
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'persiapan' => 'amber',
            'berjalan'  => 'blue',
            'selesai'   => 'green',
            'ditunda'   => 'red',
            default     => 'gray',
        };
    }
}
