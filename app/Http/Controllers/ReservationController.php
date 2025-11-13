<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\ParkingLocation;
use App\Models\ParkingSpot;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::where('user_id', auth()->id())
            ->with(['location', 'spot', 'vehicle', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Reservations/Index', [
            'reservations' => $reservations,
        ]);
    }

    public function create(Request $request)
    {
        $locationId = $request->input('location_id');
        $spotId = $request->input('spot_id');

        $location = ParkingLocation::findOrFail($locationId);
        $spot = ParkingSpot::findOrFail($spotId);

        $vehicles = Vehicle::where('user_id', auth()->id())->get();

        return Inertia::render('Reservations/Create', [
            'location' => $location,
            'spot' => $spot,
            'vehicles' => $vehicles,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'location_id' => 'required|exists:parking_locations,id',
            'spot_id' => 'required|exists:parking_spots,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_time' => 'required|date|after:now',
            'duration_hours' => 'required|integer|min:1|max:24',
        ]);

        $startTime = Carbon::parse($request->start_time);
        $endTime = $startTime->copy()->addHours($request->duration_hours);

        $location = ParkingLocation::findOrFail($request->location_id);
        $totalAmount = $location->price_per_hour * $request->duration_hours;

        $spot = ParkingSpot::findOrFail($request->spot_id);
        if ($spot->status !== 'available') {
            return back()->withErrors(['spot_id' => 'This parking spot is no longer available.']);
        }

        $reservation = Reservation::create([
            'user_id' => auth()->id(),
            'location_id' => $request->location_id,
            'spot_id' => $request->spot_id,
            'vehicle_id' => $request->vehicle_id,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'total_amount' => $totalAmount,
            'status' => 'pending',
        ]);

        $spot->update(['status' => 'reserved']);
        $location->updateAvailableSpots();

        return redirect()->route('payments.create', ['reservation_id' => $reservation->id]);
    }

    public function show($id)
    {
        $reservation = Reservation::with(['location', 'spot', 'vehicle', 'payment'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return Inertia::render('Reservations/Show', [
            'reservation' => $reservation,
        ]);
    }

    public function cancel($id)
    {
        $reservation = Reservation::where('user_id', auth()->id())->findOrFail($id);

        if (!in_array($reservation->status, ['pending', 'active'])) {
            return back()->withErrors(['error' => 'Cannot cancel this reservation.']);
        }

        $reservation->update(['status' => 'cancelled']);

        if ($reservation->spot) {
            $reservation->spot->update(['status' => 'available']);
            $reservation->location->updateAvailableSpots();
        }

        return redirect()->route('reservations.index')->with('success', 'Reservation cancelled successfully.');
    }
}
