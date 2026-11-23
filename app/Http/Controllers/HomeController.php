<?php

namespace App\Http\Controllers;

use App\Models\Wisma;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $r)
    {
        $r->validate([
            'check_in'  => 'nullable|date|after_or_equal:today',
            'check_out' => 'nullable|date|after:check_in|required_with:check_in',
            'min_price' => 'nullable|integer|min:0',
            'max_price' => 'nullable|integer|gte:min_price',
        ]);

        $q = Wisma::approved()->with(['roomTypes', 'reviews']);

        if ($r->filled('q'))      $q->where('name', 'like', '%' . $r->q . '%');
        if ($r->filled('street')) $q->where('street', $r->street);
        if ($r->filled('min_price') || $r->filled('max_price')) {
            $q->whereHas('roomTypes', function ($rt) use ($r) {
                if ($r->filled('min_price')) $rt->where('price', '>=', $r->min_price);
                if ($r->filled('max_price')) $rt->where('price', '<=', $r->max_price);
            });
        }

        $wismas = $q->latest()->get();

        // Filter ketersediaan kamar pada tanggal yang dipilih
        if ($r->filled('check_in') && $r->filled('check_out')) {
            $wismas = $wismas->filter(fn ($w) => $w->roomTypes->contains(
                fn ($t) => $t->available($r->check_in, $r->check_out) > 0
            ))->values();
        }

        $markers = $wismas->filter(fn ($w) => $w->lat && $w->lng)->map(fn ($w) => [
            'name'    => $w->name,
            'street'  => $w->street,
            'lat'     => (float) $w->lat,
            'lng'     => (float) $w->lng,
            'image'   => $w->image_url,
            'price'   => $w->min_price,
            'rating'  => $w->avg_rating,
            'reviews' => $w->reviews->count(),
            'url'     => route('wisma.show', $w) . '?' . http_build_query($r->only('check_in', 'check_out')),
        ])->values();

        $streets = Wisma::approved()->whereNotNull('street')->distinct()->orderBy('street')->pluck('street');

        return view('welcome', compact('wismas', 'markers', 'streets'));
    }
}
