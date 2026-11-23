@extends('layouts.admin')

@section('title', 'Verifikasi Wisma')

@section('content')
<div class="mb-3">
    <h3 class="mb-0">Panel Verifikasi Dokumen &amp; Titik Peta Mitra</h3>
    <small class="text-muted">Periksa kelengkapan KTP, izin usaha, dan lokasi wisma sebelum disetujui.</small>
</div>

{{-- TAB STATUS + PENCARIAN --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <ul class="nav nav-pills">
            @foreach(['pending' => 'Pending', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'all' => 'Semua'] as $key => $label)
                <li class="nav-item">
                    <a class="nav-link {{ $status === $key ? 'active' : '' }}"
                       href="{{ route('admin.wisma.index', ['status' => $key]) }}">
                        {{ $label }} <span class="badge bg-light text-dark ms-1">{{ $counts[$key] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <form method="GET" action="{{ route('admin.wisma.index') }}" class="d-flex gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama / alamat / mitra...">
            <button class="btn btn-primary"><i class="bi bi-search"></i></button>
        </form>
    </div>
</div>

{{-- DAFTAR PENGAJUAN --}}
<div class="row g-4">
    @forelse($wismas as $wisma)
        @php $k = $wisma->kelengkapan; @endphp
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="mb-0">{{ $wisma->nama }}</h5>
                        <small class="text-muted">
                            <i class="bi bi-person me-1"></i>{{ $wisma->vendor->name ?? '-' }}
                            ({{ $wisma->vendor->email ?? '-' }})
                        </small>
                    </div>
                    @php
                        $statusBadge = match($wisma->status) {
                            'approved' => ['success', 'Disetujui'],
                            'rejected' => ['danger', 'Ditolak'],
                            default    => ['warning', 'Pending'],
                        };
                    @endphp
                    <span class="badge bg-{{ $statusBadge[0] }}">{{ $statusBadge[1] }}</span>
                </div>

                <div class="card-body">
                    <p class="mb-1"><i class="bi bi-geo-alt me-1"></i>{{ $wisma->alamat }}</p>
                    <p class="mb-1"><i class="bi bi-cash me-1"></i>Rp {{ number_format($wisma->harga_per_malam, 0, ',', '.') }} / malam
                        @if($wisma->no_telepon) &middot; <i class="bi bi-telephone me-1"></i>{{ $wisma->no_telepon }} @endif
                    </p>
                    <p class="text-muted small">Diajukan {{ $wisma->created_at->translatedFormat('d F Y, H:i') }}</p>

                    {{-- KELENGKAPAN SYARAT --}}
                    <div class="border rounded p-3 mb-3 bg-light">
                        <div class="fw-semibold mb-2">Kelengkapan Syarat</div>
                        <div class="row">
                            <div class="col-sm-6 check-item mb-2">
                                @if($k['ktp'])
                                    <i class="bi bi-check-circle-fill text-success"></i> KTP
                                    <a href="{{ route('admin.wisma.dokumen', [$wisma, 'ktp']) }}" target="_blank" class="ms-1">Lihat</a>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger"></i> KTP <span class="text-danger">(belum ada)</span>
                                @endif
                            </div>
                            <div class="col-sm-6 check-item mb-2">
                                @if($k['izin'])
                                    <i class="bi bi-check-circle-fill text-success"></i> Izin Usaha
                                    <a href="{{ route('admin.wisma.dokumen', [$wisma, 'izin']) }}" target="_blank" class="ms-1">Lihat</a>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger"></i> Izin Usaha <span class="text-danger">(belum ada)</span>
                                @endif
                            </div>
                            <div class="col-12 check-item">
                                @if($k['peta'])
                                    <i class="bi bi-check-circle-fill text-success"></i> Titik Peta:
                                    <code>{{ $wisma->latitude }}, {{ $wisma->longitude }}</code>
                                    <a href="https://www.google.com/maps?q={{ $wisma->latitude }},{{ $wisma->longitude }}" target="_blank" class="ms-1">Buka di Google Maps</a>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger"></i> Titik Peta <span class="text-danger">(belum diisi)</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- PETA --}}
                    <div class="mini-map mb-3"
                         data-lat="{{ $wisma->latitude }}"
                         data-lng="{{ $wisma->longitude }}"
                         data-nama="{{ $wisma->nama }}"></div>

                    @if($wisma->status === 'rejected' && $wisma->alasan_penolakan)
                        <div class="alert alert-danger py-2 mb-0">
                            <strong>Alasan penolakan:</strong> {{ $wisma->alasan_penolakan }}
                        </div>
                    @endif
                </div>

                {{-- TOMBOL AKSI --}}
                <div class="card-footer bg-white d-flex gap-2 justify-content-end">
                    @if($wisma->status !== 'approved')
                        <form method="POST" action="{{ route('admin.wisma.approve', $wisma) }}"
                              onsubmit="return confirm('Setujui wisma {{ addslashes($wisma->nama) }}? Wisma akan langsung tampil di halaman publik.');">
                            @csrf
                            <button type="submit" class="btn btn-success" @disabled(!$k['lengkap'])
                                    title="{{ $k['lengkap'] ? 'Setujui wisma' : 'Syarat belum lengkap' }}">
                                <i class="bi bi-check-lg me-1"></i> Approve
                            </button>
                        </form>
                    @endif

                    @if($wisma->status !== 'rejected')
                        <button type="button" class="btn btn-danger"
                                data-bs-toggle="modal" data-bs-target="#rejectModal"
                                data-action="{{ route('admin.wisma.reject', $wisma) }}"
                                data-nama="{{ $wisma->nama }}">
                            <i class="bi bi-x-lg me-1"></i> {{ $wisma->status === 'approved' ? 'Cabut / Reject' : 'Reject' }}
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center text-muted py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    Tidak ada data wisma pada kategori ini.
                </div>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $wismas->links() }}</div>

{{-- MODAL REJECT --}}
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="rejectForm" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tolak Wisma: <span id="rejectNama" class="fw-bold"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label for="alasan_penolakan" class="form-label">Alasan penolakan <span class="text-danger">*</span></label>
                <textarea name="alasan_penolakan" id="alasan_penolakan" rows="4" class="form-control" required minlength="10"
                          placeholder="Contoh: Foto KTP buram, izin usaha sudah kedaluwarsa, titik peta tidak sesuai alamat."></textarea>
                <div class="form-text">Alasan ini akan terlihat oleh mitra agar dapat memperbaiki pengajuan.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i> Tolak Wisma</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Peta kecil pada tiap kartu
    document.querySelectorAll('.mini-map').forEach(function (el) {
        const lat = parseFloat(el.dataset.lat);
        const lng = parseFloat(el.dataset.lng);

        if (isNaN(lat) || isNaN(lng)) {
            el.classList.add('d-flex', 'align-items-center', 'justify-content-center', 'bg-light', 'text-muted', 'border');
            el.innerHTML = '<span><i class="bi bi-geo-alt-fill me-1"></i> Koordinat belum diisi</span>';
            return;
        }

        const map = L.map(el, { scrollWheelZoom: false }).setView([lat, lng], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map).bindPopup(el.dataset.nama).openPopup();
    });

    // Isi data modal Reject
    document.getElementById('rejectModal').addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        document.getElementById('rejectForm').action = btn.dataset.action;
        document.getElementById('rejectNama').textContent = btn.dataset.nama;
        document.getElementById('alasan_penolakan').value = '';
    });
</script>
@endpush
