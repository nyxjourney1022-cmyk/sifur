
<?php $__env->startSection('title', 'Track Pesanan #' . $order->id); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-4 py-10">

    <div class="mb-6">
        <a href="<?php echo e(route('pesanan')); ?>" class="text-sm text-muted hover:text-ink flex items-center gap-1 mb-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Pesanan Saya
        </a>
        <h1 class="font-serif text-3xl font-semibold text-ink">Track Pesanan #<?php echo e($order->id); ?></h1>
    </div>

    <?php if(session('success')): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <?php
        $isCod      = $order->metode_pengiriman === 'cod';
        $isNonCod   = $order->metode_pengiriman === 'non-cod';
        $kotaAsal   = 'Jepara';
        $kotaTujuan = $order->kota_tujuan ?? null;
        $jarakKm    = $order->jarak_km ?? 0;
        $tglKirim   = $order->tanggal_kirim;
        $tglTiba    = $order->tanggal_estimasi_tiba;
        $estHari    = $order->estimasi_hari ?? 7;

        $progres = 0.0;
        if ($isNonCod && $tglKirim && $tglTiba) {
            $today     = now()->startOfDay();
            $start     = \Carbon\Carbon::parse($tglKirim)->startOfDay();
            $end       = \Carbon\Carbon::parse($tglTiba)->startOfDay();
            $totalHari = max(1, $start->diffInDays($end));
            $hariJalan = max(0, min($totalHari, $start->diffInDays($today)));
            $progres   = round($hariJalan / $totalHari, 4);
        }

        // Belum pilih metode sama sekali
        $belumPilih = is_null($order->metode_pengiriman);

        // Perlu pilih metode (pesanan sudah diproses)
        $perluPilih = $belumPilih && in_array($order->status, ['Diproses','Diterima']);
    ?>

    <?php if($perluPilih): ?>
    
    <div class="bg-amber-50 border border-amber-200 rounded-2xl px-5 py-4 mb-6 flex items-start gap-3">
        <svg class="w-5 h-5 mt-0.5 shrink-0 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        </svg>
        <div class="flex-1">
            <p class="font-semibold text-amber-800 text-sm">Pesanan sudah diterima! Pilih metode pengiriman untuk melanjutkan.</p>
            <a href="<?php echo e(route('pesanan.pilih-metode', $order->id)); ?>"
               class="inline-flex items-center gap-1.5 mt-2 bg-wood text-white text-xs font-semibold px-4 py-2 rounded-full hover:bg-wood-dark transition-colors">
                🚚 Pilih Transfer / COD
            </a>
        </div>
    </div>
    <?php endif; ?>

    <?php if($belumPilih && !$perluPilih): ?>
    
    <div class="bg-sand/60 rounded-2xl px-5 py-4 mb-6 text-sm text-muted">
        Metode pengiriman belum ditentukan. Peta akan tersedia setelah pesanan diproses dan metode pengiriman dipilih.
    </div>
    <?php endif; ?>

    <?php if($isCod): ?>
    
    <div class="bg-white rounded-2xl border border-sand p-6 mb-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <p class="font-semibold text-ink">COD — Bayar di Tempat</p>
                <p class="text-xs text-muted">Janjian langsung dengan tim kami via WhatsApp.</p>
            </div>
        </div>

        <?php
            $namaBarang = $order->detailReservasis->first()?->barang?->nama_barang ?? 'pesanan';
            $pesanCod   = "Halo, saya ingin janjian COD untuk pesanan #{$order->id} ({$namaBarang}) atas nama ".auth()->user()->name.". Mohon info waktu dan lokasi pengambilan. Terima kasih!";
            $waCod      = 'https://wa.me/'.preg_replace('/\D/','',$whatsapp ?? '').'?text='.urlencode($pesanCod);
        ?>
        <a href="<?php echo e($waCod); ?>" target="_blank"
           class="inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-semibold px-6 py-3 rounded-full transition-colors">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Janjian COD via WhatsApp
        </a>
    </div>
    <?php endif; ?>

    <?php if($isNonCod): ?>
    
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-sand p-4">
            <p class="text-xs text-muted">Metode</p>
            <p class="font-semibold text-ink mt-1">Transfer (Non-COD)</p>
        </div>
        <div class="bg-white rounded-2xl border border-sand p-4">
            <p class="text-xs text-muted">Rute</p>
            <p class="font-semibold text-ink mt-1"><?php echo e($kotaAsal); ?> → <?php echo e($kotaTujuan ?? '—'); ?></p>
            <?php if($jarakKm): ?><p class="text-xs text-muted mt-0.5">± <?php echo e($jarakKm); ?> km</p><?php endif; ?>
        </div>
        <div class="bg-white rounded-2xl border border-sand p-4">
            <p class="text-xs text-muted">Estimasi Tiba</p>
            <?php if($tglTiba): ?>
            <p class="font-semibold text-ink mt-1"><?php echo e(\Carbon\Carbon::parse($tglTiba)->translatedFormat('d M Y')); ?></p>
            <p class="text-xs text-muted mt-0.5">Berangkat Senin</p>
            <?php else: ?>
            <p class="font-semibold text-muted mt-1">Menunggu konfirmasi</p>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border border-sand p-5 mb-6">
        <h2 class="font-semibold text-ink mb-4 text-sm">Status Pengiriman</h2>
        <?php
            $steps = [
                ['label' => 'Pesanan Dikonfirmasi', 'done' => true,                       'date' => $order->tanggal_reservasi?->translatedFormat('d M Y')],
                ['label' => 'Barang Diproses',       'done' => !is_null($tglKirim),        'date' => $order->estimasi_selesai ? \Carbon\Carbon::parse($order->estimasi_selesai)->translatedFormat('d M Y') : null],
                ['label' => 'Berangkat (Senin)',     'done' => $progres > 0,              'date' => $tglKirim ? \Carbon\Carbon::parse($tglKirim)->translatedFormat('d M Y') : null],
                ['label' => 'Dalam Perjalanan',      'done' => $progres > 0 && $progres < 1, 'date' => null],
                ['label' => 'Estimasi Tiba',         'done' => $progres >= 1,              'date' => $tglTiba ? \Carbon\Carbon::parse($tglTiba)->translatedFormat('d M Y') : null],
            ];
        ?>
        <div class="space-y-3">
            <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-center gap-3">
                <div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 <?php echo e($step['done'] ? 'bg-wood text-white' : 'bg-sand text-muted'); ?>">
                    <?php if($step['done']): ?>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <?php else: ?>
                    <div class="w-2 h-2 rounded-full bg-muted/40"></div>
                    <?php endif; ?>
                </div>
                <div>
                    <p class="text-sm font-medium <?php echo e($step['done'] ? 'text-ink' : 'text-muted'); ?>"><?php echo e($step['label']); ?></p>
                    <?php if($step['date']): ?><p class="text-xs text-muted"><?php echo e($step['date']); ?></p><?php endif; ?>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <?php if($kotaTujuan): ?>
    
    <div class="bg-white rounded-2xl border border-sand overflow-hidden">
        <div class="px-5 pt-4 pb-2 flex items-center justify-between">
            <h2 class="font-semibold text-ink text-sm">Peta Rute: <?php echo e($kotaAsal); ?> → <?php echo e($kotaTujuan); ?></h2>
            <span class="text-xs text-muted">OpenStreetMap</span>
        </div>
        <div id="map" style="height:400px;width:100%;"></div>
        <div class="px-5 py-3 border-t border-sand flex flex-wrap gap-4 text-xs text-muted">
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-green-500 inline-block"></span>Jepara (asal)</span>
            <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-red-500 inline-block"></span><?php echo e($kotaTujuan); ?></span>
            <span class="flex items-center gap-1.5">🚛 Estimasi posisi truk</span>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const COORDS = {
            'jepara':[-6.5897,110.6677],'kudus':[-6.8057,110.8392],'demak':[-6.8942,110.6418],
            'semarang':[-6.9667,110.4167],'salatiga':[-7.3313,110.5082],'kendal':[-6.9229,110.2017],
            'batang':[-6.9094,109.7322],'pekalongan':[-6.8886,109.6753],'pemalang':[-6.8912,109.3825],
            'tegal':[-6.8694,109.1402],'brebes':[-6.8699,108.9280],'cirebon':[-6.7320,108.5523],
            'bandung':[-6.9175,107.6191],'bogor':[-6.5971,106.8060],'depok':[-6.4025,106.7942],
            'jakarta':[-6.2088,106.8456],'tangerang':[-6.1702,106.6400],'bekasi':[-6.2383,106.9756],
            'surabaya':[-7.2575,112.7521],'malang':[-7.9666,112.6326],'yogyakarta':[-7.7956,110.3695],
            'solo':[-7.5755,110.8243],'magelang':[-7.4797,110.2177],'purwokerto':[-7.4225,109.2325],
            'blora':[-6.9681,111.4133],'rembang':[-6.7067,111.3433],'pati':[-6.7462,111.0372],
            'gresik':[-7.1569,112.6520],'lamongan':[-7.1172,112.4208],'madiun':[-7.6298,111.5239],
            'kediri':[-7.8166,112.0114],'bali':[-8.4095,115.1889],'denpasar':[-8.6705,115.2126],
            'palembang':[-2.9761,104.7754],'medan':[3.5952,98.6722],
            'bandar lampung':[-5.3971,105.2668],'banyuwangi':[-8.2192,114.3691],
            'jakarta selatan':[-6.2615,106.8106],'jakarta barat':[-6.1684,106.7637],
            'jakarta utara':[-6.1382,106.8694],'jakarta timur':[-6.2250,106.9004],
            'jakarta pusat':[-6.1865,106.8340],'tangerang selatan':[-6.2890,106.6961],
            // Jawa Tengah
            'wonosobo':[-7.3613,109.9036],'purworejo':[-7.7076,110.0130],'kebumen':[-7.6694,109.6514],
            'cilacap':[-7.7297,109.0157],'banyumas':[-7.5141,109.2938],'boyolali':[-7.5327,110.5956],
            'klaten':[-7.7059,110.6055],'sukoharjo':[-7.6761,110.8307],'karanganyar':[-7.6079,110.9999],
            'sragen':[-7.4262,111.0171],'grobogan':[-7.0138,110.8984],'blora':[-6.9681,111.4133],
            'rembang':[-6.7067,111.3433],'pati':[-6.7462,111.0372],'kudus':[-6.8057,110.8392],
            'jepara':[-6.5897,110.6677],'demak':[-6.8942,110.6418],'semarang':[-6.9667,110.4167],
            'temanggung':[-7.3119,110.1715],'kendal':[-6.9229,110.2017],'batang':[-6.9094,109.7322],
            'pekalongan':[-6.8886,109.6753],'pemalang':[-6.8912,109.3825],'tegal':[-6.8694,109.1402],
            'brebes':[-6.8699,108.9280],
            // DIY
            'gunungkidul':[-8.0057,110.6128],'gunung kidul':[-8.0057,110.6128],
            'bantul':[-7.8882,110.3355],'sleman':[-7.7175,110.3524],
            'kulonprogo':[-7.8220,110.1595],'kulon progo':[-7.8220,110.1595],
            'wonosari':[-7.9793,110.5956],
            // Jawa Timur
            'sidoarjo':[-7.4458,112.7183],'mojokerto':[-7.4722,111.5280],
            'jombang':[-7.5540,111.6922],'nganjuk':[-7.6047,111.9014],
            'ponorogo':[-7.8641,111.4641],'pacitan':[-8.1962,111.1023],
            'trenggalek':[-8.0529,111.7074],'tulungagung':[-8.0666,111.9025],
            'blitar':[-8.0954,112.1608],'pasuruan':[-7.6456,112.9076],
            'probolinggo':[-7.7544,113.2160],'lumajang':[-8.1309,113.2192],
            'jember':[-8.1724,113.7016],'bondowoso':[-7.9196,113.8220],
            'situbondo':[-7.7059,114.0053],'banyuwangi':[-8.2192,114.3691],
            'ngawi':[-7.4066,111.4457],'bojonegoro':[-7.1510,111.8818],
            'tuban':[-6.8961,112.0528],'lamongan':[-7.1172,112.4208],
        };

        const tujuanKey = <?php echo json_encode(strtolower(trim($kotaTujuan)), 15, 512) ?>;
        const progres   = <?php echo e($progres); ?>;
        const coordAsal   = [-6.5897, 110.6677];

        // Cari koordinat — exact match dulu, lalu partial match
        let coordTujuan = COORDS[tujuanKey];
        if (!coordTujuan) {
            const key = Object.keys(COORDS).find(k =>
                tujuanKey.includes(k) || k.includes(tujuanKey)
            );
            coordTujuan = key ? COORDS[key] : coordAsal;
        }

        const map = L.map('map').setView([
            (coordAsal[0] + coordTujuan[0]) / 2,
            (coordAsal[1] + coordTujuan[1]) / 2,
        ], 7);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 18,
        }).addTo(map);

        // ── Routing via OSRM (jalan asli, gratis, tanpa API key) ──────
        const osrmUrl = `/api/osrm-route?coords=${coordAsal[1]},${coordAsal[0]};${coordTujuan[1]},${coordTujuan[0]}`;

        fetch(osrmUrl)
            .then(r => r.json())
            .then(data => {
                const coords = data.routes?.[0]?.geometry?.coordinates;
                if (!coords || !coords.length) throw new Error('no route');

                // Convert [lng,lat] → [lat,lng] untuk Leaflet
                const latLngs = coords.map(c => [c[1], c[0]]);

                // Panjang total dan split titik truk
                const totalPoints = latLngs.length;
                const trukIdx     = Math.min(Math.floor(progres * totalPoints), totalPoints - 1);

                // Jalur penuh (merah tipis)
                L.polyline(latLngs, {
                    color: '#ef4444', weight: 5, opacity: 0.7,
                }).addTo(map);

                // Jalur sudah dilalui (coklat tebal)
                if (progres > 0 && trukIdx > 0) {
                    L.polyline(latLngs.slice(0, trukIdx + 1), {
                        color: '#8A5A3B', weight: 6, opacity: 1,
                    }).addTo(map);
                }

                // Marker & truk
                _addMarkers(map, latLngs[trukIdx], progres);

                map.fitBounds(L.polyline(latLngs).getBounds(), { padding: [50, 50] });
            })
            .catch(() => {
                // Fallback: garis lurus kalau OSRM gagal
                L.polyline([coordAsal, coordTujuan], {
                    color: '#ef4444', weight: 5, opacity: 0.7,
                }).addTo(map);

                const trukLat = coordAsal[0] + (coordTujuan[0] - coordAsal[0]) * progres;
                const trukLng = coordAsal[1] + (coordTujuan[1] - coordAsal[1]) * progres;
                _addMarkers(map, [trukLat, trukLng], progres);
                map.fitBounds([coordAsal, coordTujuan], { padding: [60, 60] });
            });

        function _addMarkers(map, trukPos, progres) {
            L.circleMarker(coordAsal, { radius:9, fillColor:'#22c55e', color:'#fff', weight:2, fillOpacity:1 })
                .addTo(map).bindPopup('<b>Jepara</b> — Gudang SIFUR');
            L.circleMarker(coordTujuan, { radius:9, fillColor:'#ef4444', color:'#fff', weight:2, fillOpacity:1 })
                .addTo(map).bindPopup('<b><?php echo e($kotaTujuan); ?></b> — Tujuan');

            if (progres > 0 && progres < 1) {
                L.marker(trukPos, {
                    icon: L.divIcon({
                        html: '<div style="font-size:28px;line-height:1;filter:drop-shadow(0 2px 6px rgba(0,0,0,.5))">🚛</div>',
                        iconSize:[32,32], iconAnchor:[16,16], className:'',
                    }),
                }).addTo(map).bindPopup('Estimasi posisi — <?php echo e(round($progres * 100)); ?>% perjalanan');
            } else if (progres >= 1) {
                L.marker(coordTujuan, {
                    icon: L.divIcon({ html:'<div style="font-size:26px">📦</div>', iconSize:[30,30], iconAnchor:[15,15], className:'' }),
                }).addTo(map).bindPopup('Paket sudah tiba!');
            }
        }
    });
    </script>
    <?php $__env->stopPush(); ?>
    <?php endif; ?> 
    <?php endif; ?> 

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/track-pesanan.blade.php ENDPATH**/ ?>