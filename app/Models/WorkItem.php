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
    ];

    protected $casts = [
        'budget_jasa'     => 'integer',
        'jasa_terpakai'   => 'integer',
        'progress_percent' => 'integer',
    ];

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

    public function sisaDana(): int
    {
        return $this->budget_jasa - $this->jasa_terpakai;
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
