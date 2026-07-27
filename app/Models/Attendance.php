<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'worker_id', 'project_id', 'date', 'status', 'overtime_hours', 'notes', 'recorded_by',
    ];

    protected $casts = [
        'date'           => 'date:Y-m-d',
        'overtime_hours' => 'decimal:1',
    ];

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'hadir'         => 'Hadir',
            'setengah_hari' => '½ Hari',
            'izin'          => 'Izin',
            'sakit'         => 'Sakit',
            'alpha'         => 'Alpha',
            default         => ucfirst($this->status),
        };
    }
}
