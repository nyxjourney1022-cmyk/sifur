@extends('layouts.app')
@section('title', $produk->nama_barang)
@section('description', 'Beli ' . $produk->nama_barang . ' — furniture kayu berkualitas.')

@section('content')
<div class="max-w-6xl mx-auto px-6 lg:px-8 py-12">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-muted mb-8">
        <a href="{{ route('home') }}" class="hover:text-ink transition-colors">Beranda</a>
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <a href="{{ route('katalog') }}" class="hover:text-ink transition-colors">Katalog</a>
        @if($produk->kategori)
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <a href="{{ route('katalog') }}?kategori={{ urlencode($produk->kategori) }}" class="hover:text-ink transition-colors">
            {{ $produk->kategori }}
        </a>
        @endif
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-ink font-medium truncate max-w-[200px]">{{ $produk->nama_barang }}</span>
    </nav>

    {{-- Main grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">

        {{-- ── Gambar ─────────────────────────────────────── --}}
        <div>
            <div class="aspect-square rounded-[2rem] overflow-hidden bg-sand">
                @if($produk->gambar_url)
                    <img src="{{ $produk->gambar_url }}"
                         alt="{{ $produk->nama_barang }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-end pb-16 gap-2">
                        <div class="w-2/5 h-36 bg-wood/40 rounded-t-3xl rounded-b-xl"></div>
                        <div class="w-1/2 h-3 bg-wood/20 rounded-full"></div>
                    </div>
                @endif
            </div>

            {{-- Stok badge --}}
            @if($produk->stok_barang <= 0)
            <div class="mt-4 bg-red-50 border border-red-100 rounded-2xl px-4 py-3 flex items-center gap-2">
                <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                </svg>
                <p class="text-sm text-red-700 font-medium">Stok habis — hubungi kami untuk pre-order</p>
            </div>
            @elseif($produk->stok_barang <= 5)
            <div class="mt-4 bg-amber-50 border border-amber-100 rounded-2xl px-4 py-3 flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z"/>
                </svg>
                <p class="text-sm text-amber-700 font-medium">Stok terbatas — tersisa {{ $produk->stok_barang }} unit</p>
            </div>
            @endif
        </div>

        {{-- ── Info Produk ─────────────────────────────────── --}}
        <div class="flex flex-col">
            @if($produk->kategori)
            <span class="text-xs font-semibold tracking-widest uppercase text-olive mb-3">
                {{ $produk->kategori }}
            </span>
            @endif

            <h1 class="font-serif text-4xl font-medium text-ink leading-tight mb-4">
                {{ $produk->nama_barang }}
            </h1>

            {{-- Rating --}}
            @if($avgRating > 0)
            <div class="flex items-center gap-2 mb-4">
                <div class="flex text-amber-400">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= round($avgRating))
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @else
                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endif
                    @endfor
                </div>
                <span class="text-sm font-semibold text-ink">{{ number_format($avgRating, 1) }}</span>
                <span class="text-sm text-muted">({{ $totalReviews }} ulasan)</span>
            </div>
            @else
            <p class="text-sm text-muted mb-4">Belum ada ulasan</p>
            @endif

            {{-- Harga --}}
            <div class="mb-6">
                <p class="font-serif text-4xl font-medium text-wood">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </p>
            </div>

            {{-- Spesifikasi --}}
            <div class="bg-sand rounded-2xl p-5 mb-6 space-y-3">
                <h3 class="text-sm font-semibold text-ink mb-3">Spesifikasi</h3>
                @if($produk->kayu)
                <div class="flex items-center justify-between text-sm">
                    <span class="text-muted">Jenis Kayu</span>
                    <span class="font-medium text-ink">{{ $produk->kayu->jenis_kayu }}</span>
                </div>
                @endif
                @if($produk->kategori)
                <div class="flex items-center justify-between text-sm">
                    <span class="text-muted">Kategori</span>
                    <span class="font-medium text-ink">{{ $produk->kategori }}</span>
                </div>
                @endif
                <div class="flex items-center justify-between text-sm">
                    <span class="text-muted">Stok</span>
                    <span class="font-medium {{ $produk->stok_barang > 5 ? 'text-green-700' : ($produk->stok_barang > 0 ? 'text-amber-600' : 'text-red-600') }}">
                        {{ $produk->stok_barang > 0 ? $produk->stok_barang . ' unit tersedia' : 'Habis' }}
                    </span>
                </div>
            </div>

            {{-- CTA Buttons --}}
            <div class="space-y-3">
                @if($produk->stok_barang > 0)
                <button onclick="CartDrawer.add({{ $produk->id }})"
                        class="w-full bg-wood hover:bg-wood-dark text-white font-semibold py-4 rounded-full transition-colors flex items-center justify-center gap-2 text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Tambah ke Keranjang
                </button>
                @else
                <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Halo, saya ingin pre-order ' . $produk->nama_barang . '. Apakah bisa dipesan?') }}"
                   target="_blank"
                   class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-4 rounded-full transition-colors flex items-center justify-center gap-2 text-base">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Pre-order via WhatsApp
                </a>
                @endif

                <div class="flex gap-3">
                    {{-- Wishlist --}}
                    <button onclick="toggleWishlist({{ $produk->id }}, this)"
                            class="wish-btn flex-1 flex items-center justify-center gap-2 border-2 border-sand hover:border-ink/20 text-ink font-medium py-3 rounded-full transition-colors text-sm"
                            data-id="{{ $produk->id }}">
                        <svg class="wish-icon w-4 h-4 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                        </svg>
                        Wishlist
                    </button>

                    {{-- Tanya via WA --}}
                    <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Halo, saya ingin tanya tentang produk ' . $produk->nama_barang) }}"
                       target="_blank"
                       class="flex-1 flex items-center justify-center gap-2 border-2 border-sand hover:border-green-500 text-ink font-medium py-3 rounded-full transition-colors text-sm">
                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Tanya Dulu
                    </a>
                </div>
            </div>

            {{-- Jaminan --}}
            <div class="grid grid-cols-3 gap-3 mt-6 pt-6 border-t border-sand">
                @foreach([
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'label' => 'Kayu Premium'],
                    ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Garansi 2 Th'],
                    ['icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z', 'label' => 'Harga Pasti'],
                ] as $f)
                <div class="flex flex-col items-center gap-1.5 text-center">
                    <div class="w-9 h-9 bg-wood/10 rounded-full flex items-center justify-center">
                        <svg class="w-4 h-4 text-wood" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $f['icon'] }}"/>
                        </svg>
                    </div>
                    <span class="text-xs text-muted font-medium">{{ $f['label'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Produk Terkait ───────────────────────────────────── --}}
    @if($related->isNotEmpty())
    <section class="mb-16">
        <h2 class="font-serif text-3xl font-medium text-ink mb-8">Produk Terkait</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach($related as $rel)
            <a href="{{ route('produk.show', $rel->id) }}" class="group">
                <div class="aspect-square rounded-2xl overflow-hidden bg-sand mb-3">
                    @if($rel->gambar_url)
                        <img src="{{ $rel->gambar_url }}" alt="{{ $rel->nama_barang }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-end justify-center pb-4">
                            <div class="w-2/5 h-16 bg-wood/40 rounded-t-xl"></div>
                        </div>
                    @endif
                </div>
                <p class="text-xs text-olive font-medium">{{ $rel->kategori }}</p>
                <p class="font-semibold text-ink text-sm mt-0.5 leading-snug group-hover:text-wood transition-colors">
                    {{ $rel->nama_barang }}
                </p>
                <p class="font-serif text-base font-medium text-wood mt-1">
                    Rp {{ number_format($rel->harga, 0, ',', '.') }}
                </p>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ── Reviews ──────────────────────────────────────────── --}}
    <section class="bg-white rounded-[2rem] p-8">
        @include('partials.reviews', ['barangId' => $produk->id])
    </section>

</div>
@endsection
