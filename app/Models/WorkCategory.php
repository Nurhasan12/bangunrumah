<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id', 'kode', 'name', 'floor', 'sort_order',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function workItems()
    {
        return $this->hasMany(WorkItem::class, 'category_id')->orderBy('sort_order');
    }

    public function materials()
    {
        return $this->hasMany(Material::class, 'category_id')->orderBy('sort_order');
    }

    public function floorLabel(): string
    {
        return match ($this->floor) {
            'lantai_1' => 'Lantai 1',
            'lantai_2' => 'Lantai 2',
            'umum'     => 'Umum',
            default    => ucfirst($this->floor),
        };
    }

    // Total anggaran jasa kategori ini
    public function totalBudgetJasa(): int
    {
        return $this->workItems->sum('budget_jasa');
    }

    // Total jasa terpakai kategori ini
    public function totalJasaTerpakai(): int
    {
        return $this->workItems->sum('jasa_terpakai');
    }

    // Total anggaran bahan kategori ini
    public function totalBudgetBahan(): int
    {
        return $this->materials->sum(fn($m) => (int) ($m->volume * $m->unit_price));
    }
}
