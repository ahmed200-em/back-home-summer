<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Back Home — Stays that feel like yours</title>
    <meta name="description" content="Summer homes by the water, handed over by people who love them. See the full price — nightly rate, cleaning fee and stay discount — before you send a request.">
    <meta name="theme-color" content="#f1ece0">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|instrument-serif:400,400i" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/home.css', 'resources/js/home.js'])
    <script>
        (function () {
            var root = document.documentElement;
            root.classList.remove('no-js');
            root.classList.add('js');
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) root.classList.add('intro-done');
            window.__introTimer = window.setTimeout(function () {
                if (!root.classList.contains('intro-done')) root.classList.add('intro-failsafe');
            }, 3600);
        })();
    </script>
</head>
<body class="home">
    <a class="skip-link" href="#main">Skip to content</a>
    <div class="page-grain" aria-hidden="true"></div>

    <header class="home-nav" data-home-nav>
        <div class="home-nav-start">
            <a class="home-brand" href="{{ route('home') }}" aria-label="Back Home home">
                <svg class="home-brand-mark" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M3 11.5 12 4l9 7.5V20h-6.2v-5.4H9.2V20H3v-8.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                </svg>
                <span>back<span class="home-brand-light">home</span></span>
            </a>
            <nav class="home-links" aria-label="Main navigation">
                <a href="#stays">Stays</a>
                <a href="#how-it-works">How it works</a>
                <a href="#hosts">Hosts</a>
            </nav>
        </div>
        <div class="home-nav-end">
            @auth
                <a class="home-login" href="{{ route('dashboard') }}">My account</a>
            @else
                <a class="home-login" href="{{ route('login') }}">Log in</a>
                <a class="home-join" href="{{ route('register') }}">Join us</a>
            @endauth
            <button class="home-burger" type="button" aria-controls="home-menu" aria-expanded="false" aria-label="Open menu">
                <span></span><span></span>
            </button>
        </div>
    </header>

    <div class="home-menu" id="home-menu">
        <nav class="home-menu-links" aria-label="Mobile navigation">
            <a href="#stays" style="--i:0">Stays</a>
            <a href="#how-it-works" style="--i:1">How it works</a>
            <a href="#hosts" style="--i:2">Hosts</a>
            @auth
                <a href="{{ route('dashboard') }}" style="--i:3">My account</a>
            @else
                <a href="{{ route('login') }}" style="--i:3">Log in</a>
                <a class="home-menu-cta" href="{{ route('register') }}" style="--i:4">Join Back Home <span aria-hidden="true">↗</span></a>
            @endauth
        </nav>
    </div>

    <main id="main">
        <section class="home-hero" aria-labelledby="hero-title">
            <div class="home-paper" aria-hidden="true">
                <svg viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" focusable="false">
                    <path d="M-120 860 C200 780 360 860 580 690 C800 520 900 430 1120 300 C1340 170 1500 120 1620 40" stroke-width="2.4" opacity=".7"/>
                    <path d="M-160 560 C140 560 320 620 520 500 C740 370 860 300 1080 200 C1280 110 1420 40 1540 -60" stroke-width="1.6" opacity=".6"/>
                    <path d="M-140 700 C120 660 280 700 480 580 C700 448 860 430 1040 330 C1240 220 1360 160 1620 100" stroke-width="3.2" opacity=".8"/>
                    <path d="M60 980 C220 820 420 780 640 650 C860 520 1000 500 1180 380 C1360 260 1480 240 1620 180" stroke-width="1.4" opacity=".55"/>
                    <path d="M-200 380 C100 420 300 460 520 380 C760 292 900 230 1120 140 C1300 68 1420 20 1560 -60" stroke-width="2.8" opacity=".65"/>
                    <path d="M180 940 C320 800 520 760 720 620 C900 496 1060 470 1240 360 C1400 262 1500 200 1640 120" stroke-width="3.9" opacity=".85"/>
                    <path d="M-100 260 C160 300 360 330 560 270 C780 204 940 150 1140 80 C1320 18 1440 -20 1580 -80" stroke-width="1.2" opacity=".55"/>
                    <path d="M-160 640 C140 600 300 640 500 530 C720 408 880 390 1060 290 C1260 180 1380 120 1620 80" stroke-width="2" opacity=".6"/>
                    <path d="M240 1020 C380 860 560 820 760 690 C960 560 1100 540 1280 430 C1440 332 1540 280 1700 200" stroke-width="1.8" opacity=".6"/>
                    <path d="M-120 480 C180 470 340 500 540 410 C760 310 920 270 1120 180 C1310 95 1440 44 1580 -30" stroke-width="3" opacity=".7"/>
                    <path d="M420 1040 C520 880 680 850 860 730 C1040 610 1180 600 1340 500 C1480 412 1580 360 1720 290" stroke-width="2.2" opacity=".65"/>
                    <path d="M-200 180 C80 240 280 260 480 210 C700 154 860 110 1060 46 C1240 -12 1380 -50 1520 -110" stroke-width="1.5" opacity=".55"/>
                    <path d="M-80 1000 C140 860 320 830 520 710 C740 578 900 560 1080 450 C1260 340 1400 300 1600 220" stroke-width="2.6" opacity=".6"/>
                    <path d="M320 920 C460 790 640 750 820 630 C1000 510 1160 490 1340 390 C1500 300 1600 250 1760 180" stroke-width="1.3" opacity=".55"/>
                    <path d="M-180 320 C120 340 320 360 520 300 C740 234 900 190 1100 120 C1300 50 1440 10 1600 -50" stroke-width="2" opacity=".6"/>
                </svg>
            </div>

            <div class="home-stage">
                <p class="home-kicker"><span class="home-kicker-dot" aria-hidden="true"></span>A little closer to home</p>
                <h1 id="hero-title" class="home-word">
                    <span class="home-sr">Back Home — find a stay that feels like yours</span>
                    <span class="home-word-a" aria-hidden="true">HO</span>
                    <span class="home-pill" data-hero-pill>
                        <video class="home-pill-video" data-hero-video muted loop playsinline autoplay preload="auto" tabindex="-1" aria-hidden="true" poster="{{ asset('images/villa-poster.jpg') }}">
                            <source src="https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261021_070759_ec595775-20ba-4996-9c51-acfd118c3577.mp4" type="video/mp4">
                        </video>
                        <span class="home-pill-line" aria-hidden="true"></span>
                        <span class="home-pill-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                                <circle cx="12" cy="12" r="4.2"/>
                                <path d="M12 2.6v2.2M12 19.2v2.2M2.6 12h2.2M19.2 12h2.2M5.4 5.4l1.5 1.5M17.1 17.1l1.5 1.5M18.6 5.4l-1.5 1.5M6.9 17.1l-1.5 1.5"/>
                            </svg>
                        </span>
                        <button type="button" class="home-pill-toggle" data-hero-toggle aria-label="Pause the film">
                            <svg class="icon-pause" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6.5" y="5" width="4" height="14" rx="1.2"/><rect x="13.5" y="5" width="4" height="14" rx="1.2"/></svg>
                            <svg class="icon-play" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.4v13.2a.8.8 0 0 0 1.22.68l10.4-6.6a.8.8 0 0 0 0-1.36L9.22 4.72A.8.8 0 0 0 8 5.4Z"/></svg>
                        </button>
                    </span>
                    <span class="home-word-b" aria-hidden="true">ME</span>
                </h1>
            </div>

            <div class="home-hero-foot">
                <p class="home-lede"><span class="home-drop" aria-hidden="true">B</span>ack Home is a small marketplace of summer places — houses by the water, handed over by the people who love them. Find a town, pick your dates, and settle into a slower kind of morning.</p>
                <div class="home-hero-actions">
                    <span class="home-rule" data-hero-rule aria-hidden="true"></span>
                    <a class="home-cta" href="#stays">Find a stay <span class="home-cta-arrow" aria-hidden="true">↘</span></a>
                </div>
            </div>
        </section>

        <section id="stays" class="home-stays" aria-labelledby="stays-title">
            <div class="home-search-wrap" data-reveal style="--y:24px">
                <form class="home-search" method="GET" action="{{ route('home') }}#stays" role="search">
                    <label class="home-field" for="place">
                        <span class="home-field-label">Where to?</span>
                        <input id="place" name="place" type="search" value="{{ $filters['place'] ?? '' }}" placeholder="Town or neighborhood" autocomplete="off">
                    </label>
                    <span class="home-search-divider" aria-hidden="true"></span>
                    <label class="home-field home-field-guests" for="guests">
                        <span class="home-field-label">Who’s coming?</span>
                        <select id="guests" name="guests">
                            <option value="">Any group size</option>
                            @foreach ([1, 2, 3, 4, 5, 6] as $count)
                                <option value="{{ $count }}" @selected((string) ($filters['guests'] ?? '') === (string) $count)>{{ $count }} {{ $count === 1 ? 'guest' : 'guests' }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="home-search-submit" type="submit">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.6"/><path d="m16 16 4.4 4.4"/></svg>
                        <span>Search stays</span>
                    </button>
                </form>
            </div>

            <div class="home-section-head">
                <div>
                    <p class="home-eyebrow"><span class="home-eyebrow-line" aria-hidden="true"></span>A good place to begin</p>
                    <h2 id="stays-title" class="home-h2">Stays for your <em>kind of summer.</em></h2>
                </div>
                <p class="home-side-copy">Real homes, real hosts. Choose your dates to see the full price — fees and discounts included — before you send a request.</p>
            </div>

            @if ($flats->isNotEmpty())
                <div class="home-grid" data-stagger="90" data-stagger-base="60">
                    @foreach ($flats as $flat)
                        @php($photo = $flat->photos->sortBy('position')->first())
                        <article class="home-card" data-reveal style="--y:36px;--dur:.8s">
                            <a class="home-card-media" href="{{ route('bookings.create', $flat) }}" aria-label="View dates for {{ $flat->title }}">
                                @if ($photo)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($photo->path) }}" alt="Photo of {{ $flat->title }}" loading="lazy">
                                @else
                                    <span class="home-card-fallback" aria-hidden="true">
                                        <span class="home-fb-sun"></span>
                                        <span class="home-fb-hill"></span>
                                        <span class="home-fb-house"><i></i><i></i></span>
                                        <span class="home-fb-water"></span>
                                    </span>
                                @endif
                                <span class="home-card-tag">{{ $flat->min_nights }} {{ $flat->min_nights === 1 ? 'night' : 'nights' }} minimum</span>
                            </a>
                            <div class="home-card-copy">
                                <div class="home-card-top">
                                    <h3>{{ $flat->title }}</h3>
                                    <span class="home-card-guests">Up to {{ $flat->max_guests }}</span>
                                </div>
                                <p class="home-card-loc">{{ $flat->neighborhood?->name ?? $flat->address }}</p>
                                <div class="home-card-bottom">
                                    <p class="home-card-price"><strong>${{ number_format((float) $flat->price_per_night, 0) }}</strong><span>/ night</span></p>
                                    <a class="home-card-link" href="{{ route('bookings.create', $flat) }}">See stay <span aria-hidden="true">↗</span></a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="home-empty" data-reveal>
                    <span class="home-empty-mark" aria-hidden="true">✳</span>
                    <div>
                        <h3>{{ ($filters['place'] ?? '') || ($filters['guests'] ?? '') ? 'No stays match those filters yet.' : 'The first stays are on their way.' }}</h3>
                        <p>{{ ($filters['place'] ?? '') || ($filters['guests'] ?? '') ? 'Try another place or group size to see what’s available.' : 'When a host publishes a home, you’ll find it here. Try the search above once listings are available.' }}</p>
                    </div>
                    @if (($filters['place'] ?? '') || ($filters['guests'] ?? ''))
                        <a class="home-empty-clear" href="{{ route('home') }}">Clear search</a>
                    @endif
                </div>
            @endif
        </section>

        <section class="home-promise" aria-labelledby="promise-title">
            <div class="home-promise-inner">
                <div class="home-promise-mark" aria-hidden="true">✳</div>
                <div class="home-promise-head">
                    <p class="home-eyebrow home-eyebrow-dark"><span class="home-eyebrow-line" aria-hidden="true"></span>No guesswork at checkout</p>
                    <h2 id="promise-title" class="home-h2">Know the details <em>before you book.</em></h2>
                </div>
                <div class="home-promise-body" data-reveal style="--y:26px">
                    <p>The nightly rate, the cleaning fee and any stay discount — 10% off a week or more, 20% off a month — sit together in one total before you send a request. A 30% deposit holds your dates.</p>
                    <a class="home-cta home-cta-paper" href="#stays">Browse the stays <span class="home-cta-arrow" aria-hidden="true">↗</span></a>
                </div>
            </div>
        </section>

        <section id="how-it-works" class="home-how" aria-labelledby="how-title">
            <div class="home-how-inner">
                <div class="home-section-head">
                    <div>
                        <p class="home-eyebrow"><span class="home-eyebrow-line" aria-hidden="true"></span>A few simple steps</p>
                        <h2 id="how-title" class="home-h2">From looking to <em>looking forward.</em></h2>
                    </div>
                </div>
                <ol class="home-steps" data-stagger="120" data-stagger-base="100">
                    <li data-reveal style="--y:30px">
                        <span class="home-step-num" aria-hidden="true">01</span>
                        <h3>Find your place</h3>
                        <p>Search homes by neighborhood and the size of your group.</p>
                    </li>
                    <li data-reveal style="--y:30px">
                        <span class="home-step-num" aria-hidden="true">02</span>
                        <h3>Pick your dates</h3>
                        <p>Choose arrival and departure, then review the full price.</p>
                    </li>
                    <li data-reveal style="--y:30px">
                        <span class="home-step-num" aria-hidden="true">03</span>
                        <h3>Send a request</h3>
                        <p>Share a note with your host and follow your request from your account.</p>
                    </li>
                </ol>
            </div>
        </section>

        <section id="hosts" class="home-host" aria-labelledby="host-title">
            <div class="home-host-panel" data-reveal style="--y:30px">
                <div class="home-host-copy">
                    <p class="home-eyebrow"><span class="home-eyebrow-line" aria-hidden="true"></span>For the ones who host</p>
                    <h2 id="host-title" class="home-h2">Your place has a <em>story worth sharing.</em></h2>
                    <p class="home-host-lede">Bring your home to Back Home. Host accounts are reviewed before they can publish a place — quality over quantity, every time.</p>
                    <a class="home-cta" href="{{ route('register') }}">Create a host account <span class="home-cta-arrow" aria-hidden="true">↗</span></a>
                </div>
                <div class="home-host-art" aria-hidden="true">
                    <span class="home-host-word">welcome<br>home.</span>
                </div>
            </div>
        </section>
    </main>

    <footer class="home-footer">
        <div class="home-footer-brand">
            <a class="home-brand" href="{{ route('home') }}" aria-label="Back Home home">
                <svg class="home-brand-mark" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M3 11.5 12 4l9 7.5V20h-6.2v-5.4H9.2V20H3v-8.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                </svg>
                <span>back<span class="home-brand-light">home</span></span>
            </a>
            <p>Find a little more room to breathe.</p>
        </div>
        <nav class="home-footer-links" aria-label="Footer">
            <a href="#stays">Find a stay</a>
            <a href="#how-it-works">How it works</a>
            <a href="#hosts">Host a place</a>
            @auth
                <a href="{{ route('dashboard') }}">My account</a>
            @else
                <a href="{{ route('login') }}">Log in</a>
            @endauth
        </nav>
        <p class="home-footer-year">© {{ date('Y') }} Back Home</p>
    </footer>

    <script>
        document.querySelectorAll('[data-stagger]').forEach(function (group) {
            var step = +group.dataset.stagger, base = +(group.dataset.staggerBase || 0);
            group.querySelectorAll('[data-reveal]').forEach(function (el, i) { el.style.setProperty('--d', (base + i * step) + 'ms'); });
        });
    </script>
</body>
</html>
