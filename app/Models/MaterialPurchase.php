<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaterialPurchase extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'purchase_category_id',
        'item_name',
        'purchase_date',
        'unit_price',
        'profit_per_unit',
        'quantity',
        'total_price',
        'total_price_with_profit',
        'satuan',
        'toko',
        'purpose',
        'allocation_mode',
        'created_by',
        'rab_status',
        'rab_note',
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

    protected $casts = [
        'purchase_date'           => 'date',
        'unit_price'              => 'integer',
        'profit_per_unit'         => 'integer',
        'quantity'                => 'decimal:2',
        'total_price'             => 'integer',
        'total_price_with_profit' => 'integer',
    ];

    public function grossTotal(): int
    {
        return $this->total_price_with_profit > 0 ? $this->total_price_with_profit : $this->total_price;
    }

    public function totalProfit(): int
    {
        if ($this->total_price_with_profit > 0 && $this->total_price_with_profit >= $this->total_price) {
            return $this->total_price_with_profit - $this->total_price;
        }

        return (int) ($this->quantity * ($this->profit_per_unit ?? 0));
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function category()
    {
        return $this->belongsTo(PurchaseCategory::class, 'purchase_category_id');
    }

    public function allocations()
    {
        return $this->hasMany(MaterialPurchaseAllocation::class, 'material_purchase_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
