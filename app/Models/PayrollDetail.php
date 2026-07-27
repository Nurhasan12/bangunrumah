<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollDetail extends Model
{
    protected $fillable = [
        'payroll_id', 'worker_id', 'total_hari_hadir', 'daily_rate',
        'gross_amount', 'overtime_amount', 'kasbon_deduction', 'net_amount', 'notes',
        'status', 'paid_at',
    ];

    protected $casts = [
        'total_hari_hadir'  => 'float',
        'daily_rate'        => 'integer',
        'gross_amount'      => 'integer',
        'overtime_amount'   => 'integer',
        'kasbon_deduction'  => 'integer',
        'net_amount'        => 'integer',
        'paid_at'           => 'datetime',
    ];

    public function isPaid(): bool
    {
        return $this->status === 'dibayar' || $this->status === 'lunas';
    }

    public function statusLabel(): string
    {
        return $this->isPaid() ? 'Sudah Dibayar' : 'Belum Dibayar';
    }

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    public function allocations()
    {
        return $this->hasMany(PayrollWorkItemAllocation::class);
    }
}
