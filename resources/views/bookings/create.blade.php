<x-guest-layout>
    <div class="space-y-6">
        <div>
            <a href="{{ url('/') }}" class="text-sm font-medium text-gray-600 underline underline-offset-4 hover:text-gray-900">Back to homes</a>
            <h1 class="mt-4 text-2xl font-semibold text-gray-900">Request a stay</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $flat->title }} · {{ $flat->neighborhood?->name }}</p>
            <p class="mt-3 text-sm text-gray-700">${{ number_format((float) $flat->price_per_night, 2) }} per night · {{ $flat->min_nights }} night minimum · up to {{ $flat->max_guests }} guests</p>
        </div>

        @if (session('error'))
            <p role="alert" class="rounded-md bg-red-50 p-3 text-sm text-red-800">{{ session('error') }}</p>
        @endif

        <form method="POST" action="{{ route('bookings.store', $flat) }}" class="space-y-4">
            @csrf
            <div>
                <x-input-label for="arrival" value="Arrival" />
                <x-text-input id="arrival" name="arrival" type="date" class="mt-1 block w-full" :value="old('arrival')" min="{{ now()->toDateString() }}" required />
                <x-input-error :messages="$errors->get('arrival')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="departure" value="Departure" />
                <x-text-input id="departure" name="departure" type="date" class="mt-1 block w-full" :value="old('departure')" min="{{ now()->addDay()->toDateString() }}" required />
                <x-input-error :messages="$errors->get('departure')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="guests" value="Guests" />
                <x-text-input id="guests" name="guests" type="number" min="1" max="{{ $flat->max_guests }}" class="mt-1 block w-full" :value="old('guests', 1)" required />
                <x-input-error :messages="$errors->get('guests')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="message" value="Message to the host (optional)" />
                <textarea id="message" name="message" rows="3" maxlength="2000" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500">{{ old('message') }}</textarea>
                <x-input-error :messages="$errors->get('message')" class="mt-2" />
            </div>
            @guest
                <p class="text-sm text-gray-600">Please <a class="underline" href="{{ route('login') }}">sign in</a> to send this booking request.</p>
            @endguest
            <x-primary-button>Send booking request</x-primary-button>
        </form>
    </div>
</x-guest-layout>
