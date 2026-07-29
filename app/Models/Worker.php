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

    public function histories()
    {
        return $this->hasMany(WorkerHistory::class)->latest('effective_date')->latest('id');
    }

    public static function jabatanLabelFor(?string $jabatan): string
    {
        return match ($jabatan) {
            'tukang'        => 'Tukang',
            'kepala_tukang' => 'Kepala Tukang',
            'laden'         => 'Laden / Kenek',
            'lainnya'       => 'Lainnya',
            default         => ucfirst($jabatan ?? '-'),
        };
    }

    public function jabatanLabel(): string
    {
        return self::jabatanLabelFor($this->jabatan);
    }
}
