<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function create(Request $request)
    {
        $reservationId = $request->input('reservation_id');
        $reservation = Reservation::with(['location', 'spot', 'vehicle'])
            ->where('user_id', auth()->id())
            ->findOrFail($reservationId);

        // Check if payment already exists
        if ($reservation->payment) {
            return redirect()->route('reservations.show', $reservation->id);
        }

        return Inertia::render('Payments/Create', [
            'reservation' => $reservation,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'payment_method' => 'required|in:cash,card,ewallet,bank_transfer',
        ]);

        $reservation = Reservation::where('user_id', auth()->id())
            ->findOrFail($request->reservation_id);

        // Check if payment already exists
        if ($reservation->payment) {
            return redirect()->route('reservations.show', $reservation->id);
        }

        $payment = Payment::create([
            'reservation_id' => $reservation->id,
            'amount' => $reservation->total_amount,
            'payment_method' => $request->payment_method,
            'payment_status' => 'completed',
            'transaction_id' => 'TRX-' . strtoupper(Str::random(10)),
            'payment_date' => now(),
        ]);

        // Update reservation status
        $reservation->update(['status' => 'active']);

        return redirect()->route('reservations.show', $reservation->id)
            ->with('success', 'Payment completed successfully!');
    }
}
