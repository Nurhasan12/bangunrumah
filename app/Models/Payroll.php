<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable = [
        'project_id', 'period_start', 'period_end', 'status', 'generated_by', 'generated_at',
    ];

    protected $casts = [
        'period_start'  => 'date',
        'period_end'    => 'date',
        'generated_at'  => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function generatedBy()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function details()
    {
        return $this->hasMany(PayrollDetail::class);
    }

    public function kasbons()
    {
        return $this->hasMany(Kasbon::class, 'deducted_in_payroll_id');
    }

    public function kasbonPayments()
    {
        return $this->hasMany(KasbonPayment::class);
    }

    public function totalNet(): int
    {
        return $this->details->sum('net_amount');
    }

    public function totalGross(): int
    {
        return $this->details->sum('gross_amount');
    }

    public function totalKasbonDeduction(): int
    {
        return $this->details->sum('kasbon_deduction');
    }

    public function totalWorkers(): int
    {
        return $this->details->count();
    }

    public function totalLunas(): int
    {
        return $this->details->filter(fn($d) => $d->isPaid())->count();
    }

    public function totalBelumLunas(): int
    {
        return $this->details->filter(fn($d) => !$d->isPaid())->count();
    }

    public function syncStatus(): void
    {
        $total = $this->totalWorkers();
        $lunas = $this->totalLunas();

        if ($total > 0 && $lunas === $total) {
            $newStatus = 'dibayar';
        } else {
            $newStatus = 'draft';
        }

        if ($this->status !== $newStatus) {
            $this->update(['status' => $newStatus]);
        }
    }
}
