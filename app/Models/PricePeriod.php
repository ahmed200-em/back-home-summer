<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricePeriod extends Model
{
    use HasFactory;

    protected $fillable = ['flat_id', 'start_date', 'end_date', 'price_per_night'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function flat(): BelongsTo
    {
        return $this->belongsTo(Flat::class);
    }
}
