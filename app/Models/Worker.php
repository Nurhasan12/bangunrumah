<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Worker extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone', 'jabatan', 'daily_rate', 'is_active',
    ];

    protected $casts = [
        'daily_rate' => 'integer',
        'is_active'  => 'boolean',
    ];

    public function projectWorkers()
    {
        return $this->hasMany(ProjectWorker::class);
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_workers')
            ->withPivot('assigned_date', 'is_active')
            ->withTimestamps();
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function kasbons()
    {
        return $this->hasMany(Kasbon::class);
    }

    public function payrollDetails()
    {
        return $this->hasMany(PayrollDetail::class);
    }

    public function jabatanLabel(): string
    {
        return match ($this->jabatan) {
            'tukang'        => 'Tukang',
            'kepala_tukang' => 'Kepala Tukang',
            'laden'         => 'Laden',
            'lainnya'       => 'Lainnya',
            default         => ucfirst($this->jabatan),
        };
    }
}
