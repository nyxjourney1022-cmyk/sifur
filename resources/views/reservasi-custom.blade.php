@extends('layouts.app')
@section('title', 'Pesan Furniture Custom')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">

    <div class="mb-6">
        <a href="{{ route('reservasi.index') }}" class="text-sm text-muted hover:text-ink flex items-center gap-1 mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Kembali ke Reservasi
        </a>
        <h1 class="font-serif text-3xl font-semibold text-ink">Pesan Furniture Custom</h1>
        <p class="text-muted text-sm mt-1">Deskripsikan furniture impianmu — kami yang wujudkan.</p>
    </div>

    {{-- Warning harga --}}
    <div class="bg-amber-50 border border-amber-200 rounded-2xl px-5 py-4 mb-6 flex items-start gap-3">
        <svg class="w-5 h-5 mt-0.5 shrink-0 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        </svg>
        <div>
            <p class="text-sm font-semibold text-amber-800">Harga & estimasi belum ditentukan</p>
            <p class="text-xs text-amber-700 mt-1 leading-relaxed">
                Setelah form dikirim, tim kami akan menghubungi kamu lewat email dengan detail harga dan estimasi pengerjaan.
                Kamu juga bisa langsung chat via
                <a href="https://wa.me/{{ preg_replace('/\D/', '', env('STORE_WHATSAPP','')) }}" target="_blank" class="underline font-semibold">WhatsApp</a>.
            </p>
        </div>
    </div>

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-5">
        {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="{{ route('reservasi.custom.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="bg-white rounded-2xl border border-sand p-6 space-y-6">

            {{-- Dimensi --}}
            <div>
                <label class="block text-sm font-semibold text-ink mb-3">Dimensi <span class="text-muted font-normal">(cm)</span></label>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="text-xs text-muted block mb-1">Panjang</label>
                        <input type="number" name="panjang" value="{{ old('panjang') }}" min="1" step="0.1" required
                               class="w-full bg-sand border-0 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none" placeholder="cm">
                    </div>
                    <div>
                        <label class="text-xs text-muted block mb-1">Lebar</label>
                        <input type="number" name="lebar" value="{{ old('lebar') }}" min="1" step="0.1" required
                               class="w-full bg-sand border-0 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none" placeholder="cm">
                    </div>
                    <div>
                        <label class="text-xs text-muted block mb-1">Tinggi</label>
                        <input type="number" name="tinggi" value="{{ old('tinggi') }}" min="1" step="0.1" required
                               class="w-full bg-sand border-0 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none" placeholder="cm">
                    </div>
                </div>
            </div>

            {{-- Finishing --}}
            <div>
                <label class="block text-sm font-semibold text-ink mb-2">Finishing / Cat</label>
                <div class="flex flex-wrap gap-2">
                    @foreach(['politur','natural','cat duco','melamine','HPL'] as $opt)
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="cat" value="{{ $opt }}" {{ old('cat','politur') === $opt ? 'checked' : '' }}
                               class="accent-wood">
                        <span class="text-sm capitalize">{{ $opt }}</span>
                    </label>
                    @endforeach
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="cat" value="lainnya" {{ old('cat') === 'lainnya' ? 'checked' : '' }}
                               class="accent-wood" id="cat_lainnya">
                        <span class="text-sm">Lainnya:</span>
                        <input type="text" name="cat_custom" id="cat_custom_input" value="{{ old('cat_custom') }}"
                               placeholder="sebutkan..." class="bg-sand border-0 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none w-32">
                    </label>
                </div>
            </div>

            {{-- Jenis Kayu --}}
            <div>
                <label class="block text-sm font-semibold text-ink mb-2">Tipe Kayu</label>
                <div class="flex gap-4 mb-3">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="tipe_kayu" value="tunggal" id="tipe_tunggal"
                               {{ old('tipe_kayu','tunggal') === 'tunggal' ? 'checked' : '' }}
                               class="accent-wood" onchange="toggleTipeKayu()">
                        <span class="text-sm font-medium">Tunggal</span>
                        <span class="text-xs text-muted">(1 jenis kayu)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="tipe_kayu" value="hybrid"
                               {{ old('tipe_kayu') === 'hybrid' ? 'checked' : '' }}
                               class="accent-wood" onchange="toggleTipeKayu()">
                        <span class="text-sm font-medium">Hybrid</span>
                        <span class="text-xs text-muted">(maks 3 jenis kayu)</span>
                    </label>
                </div>

                {{-- Kayu tunggal --}}
                <div id="kayu-tunggal">
                    <select name="jenis_kayu[]" class="w-full bg-sand border-0 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none">
                        @foreach($kayus as $k)
                        <option value="{{ $k->jenis_kayu }}" {{ collect(old('jenis_kayu',[]))->first() === $k->jenis_kayu ? 'selected' : '' }}>{{ $k->jenis_kayu }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Kayu hybrid --}}
                <div id="kayu-hybrid" class="hidden space-y-2">
                    @for($i = 0; $i < 3; $i++)
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-muted w-14">Kayu {{ $i+1 }}{{ $i === 0 ? '*' : ' (opsional)' }}</span>
                        <select name="jenis_kayu[]" class="flex-1 bg-sand border-0 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none">
                            @if($i > 0)<option value="">— tidak dipilih —</option>@endif
                            @foreach($kayus as $k)
                            <option value="{{ $k->jenis_kayu }}" {{ (collect(old('jenis_kayu',[]))->get($i) === $k->jenis_kayu) ? 'selected' : '' }}>{{ $k->jenis_kayu }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endfor
                </div>
            </div>

            {{-- Foto referensi --}}
            <div>
                <label class="block text-sm font-semibold text-ink mb-1.5">
                    Foto Referensi <span class="text-muted font-normal">(opsional, maks 3MB)</span>
                </label>
                <input type="file" name="foto_referensi" accept="image/png,image/jpeg,image/webp"
                       onchange="previewFoto(this)"
                       class="w-full text-sm text-muted file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-wood/10 file:text-wood hover:file:bg-wood/20">
                <img id="foto-preview" class="hidden mt-3 w-full max-h-48 object-cover rounded-xl" alt="Preview foto">
            </div>

            {{-- Catatan --}}
            <div>
                <label class="block text-sm font-semibold text-ink mb-1.5">
                    Catatan Tambahan <span class="text-muted font-normal">(opsional)</span>
                </label>
                <textarea name="catatan" rows="3"
                          placeholder="Fungsi furniture, detail desain, warna preferensi, atau referensi lainnya..."
                          class="w-full bg-sand border-0 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-wood focus:outline-none resize-none">{{ old('catatan') }}</textarea>
            </div>

            <button type="submit"
                    class="w-full bg-wood hover:bg-wood-dark text-white font-semibold py-3.5 rounded-full transition-colors">
                Kirim Pesanan Custom
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function toggleTipeKayu() {
    const isHybrid = document.querySelector('input[name=tipe_kayu]:checked')?.value === 'hybrid';
    document.getElementById('kayu-tunggal').classList.toggle('hidden',  isHybrid);
    document.getElementById('kayu-hybrid').classList.toggle('hidden',  !isHybrid);
}

function previewFoto(input) {
    const img = document.getElementById('foto-preview');
    if (input.files?.[0]) {
        img.src = URL.createObjectURL(input.files[0]);
        img.classList.remove('hidden');
    } else {
        img.classList.add('hidden');
    }
}

// Handle "cat lainnya" — ganti value radio ke value input text
document.querySelector('form').addEventListener('submit', function() {
    const lainnya = document.getElementById('cat_lainnya');
    if (lainnya?.checked) {
        const val = document.getElementById('cat_custom_input').value.trim();
        if (val) lainnya.value = val;
    }
});

toggleTipeKayu();
</script>
@endpush
