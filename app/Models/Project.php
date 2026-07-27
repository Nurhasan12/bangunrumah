<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'client_name', 'location', 'start_date', 'target_end_date',
        'status', 'budget_jasa', 'budget_bahan', 'total_budget_estimate', 'description', 'created_by',
    ];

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

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    // === Computed helpers ===

    /** Total anggaran jasa dari semua work_items */
    public function totalBudgetJasa(): int
    {
        return $this->workCategories()
            ->with('workItems')
            ->get()
            ->flatMap->workItems
            ->sum('budget_jasa');
    }

    /** Total jasa terpakai */
    public function totalJasaTerpakai(): int
    {
        return $this->workCategories()
            ->with('workItems')
            ->get()
            ->flatMap->workItems
            ->sum('jasa_terpakai');
    }

    /** Total anggaran bahan dari materials (volume × unit_price) */
    public function totalBudgetBahan(): int
    {
        return $this->workCategories()
            ->with('materials')
            ->get()
            ->flatMap->materials
            ->sum(fn($m) => (int) ($m->volume * $m->unit_price));
    }

    /** Rata-rata progress semua work_items */
    public function overallProgress(): int
    {
        $items = $this->workCategories()
            ->with('workItems')
            ->get()
            ->flatMap->workItems;

        if ($items->isEmpty()) {
            return 0;
        }

        return (int) round($items->avg('progress_percent'));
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
