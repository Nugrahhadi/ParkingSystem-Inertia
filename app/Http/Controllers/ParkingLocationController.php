<?php

namespace App\Http\Controllers;

use App\Models\ParkingLocation;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ParkingLocationController extends Controller
{
    /**
     * Display a listing of parking locations
     */
    public function index(Request $request)
    {
        $query = ParkingLocation::query()->active();

        // Filter by city if provided
        if ($request->has('city') && $request->city) {
            $query->where('city', $request->city);
        }

        // Search by name
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $locations = $query->with('parkingSpots')->get();

        // Get unique cities for filter
        $cities = ParkingLocation::active()
            ->select('city')
            ->distinct()
            ->pluck('city');

        return Inertia::render('ParkingLocations/Index', [
            'locations' => $locations,
            'cities' => $cities,
            'filters' => $request->only(['city', 'search']),
        ]);
    }

    /**
     * Display the specified parking location
     */
    public function show($id)
    {
        $location = ParkingLocation::with([
            'parkingSpots' => function ($query) {
                $query->orderBy('zone_type')->orderBy('spot_number');
            }
        ])->findOrFail($id);

        // Group spots by zone type
        $spotsByZone = $location->parkingSpots->groupBy('zone_type');

        // Count available spots by zone
        $availableByZone = [];
        foreach ($spotsByZone as $zone => $spots) {
            $availableByZone[$zone] = $spots->where('status', 'available')->count();
        }

        return Inertia::render('ParkingLocations/Show', [
            'location' => $location,
            'spotsByZone' => $spotsByZone,
            'availableByZone' => $availableByZone,
        ]);
    }
}
