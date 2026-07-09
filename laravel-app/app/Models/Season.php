<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Saison tarifaire : multiplicateur appliqué au prix de base
 * pour chaque nuit comprise dans [start_date, end_date].
 */
class Season extends Model
{
    protected $table = 'seasons_pricing';

    protected $fillable = ['name', 'start_date', 'end_date', 'multiplier'];

    protected function casts(): array
    {
        return [
            'multiplier' => 'float',
        ];
    }
}
