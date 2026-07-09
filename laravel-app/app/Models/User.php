<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'last_name',   // Nom
        'first_name',  // Prénom
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // hachage bcrypt automatique
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Nom complet pour l'affichage ("Prénom Nom"). */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /** Nombre de séjours confirmés à venir (badge de notifications). */
    public function upcomingBookingsCount(): int
    {
        return $this->bookings()
            ->where('status', 'confirmed')
            ->whereDate('check_in', '>=', now()->toDateString())
            ->count();
    }
}
