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
        'quantity',
        'total_price',
        'purpose',
        'allocation_mode',
        'created_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'unit_price'    => 'integer',
        'quantity'      => 'decimal:2',
        'total_price'   => 'integer',
    ];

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
