<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Pemilik') - WismaPku</title>
    {{-- Ganti dengan @vite(...) jika proyek Anda sudah memakai Tailwind via Vite --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: #F3F9FF; color: #0F2A43; }
        .card { background: #fff; border: 1px solid #DCEBFA; border-radius: 16px; }
        :focus-visible { outline: 2px solid #0EA5E9; outline-offset: 2px; }
        .inp { width: 100%; padding: .55rem .75rem; font-size: .875rem; border: 1px solid #BAD9F5; border-radius: .6rem; background: #fff; }
        .inp:focus { border-color: #0EA5E9; }
        .btn { display: inline-block; padding: .55rem 1rem; font-size: .875rem; font-weight: 700; border-radius: .6rem; cursor: pointer; }
        .btn-primary { background: #0EA5E9; color: #fff; } .btn-primary:hover { background: #0284C7; }
        .btn-soft { border: 1px solid #BAD9F5; color: #0369A1; background: #fff; } .btn-soft:hover { background: #F0F9FF; }
        .btn-danger { border: 1px solid #FECDD3; color: #E11D48; background: #fff; } .btn-danger:hover { background: #FFF1F2; }
    </style>
    @stack('head')
</head>
<body class="min-h-screen">
@php
    $w = auth()->user()->wisma ?? null;
    $isApproved = $w && $w->status === 'approved';
    $unread = $isApproved ? $w->chatMessages()->where('sender', 'customer')->whereNull('read_at')->count() : 0;
    $pendingPay = $isApproved ? $w->bookings()->where('payment_status', 'pending')->count() : 0;
    $nav = [
        ['vendor.dashboard', 'Ringkasan', 'vendor.dashboard', 0],
        ['vendor.rooms.index', 'Tipe kamar', 'vendor.rooms.*', 0],
        ['vendor.bookings.index', 'Pesanan masuk', 'vendor.bookings.*', $pendingPay],
        ['vendor.chat', 'Live chat', 'vendor.chat*', $unread],
    ];
@endphp

<div class="md:flex min-h-screen">
    <aside class="md:w-60 md:shrink-0 bg-white border-b md:border-b-0 md:border-r border-sky-100">
        <div class="px-4 py-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-sky-500 text-white grid place-items-center font-extrabold">W</div>
            <div class="min-w-0">
                <p class="font-extrabold leading-tight">WismaPku</p>
                <p class="text-xs text-slate-500 truncate">{{ $w->name ?? 'Portal pemilik' }}</p>
            </div>
        </div>
        @if($isApproved)
        <nav class="px-2 pb-3 flex md:block gap-1 overflow-x-auto text-sm font-semibold">
            @foreach($nav as [$route, $label, $pattern, $badge])
                <a href="{{ route($route) }}"
                   class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg whitespace-nowrap {{ request()->routeIs($pattern) ? 'bg-sky-500 text-white' : 'text-slate-600 hover:bg-sky-50' }}">
                    {{ $label }}
                    @if($badge)<span class="px-1.5 text-xs rounded-full {{ request()->routeIs($pattern) ? 'bg-white text-sky-600' : 'bg-rose-500 text-white' }}">{{ $badge }}</span>@endif
                </a>
            @endforeach
        </nav>
        @endif
        <form method="POST" action="{{ route('logout') }}" class="px-4 pb-4 hidden md:block">
            @csrf
            <button class="text-sm text-slate-500 hover:text-sky-700">Keluar</button>
        </form>
    </aside>

    <main class="flex-1 min-w-0 p-4 md:p-6 space-y-5">
        @if(session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm px-4 py-3" role="status">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm px-4 py-3" role="alert">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
