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

    public function totalNet(): int
    {
        return $this->details->sum('net_amount');
    }
}
