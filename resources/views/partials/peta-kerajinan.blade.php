{{-- Section Peta Kerajinan Jepara — Leaflet + GeoJSON GADM resmi --}}
<section id="kerajinan" class="py-20 bg-cream">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Header --}}
        <div class="text-center mb-10">
            <p class="text-xs font-bold tracking-widest uppercase text-wood mb-2 split-heading">Warisan Budaya</p>
            <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-ink split-heading">Peta Kerajinan Jepara</h2>
            <p class="text-muted mt-3 max-w-xl mx-auto text-sm leading-relaxed split-heading">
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
                <div id="peta-kerajinan" class="w-full rounded-3xl" style="height:500px; min-height:300px;"></div>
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
        zoomControl:        false,
        scrollWheelZoom:    false,
        dragging:           false,
        touchZoom:          false,
        doubleClickZoom:    false,
        boxZoom:            false,
        keyboard:           false,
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

    // ── Custom marker: foto offset di luar polygon + garis ke titik ──
    // anchorLatLng = titik di centroid polygon (ujung garis)
    // fotoLatLng   = posisi foto di luar polygon
    function makePhotoMarker(nama, data, anchorLatLng, fotoLatLng) {
        const fotoUrl = data?.foto_url ?? null;
        const warna   = data?.warna ?? '#8A5A3B';
        const circleD = 40;

        // Foto marker — hanya lingkaran, tidak ada garis di sini
        // Garis digambar via L.polyline terpisah
        const html = `
            <div style="
                width:${circleD}px; height:${circleD}px;
                border-radius:50%;
                border:2.5px solid ${warna};
                background:#2A2420;
                overflow:hidden;
                box-shadow:0 2px 10px rgba(0,0,0,.5);
                cursor:pointer;
                pointer-events:all;
                transition:transform .15s, box-shadow .15s;
            "
                onmouseenter="this.style.transform='scale(1.12)';this.style.boxShadow='0 4px 16px rgba(0,0,0,.6)'"
                onmouseleave="this.style.transform='';this.style.boxShadow='0 2px 10px rgba(0,0,0,.5)'"
            >
                ${fotoUrl
                    ? `<img src="${fotoUrl}" style="width:100%;height:100%;object-fit:cover;">`
                    : `<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:16px;">🪵</div>`
                }
            </div>`;

        const icon = L.divIcon({
            html,
            className:  '',
            iconSize:   [circleD, circleD],
            iconAnchor: [circleD / 2, circleD / 2],
        });

        // Marker foto
        const marker = L.marker(fotoLatLng, { icon, zIndexOffset: 200, interactive: false });

        // Titik kecil di centroid polygon
        const dot = L.circleMarker(anchorLatLng, {
            radius:      4,
            color:       warna,
            fillColor:   warna,
            fillOpacity: 1,
            weight:      0,
            interactive: false,
        });

        // Garis dari centroid ke foto
        const line = L.polyline([anchorLatLng, fotoLatLng], {
            color:       warna,
            weight:      1.5,
            opacity:     0.85,
            dashArray:   null,
            interactive: false,
        });

        // Event hanya di lingkaran foto
        marker.on('add', () => {
            const el = marker.getElement();
            if (!el) return;
            const circle = el.querySelector('div');
            if (!circle) return;
            circle.addEventListener('mouseenter', () => updatePanel(nama));
            circle.addEventListener('click', (e) => {
                e.stopPropagation();
                if (data) window.location.href = `/kerajinan/${data.slug}`;
                else updatePanel(nama);
            });
        });

        // Return array layer supaya semua bisa di-addTo
        marker._extraLayers = [dot, line];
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
            features: geojson.features.filter(f => f.properties.name !== 'Karimunjawa')
        };
        const mainlandLayer = L.geoJSON(mainlandFeatures);
        const bounds = mainlandLayer.getBounds();
        // Zoom map
        map.fitBounds(bounds, { padding: [-20, -20] });
        map.setMaxBounds(bounds.pad(0.4));

        // Fix peta tidak penuh — invalidate size setelah render
        setTimeout(() => map.invalidateSize(), 100);

        // ── Marker foto: letakkan di LUAR bounding box polygon ──
        // Tiap kecamatan dicek bounds-nya, foto ditaruh di kiri/kanan/atas sesuai posisi
        const mapBounds = bounds;
        const mapCenter = bounds.getCenter();

        geojson.features
            .filter(f => f.properties.name !== 'Karimunjawa')
            .forEach(f => {
                const nama = f.properties.name;
                const data = kerajinanMap[nama];
                if (!data) return;

                const fl       = L.geoJSON(f);
                const fb       = fl.getBounds();
                const fCenter  = fb.getCenter();

                // Tentukan arah offset: ke sisi yang paling dekat tepi peta
                // agar foto keluar dari wilayah ke area kosong
                const dLeft   = fCenter.lng - mapBounds.getWest();
                const dRight  = mapBounds.getEast() - fCenter.lng;
                const dTop    = mapBounds.getNorth() - fCenter.lat;
                const dBottom = fCenter.lat - mapBounds.getSouth();

                // Offset dalam derajat — foto ditempatkan di luar polygon
                const lngSpan = fb.getEast() - fb.getWest();
                const latSpan = fb.getNorth() - fb.getSouth();
                const offLng  = lngSpan * 0.9 + 0.015;
                const offLat  = latSpan * 0.9 + 0.012;

                let markerLat, markerLng;

                // Pilih sisi paling dekat tepi peta → ke situ foto digeser
                const minD = Math.min(dLeft, dRight, dTop, dBottom);
                if (minD === dRight) {
                    // Geser ke kanan (timur)
                    markerLng = fb.getEast() + offLng;
                    markerLat = fCenter.lat;
                } else if (minD === dLeft) {
                    // Geser ke kiri (barat)
                    markerLng = fb.getWest() - offLng;
                    markerLat = fCenter.lat;
                } else if (minD === dTop) {
                    // Geser ke atas (utara)
                    markerLat = fb.getNorth() + offLat;
                    markerLng = fCenter.lng;
                } else {
                    // Geser ke bawah (selatan)
                    markerLat = fb.getSouth() - offLat;
                    markerLng = fCenter.lng;
                }

                // Clamp supaya marker tidak keluar dari maxBounds
                markerLat = Math.min(Math.max(markerLat, mapBounds.getSouth() - 0.05), mapBounds.getNorth() + 0.05);
                markerLng = Math.min(Math.max(markerLng, mapBounds.getWest()  - 0.05), mapBounds.getEast()  + 0.05);

                // Titik anchor di centroid polygon, foto di luar
                const marker = makePhotoMarker(nama, data,
                    [fCenter.lat, fCenter.lng],
                    [markerLat,  markerLng]
                );
                marker.addTo(map);
                // Tambah garis dan titik ke map
                marker._extraLayers?.forEach(l => l.addTo(map));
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
        // Refresh ScrollTrigger agar heading peta terdeteksi
        if (typeof ScrollTrigger !== 'undefined') ScrollTrigger.refresh();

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
.leaflet-control-attribution { display: none !important; }

/* Tinggi peta responsive */
@media (max-width: 768px) {
    #peta-kerajinan { height: 320px !important; min-height: 280px !important; }
}
@media (max-width: 480px) {
    #peta-kerajinan { height: 260px !important; min-height: 240px !important; }
}
</style>
