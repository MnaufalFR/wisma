@extends('layouts.vendor')
@section('title', 'Live chat')

@section('content')
<div>
    <h1 class="text-xl font-extrabold">Live chat</h1>
    <p class="text-sm text-slate-500">Balas pertanyaan calon pelanggan. Pesan baru muncul otomatis.</p>
</div>

<div class="card overflow-hidden grid md:grid-cols-3 min-h-[28rem]">
    {{-- Daftar percakapan --}}
    <div class="border-b md:border-b-0 md:border-r border-sky-100 max-h-72 md:max-h-none overflow-y-auto">
        @forelse($threads as $t)
            @php $m = $last[$t->last_id] ?? null; @endphp
            <a href="{{ route('vendor.chat', $t->customer_id) }}"
               class="flex items-center gap-3 px-4 py-3 border-b border-sky-50 {{ (int) $active === (int) $t->customer_id ? 'bg-sky-50' : 'hover:bg-sky-50/60' }}">
                <span class="w-9 h-9 rounded-full bg-sky-500 text-white grid place-items-center font-bold shrink-0">{{ strtoupper(mb_substr($names[$t->customer_id] ?? '?', 0, 1)) }}</span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-bold truncate">{{ $names[$t->customer_id] ?? 'Pelanggan' }}</span>
                    <span class="block text-xs text-slate-500 truncate">{{ $m ? ($m->sender === 'vendor' ? 'Anda: ' : '') . $m->body : '' }}</span>
                </span>
                @if($t->unread > 0)<span class="px-1.5 text-xs rounded-full bg-rose-500 text-white">{{ $t->unread }}</span>@endif
            </a>
        @empty
            <p class="p-6 text-sm text-slate-500 text-center">Belum ada pesan dari calon pelanggan.</p>
        @endforelse
    </div>

    {{-- Percakapan aktif --}}
    <div class="md:col-span-2 flex flex-col">
        @if($active)
            <div class="px-4 py-3 border-b border-sky-100 font-bold">{{ $names[$active] ?? 'Pelanggan' }}</div>
            <div id="thread" class="flex-1 overflow-y-auto p-4 space-y-2 bg-sky-50/40 h-80">
                @foreach($messages as $m)
                    <div class="flex {{ $m->sender === 'vendor' ? 'justify-end' : 'justify-start' }}" data-id="{{ $m->id }}">
                        <div class="max-w-[80%] px-3 py-2 rounded-2xl text-sm {{ $m->sender === 'vendor' ? 'bg-sky-500 text-white' : 'bg-white border border-sky-100' }}">
                            <p class="whitespace-pre-line break-words">{{ $m->body }}</p>
                            <p class="text-[11px] mt-1 opacity-70">{{ $m->created_at->format('H:i') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <form method="POST" action="{{ route('vendor.chat.reply', $active) }}" class="p-3 border-t border-sky-100 flex gap-2">
                @csrf
                <label for="body" class="sr-only">Balasan</label>
                <input id="body" name="body" class="inp" placeholder="Tulis balasan..." maxlength="1000" autocomplete="off" required>
                <button class="btn btn-primary">Kirim</button>
            </form>
            @error('body')<p class="px-4 pb-3 text-xs text-rose-600">{{ $message }}</p>@enderror
        @else
            <div class="flex-1 grid place-items-center text-sm text-slate-500 p-8">Pilih percakapan di sebelah kiri untuk mulai membalas.</div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
@if($active)
<script>
(function () {
    const box = document.getElementById('thread');
    const url = @json(route('vendor.chat.messages', $active));
    const ids = Array.from(box.querySelectorAll('[data-id]')).map(function (e) { return +e.dataset.id; });
    let last = ids.length ? Math.max.apply(null, ids) : 0;
    box.scrollTop = box.scrollHeight;

    function bubble(m) {
        const row = document.createElement('div');
        row.className = 'flex ' + (m.sender === 'vendor' ? 'justify-end' : 'justify-start');
        row.dataset.id = m.id;
        const b = document.createElement('div');
        b.className = 'max-w-[80%] px-3 py-2 rounded-2xl text-sm ' + (m.sender === 'vendor' ? 'bg-sky-500 text-white' : 'bg-white border border-sky-100');
        const p = document.createElement('p'); p.className = 'whitespace-pre-line break-words'; p.textContent = m.body;
        const t = document.createElement('p'); t.className = 'text-[11px] mt-1 opacity-70'; t.textContent = m.time;
        b.appendChild(p); b.appendChild(t); row.appendChild(b); box.appendChild(row);
    }

    async function poll() {
        if (document.hidden) return;
        try {
            const res = await fetch(url + '?after=' + last, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const list = await res.json();
            list.forEach(function (m) { bubble(m); last = Math.max(last, m.id); });
            if (list.length) box.scrollTop = box.scrollHeight;
        } catch (e) { /* abaikan, coba lagi pada putaran berikutnya */ }
    }
    setInterval(poll, 5000);
})();
</script>
@endif
@endpush
