<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialPurchaseAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_purchase_id',
        'material_id',
        'amount',
        'volume_allocated',
    ];

    protected $casts = [
        'amount'           => 'integer',
        'volume_allocated' => 'decimal:2',
    ];

    public function purchase()
    {
        return $this->belongsTo(MaterialPurchase::class, 'material_purchase_id');
    }

    public function material()
    {
        return $this->belongsTo(Material::class, 'material_id');
    }
}
