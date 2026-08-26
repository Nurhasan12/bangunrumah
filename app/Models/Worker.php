<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Worker extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'phone', 'jabatan', 'daily_rate', 'is_active',
        'salary_type', 'fixed_salary',
    ];

    protected $casts = [
        'daily_rate'   => 'integer',
        'fixed_salary' => 'integer',
        'is_active'    => 'boolean',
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

    public function isHarian(): bool
    {
        return ($this->salary_type ?? 'harian') === 'harian';
    }

    public function isMingguan(): bool
    {
        return $this->salary_type === 'mingguan';
    }

    public function isBulanan(): bool
    {
        return $this->salary_type === 'bulanan';
    }

    public function salaryTypeLabel(): string
    {
        return match ($this->salary_type ?? 'harian') {
            'mingguan' => 'Gaji Mingguan',
            'bulanan'  => 'Gaji Bulanan',
            default    => 'Gaji Harian',
        };
    }

    /**
     * Hitung gross gaji untuk periode payroll.
     * Untuk harian: totalHariHadir × daily_rate
     * Untuk mingguan/bulanan: fixed_salary (tidak dari absensi)
     */
    public function effectiveGross(float $totalHariHadir, int $overtimeAmount = 0): int
    {
        if ($this->isHarian()) {
            return (int) ($totalHariHadir * $this->daily_rate) + $overtimeAmount;
        }

        // Mingguan / bulanan: tarif tetap + lembur (opsional)
        return (int) ($this->fixed_salary ?? 0) + $overtimeAmount;
    }
}
