<?php $__env->startSection('title', $kerajinan->kecamatan . ' — Kerajinan Jepara'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto px-4 py-10">

    
    <nav class="text-xs text-muted mb-6 flex items-center gap-2">
        <a href="<?php echo e(route('home')); ?>" class="hover:text-ink">Beranda</a>
        <span>›</span>
        <a href="<?php echo e(route('home')); ?>#kerajinan" class="hover:text-ink">Peta Kerajinan</a>
        <span>›</span>
        <span class="text-ink font-medium"><?php echo e($kerajinan->kecamatan); ?></span>
    </nav>

    
    <div class="relative rounded-3xl overflow-hidden mb-8 bg-sand" style="height:340px">
        <?php if($kerajinan->foto_url): ?>
        <img src="<?php echo e($kerajinan->foto_url); ?>" alt="<?php echo e($kerajinan->kecamatan); ?>"
             class="w-full h-full object-cover">
        <?php else: ?>
        <div class="w-full h-full flex items-end justify-center pb-10 bg-gradient-to-br from-sand to-[#ddd0bc]">
            <div class="w-48 h-32 rounded-t-3xl rounded-b-xl" style="background:<?php echo e($kerajinan->warna); ?>80"></div>
        </div>
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-8">
            <p class="text-white/70 text-xs uppercase tracking-widest font-semibold mb-1">Kecamatan <?php echo e($kerajinan->kecamatan); ?></p>
            <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-white"><?php echo e($kerajinan->kerajinan_utama); ?></h1>
            <?php if($kerajinan->tagline): ?>
            <p class="text-white/80 text-sm mt-1"><?php echo e($kerajinan->tagline); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-sand p-6 mb-6">
                <h2 class="font-serif text-2xl font-semibold text-ink mb-4">Tentang Kerajinan Ini</h2>
                <div class="prose prose-sm text-muted max-w-none leading-relaxed">
                    <?php echo nl2br(e($kerajinan->deskripsi_lengkap ?? $kerajinan->deskripsi_singkat)); ?>

                </div>
            </div>

            
            <?php if($kerajinan->galeri_urls && count($kerajinan->galeri_urls) > 0): ?>
            <div class="bg-white rounded-2xl border border-sand p-6">
                <h2 class="font-serif text-xl font-semibold text-ink mb-4">Galeri</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <?php $__currentLoopData = $kerajinan->galeri_urls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($url); ?>" target="_blank">
                        <img src="<?php echo e($url); ?>" alt="Galeri <?php echo e($kerajinan->kecamatan); ?>"
                             class="w-full h-32 object-cover rounded-xl hover:opacity-90 transition-opacity">
                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        
        <div class="space-y-4">
            
            <div class="bg-white rounded-2xl border border-sand p-5">
                <h3 class="font-semibold text-ink mb-4">Informasi</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0" style="background:<?php echo e($kerajinan->warna); ?>20">
                            <div class="w-3 h-3 rounded-full" style="background:<?php echo e($kerajinan->warna); ?>"></div>
                        </div>
                        <div>
                            <p class="text-xs text-muted">Wilayah</p>
                            <p class="font-medium text-ink">Kecamatan <?php echo e($kerajinan->kecamatan); ?></p>
                        </div>
                    </div>
                    <?php if($kerajinan->bahan_utama): ?>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-wood/10 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-wood" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-muted">Bahan Utama</p>
                            <p class="font-medium text-ink"><?php echo e($kerajinan->bahan_utama); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if($kerajinan->sejak): ?>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-wood/10 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-wood" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-muted">Berkembang Sejak</p>
                            <p class="font-medium text-ink"><?php echo e($kerajinan->sejak); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if($kerajinan->produk_unggulan): ?>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-wood/10 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-wood" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4v10l8 4 8-4V7z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-muted">Produk Unggulan</p>
                            <p class="font-medium text-ink"><?php echo e($kerajinan->produk_unggulan); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="bg-wood rounded-2xl p-5 text-white">
                <p class="font-semibold mb-1">Tertarik dengan produknya?</p>
                <p class="text-xs text-white/80 mb-4">Lihat koleksi furniture dari pengrajin Jepara di katalog kami.</p>
                <a href="<?php echo e(route('katalog')); ?>"
                   class="block text-center bg-white text-wood font-semibold text-sm py-2.5 rounded-full hover:bg-cream transition-colors">
                    Lihat Katalog
                </a>
            </div>

            
            <a href="<?php echo e(route('home')); ?>#kerajinan"
               class="flex items-center gap-2 text-sm text-muted hover:text-ink transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Kembali ke Peta Kerajinan
            </a>
        </div>
    </div>

    
    <?php if($produkTerkait->isNotEmpty()): ?>
    <div class="mt-10">
        <h2 class="font-serif text-2xl font-semibold text-ink mb-5">Produk Terkait</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <?php $__currentLoopData = $produkTerkait; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('partials.product-card', ['product' => [
                'id'       => $p->id,
                'name'     => $p->nama_barang,
                'price'    => $p->harga,
                'kategori' => $p->kategori,
                'stok'     => $p->stok_barang,
                'kayu'     => $p->kayu?->jenis_kayu,
                'image'    => $p->gambar_url,
            ], 'compact' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/kerajinan-detail.blade.php ENDPATH**/ ?>