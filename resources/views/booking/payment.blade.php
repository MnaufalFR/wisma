@extends('layouts.app')
@section('title', 'Pembayaran ' . $booking->code)

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-extrabold">Pembayaran</h1>
    <p class="text-slate-500 text-sm">Kode booking <b class="text-slate-800">{{ $booking->code }}</b> · selesaikan pembayaran lalu unggah bukti.</p>

    <div class="mt-6 grid md:grid-cols-5 gap-6">
        <form method="POST" action="{{ route('booking.pay', $booking) }}" enctype="multipart/form-data" class="md:col-span-3 rounded-2xl border border-sky-100 p-5 space-y-5">
            @csrf
            <div>
                <p class="text-sm font-semibold mb-2">Pilih metode pembayaran</p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2" id="methods">
                    @foreach (['qris' => 'QRIS', 'bca' => 'BCA VA', 'bri' => 'BRI VA', 'mandiri' => 'Mandiri VA'] as $k => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="{{ $k }}" class="peer sr-only" @checked(old('payment_method', 'qris') === $k)>
                            <span class="block text-center text-sm font-semibold rounded-xl border border-sky-200 py-2.5 peer-checked:bg-sky-500 peer-checked:text-white peer-checked:border-sky-500 peer-focus-visible:ring-2 peer-focus-visible:ring-sky-400">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div id="p-qris" class="pane text-center bg-sky-50 rounded-2xl p-5">
                <div id="qr" class="inline-block bg-white p-3 rounded-xl"></div>
                <p class="text-sm mt-3">Pindai dengan aplikasi e-wallet atau mobile banking.</p>
                <p class="text-xs text-slate-500">Kode QRIS ini simulasi untuk keperluan demo.</p>
            </div>
            @foreach (\App\Models\Booking::BANKS as $k => [$bank])
                <div id="p-{{ $k }}" class="pane hidden bg-sky-50 rounded-2xl p-5 text-center">
                    <p class="text-sm text-slate-500">Nomor Virtual Account {{ $bank }}</p>
                    <p class="text-2xl font-extrabold tracking-widest text-sky-700 my-2" id="va-{{ $k }}">{{ $booking->vaNumber($k) }}</p>
                    <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('va-{{ $k }}').textContent);this.textContent='Tersalin'" class="text-sm font-semibold text-sky-600">Salin nomor</button>
                    <p class="text-xs text-slate-500 mt-2">Transfer tepat sebesar Rp {{ number_format($booking->total_price, 0, ',', '.') }}. Nomor ini simulasi.</p>
                </div>
            @endforeach

            <div>
                <label class="text-sm font-semibold">Bukti pembayaran / transfer</label>
                <input type="file" name="proof" id="proof" accept="image/*" required class="mt-1 w-full rounded-xl border border-sky-200 text-sm p-2 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-100 file:text-sky-700 file:px-3 file:py-1.5">
                <img id="proofPrev" class="hidden mt-3 h-40 rounded-xl object-cover" alt="Pratinjau bukti">
                @error('proof')<p class="text-sm text-rose-600 mt-1">{{ $message }}</p>@enderror
                @error('payment_method')<p class="text-sm text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <button class="w-full py-3 rounded-xl bg-sky-500 hover:bg-sky-600 text-white font-bold">Kirim bukti &amp; selesaikan pembayaran</button>
        </form>

        <aside class="md:col-span-2 h-fit rounded-2xl border border-sky-100 bg-sky-50 p-5 text-sm space-y-2">
            <h2 class="font-bold text-base">{{ $booking->wisma->name }}</h2>
            <p class="text-slate-600">{{ $booking->roomType->type }} × {{ $booking->rooms_count }}</p>
            <p class="text-slate-600">{{ $booking->check_in->translatedFormat('d M Y') }} – {{ $booking->check_out->translatedFormat('d M Y') }} ({{ $booking->nights }} malam)</p>
            <hr class="border-sky-200">
            <div class="flex justify-between items-center"><span class="font-semibold">Total bayar</span><b class="text-sky-600 text-xl">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</b></div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById('qr'), {text: 'WISMAPKU-QRIS|{{ $booking->code }}|{{ $booking->total_price }}', width: 180, height: 180, colorDark: '#0369a1'});
const show = () => {
    const v = document.querySelector('[name=payment_method]:checked').value;
    document.querySelectorAll('.pane').forEach(p => p.classList.toggle('hidden', p.id !== 'p-' + v));
};
document.querySelectorAll('[name=payment_method]').forEach(r => r.addEventListener('change', show));
show();
document.getElementById('proof').addEventListener('change', e => {
    const f = e.target.files[0], p = document.getElementById('proofPrev');
    if (f) { p.src = URL.createObjectURL(f); p.classList.remove('hidden'); }
});
</script>
@endpush
