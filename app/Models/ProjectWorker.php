<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectWorker extends Model
{
    protected $fillable = [
        'project_id', 'worker_id', 'assigned_date', 'is_active',
    ];

    protected $casts = [
        'assigned_date' => 'date',
        'is_active'     => 'boolean',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class)->withTrashed();
    }
}
