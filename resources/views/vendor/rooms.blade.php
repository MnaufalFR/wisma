@extends('layouts.vendor')
@section('title', 'Tipe kamar')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-xl font-extrabold">Tipe kamar</h1>
        <p class="text-sm text-slate-500">Atur harga per malam dan stok kamar yang tampil di halaman pelanggan.</p>
    </div>
    <button type="button" id="btnAdd" class="btn btn-primary">Tambah tipe kamar</button>
</div>

<div class="card overflow-x-auto">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-slate-500 bg-sky-50">
                <th class="p-3 font-semibold">Tipe kamar</th>
                <th class="p-3 font-semibold text-right">Harga/malam</th>
                <th class="p-3 font-semibold text-right">Stok</th>
                <th class="p-3 font-semibold">Kapasitas</th>
                <th class="p-3 font-semibold">Fasilitas</th>
                <th class="p-3"><span class="sr-only">Aksi</span></th>
            </tr>
        </thead>
        <tbody>
        @forelse($rooms as $r)
            <tr class="border-t border-sky-50">
                <td class="p-3 font-bold">{{ $r->name }}
                    @if($r->stock === 0)<span class="ml-1 px-2 py-0.5 rounded-full text-xs bg-slate-100 text-slate-500">Penuh</span>@endif
                </td>
                <td class="p-3 text-right whitespace-nowrap">Rp {{ number_format($r->price, 0, ',', '.') }}</td>
                <td class="p-3 text-right">{{ $r->stock }}</td>
                <td class="p-3">{{ $r->capacity }} orang</td>
                <td class="p-3 text-slate-600">{{ $r->facilities ?: '-' }}</td>
                <td class="p-3 text-right whitespace-nowrap">
                    <button type="button" class="btn btn-soft js-edit"
                        data-id="{{ $r->id }}" data-name="{{ $r->name }}" data-price="{{ $r->price }}"
                        data-stock="{{ $r->stock }}" data-capacity="{{ $r->capacity }}"
                        data-facilities="{{ $r->facilities }}" data-description="{{ $r->description }}">Edit</button>
                    <form method="POST" action="{{ route('vendor.rooms.destroy', $r) }}" class="inline" onsubmit="return confirm('Hapus tipe kamar {{ addslashes($r->name) }}?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="p-10 text-center text-slate-500">Belum ada tipe kamar. Tambahkan satu agar wisma Anda bisa dipesan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<dialog id="dlg" class="card p-0 w-full max-w-lg backdrop:bg-slate-900/40">
    <form method="POST" id="roomForm" action="{{ route('vendor.rooms.store') }}" class="p-5 space-y-3">
        @csrf
        <input type="hidden" name="_method" id="fMethod" value="POST" disabled>
        <input type="hidden" name="_room_id" id="fRoomId" value="{{ old('_room_id') }}">
        <h2 id="dlgTitle" class="text-lg font-extrabold">Tambah tipe kamar</h2>

        <div>
            <label for="name" class="block text-sm font-bold mb-1">Nama tipe kamar</label>
            <input id="name" name="name" class="inp" value="{{ old('name') }}" required>
            @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div class="col-span-3 sm:col-span-1">
                <label for="price" class="block text-sm font-bold mb-1">Harga/malam (Rp)</label>
                <input id="price" name="price" type="number" min="50000" step="1000" class="inp" value="{{ old('price') }}" required>
                @error('price')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="col-span-3 sm:col-span-1">
                <label for="stock" class="block text-sm font-bold mb-1">Stok kamar</label>
                <input id="stock" name="stock" type="number" min="0" class="inp" value="{{ old('stock') }}" required>
                @error('stock')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="col-span-3 sm:col-span-1">
                <label for="capacity" class="block text-sm font-bold mb-1">Kapasitas</label>
                <input id="capacity" name="capacity" type="number" min="1" max="10" class="inp" value="{{ old('capacity', 2) }}" required>
                @error('capacity')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label for="facilities" class="block text-sm font-bold mb-1">Fasilitas (pisahkan dengan koma)</label>
            <input id="facilities" name="facilities" class="inp" placeholder="AC, WiFi, Kamar mandi dalam" value="{{ old('facilities') }}">
            @error('facilities')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="description" class="block text-sm font-bold mb-1">Deskripsi (opsional)</label>
            <textarea id="description" name="description" rows="2" class="inp">{{ old('description') }}</textarea>
            @error('description')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" id="btnCancel" class="btn btn-soft">Batal</button>
            <button class="btn btn-primary">Simpan</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
(function () {
    const dlg = document.getElementById('dlg'), form = document.getElementById('roomForm');
    const method = document.getElementById('fMethod'), title = document.getElementById('dlgTitle');
    const updateUrl = @json(route('vendor.rooms.update', '__ID__'));
    const storeUrl = @json(route('vendor.rooms.store'));
    const ids = ['name', 'price', 'stock', 'capacity', 'facilities', 'description'];

    function openCreate() {
        form.reset();
        form.action = storeUrl; method.disabled = true; title.textContent = 'Tambah tipe kamar';
        document.getElementById('fRoomId').value = '';
        document.getElementById('capacity').value = 2;
        dlg.showModal();
    }
    function openEdit(d) {
        form.action = updateUrl.replace('__ID__', d.id); method.value = 'PUT'; method.disabled = false;
        title.textContent = 'Edit tipe kamar';
        document.getElementById('fRoomId').value = d.id;
        ids.forEach(function (k) { document.getElementById(k).value = d[k] || ''; });
        dlg.showModal();
    }

    document.getElementById('btnAdd').addEventListener('click', openCreate);
    document.getElementById('btnCancel').addEventListener('click', function () { dlg.close(); });
    document.querySelectorAll('.js-edit').forEach(function (b) {
        b.addEventListener('click', function () { openEdit(b.dataset); });
    });

    @if($errors->any())
        // Buka kembali dialog agar pesan error terlihat
        @if(old('_room_id'))
            form.action = updateUrl.replace('__ID__', @json(old('_room_id'))); method.value = 'PUT'; method.disabled = false;
            title.textContent = 'Edit tipe kamar';
        @endif
        dlg.showModal();
    @endif
})();
</script>
@endpush
