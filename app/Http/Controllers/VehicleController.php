<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::where('user_id', auth()->id())
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Vehicles/Index', [
            'vehicles' => $vehicles,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'license_plate' => 'required|string|max:20',
            'vehicle_type' => 'required|in:Sedan,SUV,MPV,Hatchback,Motorcycle',
            'vehicle_name' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:50',
            'model' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:30',
        ]);

        $vehicle = Vehicle::create([
            'user_id' => auth()->id(),
            'license_plate' => strtoupper($request->license_plate),
            'vehicle_type' => $request->vehicle_type,
            'vehicle_name' => $request->vehicle_name,
            'brand' => $request->brand,
            'model' => $request->model,
            'color' => $request->color,
            'is_default' => false,
        ]);

        // If this is the first vehicle, set as default
        if (Vehicle::where('user_id', auth()->id())->count() === 1) {
            $vehicle->setAsDefault();
        }

        return redirect()->route('vehicles.index')->with('success', 'Vehicle added successfully.');
    }

    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'license_plate' => 'required|string|max:20',
            'vehicle_type' => 'required|in:Sedan,SUV,MPV,Hatchback,Motorcycle',
            'vehicle_name' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:50',
            'model' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:30',
        ]);

        $vehicle->update([
            'license_plate' => strtoupper($request->license_plate),
            'vehicle_type' => $request->vehicle_type,
            'vehicle_name' => $request->vehicle_name,
            'brand' => $request->brand,
            'model' => $request->model,
            'color' => $request->color,
        ]);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully.');
    }

    public function destroy($id)
    {
        $vehicle = Vehicle::where('user_id', auth()->id())->findOrFail($id);

        // Check if vehicle has active reservations
        if ($vehicle->reservations()->whereIn('status', ['pending', 'active'])->exists()) {
            return back()->withErrors(['error' => 'Cannot delete vehicle with active reservations.']);
        }

        $wasDefault = $vehicle->is_default;
        $vehicle->delete();

        // Set another vehicle as default if needed
        if ($wasDefault) {
            $nextVehicle = Vehicle::where('user_id', auth()->id())->first();
            if ($nextVehicle) {
                $nextVehicle->setAsDefault();
            }
        }

        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted successfully.');
    }

    public function setDefault($id)
    {
        $vehicle = Vehicle::where('user_id', auth()->id())->findOrFail($id);
        $vehicle->setAsDefault();

        return back()->with('success', 'Default vehicle updated.');
    }
}
