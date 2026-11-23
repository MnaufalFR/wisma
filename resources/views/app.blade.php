<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WismaPku – Wisma & Penginapan Pekanbaru')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    <style>body{font-family:'Plus Jakarta Sans',system-ui,sans-serif}</style>
</head>
<body class="bg-white text-slate-800 antialiased">

<nav class="sticky top-0 z-[1000] bg-white/90 backdrop-blur border-b border-sky-100">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="text-xl font-extrabold text-sky-600">Wisma<span class="text-slate-800">Pku</span></a>
        <div class="hidden md:flex items-center gap-8 text-sm font-semibold">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-sky-600' : 'text-slate-600 hover:text-sky-600' }}">Beranda</a>
            <a href="{{ route('home') }}#peta" class="text-slate-600 hover:text-sky-600">Peta Wisma</a>
            <a href="{{ route('booking.index') }}" class="{{ request()->routeIs('booking.*') ? 'text-sky-600' : 'text-slate-600 hover:text-sky-600' }}">Pesanan Saya</a>
        </div>
        <div class="flex items-center gap-2 text-sm">
            @auth
                <span class="hidden sm:inline text-slate-600">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="px-4 py-2 rounded-full border border-sky-200 text-sky-700 font-semibold hover:bg-sky-50">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-full border border-sky-200 text-sky-700 font-semibold hover:bg-sky-50">Masuk</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-sky-500 text-white font-semibold hover:bg-sky-600">Daftar</a>
                @endif
            @endauth
        </div>
    </div>
    {{-- Menu mobile --}}
    <div class="md:hidden flex justify-around border-t border-sky-50 text-xs font-semibold py-2 text-slate-600">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('home') }}#peta">Peta Wisma</a>
        <a href="{{ route('booking.index') }}">Pesanan Saya</a>
    </div>
</nav>

@if (session('status'))
    <div class="max-w-6xl mx-auto px-4 mt-4"><div class="rounded-xl bg-emerald-50 text-emerald-700 text-sm px-4 py-3">{{ session('status') }}</div></div>
@endif

<main>@yield('content')</main>

<footer class="mt-16 border-t border-sky-100 bg-sky-50">
    <div class="max-w-6xl mx-auto px-4 py-8 text-sm text-slate-500 flex flex-wrap justify-between gap-2">
        <span><b class="text-sky-600">WismaPku</b> – penginapan terpercaya di Kota Pekanbaru</span>
        <span>&copy; {{ date('Y') }} WismaPku</span>
    </div>
</footer>
@stack('scripts')
</body>
</html>
