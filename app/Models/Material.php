<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'work_item_id', 'name', 'unit', 'volume', 'unit_price', 'profit_per_unit',
        'status_pembelian', 'bahan_terpakai', 'catatan', 'sort_order',
    ];

    protected $casts = [
        'volume'          => 'decimal:2',
        'bahan_terpakai'   => 'decimal:2',
        'unit_price'      => 'integer',
        'profit_per_unit' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(WorkCategory::class, 'category_id');
    }

    public function workItem()
    {
        return $this->belongsTo(WorkItem::class, 'work_item_id');
    }

    public function totalAnggaran(): int
    {
        return (int) ($this->volume * $this->unit_price);
    }

    public function totalProfit(): int
    {
        return (int) ($this->volume * ($this->profit_per_unit ?? 0));
    }

    public function sisaDana(): int
    {
        return $this->totalAnggaran() - (int) ($this->bahan_terpakai * $this->unit_price);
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
