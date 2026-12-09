@extends('layouts.app')
@section('title', 'Bayar Reservasi #' . $reservasi->id)

@section('content')
<div class="max-w-lg mx-auto px-4 py-10">

    <div class="mb-6">
        <a href="{{ route('reservasi.index') }}?tab=riwayat"
           class="text-sm text-muted hover:text-ink flex items-center gap-1 mb-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Kembali
        </a>
        <h1 class="font-serif text-3xl font-semibold text-ink">Pembayaran</h1>
        <p class="text-muted text-sm mt-1">Reservasi #{{ $reservasi->id }}</p>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    @if($reservasi->sudah_dibayar)
    {{-- Sudah bayar --}}
    <div class="bg-green-50 border border-green-200 rounded-2xl p-6 text-center mb-6">
        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <p class="font-semibold text-green-800 text-lg">Pembayaran Diterima</p>
        <p class="text-sm text-green-700 mt-1">
            Bukti dikirim {{ \Carbon\Carbon::parse($reservasi->tanggal_bayar)->translatedFormat('d M Y, H:i') }}
        </p>
        @if($reservasi->bukti_bayar)
        <a href="{{ asset('storage/' . $reservasi->bukti_bayar) }}" target="_blank"
           class="inline-block mt-3 text-xs text-green-700 underline">Lihat bukti pembayaran</a>
        @endif
    </div>
    @else

    {{-- Ringkasan pesanan --}}
    <div class="bg-white rounded-2xl border border-sand p-5 mb-5">
        <h2 class="font-semibold text-ink text-sm mb-3">Ringkasan Pesanan</h2>
        <div class="space-y-2">
            @foreach($reservasi->detailReservasis as $detail)
            <div class="flex items-center justify-between text-sm">
                <span class="text-ink">{{ $detail->barang->nama_barang ?? '-' }} <span class="text-muted">×{{ $detail->jumlah }}</span></span>
                <span class="font-medium">Rp {{ number_format(($detail->barang->harga ?? 0) * $detail->jumlah, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
        <div class="border-t border-sand mt-3 pt-3 flex justify-between items-center">
            <span class="font-semibold text-ink">Total</span>
            <span class="font-serif text-xl font-semibold text-wood">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>
    </div>

    {{-- QRIS --}}
    <div class="bg-white rounded-2xl border border-sand p-5 mb-5 text-center">
        <p class="font-semibold text-ink mb-1">Scan QRIS untuk Bayar</p>
        <p class="text-xs text-muted mb-4">Bayar sesuai total di atas. Tersedia di semua aplikasi dompet digital & mobile banking.</p>
        <div class="flex justify-center">
            <img src="{{ asset('storage/qris.jpg') }}"
                 alt="QRIS Payment"
                 class="w-64 h-64 object-contain rounded-xl border border-sand">
        </div>
        <p class="text-xs text-muted mt-3">Total: <span class="font-bold text-ink">Rp {{ number_format($total, 0, ',', '.') }}</span></p>
    </div>

    {{-- Upload bukti --}}
    <div class="bg-white rounded-2xl border border-sand p-5">
        <h2 class="font-semibold text-ink mb-1">Upload Bukti Pembayaran</h2>
        <p class="text-xs text-muted mb-4">Setelah transfer, upload screenshot bukti bayar agar admin bisa memverifikasi.</p>

        <form method="POST" action="{{ route('reservasi.bayar', $reservasi->id) }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <input type="file" name="bukti_bayar" accept="image/jpg,image/jpeg,image/png"
                       onchange="previewBukti(this)" required
                       class="w-full text-sm text-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-wood/10 file:text-wood hover:file:bg-wood/20">
                @error('bukti_bayar')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <img id="bukti-preview" class="hidden w-full max-h-48 object-contain rounded-xl border border-sand mb-4">

            <button type="submit"
                    class="w-full bg-wood hover:bg-wood-dark text-white font-semibold py-3.5 rounded-full transition-colors">
                Kirim Bukti Pembayaran
            </button>
        </form>
    </div>

    @endif
</div>
@endsection

@push('scripts')
<script>
function previewBukti(input) {
    const img = document.getElementById('bukti-preview');
    if (input.files?.[0]) {
        img.src = URL.createObjectURL(input.files[0]);
        img.classList.remove('hidden');
    } else {
        img.classList.add('hidden');
    }
}
</script>
@endpush
