<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ParkingLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'city',
        'total_spots',
        'available_spots',
        'price_per_hour',
        'latitude',
        'longitude',
        'image_url',
        'status',
    ];

    protected $casts = [
        'price_per_hour' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'total_spots' => 'integer',
        'available_spots' => 'integer',
    ];

    /**
     * Relationships
     */
    public function parkingSpots()
    {
        return $this->hasMany(ParkingSpot::class, 'location_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'location_id');
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByCity($query, $city)
    {
        return $query->where('city', $city);
    }

    /**
     * Get available spots count by zone
     */
    public function getAvailableSpotsByZone($zoneType = null)
    {
        $query = $this->parkingSpots()->where('status', 'available');

        if ($zoneType) {
            $query->where('zone_type', $zoneType);
        }

        return $query->count();
    }

    /**
     * Update available spots count based on actual available parking spots
     */
    public function updateAvailableSpots()
    {
        $availableCount = $this->parkingSpots()->where('status', 'available')->count();
        $this->update(['available_spots' => $availableCount]);
    }
}
