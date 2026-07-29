<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'name',
        'color',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function purchases()
    {
        return $this->hasMany(MaterialPurchase::class, 'purchase_category_id');
    }

    public function totalExpense(): int
    {
        return (int) $this->purchases()->sum('total_price');
    }
}
