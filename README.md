<div align="center">

# Back Home

**Stays that feel like yours.**

A small marketplace of summer homes by the water — houses handed over by the people who love them. Guests find a town, pick their dates, see the full price (nightly rate, cleaning fee and stay discount) before sending a request, and hosts accept or decline from their dashboard.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-%E2%89%A58.2-777BB4?logo=php&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-7-646CFF?logo=vite&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?logo=tailwindcss&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3-8BC0D0?logo=alpinedotjs&logoColor=white)

</div>

## Hero preview

<table>
  <tr>
    <td align="center" width="72%">
      <a href="docs/screenshots/hero-desktop.png"><img src="docs/screenshots/hero-desktop.png" alt="Back Home home page hero on desktop: the word HOME split around a pill-shaped film window showing a villa at sunset" width="740"></a>
      <br><sub><b>Desktop</b> · 1440 × 900 · <code>docs/screenshots/hero-desktop.png</code></sub>
    </td>
    <td align="center" width="28%">
      <a href="docs/screenshots/hero-mobile.png"><img src="docs/screenshots/hero-mobile.png" alt="Back Home home page hero on a phone: HO, the film pill and ME stacked vertically" width="230"></a>
      <br><sub><b>Mobile</b> · 390 × 844 · <code>docs/screenshots/hero-mobile.png</code></sub>
    </td>
  </tr>
</table>

> **Swap the screenshots:** overwrite `docs/screenshots/hero-desktop.png` (1440 × 900) and `docs/screenshots/hero-mobile.png` (390 × 844) with your own captures — the README picks them up automatically.

## Contents

