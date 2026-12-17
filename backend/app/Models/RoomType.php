<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Tipo de habitacion: ESTANDAR, JUNIOR, SUITE (catalogo).
 */
class RoomType extends Model
{
    protected $fillable = ['name'];

    public function accommodations(): BelongsToMany
    {
        return $this->belongsToMany(Accommodation::class, 'room_type_accommodation');
    }

    public function roomConfigs(): HasMany
    {
        return $this->hasMany(HotelRoomConfig::class);
    }
}
