<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollWorkItemAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'payroll_detail_id',
        'work_item_id',
        'amount',
    ];

    protected $casts = [
        'amount' => 'integer',
    ];

    public function payrollDetail()
    {
        return $this->belongsTo(PayrollDetail::class);
    }

    public function workItem()
    {
        return $this->belongsTo(WorkItem::class);
    }
}
