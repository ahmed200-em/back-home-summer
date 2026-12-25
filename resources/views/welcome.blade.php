<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Back Home — Stays that feel like yours</title>
    <meta name="description" content="Find a comfortable place to stay, with the details you need before you book.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="marketplace-page">
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}" aria-label="Back Home home">
            <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M4 15.5 16 5l12 10.5V27H4V15.5Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/><path d="M12 27v-8h8v8M4 15.5l12 10.8 12-10.8" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/></svg></span>
            <span>back<span class="brand-light">home</span></span>
        </a>
        <nav class="header-links" aria-label="Main navigation"><a href="#stays">Find a stay</a><a href="#how-it-works">How it works</a></nav>
        <div class="header-actions">
            @auth<a class="header-account" href="{{ route('dashboard') }}">My account</a>@else<a class="header-account" href="{{ route('login') }}">Log in</a><a class="button button-dark button-small" href="{{ route('register') }}">Join us</a>@endauth
        </div>
    </header>

    <main id="main">
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-line"></span> A little closer to home</p>
                <h1 id="hero-title">Find your place<br>by the <em>water.</em></h1>
                <p class="hero-description">Slow mornings, salty air, and a space that’s yours for a while. Find a stay that fits the way you want to travel.</p>
                <a class="text-link" href="#stays">Explore available stays <span aria-hidden="true">↘</span></a>
            </div>
            <div class="hero-art" aria-label="Illustration of a summer home overlooking the coast" role="img">
                <div class="hero-art-sun hero-float"></div><div class="hero-art-note"><span>Make room<br>for summer.</span><span class="note-spark" aria-hidden="true">✳</span></div>
                <div class="hero-horizon"></div><div class="hero-home"><div class="hero-roof"></div><div class="hero-house"><span></span><i></i></div><div class="hero-stairs"></div></div>
                <div class="hero-wave wave-one"></div><div class="hero-wave wave-two"></div><div class="hero-wave wave-three"></div>
                <div class="hero-art-caption">A slower kind of getaway <span>✳</span></div>
            </div>
            <div class="hero-side-note" aria-hidden="true">FIND YOUR<br>OWN RHYTHM</div>
        </section>

        <section class="search-wrap" aria-label="Search stays">
            <form class="search-bar" method="GET" action="{{ route('home') }}">
                <label class="search-field search-location" for="place"><span class="field-label">Where to?</span><input id="place" name="place" type="search" value="{{ $filters['place'] ?? '' }}" placeholder="Town or neighborhood" autocomplete="off"></label>
                <span class="search-divider" aria-hidden="true"></span>
                <label class="search-field search-guests" for="guests"><span class="field-label">Who’s coming?</span><select id="guests" name="guests"><option value="">Any group size</option>@foreach ([1, 2, 3, 4, 5, 6] as $count)<option value="{{ $count }}" @selected((string) ($filters['guests'] ?? '') === (string) $count)>{{ $count }} {{ $count === 1 ? 'guest' : 'guests' }}</option>@endforeach</select></label>
                <button class="button button-coral search-submit" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.3 4.3"/></svg><span>Search stays</span></button>
            </form>
        </section>

        <section class="intro-strip" aria-label="What you can find here"><p>Space to settle in.</p><span aria-hidden="true">✳</span><p>Room for your people.</p><span aria-hidden="true">✳</span><p>Time to get away.</p></section>

        <section id="stays" class="stays-section" aria-labelledby="stays-title">
            <div class="section-heading"><div><p class="eyebrow">A good place to begin</p><h2 id="stays-title">Stays for your <em>kind of summer.</em></h2></div><p class="section-side-copy">Browse real homes, then choose your dates to see the full price before you send a request.</p></div>
            @if ($flats->isNotEmpty())
                <div class="stay-grid">
                    @foreach ($flats as $flat)
                        @php($photo = $flat->photos->sortBy('position')->first())
                        <article class="stay-card">
                            <a class="stay-image" href="{{ route('bookings.create', $flat) }}" aria-label="View booking details for {{ $flat->title }}">
                                @if ($photo)<img src="{{ \Illuminate\Support\Facades\Storage::url($photo->path) }}" alt="Photo of {{ $flat->title }}" loading="lazy">@else<div class="stay-illustration" aria-hidden="true"><div class="stay-sun"></div><div class="stay-roof"></div><div class="stay-house"><span></span><i></i></div><div class="stay-water"></div></div>@endif
                                <span class="stay-tag">{{ $flat->min_nights }} night minimum</span>
                            </a>
                            <div class="stay-card-copy"><div class="stay-card-heading"><h3>{{ $flat->title }}</h3><span class="stay-guests">Up to {{ $flat->max_guests }}</span></div><p class="stay-location">{{ $flat->neighborhood?->name ?? $flat->address }}</p><div class="stay-card-bottom"><p><strong>${{ number_format((float) $flat->price_per_night, 0) }}</strong> <span>night</span></p><a href="{{ route('bookings.create', $flat) }}">See stay <span aria-hidden="true">↗</span></a></div></div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-stays"><span class="empty-spark" aria-hidden="true">✳</span><div><h3>{{ ($filters['place'] ?? '') || ($filters['guests'] ?? '') ? 'No stays match those filters yet.' : 'The first stays are on their way.' }}</h3><p>{{ ($filters['place'] ?? '') || ($filters['guests'] ?? '') ? 'Try another place or group size to see what’s available.' : 'When a host publishes a home, you’ll find it here. Try the search above once listings are available.' }}</p></div>@if (($filters['place'] ?? '') || ($filters['guests'] ?? ''))<a class="button button-outline" href="{{ route('home') }}">Clear search</a>@endif</div>
            @endif
        </section>

        <section class="promise-band" aria-label="Booking details"><div class="promise-mark" aria-hidden="true">✳</div><div><p class="eyebrow">No guesswork at checkout</p><h2>Know the details<br>before you <em>book.</em></h2></div><p class="promise-copy">See the nightly rate, cleaning fee, and any stay discount together. Send a request when the dates feel right.</p><a class="button button-light" href="#stays">Browse the stays</a></section>

        <section id="how-it-works" class="how-section" aria-labelledby="how-title"><div class="how-heading"><p class="eyebrow">A few simple steps</p><h2 id="how-title">From looking to <em>looking forward.</em></h2></div><div class="how-steps"><article><span class="step-number">01</span><h3>Find your place</h3><p>Search homes by neighborhood and the size of your group.</p></article><article><span class="step-number">02</span><h3>Pick your dates</h3><p>Choose arrival and departure, then review the full price.</p></article><article><span class="step-number">03</span><h3>Send a request</h3><p>Share a note with your host and follow your request in your account.</p></article></div></section>

        <section class="host-band" aria-labelledby="host-title"><div class="host-copy"><p class="eyebrow">For the ones who host</p><h2 id="host-title">Your place has a<br>story worth <em>sharing.</em></h2><p>Bring your home to Back Home. Host accounts are reviewed before they can publish a place.</p><a class="button button-dark" href="{{ route('register') }}">Create a host account <span aria-hidden="true">↗</span></a></div><div class="host-art" aria-hidden="true"><div class="host-sun"></div><div class="host-window"><span></span><span></span></div><div class="host-leaf leaf-a"></div><div class="host-leaf leaf-b"></div><div class="host-table"></div><div class="host-cup"></div></div></section>
    </main>

    <footer class="site-footer"><a class="brand footer-brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M4 15.5 16 5l12 10.5V27H4V15.5Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/><path d="M12 27v-8h8v8M4 15.5l12 10.8 12-10.8" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/></svg></span><span>back<span class="brand-light">home</span></span></a><p>Find a little more room to breathe.</p><div><a href="#stays">Find a stay</a><a href="{{ route('register') }}">Join Back Home</a></div><span class="footer-year">© {{ date('Y') }} Back Home</span></footer>
</body>
</html>
