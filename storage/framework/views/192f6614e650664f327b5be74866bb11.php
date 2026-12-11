<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> – Admin</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
     <style>
        @media (min-width: 1024px) {
            .main-wrap { padding-left: 14rem; }
        }
    </style>
</head>
<body class="bg-cream text-ink font-sans antialiased">
<?php
    $menu = [
        ['admin.dashboard',         'Dashboard',       'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
        ['admin.barang',            'Barang',          'M20 7l-8-4-8 4v10l8 4 8-4V7zM4 7l8 4 8-4M12 11v10'],
        ['admin.kayu',              'Jenis Kayu',      'M12 3v18M5 8c0-3 3-5 7-5s7 2 7 5-3 5-7 5-7-2-7-5z'],
        ['admin.reservasi',         'Reservasi',       'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z'],
        ['admin.kerajinan',         'Kerajinan Daerah', 'M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z'],
        ['admin.reservasi.custom',  'Pesanan Custom',  'M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42'],
        ['admin.transaksi',         'Transaksi',       'M3 10h18M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z'],
        ['admin.pelanggan',         'Pelanggan',       'M17 20v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2M10 10a4 4 0 100-8 4 4 0 000 8zM21 20v-2a4 4 0 00-3-3.9'],
    ];
    $admin          = auth()->user();
    $pendingCount   = $pendingReservasi ?? \App\Models\Reservasi::where('status', 'Menunggu')->count();
?>


<div id="overlay" onclick="toggleSidebar(false)" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>


<aside id="sidebar" class="fixed inset-y-0 left-0 w-56 flex flex-col z-40 -translate-x-full lg:translate-x-0 transition-transform" style="background:#1c1108;">
    <div class="px-5 pt-6 pb-4 shrink-0">
        <span class="font-serif text-2xl font-semibold" style="color:#c47c3a;">Sifur Admin</span>
        <button onclick="toggleSidebar(false)" class="lg:hidden p-1" aria-label="Tutup menu">✕</button>
    </div>
    <nav class="flex-1 p-3 space-y-1 text-sm overflow-y-auto">
        <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$route, $label, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route($route)); ?>"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm mb-0.5"
           style="<?php echo e(request()->routeIs($route) ? 'background:#2e2010; color:#ffffff; font-weight:600;' : 'color:#ffffff;'); ?>">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="<?php echo e($icon); ?>"/></svg>
            <span class="flex-1"><?php echo e($label); ?></span>
            <?php if($route === 'admin.reservasi' && $pendingCount > 0): ?>
            <span class="ml-auto min-w-[20px] h-5 px-1.5 bg-amber-400 text-ink text-[11px] font-bold rounded-full flex items-center justify-center leading-none">
                <?php echo e($pendingCount > 99 ? '99+' : $pendingCount); ?>

            </span>
            <?php endif; ?>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>
    <a href="<?php echo e(route('home')); ?>" class="m-3 px-3 py-2.5 rounded-lg text-sm hover:bg-white/10 " style="color:#ffffff">↗ Lihat Toko</a>
</aside>

<div class="main-wrap min-h-screen flex flex-col">
    
    <header class="h-16 sticky top-0 z-20 bg-cream/90 backdrop-blur border-b border-sand flex items-center justify-between px-4 lg:px-8">
        <div class="flex items-center gap-3 min-w-0">
            <button onclick="toggleSidebar(true)" class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-sand" aria-label="Buka menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="font-serif text-lg sm:text-xl font-semibold truncate"><?php echo $__env->yieldContent('title'); ?></h1>
        </div>

        
        <div class="relative">
            <button onclick="document.getElementById('profMenu').classList.toggle('hidden')" class="flex items-center gap-2 p-1 pr-3 rounded-full hover:bg-sand">
                <span class="w-8 h-8 rounded-full bg-wood text-white flex items-center justify-center text-sm font-semibold"><?php echo e(strtoupper(substr($admin->name ?? 'A', 0, 1))); ?></span>
                <span class="hidden sm:block text-sm font-medium max-w-[120px] truncate"><?php echo e($admin->name ?? 'Admin'); ?></span>
            </button>
            <div id="profMenu" class="hidden absolute right-0 mt-2 w-56 bg-white border border-sand rounded-xl shadow-lg p-2 text-sm">
                <div class="px-3 py-2 border-b border-sand mb-1">
                    <p class="font-medium truncate"><?php echo e($admin->name ?? 'Admin'); ?></p>
                    <p class="text-xs text-muted truncate"><?php echo e($admin->email ?? ''); ?></p>
                    <p class="text-xs text-wood mt-0.5">Administrator</p>
                </div>
                <a href="<?php echo e(route('home')); ?>" class="block px-3 py-2 rounded-lg hover:bg-sand">Lihat Toko</a>
                <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                    <button class="w-full text-left px-3 py-2 rounded-lg hover:bg-sand text-red-700">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 p-4 lg:p-8 min-w-0"><?php echo $__env->yieldContent('content'); ?></main>
</div>

<div id="toast" class="fixed bottom-5 right-5 hidden px-4 py-2 rounded-lg text-sm text-white shadow-lg z-[60]"></div>

<script>
const CSRF = document.querySelector('meta[name=csrf-token]').content;

function toggleSidebar(open) {
    document.getElementById('sidebar').classList.toggle('-translate-x-full', !open);
    document.getElementById('overlay').classList.toggle('hidden', !open);
}
function toast(msg, ok = true) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.className = 'fixed bottom-5 right-5 px-4 py-2 rounded-lg text-sm text-white shadow-lg z-[60] ' + (ok ? 'bg-olive' : 'bg-red-700');
    setTimeout(() => t.classList.add('hidden'), 3000);
}
async function api(method, url, body = null) {
    const opts = { method, headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }, credentials: 'same-origin' };
    if (body instanceof FormData) {
        if (method !== 'POST') { body.append('_method', method); opts.method = 'POST'; }
        opts.body = body;
    } else if (body) {
        opts.headers['Content-Type'] = 'application/json';
        opts.body = JSON.stringify(body);
    }
    const res = await fetch(url, opts);
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        const first = data.errors ? Object.values(data.errors)[0][0] : null;
        throw new Error(first || data.message || 'Terjadi kesalahan');
    }
    return data;
}
const rupiah = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const openModal  = id => { const m = document.getElementById(id); m.classList.remove('hidden'); m.classList.add('flex'); };
const closeModal = id => { const m = document.getElementById(id); m.classList.add('hidden'); m.classList.remove('flex'); };
const BADGE = {
    'Menunggu':'bg-amber-100 text-amber-800', 'Diproses':'bg-blue-100 text-blue-800',
    'Diterima':'bg-indigo-100 text-indigo-800', 'Selesai':'bg-green-100 text-green-800',
    'Dibatalkan':'bg-red-100 text-red-800', 'Ditolak':'bg-red-100 text-red-800',
    'Lunas':'bg-green-100 text-green-800', 'Menunggu Pembayaran':'bg-amber-100 text-amber-800',
};
const badge = s => `<span class="px-2 py-0.5 rounded-full text-xs whitespace-nowrap ${BADGE[s] || 'bg-sand'}">${esc(s)}</span>`;
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/admin/layout.blade.php ENDPATH**/ ?>