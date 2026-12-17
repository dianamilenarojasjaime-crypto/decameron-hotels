<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Acomodacion: SENCILLA, DOBLE, TRIPLE, CUADRUPLE (catalogo).
 */
class Accommodation extends Model
{
    protected $fillable = ['name'];

    public function roomTypes(): BelongsToMany
    {
        return $this->belongsToMany(RoomType::class, 'room_type_accommodation');
    }
}
