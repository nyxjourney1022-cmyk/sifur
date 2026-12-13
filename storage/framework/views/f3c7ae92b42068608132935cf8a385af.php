<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', $store_name ?? config('app.name')); ?> – Furniture Kayu Berkualitas</title>
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'Furniture kayu berkualitas untuk rumah, kantor, dan hunian Anda.'); ?>">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
    </style>
    
    <link rel="preload" href="/lottie/cat-loading.json" as="fetch" crossorigin>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
    
    <script src="https://unpkg.com/rough-notation/lib/rough-notation.iife.js" defer></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-cream text-ink antialiased">

<div id="sifur-loading">
    <div id="lottie-loading" style="width:300px;height:300px;display:block;"></div>
    <p class="sifur-loading-text teks">Memuat halaman<span class="dots"><span>.</span><span>.</span><span>.</span></span></p>
</div>
<script>
(function(){
    function initLottie() {
        var el = document.getElementById('lottie-loading');
        if (!el) return;
        lottie.loadAnimation({
            container:  el,
            renderer:   'svg',
            loop:       true,
            autoplay:   true,
            path:       '/lottie/cat-loading.json',
            rendererSettings: {
                preserveAspectRatio: 'xMidYMid meet',
                progressiveLoad:     false,
            },
        });
    }
    // Tunggu DOM ready baru init — pastikan div sudah ada
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initLottie);
    } else {
        initLottie();
    }
})();
</script>


<header class="fixed top-0 left-0 right-0 z-[9999] bg-cream/80 backdrop-blur-md border-b border-sand">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 flex items-center justify-between h-16">

        
        <a href="<?php echo e(route('home')); ?>" class="shrink-0">
            <img src="<?php echo e(asset('Logo/Logo2.png')); ?>"
                 alt="<?php echo e($store_name ?? config('app.name')); ?>"
                 class="h-30 w-auto object-contain">
        </a>

        
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-muted">
            <a href="<?php echo e(route('home')); ?>#koleksi" class="nav-link hover:text-ink transition-colors">Koleksi</a>
            <a href="<?php echo e(route('katalog')); ?>"      class="nav-link hover:text-ink transition-colors">Katalog</a>
            <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('reservasi.index')); ?>" class="nav-link hover:text-ink transition-colors <?php echo e(request()->routeIs('reservasi*') ? 'active text-ink' : ''); ?>">Reservasi</a>
            <?php endif; ?>
            <a href="<?php echo e(route('home')); ?>#tentang" class="nav-link hover:text-ink transition-colors">Tentang</a>
            <a href="<?php echo e(route('home')); ?>#kontak"  class="nav-link hover:text-ink transition-colors">Kontak</a>
        </nav>

        
        <div class="flex items-center gap-2">

            
            <button id="cart-btn" onclick="CartDrawer.open()"
                    class="relative p-2.5 rounded-full hover:bg-sand transition-colors" aria-label="Keranjang">
                <svg class="w-5 h-5 text-ink" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span id="cart-badge"
                      class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-wood text-white text-[10px] font-bold rounded-full flex items-center justify-center hidden">
                    0
                </span>
            </button>

            
            <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('profil')); ?>"
               class="md:hidden p-1 rounded-full hover:bg-sand transition-colors" aria-label="Akun">
                <?php if(auth()->user()->avatar): ?>
                <img src="<?php echo e(auth()->user()->avatar); ?>" referrerpolicy="no-referrer"
                     class="w-7 h-7 rounded-full object-cover">
                <?php else: ?>
                <div class="w-7 h-7 rounded-full bg-wood text-white text-xs font-bold flex items-center justify-center">
                    <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                </div>
                <?php endif; ?>
            </a>
            <?php else: ?>
            <div class="md:hidden flex items-center gap-1.5">
                <a href="<?php echo e(route('login')); ?>"
                   class="text-xs font-semibold text-ink border border-ink/20 px-3 py-1.5 rounded-full hover:border-ink transition-colors">
                    Masuk
                </a>
                <a href="<?php echo e(route('register')); ?>"
                   class="text-xs font-semibold bg-wood text-white px-3 py-1.5 rounded-full hover:bg-wood-dark transition-colors">
                    Daftar
                </a>
            </div>
            <?php endif; ?>

            <?php if(auth()->guard()->check()): ?>
            
            <div class="relative hidden md:block" id="user-menu-wrapper">
                <button id="user-btn" onclick="toggleUserMenu()"
                        class="flex items-center gap-2 pl-1 pr-3 py-1 rounded-full hover:bg-sand transition-colors">
                    <?php if(auth()->user()->avatar): ?>
                        <img src="<?php echo e(auth()->user()->avatar); ?>" alt="" 
                             referrerpolicy="no-referrer"
                             class="w-7 h-7 rounded-full object-cover">
                    <?php else: ?>
                        <div class="w-7 h-7 rounded-full bg-wood text-white text-xs font-bold flex items-center justify-center">
                            <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                        </div>
                    <?php endif; ?>
                    <span class="text-sm font-medium text-ink max-w-[100px] truncate"><?php echo e(auth()->user()->name); ?></span>
                    <svg class="w-3.5 h-3.5 text-muted" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="user-dropdown"
                     class="hidden absolute right-0 top-full mt-2 w-48 bg-white rounded-2xl shadow-xl border border-sand overflow-hidden z-50">
                    <div class="px-4 py-3 border-b border-sand">
                        <p class="text-xs text-muted">Masuk sebagai</p>
                        <p class="text-sm font-semibold text-ink truncate"><?php echo e(auth()->user()->email); ?></p>
                    </div>
                    <a href="<?php echo e(route('profil')); ?>"
                       class="flex items-center gap-2.5 px-4 py-3 text-sm text-ink hover:bg-sand transition-colors">
                        <svg class="w-4 h-4 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Profil & Alamat
                    </a>
                    <a href="<?php echo e(route('pesanan')); ?>"
                       class="flex items-center gap-2.5 px-4 py-3 text-sm text-ink hover:bg-sand transition-colors">
                        <svg class="w-4 h-4 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Pesanan Saya
                    </a>
                    <a href="<?php echo e(route('wishlist')); ?>"
                       class="flex items-center gap-2.5 px-4 py-3 text-sm text-ink hover:bg-sand transition-colors">
                        <svg class="w-4 h-4 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                        </svg>
                        Wishlist Saya
                    </a>
                    <a href="<?php echo e(route('reservasi.index')); ?>?tab=riwayat"
                       class="flex items-center gap-2.5 px-4 py-3 text-sm text-ink hover:bg-sand transition-colors">
                        <svg class="w-4 h-4 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5"/>
                        </svg>
                        Reservasi Saya
                    </a>
                    <div class="border-t border-sand">
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                    class="w-full flex items-center gap-2.5 px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="hidden md:flex items-center gap-2">
                <a href="<?php echo e(route('login')); ?>"
                   class="text-sm font-medium text-muted hover:text-ink transition-colors px-4 py-2">
                    Masuk
                </a>
                <a href="<?php echo e(route('register')); ?>"
                   class="text-sm font-semibold bg-wood text-white px-5 py-2.5 rounded-full hover:bg-wood-dark transition-colors">
                    Daftar
                </a>
            </div>
            <?php endif; ?>

            
            <button id="menu-btn" class="hidden" aria-label="Menu">
                <svg id="icon-open" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    
    <div id="mobile-menu" class="hidden"></div>
