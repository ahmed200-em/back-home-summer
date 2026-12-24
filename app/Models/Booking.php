<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'flat_id',
        'user_id',
        'start_date',
        'end_date',
        'guests',
        'nights',
        'subtotal',
        'cleaning_fee',
        'discount',
        'total',
        'deposit',
        'message',
        'status',
    ];

    /** Get the flat being booked. */
    public function flat(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Flat::class);
    }

    /** Get the user who made the booking. */
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Get the review for this booking (if any). */
    public function review(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Review::class);
    }

    /** Get the payment for this booking. */
    public function payment(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Payment::class);
    }
}