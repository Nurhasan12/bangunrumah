<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kasbon extends Model
{
    protected $fillable = [
        'worker_id', 'project_id', 'date', 'amount', 'reason', 'status', 'deducted_in_payroll_id',
    ];

    protected $casts = [
        'date'   => 'date',
        'amount' => 'integer',
    ];

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function payroll()
    {
        return $this->belongsTo(Payroll::class, 'deducted_in_payroll_id');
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
}
