{{-- Section Peta Kerajinan Jepara — Leaflet + GeoJSON GADM resmi --}}
<section id="kerajinan" class="py-20 bg-cream">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Header --}}
        <div class="text-center mb-10 fade-up">
            <p class="text-xs font-bold tracking-widest uppercase text-wood mb-2">Warisan Budaya</p>
            <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-ink">Peta Kerajinan Jepara</h2>
            <p class="text-muted mt-3 max-w-xl mx-auto text-sm leading-relaxed">
                Setiap kecamatan di Jepara menyimpan keahlian kerajinan yang berbeda.
                Hover untuk preview, klik untuk info lengkap.
            </p>
        </div>

        {{-- Layout peta + panel --}}
        <div class="flex flex-col lg:flex-row gap-6 items-stretch">

            {{-- Peta Leaflet --}}
            <div class="flex-1 relative bg-[#2A2420] rounded-3xl overflow-hidden border border-[#3A3028] shadow-sm">
                {{-- Loading --}}
                <div id="peta-loading"
                     class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-[#2A2420]/90 rounded-3xl">
                    <div class="w-8 h-8 border-2 border-wood border-t-transparent rounded-full animate-spin mb-3"></div>
                    <p class="text-sm text-muted">Memuat peta Jepara...</p>
                </div>
                <div id="peta-kerajinan" class="w-full rounded-3xl" style="height:500px; min-height:400px;"></div>
            </div>

            {{-- Panel samping --}}
            <div class="lg:w-80 xl:w-96 shrink-0 flex flex-col">

                {{-- Empty --}}
                <div id="panel-empty"
                     class="flex-1 bg-white rounded-3xl border border-sand p-8 flex flex-col items-center justify-center text-center">
                    <div class="w-16 h-16 bg-sand rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                    </div>
                    <p class="font-semibold text-ink">Pilih Kecamatan</p>
                    <p class="text-sm text-muted mt-2 leading-relaxed">
                        Hover atau klik wilayah di peta untuk melihat informasi kerajinan khas.
                    </p>
                </div>

                {{-- Info --}}
                <div id="panel-info" class="hidden flex-1 bg-white rounded-3xl border border-sand overflow-hidden flex flex-col">
                    <div class="relative h-44 bg-sand overflow-hidden shrink-0">
                        <img id="pi-foto" src="" alt="" class="w-full h-full object-cover hidden">
                        <div id="pi-ph" class="absolute inset-0 flex items-end justify-center pb-4 bg-gradient-to-br from-sand to-[#ddd0bc]">
                            <div id="pi-deco" class="w-24 h-16 rounded-t-2xl rounded-b-lg opacity-70"></div>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-3 left-4 right-4">
                            <p id="pi-kerajinan" class="text-white font-serif text-lg font-semibold leading-tight"></p>
                            <p id="pi-tagline"   class="text-white/80 text-xs mt-0.5"></p>
                        </div>
                    </div>
                    <div class="p-5 flex flex-col flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <div id="pi-dot" class="w-3 h-3 rounded-full shrink-0"></div>
                            <h3 id="pi-nama" class="font-semibold text-ink text-lg"></h3>
                        </div>
                        <p id="pi-desc" class="text-sm text-muted leading-relaxed mb-4 flex-1"></p>
                        <div class="space-y-1.5 mb-5">
                            <div id="r-bahan" class="hidden text-xs text-muted flex items-center gap-2">
                                <span>🪵</span><span>Bahan: <span id="v-bahan" class="text-ink font-medium"></span></span>
                            </div>
                            <div id="r-sejak" class="hidden text-xs text-muted flex items-center gap-2">
                                <span>🕰️</span><span>Sejak: <span id="v-sejak" class="text-ink font-medium"></span></span>
                            </div>
                            <div id="r-produk" class="hidden text-xs text-muted flex items-center gap-2">
                                <span>📦</span><span>Produk: <span id="v-produk" class="text-ink font-medium"></span></span>
                            </div>
                        </div>
                        <a id="pi-link" href="#"
                           class="block w-full text-center bg-wood hover:bg-wood-dark text-white text-sm font-semibold py-2.5 rounded-full transition-colors">
                            Lihat Info Lengkap →
                        </a>
                    </div>
                </div>

                {{-- No data --}}
                <div id="panel-nodata"
                     class="hidden flex-1 bg-white rounded-3xl border border-sand p-8 flex flex-col items-center justify-center text-center">
                    <div class="w-12 h-12 bg-sand rounded-full flex items-center justify-center mb-3 text-xl">🗺️</div>
                    <p id="pnd-nama" class="font-semibold text-ink"></p>
                    <p class="text-sm text-muted mt-1">Data kerajinan belum tersedia.</p>
                </div>
            </div>
        </div>

        {{-- Legenda --}}
        <div class="mt-5 flex flex-wrap gap-4 justify-center text-xs text-muted">
            <span class="flex items-center gap-1.5">
                <span class="w-4 h-3 rounded inline-block bg-wood/70"></span>Ada data kerajinan
            </span>
            <span class="flex items-center gap-1.5">
                <span class="w-4 h-3 rounded inline-block bg-[#EBE3D4] border border-sand/60"></span>Belum ada data
            </span>
            <span class="flex items-center gap-1.5">
                <span class="w-4 h-3 rounded inline-block bg-amber-300"></span>Sedang dipilih
            </span>
        </div>
    </div>
</section>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
(function () {
    // ── Warna default ──────────────────────────────────────────
    const COLOR_DEFAULT  = '#C4A882';  // lebih terang agar terlihat di bg gelap
    const COLOR_HOVER    = '#f59e0b';
    const COLOR_SELECTED = '#d97706';
    const STROKE         = '#2A2420';  // stroke gelap sesuai bg

    // ── State ─────────────────────────────────────────────────
    let kerajinanMap = {};
    let selectedLayer = null;

    // ── Init Leaflet — tanpa tile, hanya GeoJSON ───────────────
    const map = L.map('peta-kerajinan', {
        zoomControl:        true,
        scrollWheelZoom:    false,
        dragging:           true,
        attributionControl: false,
    });

    // Background gelap supaya polygon lebih kontras
    map.getContainer().style.background = '#2A2420';

    // ── Panel helpers ─────────────────────────────────────────
    function showPanel(id) {
        ['panel-empty','panel-info','panel-nodata'].forEach(s => {
            const el = document.getElementById(s);
            el.classList.toggle('hidden', s !== id);
            el.classList.toggle('flex',   s === id);
            el.classList.toggle('flex-col', s === id);
        });
    }

    function updatePanel(nama) {
        const data = kerajinanMap[nama];
        if (!data) {
            document.getElementById('pnd-nama').textContent = nama;
            showPanel('panel-nodata');
            return;
        }
        document.getElementById('pi-nama').textContent      = nama;
        document.getElementById('pi-kerajinan').textContent = data.kerajinan_utama;
        document.getElementById('pi-tagline').textContent   = data.tagline ?? '';
        document.getElementById('pi-desc').textContent      = data.deskripsi_singkat;
        document.getElementById('pi-dot').style.backgroundColor = data.warna ?? '#8A5A3B';
        document.getElementById('pi-deco').style.backgroundColor = data.warna ?? '#8A5A3B';

        const foto = document.getElementById('pi-foto');
        const ph   = document.getElementById('pi-ph');
        if (data.foto_url) {
            foto.src = data.foto_url;
            foto.classList.remove('hidden');
            ph.classList.add('hidden');
        } else {
            foto.classList.add('hidden');
            ph.classList.remove('hidden');
        }

        const setRow = (rid, vid, val) => {
            document.getElementById(rid).classList.toggle('hidden', !val);
            if (val) document.getElementById(vid).textContent = val;
        };
        setRow('r-bahan','v-bahan', data.bahan_utama);
        setRow('r-sejak','v-sejak', data.sejak);
        setRow('r-produk','v-produk', data.produk_unggulan);

        document.getElementById('pi-link').href = `/kerajinan/${data.slug}`;
        showPanel('panel-info');
    }

    // ── Custom marker: foto bulat + garis + titik (seperti referensi) ──
    function makePhotoMarker(nama, data, latlng) {
        const fotoUrl  = data?.foto_url ?? null;
        const warna    = data?.warna ?? '#8A5A3B';
        const lineH    = 28; // panjang garis
        const circleD  = 42; // diameter lingkaran foto
        const dotD     = 7;  // diameter titik bawah
        const totalH   = circleD + lineH + dotD;

        const html = `
            <div style="
                position:relative;
                width:${circleD}px;
                height:${totalH}px;
                display:flex;
                flex-direction:column;
                align-items:center;
                filter:drop-shadow(0 2px 5px rgba(0,0,0,.35));
                cursor:pointer;
            ">
                <!-- Lingkaran foto -->
                <div style="
                    width:${circleD}px; height:${circleD}px;
                    border-radius:50%;
                    border:2.5px solid ${warna};
                    background:#fff;
                    overflow:hidden;
                    flex-shrink:0;
                    box-shadow:0 2px 8px rgba(0,0,0,.3);
                ">
                    ${fotoUrl
                        ? `<img src="${fotoUrl}" style="width:100%;height:100%;object-fit:cover;">`
                        : `<div style="
                                width:100%;height:100%;
                                background:${warna}22;
                                display:flex;align-items:center;justify-content:center;
                                font-size:16px;
                            ">🪵</div>`
                    }
                </div>
                <!-- Garis vertikal -->
                <div style="
                    width:2px;
                    height:${lineH}px;
                    background:${warna};
                    flex-shrink:0;
                "></div>
                <!-- Titik -->
                <div style="
                    width:${dotD}px; height:${dotD}px;
                    border-radius:50%;
                    background:${warna};
                    flex-shrink:0;
                "></div>
            </div>`;

        const icon = L.divIcon({
            html,
            className:   '',
            iconSize:    [circleD, totalH],
            iconAnchor:  [circleD / 2, totalH],  // anchor di titik bawah
            popupAnchor: [0, -totalH],
        });

        const marker = L.marker(latlng, { icon, zIndexOffset: 100 });
        marker.on('mouseover', () => updatePanel(nama));
        marker.on('click', () => {
            if (data) window.location.href = `/kerajinan/${data.slug}`;
            else updatePanel(nama);
        });
        return marker;
    }
    function styleOf(nama, selected) {
        const data   = kerajinanMap[nama];
        const fill   = selected ? COLOR_SELECTED : (data ? (data.warna || '#8A5A3B') : COLOR_DEFAULT);
        const weight = selected ? 2.5 : 1.5;
        return { fillColor: fill, fillOpacity: 0.75, color: STROKE, weight };
    }

    // ── onEachFeature ─────────────────────────────────────────
    function onEachFeature(feature, layer) {
        const nama = feature.properties.name;

        layer.on({
            mouseover() {
                if (layer !== selectedLayer) {
                    layer.setStyle({ fillColor: COLOR_HOVER, fillOpacity: 0.9, weight: 2 });
                }
                updatePanel(nama);
            },
            mouseout() {
                if (layer !== selectedLayer) {
                    layer.setStyle(styleOf(nama, false));
                }
            },
            click() {
                // Reset layer lama
                if (selectedLayer && selectedLayer !== layer) {
                    const prevNama = selectedLayer.feature.properties.name;
                    selectedLayer.setStyle(styleOf(prevNama, false));
                }
                selectedLayer = layer;
                layer.setStyle(styleOf(nama, true));

                const data = kerajinanMap[nama];
                if (data) window.location.href = `/kerajinan/${data.slug}`;
                else updatePanel(nama);
            },
        });

        layer.bindTooltip(`<span style="font-size:12px;font-weight:600">${nama}</span>`, {
            sticky: true,
            direction: 'top',
            className: 'leaflet-tooltip-custom',
        });
    }

    // ── Load data paralel ─────────────────────────────────────
    Promise.all([
        fetch('/geojson/jepara-kecamatan.geojson').then(r => r.json()),
        fetch('/api/kerajinan').then(r => r.json()),
    ]).then(([geojson, kData]) => {
        // Index kerajinan by nama kecamatan
        (kData.data ?? []).forEach(k => { kerajinanMap[k.kecamatan] = k; });

        const geoLayer = L.geoJSON(geojson, {
            filter: f => f.properties.name !== 'Karimunjawa',
            style: f => styleOf(f.properties.name, false),
            onEachFeature,
        }).addTo(map);

        // Fit ke daratan utama (exclude Karimunjawa yang jauh di laut)
        const mainlandFeatures = {
            type: 'FeatureCollection',
            features: geojson.features.filter(f =>
                f.properties.name !== 'Karimunjawa'
            )
        };
        const mainlandLayer = L.geoJSON(mainlandFeatures);
        const bounds = mainlandLayer.getBounds();
        map.fitBounds(bounds, { padding: [24, 24] });
        map.setMaxBounds(bounds.pad(0.4));

        // ── Tambah marker foto di centroid tiap kecamatan ─────
        // (exclude Karimunjawa — ditangani oleh inset)
        geojson.features
            .filter(f => f.properties.name !== 'Karimunjawa')
            .forEach(f => {
                const nama = f.properties.name;
                const data = kerajinanMap[nama];
                if (!data) return; // skip kalau belum ada data

                // Hitung centroid dari bounding box feature
                const fl    = L.geoJSON(f);
                const c     = fl.getBounds().getCenter();
                const marker = makePhotoMarker(nama, data, c);
                marker.addTo(map);
            });

        // ── Karimunjawa inset di sudut kiri atas ─────────────
        // Buat mini-map Leaflet terpisah sebagai inset overlay
        const insetDiv = L.DomUtil.create('div', '');
        insetDiv.style.cssText = `
            position:absolute; left:12px; top:12px; z-index:800;
            width:100px; height:80px;
            background:#1a1512; border:2px solid #fff3;
            border-radius:8px; overflow:hidden; cursor:pointer;
        `;
        insetDiv.title = 'Karimunjawa — klik untuk info';
        map.getContainer().appendChild(insetDiv);
        insetDiv.id = 'karim-inset';

        const insetMap = L.map(insetDiv, {
            zoomControl:        false,
            scrollWheelZoom:    false,
            dragging:           false,
            attributionControl: false,
            doubleClickZoom:    false,
            keyboard:           false,
        });
        insetMap.getContainer().style.background = '#1a1512';

        const karimFeature = geojson.features.find(f => f.properties.name === 'Karimunjawa');
        if (karimFeature) {
            const karimData = kerajinanMap['Karimunjawa'];
            const karimLayer = L.geoJSON(karimFeature, {
                style: { fillColor: karimData ? (karimData.warna || '#8A5A3B') : COLOR_DEFAULT,
                         fillOpacity: 0.75, color: '#fff', weight: 1 },
            }).addTo(insetMap);

            karimLayer.on('click', () => {
                if (karimData) window.location.href = `/kerajinan/${karimData.slug}`;
                else updatePanel('Karimunjawa');
            });
            karimLayer.on('mouseover', () => {
                karimLayer.setStyle({ fillColor: COLOR_HOVER, fillOpacity: 0.9 });
                updatePanel('Karimunjawa');
            });
            karimLayer.on('mouseout', () => {
                karimLayer.setStyle({ fillColor: karimData ? (karimData.warna || '#8A5A3B') : COLOR_DEFAULT, fillOpacity: 0.75 });
            });

            insetMap.fitBounds(karimLayer.getBounds(), { padding: [6, 6] });

            // Label
            const label = L.DomUtil.create('div', '');
            label.style.cssText = 'position:absolute;bottom:4px;left:0;right:0;text-align:center;font-size:9px;font-weight:700;color:#fff;pointer-events:none;z-index:900;text-shadow:0 1px 2px rgba(0,0,0,.8)';
            label.textContent = 'KARIMUNJAWA';
            insetDiv.appendChild(label);

            // ── Overlay transparan di atas inset — seluruh kotak bisa diklik ──
            const clickOverlay = document.createElement('div');
            clickOverlay.style.cssText = `
                position:absolute;inset:0;z-index:1000;cursor:pointer;
                border-radius:6px;
            `;
            clickOverlay.addEventListener('mouseenter', () => {
                insetDiv.style.borderColor = '#f59e0b';
                insetDiv.style.boxShadow   = '0 0 0 2px #f59e0b55';
                updatePanel('Karimunjawa');
            });
            clickOverlay.addEventListener('mouseleave', () => {
                insetDiv.style.borderColor = '#fff3';
                insetDiv.style.boxShadow   = 'none';
            });
            clickOverlay.addEventListener('click', (e) => {
                e.stopPropagation();
                if (karimData) window.location.href = `/kerajinan/${karimData.slug}`;
                else updatePanel('Karimunjawa');
            });
            insetDiv.appendChild(clickOverlay);
        }

        document.getElementById('peta-loading').style.display = 'none';

    }).catch(err => {
        console.error('Gagal load peta:', err);
        document.getElementById('peta-loading').innerHTML =
            '<p class="text-sm text-red-500 p-4">Gagal memuat peta. Coba refresh halaman.</p>';
    });
})();
</script>

<style>
.leaflet-tooltip-custom {
    background: #2A2420;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 4px 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,.2);
    font-family: 'Inter', sans-serif;
}
.leaflet-tooltip-custom::before { display: none; }
/* Sembunyikan attribution Leaflet --*/
.leaflet-control-attribution { display: none !important; }
</style>
