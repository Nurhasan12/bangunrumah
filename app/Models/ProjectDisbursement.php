<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectDisbursement extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_id',
        'title',
        'disbursement_date',
        'amount',
        'target_type',
        'work_category_id',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'disbursement_date' => 'date',
        'amount'            => 'integer',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function workCategory()
    {
        return $this->belongsTo(WorkCategory::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function targetTypeLabel(): string
    {
        return match ($this->target_type) {
            'jasa'  => '🔵 Jasa / Pekerjaan',
            'bahan' => '🟢 Bahan / Material',
            default => '⚪ Kas Umum Proyek',
        };
    }
}
