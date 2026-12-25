<?php

namespace App\Http\Controllers;

use App\Models\Flat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'place' => ['nullable', 'string', 'max:100'],
            'guests' => ['nullable', 'integer', 'between:1,50'],
        ]);

        $flats = Flat::query()
            ->with(['neighborhood', 'photos'])
            ->where('is_published', true)
            ->when($filters['place'] ?? null, function ($query, $place) {
                $query->where(function ($matching) use ($place) {
                    $matching->where('title', 'like', "%{$place}%")
                        ->orWhere('address', 'like', "%{$place}%")
                        ->orWhereHas('neighborhood', fn ($neighborhood) => $neighborhood->where('name', 'like', "%{$place}%"));
                });
            })
            ->when($filters['guests'] ?? null, fn ($query, $guests) => $query->where('max_guests', '>=', $guests))
            ->latest()
            ->take(8)
            ->get();

        return view('welcome', [
            'flats' => $flats,
            'filters' => $filters,
        ]);
    }
}
