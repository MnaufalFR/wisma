<?php

namespace App\Http\Controllers;

use App\Models\{ChatMessage, Wisma};
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function store(Request $r, Wisma $wisma)
    {
        abort_unless($wisma->status === 'approved', 404);
        $data = $r->validate(['body' => 'required|string|max:1000']);

        ChatMessage::create([
            'wisma_id' => $wisma->id,
            'customer_id' => $r->user()->id,
            'sender' => 'customer',
            'body' => $data['body'],
        ]);

        return back()->with('status', 'Pesan terkirim. Pemilik wisma akan membalas secepatnya.');
    }
}
