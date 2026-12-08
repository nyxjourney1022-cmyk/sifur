@extends('layouts.app')
@section('title', 'Riwayat Pesanan Custom')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('reservasi.custom') }}" class="text-sm text-muted hover:text-ink flex items-center gap-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Pesan Custom Baru
            </a>
            <h1 class="font-serif text-3xl font-semibold text-ink">Riwayat Pesanan Custom</h1>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if($errors->has('cancel'))
    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-5">{{ $errors->first('cancel') }}</div>
    @endif

    @if($riwayat->isEmpty())
    <div class="bg-white rounded-2xl border border-sand p-12 text-center">
        <div class="w-14 h-14 bg-sand rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42"/>
            </svg>
        </div>
        <p class="font-serif text-xl text-ink mb-1">Belum ada pesanan custom</p>
        <p class="text-sm text-muted mb-5">Buat pesanan furniture custom pertama kamu.</p>
        <a href="{{ route('reservasi.custom') }}" class="bg-wood text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-wood-dark transition-colors">
            Pesan Sekarang
        </a>
    </div>
    @else
    <div class="space-y-4">
        @foreach($riwayat as $r)
        @php
            $statusColor = match($r->status) {
                'Menunggu'  => 'bg-amber-100 text-amber-800',
                'Diterima'  => 'bg-green-100 text-green-800',
                'Ditolak'   => 'bg-red-100 text-red-800',
                'Selesai'   => 'bg-blue-100 text-blue-800',
                default     => 'bg-sand text-muted',
            };
        @endphp
        <div class="bg-white rounded-2xl border border-sand overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-sand">
                <div class="flex items-center gap-3">
                    <span class="text-sm font-semibold text-ink">Custom #{{ $r->id }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColor }}">{{ $r->status }}</span>
                </div>
                <span class="text-xs text-muted">{{ $r->created_at->translatedFormat('d M Y') }}</span>
            </div>

            <div class="px-5 py-4 grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm">
                <div><p class="text-xs text-muted">Dimensi</p><p class="font-medium">{{ $r->panjang }}×{{ $r->lebar }}×{{ $r->tinggi }} cm</p></div>
                <div><p class="text-xs text-muted">Finishing</p><p class="font-medium capitalize">{{ $r->cat }}</p></div>
                <div><p class="text-xs text-muted">Jenis Kayu</p><p class="font-medium">{{ implode(', ', $r->jenis_kayu) }}</p></div>
                @if($r->foto_referensi)
                <div>
                    <p class="text-xs text-muted mb-1">Foto Ref</p>
                    <a href="{{ asset('storage/'.$r->foto_referensi) }}" target="_blank">
                        <img src="{{ asset('storage/'.$r->foto_referensi) }}" class="w-16 h-16 object-cover rounded-lg">
                    </a>
                </div>
                @endif
                @if($r->harga_estimasi)
                <div><p class="text-xs text-muted">Estimasi Harga</p><p class="font-semibold text-wood">Rp {{ number_format($r->harga_estimasi,0,',','.') }}</p></div>
                @endif
                @if($r->estimasi_selesai)
                <div><p class="text-xs text-muted">Estimasi Selesai</p><p class="font-medium">{{ $r->estimasi_selesai->translatedFormat('d M Y') }}</p></div>
                @endif
            </div>

            @if($r->catatan)
            <div class="px-5 pb-3 text-xs text-muted">Catatan: <span class="text-ink">{{ $r->catatan }}</span></div>
            @endif

            @if($r->catatan_admin)
            <div class="mx-5 mb-4 bg-blue-50 border border-blue-100 rounded-xl px-4 py-3 text-xs text-blue-800">
                <span class="font-semibold">Pesan Admin:</span> {{ $r->catatan_admin }}
            </div>
            @endif

            @if($r->status === 'Menunggu')
            <div class="px-5 pb-4 flex items-center justify-between">
                <span class="text-xs text-muted">Menunggu konfirmasi admin...</span>
                <form method="POST" action="{{ route('reservasi.custom.cancel', $r->id) }}"
                      onsubmit="return confirm('Batalkan pesanan custom #{{ $r->id }}?')">
                    @csrf
                    <button type="submit" class="text-xs text-red-600 font-medium border border-red-200 px-3 py-1.5 rounded-full hover:border-red-400 transition-colors">
                        Batalkan
                    </button>
                </form>
            </div>
            @elseif($r->status === 'Menunggu' || $r->status === 'Diterima')
            <div class="px-5 pb-4">
                <a href="https://wa.me/{{ preg_replace('/\D/','',$whatsapp) }}?text={{ urlencode('Halo, saya ingin menindaklanjuti pesanan custom #'.$r->id) }}"
                   target="_blank"
                   class="text-xs inline-flex items-center gap-1.5 bg-[#25D366] text-white font-semibold px-4 py-2 rounded-full">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Tanya via WhatsApp
                </a>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
