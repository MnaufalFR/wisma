@extends('layouts.vendor')
@section('title', 'Daftarkan wisma')

@push('head')
    @if($step === 2)
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    @endif
@endpush

@section('content')
@php
    $steps = [1 => 'Dokumen', 2 => 'Lokasi di peta', 3 => 'Detail wisma'];
@endphp
<div class="max-w-2xl mx-auto">
    <h1 class="text-xl font-extrabold">Daftarkan wisma Anda</h1>
    <p class="text-sm text-slate-500 mb-5">Selesaikan tiga langkah. Setelah dikirim, admin akan memeriksa data Anda sebelum wisma tayang.</p>

    @if($wisma && $wisma->status === 'rejected')
        <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm px-4 py-3 mb-5">
            <b>Pendaftaran sebelumnya ditolak.</b> Alasan: {{ $wisma->rejection_note ?? '-' }}. Perbaiki data lalu kirim ulang.
        </div>
    @endif

    <ol class="flex items-center gap-2 mb-5" aria-label="Langkah pendaftaran">
        @foreach($steps as $n => $label)
            <li class="flex-1 flex items-center gap-2 text-sm font-semibold {{ $n <= $step ? 'text-sky-700' : 'text-slate-400' }}" @if($n === $step) aria-current="step" @endif>
                <span class="w-7 h-7 rounded-full grid place-items-center text-xs {{ $n < $step ? 'bg-sky-500 text-white' : ($n === $step ? 'border-2 border-sky-500' : 'border border-slate-300') }}">{{ $n < $step ? '✓' : $n }}</span>
                <span class="hidden sm:inline">{{ $label }}</span>
            </li>
        @endforeach
    </ol>

    <div class="card p-5">
    {{-- ================= STEP 1 ================= --}}
    @if($step === 1)
        <form method="POST" action="{{ route('vendor.register.step1') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @foreach([['ktp', 'KTP pemilik', 'ktp_path'], ['izin', 'Surat izin usaha', 'izin_path']] as [$f, $label, $key])
                <div>
                    <label for="{{ $f }}" class="block text-sm font-bold mb-1">{{ $label }}</label>
                    <input id="{{ $f }}" name="{{ $f }}" type="file" accept=".jpg,.jpeg,.png,.pdf" class="inp">
                    <p class="text-xs text-slate-500 mt-1">JPG, PNG, atau PDF, maksimal 4 MB.
                        @if(!empty($data[$key]))<span class="text-emerald-600 font-semibold">Sudah diunggah. Pilih berkas baru hanya jika ingin mengganti.</span>@endif
                    </p>
                    @error($f)<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <p class="text-xs text-slate-500">Dokumen disimpan privat dan hanya dilihat admin untuk verifikasi.</p>
            <div class="text-right"><button class="btn btn-primary">Lanjut ke lokasi</button></div>
        </form>

    {{-- ================= STEP 2 ================= --}}
    @elseif($step === 2)
        <form method="POST" action="{{ route('vendor.register.step2') }}" class="space-y-4">
            @csrf
            <div>
                <p class="text-sm font-bold">Klik peta untuk menandai lokasi wisma</p>
                <p class="text-xs text-slate-500">Pindahkan penanda dengan menyeretnya agar tepat di bangunan wisma Anda.</p>
            </div>
            <div id="map" class="w-full h-80 rounded-xl border border-sky-200 z-0"></div>
            <input type="hidden" name="latitude" id="lat" value="{{ old('latitude', $data['latitude'] ?? '') }}">
            <input type="hidden" name="longitude" id="lng" value="{{ old('longitude', $data['longitude'] ?? '') }}">
            <p id="coord" class="text-sm text-slate-600">Belum ada titik dipilih.</p>
            @error('latitude')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
            @error('longitude')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
            <div class="flex justify-between">
                <a href="{{ route('vendor.register', 1) }}" class="btn btn-soft">Kembali</a>
                <button class="btn btn-primary">Lanjut ke detail</button>
            </div>
        </form>

    {{-- ================= STEP 3 ================= --}}
    @else
        <form method="POST" action="{{ route('vendor.register.step3') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-bold mb-1">Nama wisma</label>
                <input id="name" name="name" class="inp" value="{{ old('name', $wisma->name ?? '') }}" required>
                @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="address" class="block text-sm font-bold mb-1">Alamat (jalan di Pekanbaru)</label>
                <input id="address" name="address" class="inp" placeholder="Contoh: Jl. Jenderal Sudirman No. 12, Pekanbaru" value="{{ old('address', $wisma->address ?? '') }}" required>
                @error('address')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="description" class="block text-sm font-bold mb-1">Deskripsi</label>
                <textarea id="description" name="description" rows="4" class="inp" required>{{ old('description', $wisma->description ?? '') }}</textarea>
                @error('description')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="phone" class="block text-sm font-bold mb-1">Nomor HP (telepon dan WhatsApp)</label>
                <input id="phone" name="phone" inputmode="tel" class="inp" placeholder="081234567890" value="{{ old('phone') }}" required>
                @error('phone')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="rounded-xl bg-sky-50 text-sm text-sky-900 px-4 py-3">
                Titik peta tersimpan: {{ number_format($data['latitude'], 5) }}, {{ number_format($data['longitude'], 5) }}.
                Setelah dikirim, status pendaftaran menjadi <b>Menunggu validasi</b>.
            </div>
            <div class="flex justify-between">
                <a href="{{ route('vendor.register', 2) }}" class="btn btn-soft">Kembali</a>
                <button class="btn btn-primary">Kirim pendaftaran</button>
            </div>
        </form>
    @endif
    </div>
</div>
@endsection

@push('scripts')
@if($step === 2)
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    const bounds = L.latLngBounds([0.35, 101.30], [0.68, 101.62]); // wilayah Kota Pekanbaru
    const map = L.map('map', { maxBounds: bounds.pad(0.2), minZoom: 11 }).setView([0.5071, 101.4478], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const lat = document.getElementById('lat'), lng = document.getElementById('lng'), out = document.getElementById('coord');
    let marker = null;

    function setPoint(ll) {
        if (!bounds.contains(ll)) { out.textContent = 'Titik di luar wilayah Kota Pekanbaru. Pilih lokasi lain.'; return; }
        lat.value = ll.lat.toFixed(7);
        lng.value = ll.lng.toFixed(7);
        out.textContent = 'Titik dipilih: ' + ll.lat.toFixed(5) + ', ' + ll.lng.toFixed(5);
        if (marker) { marker.setLatLng(ll); return; }
        marker = L.marker(ll, { draggable: true }).addTo(map);
        marker.on('dragend', function () { setPoint(marker.getLatLng()); });
    }

    map.on('click', function (e) { setPoint(e.latlng); });

    if (lat.value && lng.value) {
        const ll = L.latLng(parseFloat(lat.value), parseFloat(lng.value));
        setPoint(ll);
        map.setView(ll, 16);
    }
})();
</script>
@endif
@endpush
