<?php

namespace App\Http\Controllers;

use App\Models\Flat;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Show the booking form for a flat.
     */
    public function create(Flat $flat): \Illuminate\View\View
    {
        $flat->load('user', 'neighborhood');
        return view('bookings.create', compact('flat'));
    }

    /**
     * Store a new booking.
     */
    public function store(Request $request, Flat $flat): \Illuminate\Http\RedirectResponse
    {
        // Validate dates
        $validated = $request->validate([
            'arrival' => ['required', 'date', 'after_or_equal:today'],
            'departure' => ['required', 'date', 'after:arrival'],
            'guests' => ['required', 'integer', 'between:1,' . $flat->max_guests],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $arrival = Carbon::parse($validated['arrival'])->startOfDay();
        $departure = Carbon::parse($validated['departure'])->startOfDay();
        $nights = $arrival->diffInDays($departure);
        if ($nights < $flat->min_nights) {
            return back()->withErrors(['departure' => "This flat requires a stay of at least {$flat->min_nights} nights."])->withInput();
        }

        // Check if flat is available
        if (!$flat->isAvailable($arrival, $departure)) {
            return back()->with('error', 'This flat is not available for the selected dates.');
        }

        // Calculate price
        $priceData = $flat->calculatePrice($arrival, $departure);

        // Create booking inside a transaction
        return DB::transaction(function () use ($flat, $request, $validated, $arrival, $departure, $nights, $priceData) {
            $user = $request->user();

            $booking = Booking::create([
                'flat_id' => $flat->id,
                'user_id' => $user->id,
                'start_date' => $arrival->toDateString(),
                'end_date' => $departure->toDateString(),
                'guests' => $validated['guests'],
                'nights' => $nights,
                'subtotal' => $priceData['subtotal'],
                'cleaning_fee' => $priceData['cleaning_fee'],
                'discount' => $priceData['discount'],
                'total' => $priceData['total'],
                'deposit' => $priceData['deposit'],
                'message' => $validated['message'] ?? null,
                'status' => 'pending',
            ]);

            // Create deposit payment
            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $priceData['deposit'],
                'type' => 'deposit',
                'method' => 'cash', // default, will be updated in form
                'paid_at' => null,
            ]);

            // Return with success and price data
            return redirect()
                ->route('bookings.show', $booking)
                ->with('success', 'Booking request created successfully!')
                ->with('priceData', $priceData);
        });
    }

    public function show(Booking $booking): \Illuminate\View\View
    {
        abort_unless($booking->user_id === request()->user()?->id || $booking->flat()->where('user_id', request()->user()?->id)->exists(), 403);

        return view('bookings.show', compact('booking'));
    }

    /**
     * Confirm a pending booking (owner action).
     */
    public function confirm(Booking $booking): \Illuminate\Http\RedirectResponse
    {
        abort_unless($booking->flat()->where('user_id', request()->user()->id)->exists(), 403);
        abort_unless($booking->status === 'pending', 409);

        $booking->update(['status' => 'confirmed']);

        // TODO: record balance payment logic

        return back()->with('success', 'Booking confirmed successfully.');
    }

    /**
     * Refuse a pending booking (owner action).
     */
    public function refuse(Booking $booking): \Illuminate\Http\RedirectResponse
    {
        abort_unless($booking->flat()->where('user_id', request()->user()->id)->exists(), 403);
        abort_unless($booking->status === 'pending', 409);

        $booking->update(['status' => 'refused']);

        return back()->with('success', 'Booking refused successfully.');
    }

    /**
     * Cancel a booking (client action).
     * Free cancellation until 14 days before arrival.
     */
    public function cancel(Booking $booking, Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_unless(in_array($booking->status, ['pending', 'confirmed'], true), 409);

        $arrival = Carbon::parse($booking->start_date);
        $now = now();

        if ($now->gt($arrival->subDays(14))) {
            return back()->with('error', 'Cancellation is only free until 14 days before arrival.');
        }

        $booking->update(['status' => 'cancelled']);

        // TODO: process refund if deposit paid

        return back()->with('success', 'Booking cancelled successfully.');
    }
}
