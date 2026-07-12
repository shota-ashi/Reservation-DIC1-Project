<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    protected $fillable = [
        'name', 'city', 'stars', 'description', 'image_url', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'stars' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** "★★★★★" selon le nombre d'étoiles. */
    public function getStarsLabelAttribute(): string
    {
        return str_repeat('★', $this->stars);
    }
}
