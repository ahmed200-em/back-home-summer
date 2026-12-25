<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $myBookings = Booking::query()
            ->with('flat.neighborhood')
            ->where('user_id', $user->id)
            ->latest()
            ->take(6)
            ->get();

        $hostBookings = Booking::query()
            ->with(['flat.neighborhood', 'user'])
            ->whereHas('flat', fn ($flats) => $flats->where('user_id', $user->id))
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', compact('myBookings', 'hostBookings'));
    }
}
