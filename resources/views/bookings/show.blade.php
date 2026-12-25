<x-guest-layout>
    <div class="space-y-5">
        <p class="text-sm font-medium text-emerald-700">Booking request {{ ucfirst($booking->status) }}</p>
        <h1 class="text-2xl font-semibold text-gray-900">{{ $booking->flat->title }}</h1>
        <dl class="grid grid-cols-2 gap-4 text-sm">
            <div><dt class="text-gray-500">Arrival</dt><dd class="mt-1 font-medium">{{ $booking->start_date }}</dd></div>
            <div><dt class="text-gray-500">Departure</dt><dd class="mt-1 font-medium">{{ $booking->end_date }}</dd></div>
            <div><dt class="text-gray-500">Guests</dt><dd class="mt-1 font-medium">{{ $booking->guests }}</dd></div>
            <div><dt class="text-gray-500">Nights</dt><dd class="mt-1 font-medium">{{ $booking->nights }}</dd></div>
        </dl>
        <div class="border-t border-gray-200 pt-4 text-sm">
            <p class="flex justify-between"><span>Stay</span><span>${{ number_format((float) $booking->subtotal, 2) }}</span></p>
            <p class="mt-2 flex justify-between"><span>Cleaning</span><span>${{ number_format((float) $booking->cleaning_fee, 2) }}</span></p>
            <p class="mt-2 flex justify-between"><span>Discount</span><span>−${{ number_format((float) $booking->discount, 2) }}</span></p>
            <p class="mt-3 flex justify-between border-t border-gray-200 pt-3 text-base font-semibold"><span>Total</span><span>${{ number_format((float) $booking->total, 2) }}</span></p>
            <p class="mt-2 flex justify-between text-gray-600"><span>Deposit due</span><span>${{ number_format((float) $booking->deposit, 2) }}</span></p>
        </div>
        @if ($booking->user_id === auth()->id() && in_array($booking->status, ['pending', 'confirmed'], true))
            <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                @csrf
                @method('PATCH')
                <x-secondary-button>Cancel request</x-secondary-button>
            </form>
        @endif
        <a href="{{ url('/') }}" class="inline-block text-sm font-medium underline underline-offset-4">Return home</a>
    </div>
</x-guest-layout>
