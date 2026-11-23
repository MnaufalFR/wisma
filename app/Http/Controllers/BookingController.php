<?php

namespace App\Http\Controllers;

use App\Models\{Booking, RoomType, Wisma, Transaction};
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    public function index(Request $r)
    {
        $bookings = Booking::with(['wisma', 'roomType'])->where('user_id', $r->user()->id)->latest()->get();
        return view('booking.index', compact('bookings'));
    }

    public function create(Request $r, Wisma $wisma)
    {
        abort_unless($wisma->status === 'approved', 404);
        $wisma->load('roomTypes');

        $in  = $r->input('check_in',  now()->addDay()->toDateString());
        $out = $r->input('check_out', now()->addDays(2)->toDateString());
        if ($out <= $in) $out = date('Y-m-d', strtotime($in . ' +1 day'));

        $stock = $wisma->roomTypes->mapWithKeys(fn ($t) => [$t->id => $t->available($in, $out)]);

        return view('booking.create', [
            'wisma' => $wisma, 'in' => $in, 'out' => $out, 'stock' => $stock,
            'selected' => (int) $r->input('room', $wisma->roomTypes->first()?->id),
        ]);
    }

    public function store(Request $r, Wisma $wisma)
    {
        abort_unless($wisma->status === 'approved', 404);
        $d = $r->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'check_in'     => 'required|date|after_or_equal:today',
            'check_out'    => 'required|date|after:check_in',
            'rooms_count'  => 'required|integer|min:1|max:10',
            'guest_name'   => 'required|string|max:100',
            'guest_phone'  => ['required', 'regex:/^(\+62|62|0)8\d{7,12}$/'],
        ], ['guest_phone.regex' => 'Nomor HP tidak valid (contoh: 081234567890).']);

        $room = RoomType::where('wisma_id', $wisma->id)->findOrFail($d['room_type_id']);
        if ($room->available($d['check_in'], $d['check_out']) < $d['rooms_count']) {
            return back()->withInput()->withErrors(['rooms_count' => 'Stok kamar tidak cukup pada tanggal tersebut.']);
        }

        // Total dihitung ulang di server; angka dari browser tidak dipercaya.
        $nights = Carbon::parse($d['check_in'])->diffInDays(Carbon::parse($d['check_out']));
        $total  = $room->price * $nights * $d['rooms_count'];

        $booking = Booking::create($d + [
            'user_id' => $r->user()->id, 'wisma_id' => $wisma->id,
            'total_price' => $total, 'total' => $total, 'status' => 'pending',
            'payment_status' => 'pending', 'rooms' => $d['rooms_count'],
        ]);
        Transaction::create([
            'booking_id' => $booking->id, 'kode_transaksi' => 'TRX-' . strtoupper(\Illuminate\Support\Str::random(8)),
            'user_id' => $r->user()->id, 'wisma_id' => $wisma->id,
            'check_in' => $d['check_in'], 'check_out' => $d['check_out'],
            'jumlah_malam' => $nights, 'total_harga' => $total, 'status' => 'pending',
        ]);

        return redirect()->route('booking.payment', $booking);
    }

    public function payment(Booking $booking)
    {
        $this->own($booking);
        if ($booking->is_paid) return redirect()->route('booking.ticket', $booking);
        abort_if($booking->status === 'cancelled', 404);
        $booking->load(['wisma', 'roomType']);
        return view('booking.payment', compact('booking'));
    }

    public function pay(Request $r, Booking $booking)
    {
        $this->own($booking);
        abort_if($booking->is_paid || $booking->status === 'cancelled', 403);

        $d = $r->validate([
            'payment_method' => 'required|in:qris,bca,bri,mandiri',
            'proof'          => 'required|image|max:2048',
        ], [
            'proof.required' => 'Unggah bukti transfer terlebih dahulu.',
            'proof.image'    => 'Bukti harus berupa gambar.',
            'proof.max'      => 'Ukuran bukti maksimal 2 MB.',
        ]);

        // Simulasi: bukti yang diunggah langsung dianggap diterima (status 'paid').
        // Pemilik wisma menekan "Konfirmasi Pembayaran" untuk mengubah status menjadi 'confirmed'.
        $proofPath = $r->file('proof')->store('payment-proofs', 'public');
        $booking->update([
            'payment_method' => $d['payment_method'],
            'payment_proof'  => $proofPath,
            'proof_path'     => $proofPath,
            'payment_status' => 'paid',
            'status'         => 'paid',
            'paid_at'        => now(),
        ]);

        Transaction::where('booking_id', $booking->id)->update(['status' => 'paid', 'metode_pembayaran' => $d['payment_method']]);
        return redirect()->route('booking.ticket', $booking)->with('just_paid', true);
    }

    public function ticket(Booking $booking)
    {
        $this->own($booking);
        abort_unless($booking->is_paid, 404);
        $booking->load(['wisma', 'roomType']);
        return view('booking.ticket', compact('booking'));
    }

    private function own(Booking $b): void
    {
        abort_unless($b->user_id === auth()->id(), 403);
    }
}
