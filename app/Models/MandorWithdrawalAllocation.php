<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MandorWithdrawalAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'mandor_withdrawal_id',
        'work_item_id',
        'material_id',
        'amount',
        'volume_allocated',
    ];

    protected $casts = [
        'amount'           => 'integer',
        'volume_allocated' => 'decimal:4',
    ];

    public function mandorWithdrawal()
    {
        return $this->belongsTo(MandorWithdrawal::class);
    }

    public function workItem()
    {
        return $this->belongsTo(WorkItem::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
