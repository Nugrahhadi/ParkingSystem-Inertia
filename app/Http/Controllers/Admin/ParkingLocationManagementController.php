<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParkingLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class ParkingLocationManagementController extends Controller
{
    public function index(Request $request): Response
    {
        $query = ParkingLocation::withCount('parkingSpots');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('city') && $request->city !== 'all') {
            $query->where('city', $request->city);
        }

        $locations = $query->latest()->paginate(10)->withQueryString();

        $cities = ParkingLocation::select('city')->distinct()->pluck('city');

        return Inertia::render('Admin/Locations/Index', [
            'locations' => $locations,
            'filters' => $request->only(['search', 'status', 'city']),
            'cities' => $cities,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Locations/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'total_spots' => 'required|integer|min:1',
            'price_per_hour' => 'required|numeric|min:0',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'status' => 'required|in:active,inactive,maintenance',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images/parking'), $imageName);
            $imagePath = '/images/parking/' . $imageName;
        }

        $location = ParkingLocation::create([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'total_spots' => $validated['total_spots'],
            'available_spots' => $validated['total_spots'],
            'price_per_hour' => $validated['price_per_hour'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'status' => $validated['status'],
            'image_url' => $imagePath,
        ]);

        return redirect()->route('admin.locations.index')
            ->with('success', 'Parking location created successfully.');
    }

    public function edit(ParkingLocation $location): Response
    {
        return Inertia::render('Admin/Locations/Edit', [
            'location' => $location,
        ]);
    }

    public function update(Request $request, ParkingLocation $location): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'total_spots' => 'required|integer|min:1',
            'price_per_hour' => 'required|numeric|min:0',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'status' => 'required|in:active,inactive,maintenance',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        $imagePath = $location->image_url;
        if ($request->hasFile('image')) {
            if ($location->image_url && file_exists(public_path($location->image_url))) {
                unlink(public_path($location->image_url));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images/parking'), $imageName);
            $imagePath = '/images/parking/' . $imageName;
        }

        $location->update([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'total_spots' => $validated['total_spots'],
            'price_per_hour' => $validated['price_per_hour'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'status' => $validated['status'],
            'image_url' => $imagePath,
        ]);

        return redirect()->route('admin.locations.index')
            ->with('success', 'Parking location updated successfully.');
    }

    public function destroy(ParkingLocation $location): RedirectResponse
    {
        if ($location->image_url && file_exists(public_path($location->image_url))) {
            unlink(public_path($location->image_url));
        }

        $location->delete();

        return redirect()->route('admin.locations.index')
            ->with('success', 'Parking location deleted successfully.');
    }
}