</header>


<nav class="md:hidden fixed bottom-0 left-0 right-0 z-[9999] bg-cream/95 backdrop-blur-md border-t border-sand">
    <div class="<?php echo e(auth()->check() ? 'grid-cols-5' : 'grid-cols-4'); ?> grid h-16">

        
        <a href="<?php echo e(route('home')); ?>" class="flex flex-col items-center justify-center gap-0.5 <?php echo e(request()->routeIs('home') ? 'text-wood' : 'text-muted'); ?>">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h5v-5h4v5h5V10"/></svg>
            <span class="text-[10px] font-medium leading-none">Beranda</span>
        </a>

        
        <a href="<?php echo e(route('katalog')); ?>" class="flex flex-col items-center justify-center gap-0.5 <?php echo e(request()->routeIs('katalog') ? 'text-wood' : 'text-muted'); ?>">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4v10l8 4 8-4V7z"/></svg>
            <span class="text-[10px] font-medium leading-none">Katalog</span>
        </a>

        
        <button onclick="CartDrawer.open()" class="flex flex-col items-center justify-center gap-0.5 text-muted">
            <div class="relative">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span id="tab-cart-badge" class="absolute -top-1.5 -right-2 w-4 h-4 bg-wood text-white text-[9px] font-bold rounded-full flex items-center justify-center hidden">0</span>
            </div>
            <span class="text-[10px] font-medium leading-none">Keranjang</span>
        </button>

        <?php if(auth()->guard()->check()): ?>
        
        <a href="<?php echo e(route('reservasi.index')); ?>" class="flex flex-col items-center justify-center gap-0.5 <?php echo e(request()->routeIs('reservasi*') ? 'text-wood' : 'text-muted'); ?>">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/></svg>
            <span class="text-[10px] font-medium leading-none">Reservasi</span>
        </a>
        <?php endif; ?>

        
        <button onclick="CSWidget.toggle()" class="flex flex-col items-center justify-center gap-0.5 text-muted">
            <div class="relative">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                <span id="tab-cs-unread" class="absolute -top-1.5 -right-1.5 w-2.5 h-2.5 bg-green-500 border border-white rounded-full hidden"></span>
            </div>
            <span class="text-[10px] font-medium leading-none">Chat</span>
        </button>

    </div>
