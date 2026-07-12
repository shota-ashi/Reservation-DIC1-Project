<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'hotel_id', 'room_number', 'name', 'type', 'capacity',
        'base_price', 'description', 'amenities', 'image_url', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(RoomImage::class)->orderBy('position');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** Équipements sous forme de tableau de clés (wifi, clim, ...). */
    public function getAmenityListAttribute(): array
    {
        return $this->amenities ? explode(',', $this->amenities) : [];
    }

    /* ---------------- Scopes de filtrage (page réservation) ---------------- */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Chambres SANS réservation confirmée chevauchant [checkIn, checkOut).
     * Chevauchement si : check_in < checkOut AND check_out > checkIn.
     */
    public function scopeAvailableBetween(Builder $query, string $checkIn, string $checkOut): Builder
    {
        return $query->whereDoesntHave('bookings', function (Builder $b) use ($checkIn, $checkOut) {
            $b->where('status', 'confirmed')
              ->where('check_in', '<', $checkOut)
              ->where('check_out', '>', $checkIn);
        });
    }

    /** La chambre est-elle libre sur ces dates ? (page détails) */
    public function isAvailableBetween(string $checkIn, string $checkOut): bool
    {
        return !$this->bookings()
            ->where('status', 'confirmed')
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->exists();
    }
}
