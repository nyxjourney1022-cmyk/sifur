<?php if($products->isEmpty()): ?>

<div class="text-center py-16">
    <div class="w-16 h-16 bg-sand rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
        </svg>
    </div>
    <?php if(!empty($selectedSearch)): ?>
    <h3 class="font-serif text-xl font-medium text-ink mb-1">
        Tidak ada hasil untuk "<strong><?php echo e($selectedSearch); ?></strong>"
    </h3>
    <p class="text-sm text-muted mb-4">Coba kata kunci lain atau lihat semua produk.</p>
    <?php else: ?>
    <h3 class="font-serif text-xl font-medium text-ink mb-1">
        Produk <strong><?php echo e($selectedKategori); ?></strong> belum tersedia
    </h3>
    <p class="text-sm text-muted mb-4">AI kami sedang mencarikan rekomendasi alternatif di atas ☝️</p>
    <?php endif; ?>
    <button onclick="filterKatalog('')"
            class="inline-flex items-center gap-2 border border-wood text-wood font-medium text-sm px-5 py-2 rounded-full hover:bg-wood hover:text-white transition-colors">
        Lihat Semua Produk
    </button>
</div>

<?php elseif($selectedKategori): ?>

<div class="mb-10">
    <h2 class="font-serif text-3xl font-medium text-ink"><?php echo e($selectedKategori); ?></h2>
    <p class="text-muted mt-1"><?php echo e($products->count()); ?> produk ditemukan</p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo $__env->make('partials.product-card', ['product' => $product, 'whatsapp' => $whatsapp], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php else: ?>

<?php $__currentLoopData = $byCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="hs-section mb-16">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="font-serif text-3xl font-medium text-ink"><?php echo e($kategori); ?></h2>
            <p class="text-sm text-muted mt-0.5"><?php echo e($items->count()); ?> produk</p>
        </div>
        <button onclick="filterKatalog('<?php echo e($kategori); ?>')"
                class="hidden sm:inline-flex items-center gap-1.5 text-sm font-semibold text-wood hover:text-wood-dark transition-colors">
            Lihat semua
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
            </svg>
        </button>
    </div>

    <div class="relative -mx-6 lg:-mx-8">
        <div class="hs-row flex gap-5 overflow-x-auto scroll-x snap-x-mandatory pb-3 px-6 lg:px-8">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="snap-start shrink-0 w-64 sm:w-72">
                <?php echo $__env->make('partials.product-card', ['product' => $product, 'compact' => true, 'whatsapp' => $whatsapp], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <div class="snap-start shrink-0 w-48 flex items-center justify-center">
                <button onclick="filterKatalog('<?php echo e($kategori); ?>')"
                        class="flex flex-col items-center gap-3 p-8 rounded-3xl border-2 border-dashed border-sand hover:border-wood transition-colors group text-center w-full h-full min-h-[280px] justify-center">
                    <div class="w-12 h-12 rounded-full bg-sand group-hover:bg-wood/10 flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5 text-muted group-hover:text-wood transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </div>
                    <span class="text-xs font-semibold text-muted group-hover:text-wood transition-colors">Lihat semua <?php echo e($kategori); ?></span>
                </button>
            </div>
        </div>

        <button class="hs-btn-left absolute left-1 top-1/2 -translate-y-6 w-9 h-9 bg-white shadow-lg rounded-full flex items-center justify-center hover:bg-sand transition-colors z-10 opacity-0 pointer-events-none">
            <svg class="w-4 h-4 text-ink" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button class="hs-btn-right absolute right-1 top-1/2 -translate-y-6 w-9 h-9 bg-white shadow-lg rounded-full flex items-center justify-center hover:bg-sand transition-colors z-10">
            <svg class="w-4 h-4 text-ink" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
<?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/partials/katalog-content.blade.php ENDPATH**/ ?>