</nav>


<main class="pt-16 md:pb-0 pb-16">
    <?php if(session('success')): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => showToast(<?php echo json_encode(session('success'), 15, 512) ?>));
    </script>
    <?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
</main>


<?php echo $__env->make('partials.cart-drawer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<div id="toast"
     class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[100] pointer-events-none opacity-0 translate-y-4">
    <div id="toast-inner" class="bg-ink text-white text-sm font-medium px-5 py-3 rounded-full shadow-xl flex items-center gap-2 whitespace-nowrap">
        <svg class="w-4 h-4 text-green-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <span id="toast-msg"></span>
    </div>
</div>


<footer class="bg-ink text-white/70">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
            <div>
                <p class="font-serif text-2xl font-semibold text-white mb-3"><?php echo e($store_name ?? config('app.name')); ?></p>
                <p class="text-sm leading-relaxed">Furniture kayu berkualitas untuk rumah, kantor, dan hunian Anda.</p>
            </div>
            <div>
                <p class="text-white font-semibold mb-3">Navigasi</p>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo e(route('home')); ?>"         class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="<?php echo e(route('katalog')); ?>"      class="hover:text-white transition-colors">Katalog</a></li>
                    <li><a href="<?php echo e(route('home')); ?>#tentang" class="hover:text-white transition-colors">Tentang Kami</a></li>
                    <li><a href="<?php echo e(route('home')); ?>#kontak"  class="hover:text-white transition-colors">Kontak</a></li>
                </ul>
            </div>
            <div>
                <p class="text-white font-semibold mb-3">Hubungi Kami</p>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 shrink-0 text-wood" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <?php echo e($store_address ?? '[ALAMAT SHOWROOM]'); ?>

                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0 text-wood" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <?php echo e($store_phone ?? '[NOMOR TELEPON]'); ?>

                    </li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <span>&copy; <?php echo e(date('Y')); ?> <?php echo e($store_name ?? config('app.name')); ?>. All rights reserved.</span>
            <span>Dibuat dengan ❤ untuk furniture berkualitas</span>
        </div>
    </div>
</footer>

<script>
// Scroll ke atas saat halaman load/refresh
if (history.scrollRestoration) history.scrollRestoration = 'manual';
window.addEventListener('load', () => window.scrollTo(0, 0));

// Mobile menu toggle
const btn       = document.getElementById('menu-btn');
const mobileM  = document.getElementById('mobile-menu');
const iconOpen = document.getElementById('icon-open');
const iconClose= document.getElementById('icon-close');
btn?.addEventListener('click', () => {
    mobileM.classList.toggle('hidden');
    iconOpen.classList.toggle('hidden');
    iconClose.classList.toggle('hidden');
});
mobileM?.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => {
        mobileM.classList.add('hidden');
        iconOpen.classList.remove('hidden');
        iconClose.classList.add('hidden');
    });
});

// ── User dropdown ────────────────────────────────────────────
function toggleUserMenu() {
    document.getElementById('user-dropdown')?.classList.toggle('hidden');
}
document.addEventListener('click', e => {
    const wrapper = document.getElementById('user-menu-wrapper');
    if (wrapper && !wrapper.contains(e.target)) {
        document.getElementById('user-dropdown')?.classList.add('hidden');
    }
});

// ── Toast helper ─────────────────────────────────────────────
function showToast(msg, isError = false) {
    const toast    = document.getElementById('toast');
    const inner    = document.getElementById('toast-inner');
    const msgEl    = document.getElementById('toast-msg');
    msgEl.textContent = msg;
    inner.className = `${isError ? 'bg-red-700' : 'bg-ink'} text-white text-sm font-medium px-5 py-3 rounded-full shadow-xl flex items-center gap-2 whitespace-nowrap`;
    toast.classList.remove('opacity-0','translate-y-4');
    toast.classList.add('opacity-100','translate-y-0');
    setTimeout(() => {
        toast.classList.add('opacity-0','translate-y-4');
        toast.classList.remove('opacity-100','translate-y-0');
    }, 3000);
}

// ── CSRF helper ──────────────────────────────────────────────
const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;

// ── Cart state ───────────────────────────────────────────────
const isLoggedIn = <?php echo e(auth()->check() ? 'true' : 'false'); ?>;

function updateCartBadge(count) {
    const badge    = document.getElementById('cart-badge');
    const tabBadge = document.getElementById('tab-cart-badge');
    [badge, tabBadge].forEach(b => {
        if (!b) return;
        if (count > 0) {
            b.textContent = count > 99 ? '99+' : count;
            b.classList.remove('hidden');
        } else {
            b.classList.add('hidden');
        }
    });
}

