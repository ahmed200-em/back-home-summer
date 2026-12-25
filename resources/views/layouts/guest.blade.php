<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Back Home') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="guest-page">
    <aside class="guest-story">
        <a class="brand" href="{{ route('home') }}" aria-label="Back Home home"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M4 15.5 16 5l12 10.5V27H4V15.5Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/><path d="M12 27v-8h8v8M4 15.5l12 10.8 12-10.8" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/></svg></span><span>back<span class="brand-light">home</span></span></a>
        <div class="guest-story-copy"><p class="eyebrow">A little closer to home</p><h1>Make room<br>for <em>summer.</em></h1><p>Find a place to slow down, settle in, and make a few good memories.</p></div>
        <p class="guest-story-foot">A good place changes the whole trip.</p>
    </aside>
    <main class="guest-content">
        <section class="guest-card">
            @if (request()->routeIs('login'))<h2>Welcome back</h2><p class="guest-intro">Sign in to pick up where you left off.</p>@endif
            @if (request()->routeIs('register'))<h2>Make yourself at home</h2><p class="guest-intro">Create an account to start planning your stay.</p>@endif
            {{ $slot }}
        </section>
    </main>
</body>
</html>
