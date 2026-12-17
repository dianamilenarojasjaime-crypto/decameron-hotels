<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Hotel de la compania con sus datos tributarios basicos.
 */
class Hotel extends Model
{
    use HasFactory;

    protected $table = 'hotels';

    protected $fillable = [
        'name',
        'address',
        'city_id',
        'nit',
        'max_rooms',
    ];

    protected $casts = [
        'max_rooms' => 'integer',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function roomConfigs(): HasMany
    {
        return $this->hasMany(HotelRoomConfig::class);
    }

    /**
     * Cantidad de habitaciones ya configuradas para el hotel.
     */
    public function configuredRooms(): int
    {
        return (int) $this->roomConfigs()->sum('quantity');
    }
}
