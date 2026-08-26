<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kasbon extends Model
{
    protected $fillable = [
        'worker_id', 'project_id', 'date', 'amount', 'fund_source', 'reason', 'allocation_mode', 'status', 'deducted_in_payroll_id',
    ];

    protected $casts = [
        'date'   => 'date',
        'amount' => 'integer',
    ];

    public function worker()
    {
        return $this->belongsTo(Worker::class)->withTrashed();
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function payroll()
    {
        return $this->belongsTo(Payroll::class, 'deducted_in_payroll_id');
    }

    public function payments()
    {
        return $this->hasMany(KasbonPayment::class)->latest('payment_date');
    }

    public function allocations()
    {
        return $this->hasMany(KasbonAllocation::class);
    }

    public function totalPaid(): int
    {
        if ($this->relationLoaded('payments')) {
            return (int) $this->payments->sum('amount');
        }
        return (int) $this->payments()->sum('amount');
    }

    public function sisaKasbon(): int
    {
        return max(0, $this->amount - $this->totalPaid());
    }

    public function updateStatus(): string
    {
        $paid = $this->totalPaid();
        $sisa = $this->sisaKasbon();

        if ($sisa <= 0 && $this->amount > 0) {
            $newStatus = 'lunas';
        } elseif ($paid > 0) {
            $newStatus = 'dicicil';
        } else {
            $newStatus = 'belum_lunas';
        }

        if ($this->status !== $newStatus) {
            $this->update(['status' => $newStatus]);
        }

        return $newStatus;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'belum_lunas' => 'Belum Lunas',
            'lunas'       => 'Lunas',
            'dicicil'     => 'Dicicil',
            default       => ucfirst($this->status),
        };
    }

    public function fundSourceLabel(): string
    {
        return match ($this->fund_source) {
            'bahan' => 'Duit Bahan',
            'jasa'  => 'Duit Jasa',
            default => 'Duit Jasa',
        };
    }
}

