@extends('layouts.app')
@section('title', 'Pilih Pengiriman — Reservasi #' . $reservasi->id)

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">

    <div class="mb-6">
        <a href="{{ route('reservasi.index') }}?tab=riwayat" class="text-sm text-muted hover:text-ink flex items-center gap-1 mb-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Kembali ke Riwayat
        </a>
        <h1 class="font-serif text-3xl font-semibold text-ink">Pilih Metode Pengiriman</h1>
        <p class="text-muted text-sm mt-1">Reservasi #{{ $reservasi->id }} — sudah disetujui admin</p>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- Info estimasi --}}
    <div class="bg-white rounded-2xl border border-sand p-5 mb-5">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-9 h-9 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                <svg class="w-4.5 h-4.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <p class="font-semibold text-ink text-sm">Reservasi Diterima!</p>
                <p class="text-xs text-muted">Estimasi pengerjaan: <span class="font-bold text-wood">{{ $estHari }} hari</span></p>
            </div>
        </div>

        {{-- Ringkasan barang --}}
        <div class="space-y-2">
            @foreach($reservasi->detailReservasis as $detail)
            <div class="flex items-center gap-3 text-sm">
                @if($detail->barang?->gambar_url)
                <img src="{{ $detail->barang->gambar_url }}" class="w-10 h-10 rounded-lg object-cover shrink-0">
                @else
                <div class="w-10 h-10 rounded-lg bg-sand shrink-0"></div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-ink truncate">{{ $detail->barang->nama_barang ?? '-' }}</p>
                </div>
                <span class="text-muted shrink-0">×{{ $detail->jumlah }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Form pilih metode --}}
    <form method="POST" action="{{ route('reservasi.pilih-metode', $reservasi->id) }}">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
            {{-- Transfer / Non-COD --}}
            <label class="flex items-start gap-3 p-4 rounded-2xl border-2 cursor-pointer transition-colors border-wood bg-wood/5" id="lbl-noncod">
                <input type="radio" name="metode_pengiriman" value="non-cod" checked
                       class="mt-0.5 accent-wood" onchange="toggleMetode('noncod')">
                <div>
                    <p class="text-sm font-semibold text-ink">Transfer (Non-COD)</p>
                    <p class="text-xs text-muted mt-0.5">Bayar duluan, berangkat serentak Senin</p>
                    <p class="text-xs font-semibold text-wood mt-1">
                        Jadwal kirim: {{ \Carbon\Carbon::parse($seninKirim)->translatedFormat('d M Y') }}
                    </p>
                </div>
            </label>

            {{-- COD --}}
            <label class="flex items-start gap-3 p-4 rounded-2xl border-2 cursor-pointer transition-colors border-sand" id="lbl-cod">
                <input type="radio" name="metode_pengiriman" value="cod"
                       class="mt-0.5 accent-wood" onchange="toggleMetode('cod')">
                <div>
                    <p class="text-sm font-semibold text-ink">COD (Bayar di Tempat)</p>
                    <p class="text-xs text-muted mt-0.5">Ambil sendiri / antar, bayar saat terima</p>
                    <p class="text-xs text-muted mt-1">Janjian waktu & tempat via WhatsApp</p>
                </div>
            </label>
        </div>

        {{-- Info COD --}}
        <div id="info-cod" class="hidden bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 text-sm text-amber-800 mb-5 flex items-start gap-2">
            <svg class="w-4 h-4 mt-0.5 shrink-0 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            <span>Setelah memilih COD, kamu akan diarahkan ke WhatsApp untuk janjian waktu dan lokasi pengambilan dengan tim kami.</span>
        </div>

        <button type="submit"
                class="w-full bg-wood hover:bg-wood-dark text-white font-semibold py-3.5 rounded-full transition-colors">
            Konfirmasi Pilihan
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
function toggleMetode(val) {
    const isCod = val === 'cod';
    document.getElementById('lbl-noncod').classList.toggle('border-wood', !isCod);
    document.getElementById('lbl-noncod').classList.toggle('bg-wood/5', !isCod);
    document.getElementById('lbl-noncod').classList.toggle('border-sand', isCod);
    document.getElementById('lbl-cod').classList.toggle('border-wood', isCod);
    document.getElementById('lbl-cod').classList.toggle('bg-wood/5', isCod);
    document.getElementById('lbl-cod').classList.toggle('border-sand', !isCod);
    document.getElementById('info-cod').classList.toggle('hidden', !isCod);
}
</script>
@endpush
