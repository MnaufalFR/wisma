@extends('layouts.vendor')
@section('title', 'Status pendaftaran')

@section('content')
<div class="max-w-xl mx-auto card p-6 text-center">
    @if($wisma->status === 'pending')
        <div class="w-12 h-12 mx-auto rounded-full bg-amber-100 text-amber-600 grid place-items-center text-xl font-bold">!</div>
        <h1 class="text-xl font-extrabold mt-3">Menunggu validasi admin</h1>
        <p class="text-sm text-slate-600 mt-2">
            <b>{{ $wisma->name }}</b> sudah kami terima pada {{ $wisma->created_at->translatedFormat('d F Y') }}.
            Admin sedang memeriksa dokumen dan titik lokasi Anda. Dashboard akan aktif setelah disetujui.
        </p>
    @else
        <div class="w-12 h-12 mx-auto rounded-full bg-rose-100 text-rose-600 grid place-items-center text-xl font-bold">×</div>
        <h1 class="text-xl font-extrabold mt-3">Pendaftaran ditolak</h1>
        <p class="text-sm text-slate-600 mt-2">Catatan dari admin:</p>
        <p class="mt-2 rounded-xl bg-rose-50 text-rose-800 text-sm px-4 py-3">{{ $wisma->rejection_note ?? 'Tidak ada catatan.' }}</p>
        <a href="{{ route('vendor.register', 1) }}" class="btn btn-primary mt-5">Perbaiki dan kirim ulang</a>
    @endif
</div>
@endsection
