<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KasbonAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'kasbon_id',
        'work_item_id',
        'material_id',
        'amount',
        'volume_allocated',
    ];

    protected $casts = [
        'amount'           => 'integer',
        'volume_allocated' => 'decimal:4',
    ];

    public function kasbon()
    {
        return $this->belongsTo(Kasbon::class);
    }

    public function workItem()
    {
        return $this->belongsTo(WorkItem::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
