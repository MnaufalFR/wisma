@extends('layouts.admin')

@section('title', 'Monitoring Transaksi')

@section('content')
<div class="mb-3">
    <h3 class="mb-0">Monitoring Laporan Transaksi</h3>
    <small class="text-muted">Seluruh transaksi dari semua wisma di Pekanbaru</small>
</div>

{{-- FILTER --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.transaksi.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Cari kode / nama tamu</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="TRX-... / nama">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Wisma</label>
                <select name="wisma_id" class="form-select">
                    <option value="">Semua wisma</option>
                    @foreach($daftarWisma as $w)
                        <option value="{{ $w->id }}" @selected(request('wisma_id') == $w->id)>{{ $w->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    @foreach(['pending' => 'Pending', 'paid' => 'Lunas', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Dari tanggal</label>
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Sampai tanggal</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control">
            </div>
            <div class="col-12 d-flex gap-2 mt-2">
                <button class="btn btn-primary"><i class="bi bi-funnel me-1"></i> Terapkan</button>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- RINGKASAN --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Jumlah Transaksi (sesuai filter)</div>
                <div class="fs-3 fw-bold">{{ number_format($ringkasan['jumlah'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Pendapatan (lunas &amp; selesai, sesuai filter)</div>
                <div class="fs-3 fw-bold text-success">Rp {{ number_format($ringkasan['pendapatan'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- TABEL TRANSAKSI --}}
    <div class="col-xl-8">
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Wisma</th>
                            <th>Tamu</th>
                            <th>Check-in / out</th>
                            <th class="text-end">Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($transaksi as $t)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $t->kode_transaksi }}</div>
                                <small class="text-muted">{{ $t->created_at->format('d M Y H:i') }}</small>
                            </td>
                            <td>{{ $t->wisma->nama ?? '-' }}</td>
                            <td>
                                {{ $t->user->name ?? '-' }}
                                <div class="small text-muted">{{ $t->user->email ?? '' }}</div>
                            </td>
                            <td class="small">
                                {{ optional($t->check_in)->format('d M Y') }}<br>
                                {{ optional($t->check_out)->format('d M Y') }}
                                <span class="text-muted">({{ $t->jumlah_malam }} malam)</span>
                            </td>
                            <td class="text-end">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $badge = match($t->status) {
                                        'paid' => ['success', 'Lunas'], 'completed' => ['primary', 'Selesai'],
                                        'cancelled' => ['danger', 'Dibatalkan'], default => ['warning', 'Pending'],
                                    };
                                @endphp
                                <span class="badge bg-{{ $badge[0] }}">{{ $badge[1] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-5">Tidak ada transaksi yang cocok.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $transaksi->links() }}</div>
        </div>
    </div>

    {{-- REKAP PER WISMA --}}
    <div class="col-xl-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white"><strong><i class="bi bi-bar-chart me-1"></i> Rekap Pendapatan per Wisma</strong></div>
            <ul class="list-group list-group-flush">
                @forelse($rekapWisma as $r)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">{{ $r->nama }}</div>
                            <small class="text-muted">{{ $r->transactions_count }} transaksi</small>
                        </div>
                        <span class="fw-semibold text-success">Rp {{ number_format($r->pendapatan ?? 0, 0, ',', '.') }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted py-4">Belum ada data.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