- [Overview](#overview)
- [Features](#features)
- [Tech stack](#tech-stack)
- [Getting started](#getting-started)
- [Environment variables](#environment-variables)
- [Routes](#routes)
- [Domain rules](#domain-rules)
- [Database schema](#database-schema)
- [Front end](#front-end)
- [Project structure](#project-structure)
- [Testing](#testing)
- [Known limitations and roadmap](#known-limitations-and-roadmap)
- [Credits](#credits)

## Overview

Back Home is a request-to-book marketplace for holiday homes. A stay is never booked instantly: a guest sends a request, the host accepts or declines it, and a 30% deposit holds the dates.

What you can do today:

- **Browse** published stays on the home page and search by town / neighbourhood and group size — the search is a plain `GET` form, so results are bookmarkable.
- **Request a stay** by choosing arrival, departure and number of guests. The server validates dates, the minimum stay, availability and group size, then stores the booking with a full price snapshot and a deposit payment record.
- **Review the price** before sending: nightly total, cleaning fee, stay discount, grand total and the 30% deposit are stored on the booking and shown on the request summary.
- **Manage trips** from the dashboard as a guest (your stays, cancel free until 14 days before arrival) or as a host (incoming requests with Accept / Decline).
- **Sign up as a guest or a host.** Guest accounts are active immediately; host accounts wait on a pending-approval page.

## Features

- **Signature hero** — the word HOME is split around a pill-shaped film window that opens itself on load (hairline → slit → circle → pill), with paper S-curves, a staggered nav, rule and CTA. Clicking the pill replays the intro; the pill has its own play/pause control; `prefers-reduced-motion` is respected.
- **Search** — place (matches title, address or neighbourhood name) and group size (`max_guests ≥ guests`), newest published stays first, up to 8 cards.
- **Bento stay grid** — 7/5 column rhythm on desktop, single column on phones, photo or an illustrated sunset fallback when a listing has no photo, plus a minimum-nights tag, location, nightly rate and guest cap.
- **Honest pricing** — one place computes the price (`Flat::calculatePrice`), and the page copy repeats the same rules: 10% off 7+ nights, 20% off 28+ nights, 30% deposit.
- **Booking safeguards** — overlap checks against pending/confirmed bookings and blocked dates, minimum-night validation, database transaction around booking + payment creation.
- **Role-aware accounts** — guest/host registration, sign-in, password reset, profile editing and account deletion (Laravel Breeze), plus a pending-approval screen for hosts.
- **Accessible by default** — skip link, visible `:focus-visible` rings, labelled controls, `inert` mobile menu overlay, reduced-motion fallbacks, semantic landmarks.

## Tech stack

| Layer | Choice |
| --- | --- |
| Language / runtime | PHP ≥ 8.2 (Laravel 12) |
| Authentication scaffold | Laravel Breeze (Blade stack) |
| Database | SQLite by default; any Laravel-supported driver works |
| Server-side rendering | Blade templates + Blade components |
| Styling | Tailwind CSS 3 (`@tailwindcss/forms`) for inner pages, hand-written `home.css` for the home page |
| Client-side JS | Alpine.js 3 (account nav), vanilla ES modules for the home page, Axios bootstrap |
| Build tool | Vite 7 with `laravel-vite-plugin` 2 |
| Fonts (home page) | Inter and Instrument Serif via `fonts.bunny.net` |
| Tests | PHPUnit 11 |

## Getting started

### Requirements

- PHP **8.2+** with the `pdo_sqlite` (or your database's) extension and the usual Laravel extensions
- [Composer](https://getcomposer.org/) 2
- Node.js **20.19+** and npm (Vite 7 requirement)

### Installation

```bash
git clone https://github.com/ahmed200-em/back-home-summer.git
cd back-home-summer

# 1. PHP dependencies
composer install

# 2. Environment
cp .env.example .env            # Windows: copy .env.example .env
# open .env and set APP_NAME="Back Home" (optional, used in outgoing mail)
php artisan key:generate

# 3. Database (SQLite by default)
touch database/database.sqlite  # Windows PowerShell: New-Item database/database.sqlite
php artisan migrate

# 4. Public storage link for listing photos
php artisan storage:link

# 5. Front-end assets
npm install
npm run build                   # or `npm run dev` while developing
```

`composer run setup` runs the dependency install, `.env` copy, key generation, migrations, `npm install` and `npm run build` in one go. It does not create the SQLite file or run the storage link, so run `touch database/database.sqlite` and `php artisan storage:link` yourself (see the manual steps above).

### Running the app

```bash
# everything at once: PHP server, queue listener, log tail, Vite dev server
composer run dev

# or run pieces separately
php artisan serve               # http://127.0.0.1:8000
npm run dev                     # Vite with hot reload (keep `npm run build` for production)
```

Open **http://127.0.0.1:8000**. With an empty database the home page shows its empty state ("The first stays are on their way.") until at least one published flat exists — see [Demo data](#demo-data).

### Demo data

`DatabaseSeeder` is intentionally a stub, so create a host, a neighbourhood and a stay by hand:

```bash
php artisan tinker
```

```php
use App\Models\{Flat, Neighborhood, Photo, User};

$host = User::create([
    'name' => 'Mara Bellini',
    'email' => 'host@example.com',
    'password' => 'password',      // hashed by the model cast
    'role' => 'owner',
    'is_approved' => true,         // hosts created by hand skip /pending
]);

$area = Neighborhood::create(['name' => 'Old Harbour', 'beach_distance_km' => 0.4]);

$flat = Flat::create([
    'user_id' => $host->id,
    'neighborhood_id' => $area->id,
    'title' => 'Harbour Cottage',
    'address' => '9 Quay Street',
    'rooms' => 2, 'beds' => 2, 'bathrooms' => 1, 'max_guests' => 3,
    'price_per_night' => 185, 'cleaning_fee' => 45, 'min_nights' => 3,
    'is_published' => true,
]);

// optional photo: drop the file in storage/app/public/photos/ first
Photo::create(['flat_id' => $flat->id, 'path' => 'photos/harbour-cottage.jpg', 'position' => 1]);
```

Listings without a photo automatically get the illustrated fallback card.

## Environment variables

The values that matter for this app, taken from `.env.example`:

| Variable | Default | Purpose |
| --- | --- | --- |
| `APP_NAME` | `Laravel` | Application name used in mail; set it to `Back Home` |
| `APP_URL` | `http://localhost` | Base URL used when building `/storage/...` photo links |
| `DB_CONNECTION` | `sqlite` | Uses `database/database.sqlite` while `DB_DATABASE` is blank; switch to MySQL/PostgreSQL and uncomment the `DB_*` lines if you prefer |
| `SESSION_DRIVER` | `database` | Stored in the `sessions` table |
| `CACHE_STORE` | `database` | Used by login throttling; needs the `cache` / `cache_locks` tables (included in the migrations) |
| `QUEUE_CONNECTION` | `database` | `jobs`-family tables exist; nothing is queued yet |
| `MAIL_MAILER` | `log` | Password-reset and verification mails are written to `storage/logs/laravel.log` |
| `FILESYSTEM_DISK` | `local` | Listing photos are referenced with `Storage::url()` and served from `storage/app/public` via the `public/storage` symlink |

## Routes

All routes registered by `routes/web.php`, `routes/auth.php` and `bootstrap/app.php` (27 application routes plus the `/up` health check). Print the live list at any time with `php artisan route:list --except-vendor`.

### Public

| Method | URI | Name | Handler | Notes |
| --- | --- | --- | --- | --- |
| `GET`, `HEAD` | `/` | `home` | `HomeController` (invokable) | Home page + search. Query params: `place` (string, ≤ 100), `guests` (integer, 1–50) |
| `GET`, `HEAD` | `/flats/{flat}/book` | `bookings.create` | `BookingController@create` | Request form for a stay; guests see a "please sign in" hint |

### Bookings

| Method | URI | Name | Handler | Access / middleware |
| --- | --- | --- | --- | --- |
| `POST` | `/flats/{flat}/book` | `bookings.store` | `BookingController@store` | `auth` |
| `GET`, `HEAD` | `/bookings/{booking}` | `bookings.show` | `BookingController@show` | `auth` — requesting guest or owner of the flat, otherwise `403` |
| `PATCH` | `/bookings/{booking}/confirm` | `bookings.confirm` | `BookingController@confirm` | `auth` — owner of the flat, `pending` bookings only (`409` otherwise) |
| `PATCH` | `/bookings/{booking}/refuse` | `bookings.refuse` | `BookingController@refuse` | `auth` — owner of the flat, `pending` bookings only (`409` otherwise) |
| `PATCH` | `/bookings/{booking}/cancel` | `bookings.cancel` | `BookingController@cancel` | `auth` — requesting guest, `pending` or `confirmed`, free until 14 days before arrival |

### Account (signed in)

| Method | URI | Name | Handler | Notes |
| --- | --- | --- | --- | --- |
| `GET`, `HEAD` | `/dashboard` | `dashboard` | `DashboardController` | "Your stays" (latest 6 requests) and "Guest requests" (latest 8 requests on flats the user owns) |
| `GET`, `HEAD` | `/profile` | `profile.edit` | `ProfileController@edit` | Profile information, password, delete account |
| `PATCH` | `/profile` | `profile.update` | `ProfileController@update` | Update name and email |
| `DELETE` | `/profile` | `profile.destroy` | `ProfileController@destroy` | Delete account (password required) |
| `GET`, `HEAD` | `/pending` | `pending` | `view: auth.pending` | Host account awaiting approval |

### Authentication — guests only (`guest` middleware)

| Method | URI | Name | Handler |
| --- | --- | --- | --- |
| `GET`, `HEAD` | `/register` | `register` | `RegisteredUserController@create` |
| `POST` | `/register` | — | `RegisteredUserController@store` |
| `GET`, `HEAD` | `/login` | `login` | `AuthenticatedSessionController@create` |
| `POST` | `/login` | — | `AuthenticatedSessionController@store` |
| `GET`, `HEAD` | `/forgot-password` | `password.request` | `PasswordResetLinkController@create` |
| `POST` | `/forgot-password` | `password.email` | `PasswordResetLinkController@store` |
| `GET`, `HEAD` | `/reset-password/{token}` | `password.reset` | `NewPasswordController@create` |
| `POST` | `/reset-password` | `password.store` | `NewPasswordController@store` |

### Authentication — signed in (`auth` middleware)

| Method | URI | Name | Handler | Extra middleware |
| --- | --- | --- | --- | --- |
| `POST` | `/logout` | `logout` | `AuthenticatedSessionController@destroy` | |
| `GET`, `HEAD` | `/verify-email` | `verification.notice` | `EmailVerificationPromptController` | |
| `GET`, `HEAD` | `/verify-email/{id}/{hash}` | `verification.verify` | `VerifyEmailController` | `signed`, `throttle:6,1` |
| `POST` | `/email/verification-notification` | `verification.send` | `EmailVerificationNotificationController@store` | `throttle:6,1` |
| `GET`, `HEAD` | `/confirm-password` | `password.confirm` | `ConfirmablePasswordController@show` | |
| `POST` | `/confirm-password` | — | `ConfirmablePasswordController@store` | |
| `PUT` | `/password` | `password.update` | `PasswordController@update` | |

### Utility

| Method | URI | Name | Handler |
| --- | --- | --- | --- |
| `GET`, `HEAD` | `/up` | — | Laravel health check (configured in `bootstrap/app.php`) |

> The email-verification routes are part of the Breeze scaffold. `User` does not implement `MustVerifyEmail`, so verification is available but not enforced.

## Domain rules

### Pricing

Implemented in `Flat::calculatePrice($start, $end)`:

1. Walk the stay **night by night** (arrival included, departure excluded). Each night costs `price_per_night`, unless it falls inside a `price_periods` row for that flat (`start_date ≤ night < end_date`), in which case the period price applies.
2. `subtotal` = sum of the nightly prices. `cleaning_fee` is added once.
3. `discount` is the **single biggest** stay discount, applied to the subtotal only (never stacked):
   - **20%** for 28 nights or more
   - **10%** for 7 nights or more
   - nothing below 7 nights
4. `total = subtotal + cleaning_fee − discount`
5. `deposit = round(total × 0.30)` — the 30% that holds the dates.

Example — $200/night, $60 cleaning fee, 7 nights: subtotal $1,400, discount $140, total $1,320, deposit $396.

The home page pricing band repeats these figures (10% off a week or more, 20% off a month or more, 30% deposit). If you change the numbers in `Flat::calculatePrice`, update the home page copy in `resources/views/welcome.blade.php` as well. The nightly rate shown on cards is `price_per_night` and does not include fees or period overrides.

### Availability

`Flat::isAvailable($start, $end)` returns `false` when either of these overlaps the requested stay:

- a booking on the flat with status `pending` or `confirmed`
- a `blocked_dates` row for the flat

Overlap rule: `existing.start_date < requested.departure AND existing.end_date > requested.arrival`. On top of that, `BookingController@store` rejects stays shorter than `flats.min_nights` (validation error on the `departure` field) and groups larger than `flats.max_guests`.

### Booking lifecycle

```mermaid
stateDiagram-v2
    [*] --> pending: guest sends request
    pending --> confirmed: host accepts
    pending --> refused: host declines
    pending --> cancelled: guest cancels
    confirmed --> cancelled: guest cancels (14+ days before arrival)
    confirmed --> completed: not automated yet
```

| Step | Who | What happens |
| --- | --- | --- |
| Send request (`POST /flats/{flat}/book`) | Signed-in guest | Inside one database transaction: a `bookings` row is created with status `pending` and a price snapshot (`subtotal`, `cleaning_fee`, `discount`, `total`, `deposit`), and a `payments` row is created for the deposit (`type = deposit`, `method = cash`, `paid_at = null`). The guest is redirected to the request summary. |
| Accept / Decline (`PATCH /bookings/{booking}/confirm` · `refuse`) | Host who owns the flat | Only allowed while the booking is `pending`; moves it to `confirmed` or `refused`. |
| Cancel (`PATCH /bookings/{booking}/cancel`) | Guest who made the booking | Only allowed while `pending` or `confirmed`, and only until 14 days before arrival — later attempts return an error message and leave the booking untouched. Moves it to `cancelled`. |
| Completed | — | `completed` exists in the status enum but nothing sets it automatically yet. |

### Accounts and roles

`users.role` is one of `admin`, `owner`, `client`; `users.is_approved` defaults to `true`.

- **Guest (`client`)** — selected as "Looking for a place" on the registration form. Approved immediately and redirected to the home page.
- **Host (`owner`)** — selected as "Listing a place". Registered with `is_approved = false` and redirected to `/pending` ("Your account is pending approval").
- **Admin (`admin`)** — cannot be created from the public registration form; the controller only accepts `client` or `owner`.
- Approving a host is not exposed in a UI yet: set `is_approved = true` on the user (Tinker, a console command, or your own admin screen).

## Database schema

```mermaid
erDiagram
    users ||--o{ flats : owns
    users ||--o{ bookings : requests
    users ||--o{ reviews : writes
    users }o--o{ flats : "favorites (pivot)"
    neighborhoods ||--o{ flats : groups
    flats ||--o{ photos : has
    flats ||--o{ price_periods : has
    flats ||--o{ blocked_dates : has
    flats ||--o{ bookings : receives
    flats }o--o{ amenities : "amenity_flat (pivot)"
    bookings ||--o| payments : "deposit / balance"
    bookings ||--o| reviews : "reviewed by"
```

| Table | Purpose | Notable columns |
| --- | --- | --- |
| `users` | Guests, hosts, admins | `role` (`admin`/`owner`/`client`), `is_approved`, `phone`, `country`, `photo`, `proof_document` |
| `neighborhoods` | Areas a stay belongs to | `name`, `description`, `beach_distance_km`, `photo` |
| `flats` | Listings owned by a host | `user_id`, `neighborhood_id`, `title`, `description`, `address`, `rooms`, `beds`, `bathrooms`, `max_guests`, `price_per_night`, `cleaning_fee`, `min_nights`, `is_published` |
| `photos` | Listing gallery, ordered by `position` | `flat_id`, `path`, `position` |
| `amenities` / `amenity_flat` | Amenity catalogue and its pivot | `name` |
| `price_periods` | Seasonal nightly price overrides | `flat_id`, `start_date`, `end_date`, `price_per_night` |
| `blocked_dates` | Dates a host keeps off the calendar | `flat_id`, `start_date`, `end_date`, `reason` |
| `bookings` | Stay requests with a frozen price breakdown | `flat_id`, `user_id`, `start_date`, `end_date`, `guests`, `nights`, `subtotal`, `cleaning_fee`, `discount`, `total`, `deposit`, `message`, `status` |
| `payments` | Deposit / balance records | `booking_id`, `amount`, `type` (`deposit`/`balance`), `method` (`cash`/`transfer`/`card`), `paid_at` |
| `reviews` | One review per booking per user | `booking_id`, `user_id`, `rating` (1–5), `comment`, `owner_reply` |
| `favorites` | Saved stays (pivot) | `user_id`, `flat_id` |

Framework tables created by the migrations: `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`. Foreign keys cascade on delete, and `amenity_flat` / `favorites` use composite primary keys.

## Front end

### Home page anatomy

`resources/views/welcome.blade.php` + `resources/css/home.css` + `resources/js/home.js`.

| Section | Anchor | What it does |
| --- | --- | --- |
| Hero | — | Kicker, the `HO ● ME` headline with the film pill, drop-cap lede, rule and "Find a stay" CTA |
| Stays | `#stays` | Pill search form (`place`, `guests`), section heading, bento grid of up to 8 published stays, filter-aware empty state |
| Pricing band | — | Dark sheet: "Know the details before you book." with the discount + deposit rules and "Browse the stays" |
| How it works | `#how-it-works` | Three numbered steps on a paper sheet |
| Hosts | `#hosts` | Host panel with "Create a host account" → `route('register')` |
| Footer | — | Brand, anchor links, auth-aware account link, copyright year |

### Design tokens

Defined in `:root` inside `resources/css/home.css`:

| Token | Value | Role |
| --- | --- | --- |
| `--paper` / `--paper-hi` | `#f1ece0` / `#fbf8f1` | Page canvas and raised surfaces |
| `--ink-2` | `#1c1a16` | Primary text and dark pills |
| `--muted-2` | `#665f52` | Secondary text |
| `--hair` | `#b9b2a3` | Hairline rules and the intro hairline |
| `--sunset` | `#c05a32` | The single accent: serif italics, drop cap, arrows, focus ring |
| `--sun` | `#e0a04a` | Warm highlight on the dark sheet |
| `--dark` / `--dark-muted` | `#1b1916` / `#b6ae9f` | Dark pricing sheet and its muted text |

Inter (400–800) handles UI and display text; Instrument Serif (italic) handles emphasis words (`<em>` in headings), the host panel lettering and the "Join Back Home" menu CTA.

### Hero motion

- The `<h1>` is the word **HOME** split as `HO` + a pill-shaped `<video>` + `ME`. On load, a 2.1 s Web Animations timeline takes the pill from a hairline (`0.012em` wide / `1.5px` tall) to a slit, to a circle, to the full pill, while the gap between the letters widens and the paper S-curves, kicker, nav, rule, lede and CTAs settle into place (viewport-scaled with `--fs: min(19.6vh, 13.2vw)`).
- **Click the pill** to replay the timeline (rewinds, then plays forward). The toggle inside the pill plays or pauses the film; the sun icon and toggle fade in at the end of the intro.
- **≤ 720 px** the word stacks (HO / film / ME), the pill becomes full-width at 1.85 : 1 and opens vertically from a 1.5px line.
- **`prefers-reduced-motion: reduce`** skips the intro (final state at once) and pauses the film.
- A 3.6 s fail-safe in the `<head>` adds `intro-failsafe` if scripts stall, so content is never left hidden. The same rest-state rules protect the scroll reveals (`[data-reveal]`, IntersectionObserver).

### Things you will likely customise

| What | Where |
| --- | --- |
| Hero film | The `<source>` URL inside the `[data-hero-pill]` video in `resources/views/welcome.blade.php` |
| Hero poster frame | `public/images/villa-poster.jpg` |
| Colours, radii, easings | `:root` tokens at the top of `resources/css/home.css` |
| Listing photos | Files under `storage/app/public/photos/`, referenced by `photos.path` |
| Inner pages (auth, dashboard, booking, profile) | `resources/css/app.css` + Tailwind utility classes in the Blade views |
| Vite entry points | `vite.config.js` (`app.css`, `home.css`, `app.js`, `home.js`) |

### Inner pages

- `layouts/guest.blade.php` — split "story + card" shell used by auth, booking request and booking summary pages.
- `layouts/app.blade.php` + `layouts/navigation.blade.php` — signed-in shell with the account nav (Alpine-powered mobile toggle).
- `dashboard.blade.php` — host and guest booking lists with status pills and Accept / Decline forms.
- Everything shares the Breeze button/input components under `resources/views/components/` and the base tokens in `app.css`.

## Project structure

```text
back-home-summer/
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/                     # Breeze authentication controllers
│   │   ├── BookingController.php     # create, store, show, confirm, refuse, cancel
│   │   ├── DashboardController.php   # guest + host booking lists
│   │   ├── HomeController.php        # home page and search filter
│   │   └── ProfileController.php
│   ├── Http/Requests/                # LoginRequest, ProfileUpdateRequest
│   └── Models/                       # User, Flat, Booking, Payment, Neighborhood, …
├── bootstrap/app.php                 # routing, middleware, /up health check
├── config/
├── database/
│   ├── factories/                    # model factories (see Known limitations)
│   ├── migrations/                   # 16 migrations: domain + framework tables
│   └── seeders/DatabaseSeeder.php    # stub — see Demo data
├── docs/screenshots/                 # hero-desktop.png, hero-mobile.png (README)
├── public/
│   ├── build/                        # compiled Vite assets (generated, git-ignored)
│   ├── images/villa-poster.jpg       # hero film poster
│   ├── storage → storage/app/public  # symlink created by `php artisan storage:link`
│   └── index.php, favicon.ico, robots.txt
├── resources/
│   ├── css/app.css                   # Tailwind + shared inner-page styles
│   ├── css/home.css                  # home page stylesheet and tokens
│   ├── js/app.js                     # Axios bootstrap + Alpine
│   ├── js/home.js                    # hero intro, film controls, nav, menu, reveals
│   └── views/
│       ├── welcome.blade.php         # home page
│       ├── dashboard.blade.php
│       ├── bookings/                 # create.blade.php, show.blade.php
│       ├── auth/                     # login, register, pending, password reset, …
│       ├── profile/                  # edit + partials
│       ├── layouts/                  # app, guest, navigation
│       └── components/               # Blade components
├── routes/
│   ├── web.php                       # home, bookings, dashboard, profile
│   ├── auth.php                      # Breeze auth routes
│   └── console.php
├── storage/app/public/photos/        # listing photos (not committed)
├── tests/                            # Feature + Unit tests
├── vite.config.js
├── composer.json
└── package.json
```

## Testing

```bash
php artisan test        # or: composer test
```

- `phpunit.xml` runs against an in-memory SQLite database (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`) with array cache/session and the `array` mailer, so tests never touch your local data.
- `tests/Feature/Auth/*` and `tests/Feature/ProfileTest` use `RefreshDatabase` and cover registration (guest → home, host → `/pending`), login and logout, invalid-password handling, password confirmation, password reset, password update, email verification routes and profile management.
- `tests/Feature/ExampleTest` checks that `GET /` responds with `200`.

## Known limitations and roadmap

- **No listing management UI yet.** `flats`, `photos`, `amenities`, `price_periods` and `blocked_dates` have schema and Eloquent models, but there are no host-facing create/edit screens or controllers.
- **Host approval is manual.** `is_approved` is stored and `/pending` is shown, but nothing in the UI flips the flag.
- **Payment follow-ups.** `BookingController` leaves `TODO`s for the balance payment on confirmation and for refunds on cancellation; the deposit `payments` row is created with `method = cash` and `paid_at = null`. The `completed` booking status is not set anywhere yet.
- **Seeder and factories.** `DatabaseSeeder` is a stub (use the Tinker snippet in [Demo data](#demo-data)). Several factories (`FlatFactory`, `BookingFactory`, `AmenityFactory`, …) still contain a `fake->` typo where `fake()->` was intended and will error if called.
- **Placeholder media.** The hero film is an external `<video>` URL and the poster is a still from it; replace both with your own footage. Listing photos live only in your local `storage/app/public/photos/` and are not committed.
- **Email verification is scaffolded but unused.** `User` does not implement `MustVerifyEmail`; the verification routes exist but are not enforced.

## Credits

Built with [Laravel](https://laravel.com), [Laravel Breeze](https://laravel.com/docs/starter-kits), [Tailwind CSS](https://tailwindcss.com), [Alpine.js](https://alpinejs.dev) and [Vite](https://vite.dev). The home page loads Inter and Instrument Serif from [Bunny Fonts](https://fonts.bunny.net).
