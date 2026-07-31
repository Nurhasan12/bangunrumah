<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LandingTestimonial extends Model
{
    protected $fillable = [
        'client_name',
        'client_role',
        'rating',
        'content',
        'avatar_path',
        'order',
    ];

    public function getAvatarUrlAttribute(): ?string
    {
        if (empty($this->avatar_path)) {
            return null;
        }

        if (Str::startsWith($this->avatar_path, ['http://', 'https://'])) {
            return $this->avatar_path;
        }

        return asset('storage/' . $this->avatar_path);
    }
}
