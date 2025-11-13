<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParkingSpot;
use App\Models\ParkingLocation;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class ParkingSpotManagementController extends Controller
{
    public function index(Request $request): Response
    {
        $query = ParkingSpot::with('location');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('spot_number', 'like', "%{$search}%");
        }

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('zone_type') && $request->zone_type !== 'all') {
            $query->where('zone_type', $request->zone_type);
        }

        if ($request->has('location_id') && $request->location_id !== 'all') {
            $query->where('location_id', $request->location_id);
        }

        $spots = $query->latest()->paginate(15)->withQueryString();

        $locations = ParkingLocation::select('id', 'name')->get();
        $zoneTypes = ['VIP Royal Zone', 'Entertainment District', 'Shopping Paradise', 'Culinary Heaven', 'Electric Vehicle Station', 'Regular Parking'];

        return Inertia::render('Admin/Spots/Index', [
            'spots' => $spots,
            'filters' => $request->only(['search', 'status', 'zone_type', 'location_id']),
            'locations' => $locations,
            'zoneTypes' => $zoneTypes,
        ]);
    }

    public function create(): Response
    {
        $locations = ParkingLocation::select('id', 'name')->get();
        $zoneTypes = ['VIP Royal Zone', 'Entertainment District', 'Shopping Paradise', 'Culinary Heaven', 'Electric Vehicle Station', 'Regular Parking'];

        return Inertia::render('Admin/Spots/Create', [
            'locations' => $locations,
            'zoneTypes' => $zoneTypes,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'location_id' => 'required|exists:parking_locations,id',
            'spot_number' => 'required|string|max:50|unique:parking_spots,spot_number',
            'status' => 'required|in:available,occupied,reserved,maintenance',
            'zone_type' => 'required|string|max:100',
        ]);

        ParkingSpot::create($validated);

        $location = ParkingLocation::find($validated['location_id']);
        $location->updateAvailableSpots();

        return redirect()->route('admin.spots.index')
            ->with('success', 'Parking spot created successfully.');
    }

    public function edit(ParkingSpot $spot): Response
    {
        $locations = ParkingLocation::select('id', 'name')->get();
        $zoneTypes = ['VIP Royal Zone', 'Entertainment District', 'Shopping Paradise', 'Culinary Heaven', 'Electric Vehicle Station', 'Regular Parking'];

        return Inertia::render('Admin/Spots/Edit', [
            'spot' => $spot->load('location'),
            'locations' => $locations,
            'zoneTypes' => $zoneTypes,
        ]);
    }

    public function update(Request $request, ParkingSpot $spot): RedirectResponse
    {
        $validated = $request->validate([
            'location_id' => 'required|exists:parking_locations,id',
            'spot_number' => 'required|string|max:50|unique:parking_spots,spot_number,' . $spot->id,
            'status' => 'required|in:available,occupied,reserved,maintenance',
            'zone_type' => 'required|string|max:100',
        ]);

        $oldLocationId = $spot->location_id;
        $spot->update($validated);

        $location = ParkingLocation::find($validated['location_id']);
        $location->updateAvailableSpots();

        if ($oldLocationId !== $validated['location_id']) {
            $oldLocation = ParkingLocation::find($oldLocationId);
            $oldLocation->updateAvailableSpots();
        }

        return redirect()->route('admin.spots.index')
            ->with('success', 'Parking spot updated successfully.');
    }

    public function destroy(ParkingSpot $spot): RedirectResponse
    {
        $locationId = $spot->location_id;
        $spot->delete();

        $location = ParkingLocation::find($locationId);
        $location->updateAvailableSpots();

        return redirect()->route('admin.spots.index')
            ->with('success', 'Parking spot deleted successfully.');
    }

    public function bulkCreate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'location_id' => 'required|exists:parking_locations,id',
            'zone_type' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1|max:100',
            'prefix' => 'required|string|max:10',
        ]);

        $location = ParkingLocation::find($validated['location_id']);
        $existingSpots = ParkingSpot::where('location_id', $validated['location_id'])
            ->where('zone_type', $validated['zone_type'])
            ->count();

        for ($i = 1; $i <= $validated['quantity']; $i++) {
            $spotNumber = $validated['prefix'] . '-' . str_pad($existingSpots + $i, 3, '0', STR_PAD_LEFT);

            ParkingSpot::create([
                'location_id' => $validated['location_id'],
                'spot_number' => $spotNumber,
                'status' => 'available',
                'zone_type' => $validated['zone_type'],
            ]);
        }

        $location->updateAvailableSpots();

        return redirect()->route('admin.spots.index')
            ->with('success', $validated['quantity'] . ' parking spots created successfully.');
    }
}
