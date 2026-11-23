@extends('layouts.app')
@section('title', 'Akun WISMAPKU')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="rounded-2xl border border-sky-100 bg-white p-6 sm:p-8 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-sky-50 pb-6">
            <div>
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-sky-600 bg-sky-50 px-3 py-1 rounded-full mb-2">
                    Akun Pelanggan
                </span>
                <h1 class="text-2xl font-extrabold text-slate-800">Dashboard Pelanggan</h1>
                <p class="text-slate-600 mt-1">
                    Halo, <span class="font-semibold text-slate-800">{{ auth()->user()->name }}</span>.
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl border border-rose-200 text-rose-600 text-sm font-semibold hover:bg-rose-50">
                    Keluar
                </button>
            </form>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 mt-6">
            <a href="{{ route('home') }}" class="group rounded-2xl border border-sky-100 bg-sky-50/50 hover:bg-sky-50 p-5 transition">
                <div class="text-sky-600 font-bold text-lg">
                    Cari wisma &rarr;
                </div>
                <p class="text-sm text-slate-500 mt-1">
                    Lihat daftar wisma dan peta lokasi di Pekanbaru.
                </p>
            </a>

            <a href="{{ route('booking.index') }}" class="group rounded-2xl border border-sky-100 bg-sky-50/50 hover:bg-sky-50 p-5 transition">
                <div class="text-sky-600 font-bold text-lg">
                    Pesanan saya &rarr;
                </div>
                <p class="text-sm text-slate-500 mt-1">
                    Cek riwayat pemesanan, status pembayaran, dan tiket menginap.
                </p>
            </a>
        </div>
    </div>
</div>
@endsection