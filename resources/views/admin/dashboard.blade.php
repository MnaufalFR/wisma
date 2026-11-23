@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">Dashboard Superadmin</h3>
        <small class="text-muted">Ringkasan platform WismaPku Pekanbaru</small>
    </div>
</div>

{{-- STATISTIK --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary-subtle text-primary me-3"><i class="bi bi-buildings"></i></div>
                <div>
                    <div class="text-muted small">Wisma Terdaftar (Aktif)</div>
                    <div class="fs-3 fw-bold">{{ number_format($stats['wisma_terdaftar'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <a href="{{ route('admin.wisma.index', ['status' => 'pending']) }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-warning-subtle text-warning me-3"><i class="bi bi-hourglass-split"></i></div>
                    <div>
                        <div class="text-muted small">Wisma Pending</div>
                        <div class="fs-3 fw-bold text-dark">{{ number_format($stats['wisma_pending'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success-subtle text-success me-3"><i class="bi bi-receipt"></i></div>
                <div>
                    <div class="text-muted small">Total Transaksi</div>
                    <div class="fs-3 fw-bold">{{ number_format($stats['total_transaksi'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info-subtle text-info me-3"><i class="bi bi-people"></i></div>
                <div>
                    <div class="text-muted small">Total Pengguna</div>
                    <div class="fs-3 fw-bold">{{ number_format($stats['total_pengguna'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body d-flex align-items-center">
        <div class="stat-icon bg-success text-white me-3"><i class="bi bi-cash-stack"></i></div>
        <div>
            <div class="text-muted small">Total Pendapatan Platform (transaksi lunas &amp; selesai)</div>
            <div class="fs-3 fw-bold">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- PENGAJUAN TERBARU --}}
    <div class="col-xl-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-patch-check me-1"></i> Pengajuan Wisma Terbaru</strong>
                <a href="{{ route('admin.wisma.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($pendingTerbaru as $w)
                    <a href="{{ route('admin.wisma.index', ['status' => 'pending', 'q' => $w->nama]) }}" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $w->nama }}</strong>
                            <small class="text-muted">{{ $w->created_at->diffForHumans() }}</small>
                        </div>
                        <small class="text-muted">Mitra: {{ $w->vendor->name ?? '-' }} &middot; {{ $w->alamat }}</small>
                    </a>
                @empty
                    <div class="list-group-item text-center text-muted py-4">
                        <i class="bi bi-check2-circle fs-3 d-block"></i> Tidak ada pengajuan menunggu verifikasi.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- TRANSAKSI TERBARU --}}
    <div class="col-xl-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-receipt me-1"></i> Transaksi Terbaru</strong>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Kode</th><th>Wisma</th><th>Tamu</th><th class="text-end">Total</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    @forelse($transaksiTerbaru as $t)
                        <tr>
                            <td><small class="fw-semibold">{{ $t->kode_transaksi }}</small></td>
                            <td>{{ $t->wisma->nama ?? '-' }}</td>
                            <td>{{ $t->user->name ?? '-' }}</td>
                            <td class="text-end">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $badge = match($t->status) {
                                        'paid' => 'success', 'completed' => 'primary',
                                        'cancelled' => 'danger', default => 'warning',
                                    };
                                @endphp
                                <span class="badge bg-{{ $badge }}">{{ ucfirst($t->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
