<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MandorWithdrawal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'fund_source',
        'allocation_mode',
        'amount',
        'date',
        'notes',
        'recorded_by',
    ];

    protected $casts = [
        'date'   => 'date',
        'amount' => 'integer',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function allocations()
    {
        return $this->hasMany(MandorWithdrawalAllocation::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function fundSourceLabel(): string
    {
        return match ($this->fund_source) {
            'jasa'       => 'Duit Jasa',
            'bahan'      => 'Duit Bahan',
            'profit'     => 'Profit Belanja Material',
            'profit_kas' => 'Profit Direct / Prive Profit Kas',
            default      => 'Duit Jasa',
        };
    }
}
