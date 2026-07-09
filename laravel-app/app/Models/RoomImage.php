<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomImage extends Model
{
    public $timestamps = false;

    protected $fillable = ['room_id', 'url', 'position'];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
