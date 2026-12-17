<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Catalogo de ciudades (dato de catalogo, sin administracion).
 */
class City extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function hotels(): HasMany
    {
        return $this->hasMany(Hotel::class);
    }
}
