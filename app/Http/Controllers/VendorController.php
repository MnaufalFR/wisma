<?php

namespace App\Http\Controllers;

use App\Http\Requests\Vendor\ChatReplyRequest;
use App\Http\Requests\Vendor\RoomTypeRequest;
use App\Http\Requests\Vendor\StoreDocumentsRequest;
use App\Http\Requests\Vendor\StoreLocationRequest;
use App\Http\Requests\Vendor\StoreWismaDetailRequest;
use App\Http\Requests\Vendor\UpdatePaymentRequest;
use App\Models\Booking;
use App\Models\ChatMessage;
use App\Models\RoomType;
use App\Models\User;
use App\Models\Wisma;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class VendorController extends Controller
{
    /* =====================================================
     |  PENDAFTARAN WISMA (multi-step, progres di session)
     ===================================================== */

    public function register(Request $request, int $step = 1): View|RedirectResponse
    {
        abort_unless(in_array($step, [1, 2, 3], true), 404);

        $wisma = $request->user()->wisma;
        if ($wisma && $wisma->status !== 'rejected') {
            return redirect()->route('vendor.dashboard');
        }

        $data = session('vendor_reg', []);

        // Cegah melompati langkah
        if ($step >= 2 && (empty($data['ktp_path']) || empty($data['izin_path']))) {
            return redirect()->route('vendor.register', 1);
        }
        if ($step === 3 && empty($data['latitude'])) {
            return redirect()->route('vendor.register', 2);
        }

        return view('vendor.register', compact('step', 'data', 'wisma'));
    }

    public function step1(StoreDocumentsRequest $request): RedirectResponse
    {
        $data = session('vendor_reg', []);

        // Dokumen identitas disimpan di disk privat (storage/app), bukan public
        foreach (['ktp' => 'ktp_path', 'izin' => 'izin_path'] as $field => $key) {
            if ($request->hasFile($field)) {
                if (!empty($data[$key])) {
                    Storage::disk('local')->delete($data[$key]);
                }
                $data[$key] = $request->file($field)->store('vendor-docs/' . $request->user()->id, 'local');
            }
        }

        session(['vendor_reg' => $data]);

        return redirect()->route('vendor.register', 2);
    }

    public function step2(StoreLocationRequest $request): RedirectResponse
    {
        $data = session('vendor_reg', []);
        if (empty($data['ktp_path']) || empty($data['izin_path'])) {
            return redirect()->route('vendor.register', 1);
        }

        $data['latitude']  = round((float) $request->latitude, 7);
        $data['longitude'] = round((float) $request->longitude, 7);
        session(['vendor_reg' => $data]);

        return redirect()->route('vendor.register', 3);
    }

    public function step3(StoreWismaDetailRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = session('vendor_reg', []);

        if (empty($data['ktp_path']) || empty($data['izin_path'])) {
            return redirect()->route('vendor.register', 1);
        }
        if (empty($data['latitude'])) {
            return redirect()->route('vendor.register', 2);
        }

        $existing = $user->wisma;
        if ($existing && $existing->status !== 'rejected') {
            return redirect()->route('vendor.dashboard');
        }

        // Hapus dokumen lama jika ini pendaftaran ulang setelah ditolak
        if ($existing) {
            foreach (['ktp_path', 'izin_path'] as $col) {
                if ($existing->$col !== ($data[$col] ?? null)) {
                    Storage::disk('local')->delete($existing->$col);
                }
            }
        }

        Wisma::updateOrCreate(['user_id' => $user->id], [
            'name'           => $request->name,
            'address'        => $request->address,
            'description'    => $request->description,
            'phone'          => $this->normalizePhone($request->phone),
            'latitude'       => $data['latitude'],
            'longitude'      => $data['longitude'],
            'ktp_path'       => $data['ktp_path'],
            'izin_path'      => $data['izin_path'],
            'status'         => 'pending',   // menunggu validasi admin
            'rejection_note' => null,
            'approved_at'    => null,
        ]);

        session()->forget('vendor_reg');

        return redirect()->route('vendor.dashboard')
            ->with('success', 'Pendaftaran terkirim. Admin akan memeriksa dokumen dan lokasi Anda.');
    }

    private function normalizePhone(string $phone): string
    {
        $p = preg_replace('/\D+/', '', $phone);
        if (str_starts_with($p, '0')) {
            $p = '62' . substr($p, 1);
        }
        return $p; // format 62xxxxxxxxxx, siap dipakai wa.me
    }

    /* =====================================================
     |  DASHBOARD & AKSES
     ===================================================== */

    /** Wisma milik vendor yang sudah disetujui, selain itu 403. */
    private function approvedWisma(): Wisma
    {
        $wisma = auth()->user()->wisma;
        abort_unless($wisma && $wisma->status === 'approved', 403, 'Wisma Anda belum disetujui admin.');
        return $wisma;
    }

    public function dashboard(Request $request): View|RedirectResponse
    {
        $wisma = $request->user()->wisma;

        if (!$wisma) {
            return redirect()->route('vendor.register');
        }
        if ($wisma->status !== 'approved') {
            return view('vendor.status', compact('wisma'));
        }

        $stats = [
            'rooms'      => $wisma->roomTypes()->count(),
            'pending'    => $wisma->bookings()->where('payment_status', 'pending')->count(),
            'revenue'    => (int) $wisma->bookings()->where('payment_status', 'paid')
                                ->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total'),
            'unreadChat' => $wisma->chatMessages()->where('sender', 'customer')->whereNull('read_at')->count(),
        ];
        $latest = $wisma->bookings()->with(['customer', 'roomType'])->latest()->take(5)->get();

        return view('vendor.dashboard', compact('wisma', 'stats', 'latest'));
    }

    /* =====================================================
     |  CRUD TIPE KAMAR
     ===================================================== */

    public function rooms(): View
    {
        $wisma = $this->approvedWisma();
        $rooms = $wisma->roomTypes()->orderBy('price')->get();

        return view('vendor.rooms', compact('wisma', 'rooms'));
    }

    public function storeRoom(RoomTypeRequest $request): RedirectResponse
    {
        $this->approvedWisma()->roomTypes()->create($request->validated());

        return redirect()->route('vendor.rooms.index')->with('success', 'Tipe kamar ditambahkan.');
    }

    public function updateRoom(RoomTypeRequest $request, RoomType $room): RedirectResponse
    {
        $this->ownRoom($room)->update($request->validated());

        return redirect()->route('vendor.rooms.index')->with('success', 'Tipe kamar diperbarui.');
    }

    public function destroyRoom(RoomType $room): RedirectResponse
    {
        $this->ownRoom($room);

        if (Booking::where('room_type_id', $room->id)->exists()) {
            return back()->with('error', 'Tipe kamar sudah punya riwayat pesanan. Set stok ke 0 untuk menutup penjualan.');
        }

        $room->delete();

        return redirect()->route('vendor.rooms.index')->with('success', 'Tipe kamar dihapus.');
    }

    private function ownRoom(RoomType $room): RoomType
    {
        abort_unless($room->wisma_id === $this->approvedWisma()->id, 404);
        return $room;
    }

    /* =====================================================
     |  PESANAN MASUK
     ===================================================== */

    public function bookings(Request $request): View
    {
        $wisma  = $this->approvedWisma();
        $filter = in_array($request->query('status'), ['pending', 'paid', 'failed'], true) ? $request->query('status') : null;

        $bookings = $wisma->bookings()
            ->with(['customer', 'roomType'])
            ->when($filter, fn ($q) => $q->where('payment_status', $filter))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = $wisma->bookings()->selectRaw('payment_status, COUNT(*) as n')->groupBy('payment_status')->pluck('n', 'payment_status');

        return view('vendor.bookings', compact('wisma', 'bookings', 'filter', 'counts'));
    }

    public function updatePayment(UpdatePaymentRequest $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->wisma_id === $this->approvedWisma()->id, 404);

        if ($booking->payment_status !== 'pending') {
            return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $booking->update(['payment_status' => $request->payment_status, 'status' => $request->payment_status === 'paid' ? 'paid' : 'cancelled']);
        \App\Models\Transaction::where('booking_id', $booking->id)->update(['status' => $request->payment_status]);

        return back()->with('success', $request->payment_status === 'paid'
            ? "Pembayaran {$booking->code} dikonfirmasi."
            : "Pembayaran {$booking->code} ditandai gagal.");
    }

    /* =====================================================
     |  LIVE CHAT
     ===================================================== */

    public function chat(?int $customer = null): View
    {
        $wisma = $this->approvedWisma();

        $threads = ChatMessage::where('wisma_id', $wisma->id)
            ->selectRaw("customer_id, MAX(id) as last_id, SUM(CASE WHEN sender = 'customer' AND read_at IS NULL THEN 1 ELSE 0 END) as unread")
            ->groupBy('customer_id')
            ->orderByDesc('last_id')
            ->get();

        $last  = ChatMessage::whereIn('id', $threads->pluck('last_id'))->get()->keyBy('id');
        $names = User::whereIn('id', $threads->pluck('customer_id'))->pluck('name', 'id');

        $messages = collect();
        $active   = null;

        if ($customer) {
            abort_unless($threads->contains('customer_id', $customer), 404);
            $active = $customer;

            ChatMessage::where('wisma_id', $wisma->id)->where('customer_id', $customer)
                ->where('sender', 'customer')->whereNull('read_at')->update(['read_at' => now()]);

            $messages = ChatMessage::where('wisma_id', $wisma->id)->where('customer_id', $customer)->orderBy('id')->get();

            // Badge thread aktif jadi 0 setelah dibaca
            $threads = $threads->map(function ($t) use ($customer) {
                if ((int) $t->customer_id === $customer) {
                    $t->unread = 0;
                }
                return $t;
            });
        }

        return view('vendor.chat', compact('wisma', 'threads', 'last', 'names', 'messages', 'active'));
    }

    /** Endpoint polling: pesan baru setelah id tertentu. */
    public function chatMessages(Request $request, int $customer): JsonResponse
    {
        $wisma = $this->approvedWisma();
        $after = (int) $request->query('after', 0);

        $new = ChatMessage::where('wisma_id', $wisma->id)->where('customer_id', $customer)
            ->where('id', '>', $after)->orderBy('id')->get();

        ChatMessage::whereIn('id', $new->where('sender', 'customer')->pluck('id'))->update(['read_at' => now()]);

        return response()->json($new->map(fn ($m) => [
            'id' => $m->id, 'sender' => $m->sender, 'body' => $m->body, 'time' => $m->created_at->format('H:i'),
        ])->values());
    }

    public function chatReply(ChatReplyRequest $request, int $customer): RedirectResponse
    {
        $wisma = $this->approvedWisma();

        // Vendor hanya boleh membalas percakapan yang dimulai pelanggan
        abort_unless(
            ChatMessage::where('wisma_id', $wisma->id)->where('customer_id', $customer)->exists(),
            404
        );

        ChatMessage::create([
            'wisma_id'    => $wisma->id,
            'customer_id' => $customer,
            'sender'      => 'vendor',
            'body'        => $request->body,
            'read_at'     => now(),
        ]);

        return redirect()->route('vendor.chat', $customer);
    }
}
