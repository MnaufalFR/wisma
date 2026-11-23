<?php

namespace App\Http\Controllers;

use App\Models\Wisma;
use Illuminate\Http\Request;

class WismaController extends Controller
{
    public function show(Request $r, Wisma $wisma)
    {
        abort_unless($wisma->status === 'approved', 404);
        $wisma->load(['roomTypes', 'reviews.user']);

        $in  = $r->input('check_in',  now()->addDay()->toDateString());
        $out = $r->input('check_out', now()->addDays(2)->toDateString());
        if ($out <= $in) $out = date('Y-m-d', strtotime($in . ' +1 day'));

        return view('wisma.show', [
            'wisma' => $wisma, 'in' => $in, 'out' => $out,
            'waNumber' => preg_replace('/^0/', '62', preg_replace('/\D/', '', $wisma->phone ?? '')),
        ]);
    }
}
