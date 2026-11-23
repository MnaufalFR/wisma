@extends('layouts.app')
@section('title', 'Pesan ' . $wisma->name)

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <a href="{{ route('wisma.show', $wisma) }}" class="text-sm text-sky-600 font-semibold">&larr; Kembali ke {{ $wisma->name }}</a>
    <h1 class="text-2xl font-extrabold mt-2 mb-6">Pemesanan kamar</h1>

    <form method="POST" action="{{ route('booking.store', $wisma) }}" class="grid md:grid-cols-5 gap-6">
        @csrf
        <div class="md:col-span-3 space-y-4 rounded-2xl border border-sky-100 p-5">
            <div>
                <label class="text-sm font-semibold">Tipe kamar</label>
                <select name="room_type_id" id="room" class="mt-1 w-full rounded-xl border-sky-200 focus:border-sky-500 focus:ring-sky-500 text-sm">
                    @foreach ($wisma->roomTypes as $r)
                        <option value="{{ $r->id }}" data-price="{{ $r->price }}" data-left="{{ $stock[$r->id] }}" @selected(old('room_type_id', $selected) == $r->id)>{{ $r->type }} – Rp {{ number_format($r->price, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="text-sm font-semibold">Check-in</label>
                    <input type="date" name="check_in" id="in" value="{{ old('check_in', $in) }}" min="{{ date('Y-m-d') }}" required class="mt-1 w-full rounded-xl border-sky-200 text-sm"></div>
                <div><label class="text-sm font-semibold">Check-out</label>
                    <input type="date" name="check_out" id="out" value="{{ old('check_out', $out) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="mt-1 w-full rounded-xl border-sky-200 text-sm"></div>
            </div>
            <div><label class="text-sm font-semibold">Jumlah kamar</label>
                <input type="number" name="rooms_count" id="qty" value="{{ old('rooms_count', 1) }}" min="1" max="10" required class="mt-1 w-full rounded-xl border-sky-200 text-sm">
                <p id="leftInfo" class="text-xs text-slate-500 mt-1"></p></div>
            <div class="grid sm:grid-cols-2 gap-3">
                <div><label class="text-sm font-semibold">Nama tamu</label>
                    <input name="guest_name" value="{{ old('guest_name', auth()->user()->name) }}" required class="mt-1 w-full rounded-xl border-sky-200 text-sm"></div>
                <div><label class="text-sm font-semibold">Nomor HP</label>
                    <input name="guest_phone" value="{{ old('guest_phone') }}" placeholder="081234567890" required class="mt-1 w-full rounded-xl border-sky-200 text-sm"></div>
            </div>
            @if ($errors->any())
                <div class="rounded-xl bg-rose-50 text-rose-700 text-sm px-4 py-3">@foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
            @endif
        </div>

        <aside class="md:col-span-2 h-fit rounded-2xl border border-sky-100 bg-sky-50 p-5 space-y-2 text-sm">
            <h2 class="font-bold text-base">{{ $wisma->name }}</h2>
            <div class="flex justify-between"><span>Harga / malam</span><b id="sPrice">–</b></div>
            <div class="flex justify-between"><span>Lama menginap</span><b id="sNights">–</b></div>
            <div class="flex justify-between"><span>Jumlah kamar</span><b id="sQty">–</b></div>
            <hr class="border-sky-200">
            <div class="flex justify-between text-base"><span class="font-semibold">Total</span><b id="sTotal" class="text-sky-600 text-xl">–</b></div>
            <button id="submitBtn" class="w-full mt-2 py-3 rounded-xl bg-sky-500 hover:bg-sky-600 text-white font-bold disabled:opacity-50">Lanjut ke pembayaran</button>
            <p class="text-xs text-slate-500">Total akhir dihitung ulang oleh sistem saat pesanan dibuat.</p>
        </aside>
    </form>
</div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id);
const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
function calc() {
    const opt = $('room').selectedOptions[0];
    const price = +opt.dataset.price, left = +opt.dataset.left;
    const nights = Math.round((new Date($('out').value) - new Date($('in').value)) / 86400000);
    const qty = Math.max(1, +$('qty').value || 1);
    const ok = nights > 0;
    $('sPrice').textContent = rp(price);
    $('sNights').textContent = ok ? nights + ' malam' : 'Tanggal tidak valid';
    $('sQty').textContent = qty + ' kamar';
    $('sTotal').textContent = ok ? rp(price * nights * qty) : '–';
    $('leftInfo').textContent = 'Stok pada tanggal awal pilihan: ' + left + ' kamar';
    $('submitBtn').disabled = !ok || qty > left;
    if (ok && qty > left) $('leftInfo').textContent = 'Stok tidak cukup. Kurangi jumlah kamar atau ganti tanggal.';
}
['room', 'in', 'out', 'qty'].forEach(i => $(i).addEventListener('input', calc));
calc();
</script>
@endpush
