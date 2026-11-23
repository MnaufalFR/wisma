@extends('layouts.app')
@section('title', 'Pesanan Saya – WismaPku')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <a href="{{ route('home') }}" class="text-sm text-sky-600 font-semibold">&larr; Kembali</a>

    <div class="mt-2 mb-6">
        <h1 class="text-2xl font-extrabold text-slate-800">Pesanan Saya</h1>
        <p class="text-sm text-slate-500">Daftar riwayat pemesanan dan tiket menginap Anda.</p>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700 font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse ($bookings as $booking)
            <section class="rounded-2xl border border-sky-100 bg-white p-5 shadow-sm flex flex-wrap items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700">
                            {{ $booking->code }}
                        </span>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $booking->is_paid ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ strtoupper($booking->status) }}
                        </span>
                    </div>

                    <h2 class="text-lg font-bold text-slate-800">
                        {{ $booking->wisma->name ?? 'Wisma' }}
                    </h2>

                    <p class="text-sm text-slate-500">
                        {{ $booking->check_in->format('d-m-Y') }} s/d {{ $booking->check_out->format('d-m-Y') }}
                    </p>
                </div>

                <div>
                    @if (!$booking->is_paid)
                        <a href="{{ route('booking.payment', $booking) }}"
                           class="inline-block px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold">
                            Bayar
                        </a>
                    @else
                        <a href="{{ route('booking.ticket', $booking) }}"
                           class="inline-block px-5 py-2.5 rounded-xl bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold">
                            Lihat tiket
                        </a>
                    @endif
                </div>
            </section>
        @empty
            <div class="rounded-2xl border border-sky-100 bg-sky-50/50 p-8 text-center">
                <p class="text-slate-600 font-medium">Belum ada pesanan.</p>
                <a href="{{ route('home') }}" class="inline-block mt-3 px-5 py-2.5 rounded-xl bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold">
                    Cari wisma
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection