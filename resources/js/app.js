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
            // Trigger animasi konten setelah loading hilang
            document.querySelectorAll('.fade-up, .fade-up-2, .fade-up-3').forEach(el => {
                // Reset supaya animasi mulai dari awal
                el.style.animationPlayState = 'running';
            });
        }, { once: true });
    }

    // Pastikan gambar tidak terlalu lama ditunggu (maks 8 detik)
    const TIMEOUT = 8000;

    async function run() {
        const imgs = collectImages();

        const raceTimeout = new Promise(resolve => setTimeout(resolve, TIMEOUT));
        const loadAll     = Promise.all(imgs.map(waitImg));

        // Tunggu semua gambar ATAU timeout, mana yang lebih cepat
        await Promise.race([loadAll, raceTimeout]);

        // Pastikan window sudah benar-benar siap
        if (document.readyState !== 'complete') {
            await new Promise(resolve => window.addEventListener('load', resolve, { once: true }));
        }

        reveal();
    }

    // Jalankan segera
    run();
})();
