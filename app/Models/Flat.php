<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

class Flat extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'neighborhood_id',
        'title',
        'description',
        'address',
        'rooms',
        'beds',
        'bathrooms',
        'max_guests',
        'price_per_night',
        'cleaning_fee',
        'min_nights',
        'is_published',
    ];

    /** Get the user who owns the flat. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Get the neighborhood the flat belongs to. */
    public function neighborhood(): BelongsTo
    {
        return $this->belongsTo(Neighborhood::class);
    }

    /** Get the photos of the flat. */
    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }

    /** Get the amenities of the flat. */
    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class, 'amenity_flat');
    }

    /** Get the bookings for the flat. */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function pricePeriods(): HasMany
    {
        return $this->hasMany(PricePeriod::class);
    }

    public function blockedDates(): HasMany
    {
        return $this->hasMany(BlockedDate::class);
    }

    /** Get the reviews for the flat. */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** Get the favorites for the flat. */
    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites');
    }

    /**
     * Check if the flat is available for the given dates.
     * A flat is NOT free if any pending or confirmed booking or blocked_date overlaps.
     * Overlap rule: existing.start_date < requested.end_date AND existing.end_date > requested.start_date
     */
    public function isAvailable($start, $end): bool
    {
        $start = Carbon::parse($start)->startOfDay();
        $end = Carbon::parse($end)->startOfDay();

        // Check overlapping bookings (pending or confirmed)
        $overlappingBookings = $this->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) use ($start, $end) {
                $query->where('start_date', '<', $end)
                    ->where('end_date', '>', $start);
            })
            ->exists();

        if ($overlappingBookings) {
            return false;
        }

        // Check blocked dates
        $blockedDates = $this->blockedDates()
            ->where(function ($query) use ($start, $end) {
                $query->where('start_date', '<', $end)
                    ->where('end_date', '>', $start);
            })
            ->exists();

        return !$blockedDates;
    }

    /**
     * Calculate the total price for the given dates.
     * Price rule: calculate night by night;
     * use price_periods price if the night falls inside a period, else price_per_night.
     * Add cleaning_fee. Apply the single biggest discount:
     * -10% for >= 7 nights, -20% for >= 28 nights.
     * deposit = 30% of total.
     */
    public function calculatePrice($start, $end): array
    {
        $start = Carbon::parse($start)->startOfDay();
        $end = Carbon::parse($end)->startOfDay();
        $nights = max(1, $start->diffInDays($end));

        // Get price periods for this flat
        $pricePeriods = $this->pricePeriods()->get();

        // Calculate nightly prices
        $nightlyPrices = [];
        $currentDate = clone $start;

        while ($currentDate < $end) {
            $pricePerNight = $this->price_per_night; // default

            // Check if current night falls inside a price period
            foreach ($pricePeriods as $period) {
                if ($currentDate >= $period->start_date && $currentDate < $period->end_date) {
                    $pricePerNight = $period->price_per_night;
                    break;
                }
            }

            $nightlyPrices[] = [
                'date' => $currentDate,
                'price' => $pricePerNight,
            ];
            $currentDate->addDay();
        }

        $subtotal = array_sum(array_column($nightlyPrices, 'price'));
        $cleaningFee = $this->cleaning_fee;
        $discount = 0;

        // Apply the single biggest discount
        if ($nights >= 28) {
            $discount = $subtotal * 0.20;
        } elseif ($nights >= 7) {
            $discount = $subtotal * 0.10;
        }

        $total = $subtotal + $cleaningFee - $discount;
        $deposit = round($total * 0.30);

        return [
            'nights' => $nights,
            'subtotal' => $subtotal,
            'cleaning_fee' => $cleaningFee,
            'discount' => $discount,
            'total' => $total,
            'deposit' => $deposit,
            'nightlyPrices' => $nightlyPrices,
        ];
    }
}
