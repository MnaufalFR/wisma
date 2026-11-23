@extends('layouts.app')
@section('title', 'E-Ticket ' . $booking->code)

@section('content')
<div class="max-w-xl mx-auto px-4 py-10">
    @if (session('just_paid'))
        <div class="text-center mb-6">
            <div class="mx-auto w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center">
                <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h1 class="text-2xl font-extrabold mt-3">Pembayaran diterima</h1>
            <p class="text-slate-500 text-sm">Terima kasih. Tunjukkan e-ticket ini saat tiba di wisma.</p>
        </div>
    @endif

    <div class="rounded-3xl overflow-hidden border border-sky-100 shadow-lg shadow-sky-100 bg-white" id="ticket">
        <div class="bg-sky-500 text-white px-6 py-5 flex justify-between items-center">
            <div><p class="text-xs opacity-80">E-Ticket WismaPku</p><h2 class="text-xl font-extrabold">{{ $booking->wisma->name }}</h2></div>
            <span class="text-xs font-bold bg-white/20 rounded-full px-3 py-1">{{ $booking->status === 'confirmed' ? 'Dikonfirmasi pemilik' : 'Pembayaran diterima' }}</span>
        </div>
        <div class="px-6 py-6 text-center">
            <p class="text-sm text-slate-500">Kode booking</p>
            <p class="text-4xl font-extrabold tracking-widest text-sky-700 my-1">{{ $booking->code }}</p>
            <div id="qr" class="inline-block p-3 border border-sky-100 rounded-xl mt-3"></div>
        </div>
        <dl class="px-6 pb-6 grid grid-cols-2 gap-y-3 text-sm border-t border-dashed border-sky-200 pt-5">
            <div><dt class="text-slate-500">Nama tamu</dt><dd class="font-semibold">{{ $booking->guest_name }}</dd></div>
            <div><dt class="text-slate-500">Nomor HP</dt><dd class="font-semibold">{{ $booking->guest_phone }}</dd></div>
            <div><dt class="text-slate-500">Check-in</dt><dd class="font-semibold">{{ $booking->check_in->translatedFormat('l, d M Y') }}</dd></div>
            <div><dt class="text-slate-500">Check-out</dt><dd class="font-semibold">{{ $booking->check_out->translatedFormat('l, d M Y') }}</dd></div>
            <div><dt class="text-slate-500">Kamar</dt><dd class="font-semibold">{{ $booking->roomType->type }} × {{ $booking->rooms_count }}</dd></div>
            <div><dt class="text-slate-500">Total dibayar</dt><dd class="font-semibold text-sky-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd></div>
            <div class="col-span-2"><dt class="text-slate-500">Alamat</dt><dd class="font-semibold">{{ $booking->wisma->street }} – {{ $booking->wisma->address }}</dd></div>
            @if ($booking->wisma->phone)
                <div class="col-span-2"><dt class="text-slate-500">Kontak wisma</dt><dd class="font-semibold">{{ $booking->wisma->phone }}</dd></div>
            @endif
        </dl>
    </div>

    <div class="flex gap-3 mt-6 print:hidden">
        <button onclick="window.print()" class="flex-1 py-3 rounded-xl bg-sky-500 hover:bg-sky-600 text-white font-semibold">Cetak / simpan PDF</button>
        <a href="{{ route('booking.index') }}" class="flex-1 text-center py-3 rounded-xl border border-sky-300 text-sky-700 font-semibold">Pesanan saya</a>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>new QRCode(document.getElementById('qr'), {text: '{{ $booking->code }}', width: 140, height: 140, colorDark: '#0369a1'});</script>
@endpush
