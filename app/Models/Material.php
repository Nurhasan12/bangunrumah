<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'work_item_id',
        'name',
        'unit',
        'volume',
        'unit_price',
        'profit_per_unit',
        'status_pembelian',
        'bahan_terpakai',
        'catatan',
        'sort_order',
        'rab_status',
        'rab_note',
    ];

    protected $casts = [
        'volume'          => 'decimal:2',
        'bahan_terpakai'   => 'decimal:2',
        'unit_price'      => 'integer',
        'profit_per_unit' => 'integer',
    ];

    public function rabStatusLabel(): ?string
    {
        return match ($this->rab_status) {
            'belum_dianggarkan'   => '⏳ Belum Dianggarkan',
            'pekerjaan_tambahan'  => '➕ Pekerjaan Tambahan',
            default              => null,
        };
    }

    public function rabBadgeClass(): ?string
    {
        return match ($this->rab_status) {
            'belum_dianggarkan'   => 'bg-amber-100 text-amber-900 border-amber-300',
            'pekerjaan_tambahan'  => 'bg-blue-100 text-blue-900 border-blue-300',
            default              => null,
        };
    }

    public function category()
    {
        return $this->belongsTo(WorkCategory::class, 'category_id');
    }

    public function workItem()
    {
        return $this->belongsTo(WorkItem::class, 'work_item_id');
    }

    public function allocations()
    {
        return $this->hasMany(MaterialPurchaseAllocation::class, 'material_id');
    }

    public function kasbonAllocations()
    {
        return $this->hasMany(KasbonAllocation::class, 'material_id');
    }

    public function totalAnggaran(): int
    {
        return (int) ($this->volume * $this->unit_price);
    }

    public function totalProfit(): int
    {
        return (int) ($this->volume * ($this->profit_per_unit ?? 0));
    }

    public function totalUangTerpakai(): int
    {
        $purchaseAllocSum = (int) ($this->relationLoaded('allocations')
            ? $this->allocations->sum('amount')
            : $this->allocations()->sum('amount'));

        $kasbonAllocSum = (int) ($this->relationLoaded('kasbonAllocations')
            ? $this->kasbonAllocations->sum('amount')
            : $this->kasbonAllocations()->sum('amount'));

        $totalAllocated = $purchaseAllocSum + $kasbonAllocSum;

        if ($totalAllocated > 0) {
            return $totalAllocated;
        }

        return (int) round($this->bahan_terpakai * $this->unit_price);
    }

    public function sisaDana(): int
    {
        return $this->totalAnggaran() - $this->totalUangTerpakai();
    }

    public function statusLabel(): string
    {
        return match ($this->status_pembelian) {
            'belum_beli' => 'Belum Beli',
            'sebagian'   => 'Sebagian',
            'lengkap'    => 'Lengkap',
            default      => ucfirst($this->status_pembelian),
        };
    }

    public function statusColor(): string
    {
        return match ($this->status_pembelian) {
            'belum_beli' => 'gray',
            'sebagian'   => 'amber',
            'lengkap'    => 'green',
            default      => 'gray',
        };
    }
}
