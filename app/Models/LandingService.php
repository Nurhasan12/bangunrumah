<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LandingService extends Model
{
    protected $fillable = [
        'title',
        'description',
        'icon',
        'image_path',
        'features',
        'whatsapp_text',
        'theme_color',
        'order',
    ];

    protected $casts = [
        'features' => 'array',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image_path)) {
            return null;
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://'])) {
            return $this->image_path;
        }

        return asset('storage/' . $this->image_path);
    }

    public function getFeaturesRawAttribute(): string
    {
        if (empty($this->features) || !is_array($this->features)) {
            return '';
        }
        return implode("\n", $this->features);
    }
}
