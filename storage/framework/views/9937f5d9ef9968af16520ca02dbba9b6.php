<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $badge = [
        'Menunggu'  => 'bg-amber-100 text-amber-800',
        'Diproses'  => 'bg-blue-100 text-blue-800',
        'Diterima'  => 'bg-indigo-100 text-indigo-800',
        'Selesai'   => 'bg-green-100 text-green-800',
        'Dibatalkan'=> 'bg-red-100 text-red-800',
        'Ditolak'   => 'bg-red-100 text-red-800',
    ];
    $maks = max(1, $penjualan->max('nilai'));
?>


<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-xl border border-sand p-5">
            <p class="text-sm text-muted"><?php echo e($s['label']); ?></p>
            <p class="font-serif text-2xl sm:text-3xl font-semibold mt-1 break-words"><?php echo e($s['value']); ?></p>
            <p class="text-xs text-olive mt-1"><?php echo e($s['note']); ?></p>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<div class="grid lg:grid-cols-3 gap-4 mb-6">
    <section class="lg:col-span-2 bg-white rounded-xl border border-sand p-5">
        <h2 class="font-semibold mb-4">Penjualan 6 Bulan Terakhir <span class="text-xs text-muted font-normal">(juta rupiah)</span></h2>
        <div class="flex items-end gap-2 sm:gap-4 h-48">
            <?php $__currentLoopData = $penjualan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex-1 flex flex-col items-center justify-end h-full gap-1">
                    <span class="text-xs text-muted"><?php echo e($p['nilai']); ?></span>
                    <div class="w-full bg-wood rounded-t-md hover:bg-wood-dark transition-colors" style="height: <?php echo e(round($p['nilai'] / $maks * 100)); ?>%"></div>
                    <span class="text-xs mt-1"><?php echo e($p['bulan']); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    <section class="bg-white rounded-xl border border-sand p-5">
        <h2 class="font-semibold mb-4">Penjualan per Kategori</h2>
        <div class="space-y-4">
            <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <div class="flex justify-between text-sm mb-1"><span><?php echo e($k['nama']); ?></span><span class="text-muted"><?php echo e($k['persen']); ?>%</span></div>
                    <div class="h-2 bg-sand rounded-full"><div class="h-2 bg-olive rounded-full" style="width: <?php echo e($k['persen']); ?>%"></div></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
</div>

<div class="grid lg:grid-cols-2 gap-4">
    <section class="bg-white rounded-xl border border-sand p-5">
        <h2 class="font-semibold mb-3">Stok Menipis</h2>
        <?php $__currentLoopData = $stokMenipis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex justify-between items-center py-2.5 border-b border-sand last:border-0 text-sm gap-3">
                <span class="truncate"><?php echo e($b['nama']); ?></span>
                <span class="px-2 py-0.5 rounded-full text-xs bg-red-100 text-red-800 shrink-0">Sisa <?php echo e($b['stok']); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.barang')); ?>" class="block mt-3 text-sm text-wood hover:underline">Kelola barang →</a>
    </section>

    <section class="bg-white rounded-xl border border-sand p-5">
        <h2 class="font-semibold mb-3">Reservasi Terbaru</h2>
        <?php $__currentLoopData = $reservasiTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex justify-between items-center py-2.5 border-b border-sand last:border-0 text-sm gap-3">
                <div class="min-w-0"><p class="font-medium truncate"><?php echo e($r['nama']); ?></p><p class="text-xs text-muted"><?php echo e($r['tanggal']); ?></p></div>
                <span class="px-2 py-0.5 rounded-full text-xs shrink-0 <?php echo e($badge[$r['status']]); ?>"><?php echo e($r['status']); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('admin.reservasi')); ?>" class="block mt-3 text-sm text-wood hover:underline">Lihat semua →</a>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>