<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ParkingSpot extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_id',
        'spot_number',
        'status',
        'zone_type',
        'sensor_id',
    ];

    /**
     * Relationships
     */
    public function location()
    {
        return $this->belongsTo(ParkingLocation::class, 'location_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'spot_id');
    }

    /**
     * Scopes
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeByZone($query, $zoneType)
    {
        return $query->where('zone_type', $zoneType);
    }

    /**
     * Check if spot is available
     */
    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }
}
