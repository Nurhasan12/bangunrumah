<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'work_item_id', 'old_progress', 'new_progress', 'note', 'photo_path', 'updated_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function workItem()
    {
        return $this->belongsTo(WorkItem::class);
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
