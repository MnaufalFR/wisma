<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Superadmin WismaPku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        body { background: #f4f6f9; }
        .sidebar { width: 250px; min-height: 100vh; background: #1f2d3d; }
        .sidebar .nav-link { color: #c2c7d0; border-radius: .5rem; margin-bottom: .25rem; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar .nav-link.active { background: #0d6efd; color: #fff; }
        .stat-icon { width: 54px; height: 54px; display: flex; align-items: center; justify-content: center; border-radius: 12px; font-size: 1.6rem; }
        .mini-map { height: 220px; border-radius: .5rem; z-index: 0; }
        .check-item { font-size: .9rem; }
        @media (max-width: 991px) { .sidebar { width: 100%; min-height: auto; } }
    </style>
</head>
<body>
<div class="d-lg-flex">

    {{-- SIDEBAR --}}
    <aside class="sidebar p-3 flex-shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-white text-decoration-none mb-4">
            <i class="bi bi-buildings fs-3 me-2"></i>
            <span class="fs-5 fw-bold">WismaPku <small class="d-block fs-6 fw-normal text-white-50">Superadmin</small></span>
        </a>

        @php $pendingBadge = \App\Models\Wisma::pending()->count(); @endphp

        <ul class="nav flex-column">
            <li>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->routeIs('admin.wisma.*') ? 'active' : '' }}" href="{{ route('admin.wisma.index') }}">
                    <i class="bi bi-patch-check me-2"></i> Verifikasi Wisma
                    @if($pendingBadge > 0)
                        <span class="badge bg-danger ms-1">{{ $pendingBadge }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}" href="{{ route('admin.transaksi.index') }}">
                    <i class="bi bi-receipt me-2"></i> Monitoring Transaksi
                </a>
            </li>
            <li class="mt-3">
                <a class="nav-link" href="{{ route('home') }}" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-2"></i> Lihat Situs Publik
                </a>
            </li>
        </ul>

        <hr class="border-secondary">
        <div class="text-white-50 small mb-2"><i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}</div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button>
        </form>
    </aside>

    {{-- KONTEN --}}
    <main class="flex-grow-1 p-3 p-lg-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@stack('scripts')
</body>
</html>