// ── CartDrawer ───────────────────────────────────────────────
const CartDrawer = {
    open() {
        const drawer = document.getElementById('cart-drawer');
        const overlay= document.getElementById('cart-overlay');
        drawer?.classList.remove('translate-x-full');
        overlay?.classList.remove('opacity-0','pointer-events-none');
        if (isLoggedIn) this.load();
    },
    close() {
        document.getElementById('cart-drawer')?.classList.add('translate-x-full');
        const overlay = document.getElementById('cart-overlay');
        overlay?.classList.add('opacity-0','pointer-events-none');
    },
    async load() {
        if (!isLoggedIn) return;
        const body = document.getElementById('cart-body');
        const foot = document.getElementById('cart-footer');
        body.innerHTML = `<div class="flex items-center justify-center py-16"><div class="w-6 h-6 border-2 border-wood border-t-transparent rounded-full animate-spin"></div></div>`;

        try {
            const res  = await fetch('/cart', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF } });
            const data = await res.json();

            if (!data.items?.length) {
                body.innerHTML = `
                    <div class="flex flex-col items-center justify-center py-16 text-center px-6">
                        <div class="w-16 h-16 bg-sand rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                        <p class="font-serif text-xl text-ink mb-1">Keranjang kosong</p>
                        <p class="text-sm text-muted">Tambahkan produk dari katalog</p>
                        <a href="/katalog" onclick="CartDrawer.close()"
                           class="mt-5 bg-wood text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-wood-dark transition-colors">
                            Lihat Katalog
                        </a>
                    </div>`;
                foot.classList.add('hidden');
                return;
            }

            body.innerHTML = data.items.map(item => `
                <div class="flex gap-3 py-4 border-b border-sand" id="cart-item-${item.id}">
                    <div class="w-16 h-16 rounded-xl overflow-hidden bg-sand shrink-0">
                        ${item.image
                            ? `<img src="${item.image}" loading="lazy" decoding="async" class="w-full h-full object-cover">`
                            : `<div class="w-full h-full flex items-end justify-center pb-1"><div class="w-8 h-8 bg-wood/60 rounded-t-lg"></div></div>`}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs text-olive font-medium">${item.kategori ?? ''}</p>
                        <p class="text-sm font-semibold text-ink leading-snug truncate">${item.name}</p>
                        <p class="text-sm text-wood font-medium mt-0.5">${item.harga_fmt}</p>
                        <div class="flex items-center gap-2 mt-2">
                            <button onclick="CartDrawer.changeQty(${item.id}, ${item.jumlah - 1}, ${item.stok})"
                                    class="btn-minus w-6 h-6 rounded-full bg-sand hover:bg-wood/10 flex items-center justify-center text-ink text-sm font-bold transition-colors">−</button>
                            <span id="qty-${item.id}" class="text-sm font-semibold w-5 text-center">${item.jumlah}</span>
                            <button onclick="CartDrawer.changeQty(${item.id}, ${item.jumlah + 1}, ${item.stok})"
                                    class="btn-plus w-6 h-6 rounded-full bg-sand hover:bg-wood/10 flex items-center justify-center text-ink text-sm font-bold transition-colors">+</button>
                        </div>
                    </div>
                    <div class="flex flex-col items-end justify-between shrink-0">
                        <button onclick="CartDrawer.remove(${item.id})"
                                class="p-1 hover:text-red-500 transition-colors text-muted" aria-label="Hapus">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                        <p id="sub-${item.id}" class="text-sm font-semibold text-ink">${item.subtotal_fmt}</p>
                    </div>
                </div>`).join('');

            document.getElementById('cart-total').textContent = data.total_fmt;
            foot.classList.remove('hidden');
            updateCartBadge(data.total_items);
        } catch(e) {
            body.innerHTML = `<p class="text-center text-muted py-10 text-sm">Gagal memuat keranjang.</p>`;
        }
    },
    async add(barangId, jumlah = 1) {
        if (!isLoggedIn) {
            window.location.href = '/login';
            return;
        }
        try {
            const res  = await fetch('/cart/add', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ barang_id: barangId, jumlah }),
            });
            const data = await res.json();
            if (data.success) {
                updateCartBadge(data.total_items);
                showToast(data.message);
                // Reload drawer kalau sedang terbuka supaya data fresh
                if (this.isOpen) this.load();
            } else {
                showToast(data.message, true);
            }
        } catch(e) {
            showToast('Gagal menambahkan ke keranjang.', true);
        }
    },
    async changeQty(itemId, newQty, maxStok) {
        if (newQty < 1) { this.remove(itemId); return; }
        if (newQty > maxStok) { showToast('Melebihi stok yang tersedia.', true); return; }

        // Optimistic update — langsung update DOM tanpa loading
        const qtyEl = document.getElementById(`qty-${itemId}`);
        const oldQty = parseInt(qtyEl?.textContent ?? newQty);
        if (qtyEl) qtyEl.textContent = newQty;

        try {
            const res  = await fetch(`/cart/item/${itemId}`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ jumlah: newQty }),
            });
            const data = await res.json();
            if (data.success) {
                // Update subtotal dan total tanpa reload
                document.getElementById(`sub-${itemId}`).textContent = data.subtotal_fmt;
                document.getElementById('cart-total').textContent    = data.total_fmt;
                updateCartBadge(data.total_items);

                // Update onclick buttons ke qty baru
                const btnMinus = document.querySelector(`#cart-item-${itemId} .btn-minus`);
                const btnPlus  = document.querySelector(`#cart-item-${itemId} .btn-plus`);
                if (btnMinus) btnMinus.setAttribute('onclick', `CartDrawer.changeQty(${itemId}, ${newQty - 1}, ${maxStok})`);
                if (btnPlus)  btnPlus.setAttribute('onclick',  `CartDrawer.changeQty(${itemId}, ${newQty + 1}, ${maxStok})`);
            } else {
                // Rollback kalau gagal
                if (qtyEl) qtyEl.textContent = oldQty;
                showToast(data.message, true);
            }
        } catch(e) {
            if (qtyEl) qtyEl.textContent = oldQty;
        }
    },
    async remove(itemId) {
        try {
            const res  = await fetch(`/cart/item/${itemId}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
            });
            const data = await res.json();
            if (data.success) {
                document.getElementById(`cart-item-${itemId}`)?.remove();
                document.getElementById('cart-total').textContent = data.total_fmt;
                updateCartBadge(data.total_items);
                if (data.total_items === 0) this.load();
            }
        } catch(e) {}
    },
};

// Init badge on load — pakai session count dulu, fetch hanya kalau perlu
document.addEventListener('DOMContentLoaded', async () => {
    <?php if(auth()->guard()->check()): ?>
    // Langsung set dari session (PHP) — tidak perlu AJAX
    const sessionCount = <?php echo e(session('cart_count', 0)); ?>;
    if (sessionCount > 0) {
        updateCartBadge(sessionCount);
        return; // Sudah cukup, tidak perlu fetch
    }
    // Kalau session kosong (pertama kali / habis), baru fetch
    try {
        const res  = await fetch('/cart', { headers: { 'Accept': 'application/json' } });
        const data = await res.json();
        if (data.success) updateCartBadge(data.total_items);
    } catch(e) {}
    <?php endif; ?>
});
</script>


<div id="cs-widget" class="fixed bottom-6 right-6 z-[80] flex flex-col items-end gap-3 md:bottom-6 bottom-20">

    
    <div id="cs-window"
         class="hidden w-[340px] bg-white rounded-[1.5rem] shadow-2xl border border-sand overflow-hidden flex flex-col"
         style="max-height: 520px;">

        
        <div class="bg-wood px-5 py-4 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-white/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-white font-semibold text-sm leading-tight">Customer Service</p>
                    <div class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full"></span>
                        <span class="text-white/70 text-xs">Online sekarang</span>
                    </div>
                </div>
            </div>
            <button onclick="CSWidget.close()" class="p-1.5 rounded-full hover:bg-white/10 transition-colors" aria-label="Tutup">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        
        <div id="cs-messages" class="flex-1 overflow-y-auto scroll-y px-4 py-4 space-y-3 bg-cream/40"
             style="min-height: 280px; max-height: 340px;">
            
            <div class="flex gap-2 items-end">
                <div class="w-7 h-7 rounded-full bg-wood shrink-0 flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                </div>
                <div class="bg-white rounded-2xl rounded-bl-sm px-3.5 py-2.5 shadow-sm max-w-[220px]">
                    <p class="text-sm text-ink leading-relaxed">Halo! 👋 Ada yang bisa saya bantu seputar produk furniture kami?</p>
                </div>
            </div>
        </div>

        
        <div id="cs-suggestions" class="px-4 py-2 flex gap-2 overflow-x-auto scroll-x shrink-0 border-t border-sand/60">
            <?php $__currentLoopData = ['Produk apa saja?', 'Cara pesan?', 'Ada diskon?', 'Lokasi toko?']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button onclick="CSWidget.sendSuggestion(this, '<?php echo e($q); ?>')"
                    class="shrink-0 text-xs font-medium text-wood border border-wood/30 bg-wood/5 hover:bg-wood hover:text-white px-3 py-1.5 rounded-full transition-colors whitespace-nowrap">
                <?php echo e($q); ?>

            </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="px-4 py-3 border-t border-sand flex gap-2 shrink-0 bg-white">
            <input id="cs-input" type="text"
                   placeholder="Tulis pesan..."
                   onkeydown="if(event.key==='Enter' && !event.shiftKey){ event.preventDefault(); CSWidget.send(); }"
                   class="flex-1 bg-sand border-0 rounded-full px-4 py-2.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none text-ink placeholder-muted">
            <button onclick="CSWidget.send()"
                    class="w-9 h-9 bg-wood hover:bg-wood-dark text-white rounded-full flex items-center justify-center transition-colors shrink-0" aria-label="Kirim">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                </svg>
            </button>
        </div>
    </div>

    
    <button id="cs-btn" onclick="CSWidget.toggle()"
            class="w-14 h-14 bg-wood hover:bg-wood-dark text-white rounded-full shadow-xl md:flex hidden items-center justify-center transition-all hover:scale-105 relative"
            aria-label="Customer Service">
        <svg id="cs-icon-open" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
        </svg>
        <svg id="cs-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        
        <span id="cs-unread" class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 bg-green-500 border-2 border-white rounded-full hidden"></span>
    </button>
</div>

<script>
const CSWidget = {
    history:  [],
    isOpen:   false,
    isTyping: false,
    waUrl:    null,

    toggle() { this.isOpen ? this.close() : this.open(); },

    open() {
        this.isOpen = true;
        document.getElementById('cs-window').classList.remove('hidden');
        document.getElementById('cs-window').classList.add('flex');
        document.getElementById('cs-icon-open').classList.add('hidden');
        document.getElementById('cs-icon-close').classList.remove('hidden');
        document.getElementById('cs-unread').classList.add('hidden');
        document.getElementById('tab-cs-unread')?.classList.add('hidden');
        setTimeout(() => document.getElementById('cs-input')?.focus(), 100);
        this.scrollBottom();
    },

    close() {
        this.isOpen = false;
        document.getElementById('cs-window').classList.add('hidden');
        document.getElementById('cs-window').classList.remove('flex');
        document.getElementById('cs-icon-open').classList.remove('hidden');
        document.getElementById('cs-icon-close').classList.add('hidden');
    },

    scrollBottom() {
        const el = document.getElementById('cs-messages');
        if (el) el.scrollTop = el.scrollHeight;
    },

    addBubble(role, text) {
        const msgs   = document.getElementById('cs-messages');
        const isUser = role === 'user';
        const div    = document.createElement('div');
        div.className = `flex gap-2 items-end ${isUser ? 'flex-row-reverse' : ''}`;

        // Parse markdown sederhana untuk response AI
        const formatted = isUser ? text.replace(/\n/g, '<br>') : text
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')  // **bold**
            .replace(/\*(.+?)\*/g, '<em>$1</em>')               // *italic*
            .replace(/\n/g, '<br>');                             // newline
        div.innerHTML = `
            ${!isUser ? `<div class="w-7 h-7 rounded-full bg-wood shrink-0 flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
            </div>` : ''}
            <div class="${isUser
                ? 'bg-wood text-white rounded-2xl rounded-br-sm'
                : 'bg-white text-ink rounded-2xl rounded-bl-sm shadow-sm'} px-3.5 py-2.5 max-w-[220px]">
                <p class="text-sm leading-relaxed">${formatted}</p>
            </div>`;
        msgs.appendChild(div);
        this.scrollBottom();
    },

    addTyping() {
        const msgs = document.getElementById('cs-messages');
        const div  = document.createElement('div');
        div.id = 'cs-typing';
        div.className = 'flex gap-2 items-end';
        div.innerHTML = `
            <div class="w-7 h-7 rounded-full bg-wood shrink-0 flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
            </div>
            <div class="bg-white rounded-2xl rounded-bl-sm shadow-sm px-4 py-3 flex gap-1 items-center">
                <span class="w-1.5 h-1.5 bg-muted rounded-full animate-bounce" style="animation-delay:0ms"></span>
                <span class="w-1.5 h-1.5 bg-muted rounded-full animate-bounce" style="animation-delay:150ms"></span>
                <span class="w-1.5 h-1.5 bg-muted rounded-full animate-bounce" style="animation-delay:300ms"></span>
            </div>`;
        msgs.appendChild(div);
        this.scrollBottom();
    },

    removeTyping() {
        document.getElementById('cs-typing')?.remove();
    },

    // Tampil tombol lanjut ke WA saat kuota habis
    showQuotaBlocked(waUrl) {
        const existing = document.getElementById('cs-quota-blocked');
        if (existing) return;

        // Nonaktifkan input
        const input   = document.getElementById('cs-input');
        const sendBtn = document.querySelector('#cs-widget button[onclick="CSWidget.send()"]');
        if (input)   { input.disabled = true; input.placeholder = 'Chat tidak tersedia...'; }
        if (sendBtn) sendBtn.disabled = true;

        const msgs = document.getElementById('cs-messages');
        const div  = document.createElement('div');
        div.id = 'cs-quota-blocked';
        div.className = 'mx-1 my-3 bg-wood/5 border border-wood/20 rounded-2xl px-4 py-4 text-center';

        const waHref = waUrl
            ? `https://wa.me/${waUrl.replace(/\D/g, '')}?text=${encodeURIComponent('Halo, saya ingin bertanya lebih lanjut tentang produk furniture.')}`
            : '#';

        div.innerHTML = `
            <svg class="w-8 h-8 text-wood mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
            <p class="text-sm font-semibold text-ink mb-1">Masih ada pertanyaan?</p>
            <p class="text-xs text-muted mb-3">Lanjutkan obrolan langsung via WhatsApp.</p>
            <a href="${waHref}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1ebe5d] text-white text-xs font-semibold px-5 py-2.5 rounded-full transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Lanjut di WhatsApp
            </a>`;
        msgs.appendChild(div);
        this.scrollBottom();
    },

    async send() {
        const input = document.getElementById('cs-input');
        const msg   = input?.value?.trim();
        if (!msg || this.isTyping) return;

        input.value = '';
        this.isTyping = true;

        document.getElementById('cs-suggestions')?.classList.add('hidden');
        this.addBubble('user', msg);
        this.addTyping();

        try {
            const res  = await fetch('/chat', {
                method:  'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body:    JSON.stringify({ message: msg, history: this.history }),
            });
            const data = await res.json();
            this.removeTyping();

            // Kuota habis
            if (!data.success && data.quota_exceeded) {
                this.showQuotaBlocked(data.whatsapp);
                return;
            }

            const reply = data.success ? data.reply : (data.message ?? 'Maaf, terjadi kesalahan.');
            this.addBubble('assistant', reply);

            if (data.success && data.produk?.length) {
                this.addProdukCards(data.produk);
            }

            this.history.push({ role: 'user', content: msg });
            this.history.push({ role: 'assistant', content: reply });
            if (this.history.length > 6) this.history = this.history.slice(-6);

        } catch(e) {
            this.removeTyping();
            this.addBubble('assistant', 'Koneksi gagal. Silakan coba lagi.');
        } finally {
            this.isTyping = false;
            input?.focus();
        }
    },

    sendSuggestion(btn, text) {
        const input = document.getElementById('cs-input');
        if (input) input.value = text;
        this.send();
    },

    addProdukCards(produk) {
        const msgs = document.getElementById('cs-messages');
        const wrap = document.createElement('div');
        wrap.className = 'flex gap-2 overflow-x-auto scroll-x pb-1 mt-1 ml-9';
        wrap.innerHTML = produk.map(p => `
            <div class="shrink-0 bg-white border border-sand rounded-xl p-2.5 flex items-center gap-2 min-w-[160px] max-w-[180px] cursor-pointer hover:border-wood/50 transition-colors"
                 onclick="CartDrawer.add(${p.id}); showToast('${p.name.replace(/'/g, "\\'")} ditambahkan!')">
                <div class="w-10 h-10 rounded-lg overflow-hidden bg-sand shrink-0">
                    ${p.image
                        ? `<img src="${p.image}" loading="lazy" decoding="async" class="w-full h-full object-cover">`
                        : `<div class="w-full h-full flex items-end justify-center pb-0.5"><div class="w-5 h-5 bg-wood/50 rounded-t-md"></div></div>`}
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-ink truncate leading-tight">${p.name}</p>
                    <p class="text-[11px] text-wood font-medium mt-0.5">${p.price}</p>
                    ${p.kayu ? `<p class="text-[10px] text-muted truncate">${p.kayu}</p>` : ''}
                </div>
            </div>`).join('');
        msgs.appendChild(wrap);
        this.scrollBottom();
    },
};

