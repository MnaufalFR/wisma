<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Wisma;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /* =====================================================================
     |  DASHBOARD
     * ===================================================================*/
    public function dashboard()
    {
        $stats = [
            'wisma_terdaftar'  => Wisma::where('status', Wisma::STATUS_APPROVED)->count(),
            'wisma_pending'    => Wisma::where('status', Wisma::STATUS_PENDING)->count(),
            'total_transaksi'  => Transaction::count(),
            'total_pengguna'   => User::whereIn('role', [User::ROLE_USER, User::ROLE_VENDOR])->count(),
            'total_pendapatan' => (int) Transaction::whereIn('status', Transaction::STATUS_PENDAPATAN)->sum('total_harga'),
        ];

        $pendingTerbaru   = Wisma::with('vendor:id,name')->pending()->latest()->take(5)->get();
        $transaksiTerbaru = Transaction::with(['wisma:id,name', 'user:id,name'])->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'pendingTerbaru', 'transaksiTerbaru'));
    }

    /* =====================================================================
     |  PANEL VERIFIKASI WISMA
     * ===================================================================*/
    public function wismaIndex(Request $request)
    {
        $status = $request->query('status', Wisma::STATUS_PENDING);
        $q      = trim((string) $request->query('q', ''));

        $counts = [
            'pending'  => Wisma::where('status', Wisma::STATUS_PENDING)->count(),
            'approved' => Wisma::where('status', Wisma::STATUS_APPROVED)->count(),
            'rejected' => Wisma::where('status', Wisma::STATUS_REJECTED)->count(),
        ];
        $counts['all'] = array_sum($counts);

        $wismas = Wisma::with('vendor:id,name,email')
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('address', 'like', "%{$q}%")
                      ->orWhereHas('vendor', fn ($v) => $v->where('name', 'like', "%{$q}%"));
                });
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('admin.wisma.index', compact('wismas', 'counts', 'status', 'q'));
    }

    /**
     * APPROVE: wisma + titik peta langsung aktif dan otomatis tampil
     * di halaman publik (HomeController memakai scope Wisma::tampil()).
     */
    public function approve(Wisma $wisma)
    {
        $k = $wisma->kelengkapan;

        if (!$k['lengkap']) {
            $kurang = [];
            if (!$k['ktp'])  $kurang[] = 'KTP';
            if (!$k['izin']) $kurang[] = 'Izin usaha';
            if (!$k['peta']) $kurang[] = 'Titik koordinat peta';

            return back()->with('error', 'Wisma "' . $wisma->nama . '" belum bisa disetujui. Belum lengkap: ' . implode(', ', $kurang) . '.');
        }

        DB::transaction(function () use ($wisma) {
            $wisma->update([
                'status'           => Wisma::STATUS_APPROVED,
                'is_active'        => true,
                'rejection_note' => null,
                'verified_by'      => auth()->id(),
                'verified_at'      => now(),
            ]);
        });

        return back()->with('success', 'Wisma "' . $wisma->nama . '" disetujui dan kini tampil di halaman pencarian publik.');
    }

    /**
     * REJECT: wisma dinonaktifkan dan langsung hilang dari halaman publik.
     * Berlaku juga untuk mencabut persetujuan wisma yang sudah approved.
     */
    public function reject(Request $request, Wisma $wisma)
    {
        $data = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.min'      => 'Alasan penolakan minimal 10 karakter.',
        ]);

        DB::transaction(function () use ($wisma, $data) {
            $wisma->update([
                'status'           => Wisma::STATUS_REJECTED,
                'is_active'        => false,
                'rejection_note' => $data['alasan_penolakan'],
                'verified_by'      => auth()->id(),
                'verified_at'      => now(),
            ]);
        });

        return back()->with('success', 'Wisma "' . $wisma->nama . '" ditolak dan tidak ditampilkan di halaman publik.');
    }

    /**
     * Menampilkan dokumen KTP/Izin hanya untuk admin.
     * Mencari di disk 'local' (private) lebih dulu, lalu 'public'.
     */
    public function dokumen(Wisma $wisma, string $jenis)
    {
        $path = $jenis === 'ktp' ? $wisma->dokumen_ktp : $wisma->dokumen_izin;

        abort_if(blank($path), 404, 'Dokumen belum diunggah.');

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path);
            }
        }

        abort(404, 'File dokumen tidak ditemukan di storage.');
    }

    /* =====================================================================
     |  MONITORING TRANSAKSI
     * ===================================================================*/
    public function transaksiIndex(Request $request)
    {
        $query = Transaction::with(['wisma:id,name', 'user:id,name,email'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(function ($w) use ($term) {
                    $w->where('kode_transaksi', 'like', $term)
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term));
                });
            })
            ->when($request->filled('wisma_id'), fn ($q) => $q->where('wisma_id', $request->wisma_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('created_at', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('created_at', '<=', $request->sampai));

        // Ringkasan sesuai filter yang aktif
        $ringkasan = [
            'jumlah'     => (clone $query)->count(),
            'pendapatan' => (int) (clone $query)->whereIn('status', Transaction::STATUS_PENDAPATAN)->sum('total_harga'),
        ];

        $transaksi = $query->latest()->paginate(15)->withQueryString();

        // Rekap pendapatan per wisma (10 teratas)
        $rekapWisma = Wisma::query()
            ->withCount('transactions')
            ->withSum(['transactions as pendapatan' => function ($q) {
                $q->whereIn('status', Transaction::STATUS_PENDAPATAN);
            }], 'total_harga')
            ->having('transactions_count', '>', 0)
            ->orderByDesc('pendapatan')
            ->take(10)
            ->get();

        $daftarWisma = Wisma::orderBy('name')->get(['id', 'name']);

        return view('admin.transaksi.index', compact('transaksi', 'ringkasan', 'rekapWisma', 'daftarWisma'));
    }
}
