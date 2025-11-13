<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ParkingLocation;
use App\Models\Reservation;
use App\Models\Payment;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_locations' => ParkingLocation::count(),
            'active_locations' => ParkingLocation::where('status', 'active')->count(),
            'total_reservations' => Reservation::count(),
            'active_reservations' => Reservation::where('status', 'active')->count(),
            'completed_reservations' => Reservation::where('status', 'completed')->count(),
            'total_revenue' => Payment::where('payment_status', 'completed')->sum('amount'),
            'pending_payments' => Payment::where('payment_status', 'pending')->count(),
        ];

        $recent_reservations = Reservation::with(['user', 'spot.location'])
            ->latest()
            ->take(5)
            ->get();

        $recent_users = User::where('role', 'user')
            ->latest()
            ->take(5)
            ->get();

        $location_stats = ParkingLocation::withCount('reservations')
            ->orderBy('reservations_count', 'desc')
            ->take(5)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recent_reservations' => $recent_reservations,
            'recent_users' => $recent_users,
            'location_stats' => $location_stats,
        ]);
    }
}