// Unread dot setelah 3 detik
setTimeout(() => {
    if (!CSWidget.isOpen) {
        document.getElementById('cs-unread')?.classList.remove('hidden');
        document.getElementById('tab-cs-unread')?.classList.remove('hidden');
    }
}, 3000);
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>

<script>
// ── Wishlist Toggle (global) ──────────────────────────────────
async function toggleWishlist(barangId, btn) {
    <?php if(auth()->guard()->check()): ?>
    try {
        const res  = await fetch(`/wishlist/${barangId}`, {
            method:  'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        });
        const data = await res.json();
        if (data.success) {
            const icon = btn?.querySelector('.wish-icon');
            if (icon) {
                icon.setAttribute('fill', data.in_wishlist ? 'currentColor' : 'none');
                icon.classList.toggle('text-red-500', data.in_wishlist);
                icon.classList.toggle('text-muted', !data.in_wishlist);
            }
            showToast(data.message);
        }
    } catch(e) {}
    <?php else: ?>
    window.location.href = '/login';
    <?php endif; ?>
}

// Load status wishlist semua product card di halaman
document.addEventListener('DOMContentLoaded', () => {
    const btns = document.querySelectorAll('.wish-btn[data-id]');
    if (!btns.length) return;
    const ids = [...btns].map(b => b.dataset.id);

    <?php if(auth()->guard()->check()): ?>
    fetch('/wishlist/check', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body:    JSON.stringify({ ids }),
    })
    .then(r => r.json())
    .then(data => {
        if (!data.wishlisted) return;
        data.wishlisted.forEach(id => {
            const btn  = document.querySelector(`.wish-btn[data-id="${id}"]`);
            const icon = btn?.querySelector('.wish-icon');
            if (icon) {
                icon.setAttribute('fill', 'currentColor');
                icon.classList.add('text-red-500');
                icon.classList.remove('text-muted');
            }
        });
    }).catch(() => {});
    <?php endif; ?>
});
</script>
<?php if(auth()->guard()->check()): ?>
<script>
// ── Auto Idle Logout ──────────────────────────────────────────
// Timeout diambil dari env SESSION_IDLE_TIMEOUT (menit), default 30
(function () {
    const IDLE_MS  = <?php echo e((int) env('SESSION_IDLE_TIMEOUT', 30)); ?> * 60 * 1000;
    const PING_MS  = 5 * 60 * 1000; // ping tiap 5 menit — lebih sering dari sebelumnya
    const WARN_MS  = 60_000; // munculkan warning 60 detik sebelum logout

    let idleTimer, warnTimer, pingInterval;
    let warned       = false;
    let pingFailCount = 0;    // hitung kegagalan berturut-turut
    const MAX_FAIL   = 3;     // logout hanya setelah 3 gagal berturut-turut

    // ── Warning banner ────────────────────────────────────────
    function showWarn() {
        if (warned) return;
        warned = true;
        const el = document.createElement('div');
        el.id = 'idle-warn';
        el.className = 'fixed top-20 left-1/2 -translate-x-1/2 z-[9999] bg-amber-50 border border-amber-300 text-amber-900 text-sm font-medium px-5 py-3 rounded-xl shadow-lg flex items-center gap-3 whitespace-nowrap';
        el.innerHTML = `
            <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            <span>Sesi akan berakhir dalam 1 menit karena tidak ada aktivitas.</span>
            <button onclick="document.getElementById('idle-warn')?.remove(); window._idleReset();"
                class="ml-2 text-xs font-semibold underline text-amber-700 hover:text-amber-900">Tetap masuk</button>`;
        document.body.appendChild(el);
    }

    function hideWarn() {
        document.getElementById('idle-warn')?.remove();
        warned = false;
    }

    // ── Ping server ───────────────────────────────────────────
    async function ping() {
        try {
            const res = await fetch('/session/ping', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content }
            });
            if (res.ok) {
                pingFailCount = 0; // reset counter kalau berhasil
            } else if (res.status === 401) {
                // Benar-benar expired dari server
                pingFailCount++;
                if (pingFailCount >= MAX_FAIL) doLogout();
            }
        } catch (e) {
            // Network error — jangan langsung logout, tunggu beberapa kali gagal
            pingFailCount++;
            if (pingFailCount >= MAX_FAIL) doLogout();
        }
    }

    // ── Logout ────────────────────────────────────────────────
    function doLogout() {
        clearInterval(pingInterval);
        clearTimeout(idleTimer);
        clearTimeout(warnTimer);

        // GET ke endpoint khusus — invalidasi session di server lalu redirect ke login.
        // Tidak pakai form POST karena CSRF token sudah expired bersama session.
        window.location.href = '<?php echo e(route("logout.expired")); ?>';
    }

    // ── Reset timer ───────────────────────────────────────────
    // Hanya reset countdown — TIDAK menyembunyikan warning.
    // Warning hanya hilang kalau user klik "Tetap masuk".
    function reset() {
        clearTimeout(idleTimer);
        clearTimeout(warnTimer);

        // Kalau warning belum muncul, jadwalkan ulang dari awal
        if (!warned) {
            warnTimer = setTimeout(showWarn, IDLE_MS - WARN_MS);
        }
        // Selalu perpanjang timer logout
        idleTimer = setTimeout(doLogout, warned ? WARN_MS : IDLE_MS);
    }

    // Dipanggil tombol "Tetap masuk" — reset penuh termasuk sembunyikan warning
    function resetFull() {
        hideWarn();
        clearTimeout(idleTimer);
        clearTimeout(warnTimer);
        warnTimer = setTimeout(showWarn, IDLE_MS - WARN_MS);
        idleTimer = setTimeout(doLogout, IDLE_MS);
        ping(); // extend session di server juga
    }

    // Ekspor agar tombol "Tetap masuk" bisa pakai
    window._idleReset = resetFull;

    // Mulai ping berkala
    pingInterval = setInterval(ping, PING_MS);

    // Event activity — hanya reset countdown, tidak ganggu warning
    ['click', 'keydown', 'mousemove', 'scroll', 'touchstart'].forEach(ev =>
        window.addEventListener(ev, reset, { passive: true }));

    resetFull(); // mulai timer pertama kali
})();
</script>
<?php endif; ?>
</body>
</html>
<?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/layouts/app.blade.php ENDPATH**/ ?>