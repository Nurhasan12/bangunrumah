<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasbonPayment extends Model
{
    protected $fillable = [
        'kasbon_id',
        'payroll_id',
        'payment_date',
        'amount',
        'notes',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount'       => 'integer',
    ];

    public function kasbon()
    {
        return $this->belongsTo(Kasbon::class);
    }

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }
}
