import './bootstrap';

// ── Loading Screen ────────────────────────────────────────────
// Strategi:
// 1. Kumpulkan semua <img> di halaman (eager + lazy)
// 2. Tunggu semua selesai load & decode
// 3. Pastikan dokumen sudah visible (window load)
// 4. Baru hilangkan loading screen → trigger animasi konten

(function () {
    const loading = document.getElementById('sifur-loading');
    if (!loading) return;

    // Kumpulkan semua gambar — paksa eager agar tidak tertunda lazy load
    function collectImages() {
        return Array.from(document.querySelectorAll('img')).map(img => {
            // Pindah lazy ke eager supaya browser langsung load
            if (img.loading === 'lazy') img.loading = 'eager';
            return img;
        });
    }

    // Tunggu satu gambar selesai load + decode
    function waitImg(img) {
        return new Promise(resolve => {
            if (img.complete && img.naturalWidth > 0) {
                // Sudah ada di cache, cukup decode
                img.decode().catch(() => {}).finally(resolve);
                return;
            }
            const done = () => {
                img.decode().catch(() => {}).finally(resolve);
            };
            img.addEventListener('load',  done,    { once: true });
            img.addEventListener('error', resolve, { once: true });
        });
    }

    // Sembunyikan loading dan trigger animasi
    function reveal() {
        loading.classList.add('sifur-loading-out');
        loading.addEventListener('transitionend', () => {
            loading.style.display = 'none';
            loading.classList.add('done');
            // Panggil hook GSAP animasi (didefinisikan di home.blade.php @push scripts)
            if (typeof window._onLoadingDone === 'function') {
                window._onLoadingDone();
            }
        }, { once: true });
    }

    const isHome  = window.location.pathname === '/' || window.location.pathname === '';
    const isAdmin = window.location.pathname.startsWith('/admin');
    const MIN_MS  = isAdmin ? 0 : isHome ? 5000 : 3000;
    const MAX_MS  = 8000;

    async function run() {
        const startAt = Date.now();
        const imgs    = collectImages();

        const raceTimeout = new Promise(resolve => setTimeout(resolve, MAX_MS));
        const loadAll     = Promise.all(imgs.map(waitImg));

        // Tunggu semua gambar ATAU timeout maks 8 detik
        await Promise.race([loadAll, raceTimeout]);

        // Pastikan window sudah siap
        if (document.readyState !== 'complete') {
            await new Promise(resolve => window.addEventListener('load', resolve, { once: true }));
        }

        // Kalau sudah selesai dalam < 5 detik, sisakan waktu sampai genap 5 detik
        const elapsed   = Date.now() - startAt;
        const remaining = Math.max(0, MIN_MS - elapsed);
        if (remaining > 0) await new Promise(resolve => setTimeout(resolve, remaining));

        reveal();
    }

    // Jalankan segera
    run();
})();
