<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'budget_jasa', 'status',
        'progress_percent', 'detail_tahapan', 'jasa_terpakai', 'catatan', 'sort_order',
        'rab_status', 'rab_note',
    ];

    protected $casts = [
        'budget_jasa'     => 'integer',
        'jasa_terpakai'   => 'integer',
        'progress_percent' => 'integer',
    ];

    public function rabStatusLabel(): ?string
    {
        return match ($this->rab_status) {
            'belum_dianggarkan'  => '⏳ Belum Dianggarkan',
            'pekerjaan_tambahan' => '➕ Pekerjaan Tambahan',
            default              => null,
        };
    }

    public function rabBadgeClass(): ?string
    {
        return match ($this->rab_status) {
            'belum_dianggarkan'  => 'bg-amber-100 text-amber-900 border-amber-300',
            'pekerjaan_tambahan' => 'bg-blue-100 text-blue-900 border-blue-300',
            default              => null,
        };
    }

    public function category()
    {
        return $this->belongsTo(WorkCategory::class, 'category_id');
    }

    public function progressLogs()
    {
        return $this->hasMany(ProgressLog::class)->orderByDesc('created_at');
    }

    public function materials()
    {
        return $this->hasMany(Material::class, 'work_item_id')->orderBy('sort_order');
    }

    public function kasbonAllocations()
    {
        return $this->hasMany(KasbonAllocation::class, 'work_item_id');
    }

    public function sisaDana(): int
    {
        return $this->budget_jasa - $this->jasa_terpakai;
    }

    public function sisaBudgetJasa(): int
    {
        return $this->sisaDana();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'belum_mulai' => 'Belum Mulai',
            'proses'      => 'Proses',
            'selesai'     => 'Selesai',
            default       => ucfirst($this->status),
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'belum_mulai' => 'gray',
            'proses'      => 'blue',
            'selesai'     => 'green',
            default       => 'gray',
        };
    }
}
