<x-app-layout>
    <x-slot name="header">
        <div class="dash-header"><div><p class="dash-eyebrow">Your Back Home</p><h1>Good to see you, {{ auth()->user()->name }}.</h1></div><a class="dash-browse" href="{{ route('home') }}">Find a stay <span aria-hidden="true">↗</span></a></div>
    </x-slot>

    <div class="dash-page">
        @if (session('success'))<div class="dash-alert dash-alert-success" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="dash-alert dash-alert-error" role="alert">{{ session('error') }}</div>@endif
        <section class="dash-welcome"><div><p class="dash-eyebrow">Your trips, together</p><h2>Every good getaway<br>starts <em>somewhere.</em></h2><p>Keep an eye on your requests and the places you’re looking forward to.</p></div><div class="dash-welcome-mark" aria-hidden="true">BH</div></section>

        <section class="dash-section" aria-labelledby="trips-title"><div class="dash-section-heading"><div><p class="dash-eyebrow">For your next chapter</p><h2 id="trips-title">Your stays</h2></div><a href="{{ route('home') }}">Explore homes <span aria-hidden="true">↗</span></a></div>
            @if ($myBookings->isNotEmpty())
                <div class="dash-list">@foreach ($myBookings as $booking)<article class="dash-booking"><div class="dash-booking-icon" aria-hidden="true">✳</div><div class="dash-booking-main"><h3>{{ $booking->flat->title }}</h3><p>{{ $booking->flat->neighborhood?->name ?? $booking->flat->address }} · {{ $booking->nights }} {{ $booking->nights === 1 ? 'night' : 'nights' }}</p></div><div class="dash-booking-dates"><span>{{ \Illuminate\Support\Carbon::parse($booking->start_date)->format('M j') }} – {{ \Illuminate\Support\Carbon::parse($booking->end_date)->format('M j, Y') }}</span><span class="status status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span></div><a class="dash-row-link" href="{{ route('bookings.show', $booking) }}">View request <span aria-hidden="true">→</span></a></article>@endforeach</div>
            @else
                <div class="dash-empty"><span aria-hidden="true">✳</span><div><h3>No stays booked yet</h3><p>When you send a booking request, you’ll find it here.</p></div><a class="button button-dark" href="{{ route('home') }}">Find your first stay</a></div>
            @endif
        </section>

        @if ($hostBookings->isNotEmpty())
            <section class="dash-section host-requests" aria-labelledby="host-requests-title"><div class="dash-section-heading"><div><p class="dash-eyebrow">Your place</p><h2 id="host-requests-title">Guest requests</h2></div></div><div class="dash-list">@foreach ($hostBookings as $booking)<article class="dash-booking"><div class="dash-booking-icon guest-icon" aria-hidden="true">{{ mb_substr($booking->user->name, 0, 1) }}</div><div class="dash-booking-main"><h3>{{ $booking->user->name }} <span>· {{ $booking->flat->title }}</span></h3><p>{{ $booking->guests }} {{ $booking->guests === 1 ? 'guest' : 'guests' }} · {{ $booking->nights }} nights</p></div><span class="status status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span><div class="dash-host-actions"><a href="{{ route('bookings.show', $booking) }}">Review <span aria-hidden="true">→</span></a>@if ($booking->status === 'pending')<form method="POST" action="{{ route('bookings.confirm', $booking) }}">@csrf @method('PATCH')<button type="submit">Accept</button></form><form method="POST" action="{{ route('bookings.refuse', $booking) }}">@csrf @method('PATCH')<button type="submit" class="refuse">Decline</button></form>@endif</div></article>@endforeach</div></section>
        @endif
    </div>
</x-app-layout>
