import './bootstrap';

document.addEventListener("DOMContentLoaded", async function () {
    const loadingScreen = document.getElementById("sifur-loading");

    if (!loadingScreen) return;

    const images = Array.from(document.images);

    // Muat gambar awal, termasuk yang menggunakan lazy loading
    images.forEach(img => {
        img.loading = "eager";
    });

    await Promise.all(images.map(async img => {
        if (!img.complete) {
            await new Promise(resolve => {
                img.addEventListener("load", resolve, { once: true });
                img.addEventListener("error", resolve, { once: true });
            });
        }

        if (img.naturalWidth > 0) {
            try {
                await img.decode();
            } catch (error) {}
        }
    }));

    loadingScreen.classList.add("hidden");

    loadingScreen.addEventListener("transitionend", () => {
        loadingScreen.remove();
    }, { once: true });
});
