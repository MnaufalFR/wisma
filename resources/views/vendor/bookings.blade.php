@extends('layouts.vendor')
@section('title', 'Pesanan masuk')

@section('content')
@php
    $tabs = [null => 'Semua', 'pending' => 'Menunggu', 'paid' => 'Lunas', 'failed' => 'Gagal'];
    $badge = ['pending' => 'bg-amber-100 text-amber-700', 'paid' => 'bg-emerald-100 text-emerald-700', 'failed' => 'bg-rose-100 text-rose-700'];
    $label = ['pending' => 'Menunggu', 'paid' => 'Lunas', 'failed' => 'Gagal'];
@endphp
<div>
    <h1 class="text-xl font-extrabold">Pesanan masuk</h1>
    <p class="text-sm text-slate-500">Periksa pembayaran QRIS atau transfer, lalu konfirmasi status pesanan.</p>
</div>

<div class="flex flex-wrap gap-2">
    @foreach($tabs as $key => $text)
        @php $n = $key ? ($counts[$key] ?? 0) : $counts->sum(); @endphp
        <a href="{{ route('vendor.bookings.index', $key ? ['status' => $key] : []) }}"
           class="px-3 py-1.5 text-sm font-semibold rounded-full {{ $filter === $key ? 'bg-sky-500 text-white' : 'bg-white border border-sky-100 text-slate-600 hover:bg-sky-50' }}">
            {{ $text }} ({{ $n }})
        </a>
    @endforeach
</div>

<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-slate-500 bg-sky-50">
                <th class="p-3 font-semibold">Kode</th>
                <th class="p-3 font-semibold">Pelanggan</th>
                <th class="p-3 font-semibold">Kamar</th>
                <th class="p-3 font-semibold">Menginap</th>
                <th class="p-3 font-semibold">Metode</th>
                <th class="p-3 font-semibold text-right">Total</th>
                <th class="p-3 font-semibold">Status</th>
                <th class="p-3"><span class="sr-only">Aksi</span></th>
            </tr>
        </thead>
        <tbody>
        @forelse($bookings as $b)
            <tr class="border-t border-sky-50 align-top">
                <td class="p-3 font-semibold text-sky-700">{{ $b->code }}</td>
                <td class="p-3">{{ $b->customer->name ?? 'Pelanggan' }}</td>
                <td class="p-3">{{ $b->roomType->name ?? '-' }} &times; {{ $b->rooms }}</td>
                <td class="p-3 whitespace-nowrap">{{ $b->check_in->format('d M') }} - {{ $b->check_out->format('d M Y') }}</td>
                <td class="p-3">
                    {{ strtoupper($b->payment_method) }}
                    @if($b->proof_path)
                        <a href="{{ Storage::url($b->proof_path) }}" target="_blank" rel="noopener" class="block text-xs font-semibold text-sky-600 underline">Lihat bukti</a>
                    @endif
                </td>
                <td class="p-3 text-right font-semibold whitespace-nowrap">Rp {{ number_format($b->total, 0, ',', '.') }}</td>
                <td class="p-3"><span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $badge[$b->payment_status] }}">{{ $label[$b->payment_status] }}</span></td>
                <td class="p-3 text-right whitespace-nowrap">
                    @if($b->payment_status === 'pending')
                        <form method="POST" action="{{ route('vendor.bookings.payment', $b) }}" class="inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="payment_status" value="paid">
                            <button class="btn btn-primary" onclick="return confirm('Konfirmasi pembayaran {{ $b->code }} sudah diterima?')">Konfirmasi</button>
                        </form>
                        <form method="POST" action="{{ route('vendor.bookings.payment', $b) }}" class="inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="payment_status" value="failed">
                            <button class="btn btn-danger" onclick="return confirm('Tandai pembayaran {{ $b->code }} gagal?')">Tolak</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="p-10 text-center text-slate-500">Belum ada pesanan pada kategori ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

{{ $bookings->links() }}
@endsection
