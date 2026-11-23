@extends('layouts.app')
@section('title', $wisma->name . ' – WismaPku')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <a href="{{ route('home') }}" class="text-sm text-sky-600 font-semibold">&larr; Kembali ke pencarian</a>

    <div class="mt-3 flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-3xl font-extrabold">{{ $wisma->name }}</h1>
            <p class="text-slate-500">{{ $wisma->street }} – {{ $wisma->address }}</p>
        </div>
        <div class="text-right">
            <div class="text-amber-500 font-bold text-lg">★ {{ $wisma->reviews->count() ? number_format($wisma->avg_rating ?? 0, 1) : 'Baru' }}</div>
            <div class="text-xs text-slate-500">{{ $wisma->reviews->count() }} ulasan</div>
        </div>
    </div>

    {{-- GALERI --}}
    @php
        $gallery = is_array($wisma->gallery)
            ? $wisma->gallery
            : (is_string($wisma->gallery) ? (json_decode($wisma->gallery, true) ?? []) : []);
        $mainPhoto = collect($gallery)->first() ?? '';
    @endphp
    <div class="mt-5 grid md:grid-cols-4 gap-3">
        <div class="md:col-span-3 h-72 md:h-[420px] rounded-2xl overflow-hidden bg-sky-50">
            @if ($mainPhoto)
                <img id="mainPhoto" src="{{ $mainPhoto }}" alt="{{ $wisma->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">Belum ada foto wisma</div>
            @endif
        </div>
        <div class="grid grid-cols-4 md:grid-cols-1 gap-3 md:max-h-[420px] md:overflow-auto">
            @foreach ($gallery as $g)
                <button type="button" onclick="document.getElementById('mainPhoto').src=this.querySelector('img').src" class="h-20 md:h-28 rounded-xl overflow-hidden border border-sky-100 hover:ring-2 hover:ring-sky-400"><img src="{{ $g }}" alt="" class="w-full h-full object-cover"></button>
            @endforeach
        </div>
    </div>

    <div class="mt-8 grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-10">
            <section>
                <h2 class="text-xl font-bold mb-2">Tentang wisma</h2>
                <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $wisma->description }}</p>
            </section>

            <section>
                <h2 class="text-xl font-bold mb-3">Fasilitas</h2>
                @if (!empty($wisma->facilities))
                    <div class="grid sm:grid-cols-2 gap-3">
                        @foreach ((is_array($wisma->facilities) ? $wisma->facilities : array_filter(array_map('trim', explode(',', $wisma->facilities ?? '')))) as $f)
                            <div class="flex items-center gap-3 rounded-xl bg-sky-50 px-4 py-3 text-sm font-medium">@include('partials.facility-icon', ['name' => $f]) {{ $f }}</div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-500">Pemilik belum mencantumkan fasilitas.</p>
                @endif
            </section>

            <section>
                <div class="flex flex-wrap items-end justify-between gap-3 mb-3">
                    <h2 class="text-xl font-bold">Tipe kamar</h2>
                    <form method="GET" class="flex items-center gap-2 text-sm">
                        <input type="date" name="check_in" value="{{ $in }}" min="{{ date('Y-m-d') }}" class="rounded-lg border-sky-200 text-sm">
                        <span>–</span>
                        <input type="date" name="check_out" value="{{ $out }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="rounded-lg border-sky-200 text-sm">
                        <button class="px-3 py-2 rounded-lg bg-sky-100 text-sky-700 font-semibold">Cek</button>
                    </form>
                </div>
                <div class="space-y-3">
                    @forelse ($wisma->roomTypes as $r)
                        @php $left = $r->available($in, $out); @endphp
                        <div class="flex flex-wrap gap-4 rounded-2xl border border-sky-100 p-3">
                            <div class="w-full sm:w-40 h-28 rounded-xl overflow-hidden bg-sky-50"><img src="{{ \App\Models\Wisma::url($r->image) }}" alt="" class="w-full h-full object-cover"></div>
                            <div class="flex-1 min-w-[180px]">
                                <h3 class="font-bold">{{ $r->type }}</h3>
                                <p class="text-sky-600 font-extrabold">Rp {{ number_format($r->price ?? 0, 0, ',', '.') }} <span class="text-xs font-medium text-slate-500">/ malam</span></p>
                                <p class="text-xs mt-1 {{ $left ? 'text-emerald-600' : 'text-rose-500' }}">{{ $left ? "Tersisa $left kamar pada tanggal ini" : 'Penuh pada tanggal ini' }}</p>
                            </div>
                            <div class="self-center">
                                @if ($left)
                                    <a href="{{ route('booking.create', $wisma) }}?room={{ $r->id }}&check_in={{ $in }}&check_out={{ $out }}" class="inline-block px-5 py-2.5 rounded-xl bg-sky-500 hover:bg-sky-600 text-white font-semibold text-sm">Pesan</a>
                                @else
                                    <span class="inline-block px-5 py-2.5 rounded-xl bg-slate-100 text-slate-400 font-semibold text-sm">Penuh</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada tipe kamar.</p>
                    @endforelse
                </div>
            </section>

            <section>
                <h2 class="text-xl font-bold mb-3">Ulasan tamu</h2>
                @forelse ($wisma->reviews->sortByDesc('created_at') as $rv)
                    <div class="border-b border-sky-50 py-3">
                        <div class="flex justify-between text-sm"><b>{{ $rv->user->name ?? 'Tamu' }}</b><span class="text-amber-500">{{ str_repeat('★', $rv->rating) }}<span class="text-slate-300">{{ str_repeat('★', 5 - $rv->rating) }}</span></span></div>
                        <p class="text-sm text-slate-600 mt-1">{{ $rv->comment }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada ulasan untuk wisma ini.</p>
                @endforelse
            </section>
        </div>

        {{-- SIDEBAR KONTAK --}}
        <aside class="lg:sticky lg:top-24 h-fit rounded-2xl border border-sky-100 shadow-lg shadow-sky-50 p-5 space-y-3">
            <p class="text-sm text-slate-500">Mulai dari</p>
            <p class="text-2xl font-extrabold text-sky-600">Rp {{ number_format($wisma->min_price ?? 0, 0, ',', '.') }} <span class="text-sm font-medium text-slate-500">/ malam</span></p>
            <a href="{{ route('booking.create', $wisma) }}?check_in={{ $in }}&check_out={{ $out }}" class="block text-center py-3 rounded-xl bg-sky-500 hover:bg-sky-600 text-white font-bold">Pesan sekarang</a>
            @auth
                <button type="button" onclick="document.getElementById('chatBox').showModal()" class="w-full py-3 rounded-xl border border-sky-300 text-sky-700 font-semibold hover:bg-sky-50">Chat dengan pemilik</button>
            @else
                <a href="{{ route('login') }}" class="block text-center py-3 rounded-xl border border-sky-300 text-sky-700 font-semibold hover:bg-sky-50">Masuk untuk chat dengan pemilik</a>
            @endauth
            @if ($wisma->phone)
                <a href="tel:{{ $wisma->phone }}" class="block text-center py-3 rounded-xl border border-sky-300 text-sky-700 font-semibold hover:bg-sky-50">Telepon {{ $wisma->phone }}</a>
                <a href="https://wa.me/{{ $waNumber ?? '' }}" target="_blank" rel="noopener" class="block text-center text-sm text-emerald-600 font-semibold">Atau lewat WhatsApp</a>
            @endif
        </aside>
    </div>
</div>

{{-- MODAL CHAT --}}
@auth
<dialog id="chatBox" class="rounded-2xl p-0 w-full max-w-md backdrop:bg-slate-900/40">
    <form method="POST" action="{{ route('chat.store', $wisma) }}" class="p-5 space-y-3">
        @csrf
        <div class="flex justify-between items-center"><h3 class="font-bold text-lg">Chat dengan pemilik {{ $wisma->name }}</h3>
            <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 text-2xl leading-none" aria-label="Tutup">&times;</button></div>
        <p class="text-sm text-slate-500">Tanyakan ketersediaan, fasilitas, atau lokasi sebelum memesan.</p>
        <textarea name="body" rows="4" maxlength="1000" required class="w-full rounded-xl border-sky-200 focus:border-sky-500 focus:ring-sky-500 text-sm" placeholder="Tulis pertanyaan Anda"></textarea>
        <button class="w-full py-2.5 rounded-xl bg-sky-500 hover:bg-sky-600 text-white font-semibold">Kirim pesan</button>
    </form>
</dialog>
@endauth
@endsection