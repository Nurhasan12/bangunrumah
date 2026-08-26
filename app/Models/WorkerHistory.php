<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkerHistory extends Model
{
    protected $fillable = [
        'worker_id',
        'change_type',
        'old_jabatan',
        'new_jabatan',
        'old_daily_rate',
        'new_daily_rate',
        'effective_date',
        'notes',
        'changed_by',
    ];

    protected $casts = [
        'effective_date' => 'date',
        'old_daily_rate' => 'integer',
        'new_daily_rate' => 'integer',
    ];

    public function worker()
    {
        return $this->belongsTo(Worker::class)->withTrashed();
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function changeTypeLabel(): string
    {
        return match ($this->change_type) {
            'promosi'       => 'Promosi Jabatan',
            'kenaikan_gaji' => 'Kenaikan Gaji / Upah',
            default         => 'Perubahan Data',
        };
    }
}
