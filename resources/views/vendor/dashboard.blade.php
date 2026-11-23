@extends('layouts.vendor')
@section('title', 'Ringkasan')

@section('content')
<div>
    <h1 class="text-xl font-extrabold">Selamat datang, {{ auth()->user()->name }}</h1>
    <p class="text-sm text-slate-500">{{ $wisma->name }} &middot; {{ $wisma->address }}</p>
</div>

<section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="card p-4"><p class="text-sm text-slate-500">Tipe kamar</p><p class="text-3xl font-extrabold">{{ $stats['rooms'] }}</p></div>
    <div class="card p-4 {{ $stats['pending'] ? 'bg-amber-50 border-amber-200' : '' }}"><p class="text-sm text-slate-500">Menunggu konfirmasi bayar</p><p class="text-3xl font-extrabold">{{ $stats['pending'] }}</p></div>
    <div class="card p-4"><p class="text-sm text-slate-500">Pendapatan bulan ini</p><p class="text-2xl font-extrabold">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</p></div>
    <div class="card p-4 {{ $stats['unreadChat'] ? 'bg-sky-50 border-sky-200' : '' }}"><p class="text-sm text-slate-500">Chat belum dibaca</p><p class="text-3xl font-extrabold">{{ $stats['unreadChat'] }}</p></div>
</section>

<section class="card p-5">
    <div class="flex items-center justify-between mb-3">
        <h2 class="font-bold">Pesanan terbaru</h2>
        <a href="{{ route('vendor.bookings.index') }}" class="text-sm font-semibold text-sky-700 hover:underline">Lihat semua</a>
    </div>
    @forelse($latest as $b)
        <div class="flex items-center justify-between gap-3 py-2.5 border-t border-sky-50 text-sm">
            <div class="min-w-0">
                <p class="font-semibold truncate">{{ $b->customer->name ?? 'Pelanggan' }} &middot; {{ $b->roomType->name ?? '-' }}</p>
                <p class="text-xs text-slate-500">{{ $b->code }} &middot; {{ $b->check_in->format('d M') }} - {{ $b->check_out->format('d M Y') }}</p>
            </div>
            <span class="shrink-0 px-2.5 py-1 rounded-full text-xs font-bold {{ ['pending' => 'bg-amber-100 text-amber-700', 'paid' => 'bg-emerald-100 text-emerald-700', 'failed' => 'bg-rose-100 text-rose-700'][$b->payment_status] }}">
                {{ ['pending' => 'Menunggu', 'paid' => 'Lunas', 'failed' => 'Gagal'][$b->payment_status] }}
            </span>
        </div>
    @empty
        <p class="text-sm text-slate-500 py-6 text-center">Belum ada pesanan. Pastikan tipe kamar dan harga sudah diisi.</p>
    @endforelse
</section>
@endsection
