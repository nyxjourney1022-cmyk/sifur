<?php $__env->startSection('title', 'Pesanan Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-6 lg:px-8 py-12">

    <div class="mb-8">
        <a href="<?php echo e(route('home')); ?>"
           class="inline-flex items-center gap-2 text-sm font-medium text-muted hover:text-ink transition-colors mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Kembali ke Beranda
        </a>
        <h1 class="font-serif text-4xl font-medium text-ink">Pesanan Saya</h1>
        <p class="text-muted mt-1">Riwayat semua pesanan kamu</p>
    </div>

    
    <?php
        $allStatuses = ['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'];
        $tabColors = [
            'Menunggu'   => 'bg-amber-100 text-amber-700',
            'Diproses'   => 'bg-blue-100 text-blue-700',
            'Selesai'    => 'bg-green-100 text-green-700',
            'Dibatalkan' => 'bg-red-100 text-red-700',
        ];
        $totalAll = $counts->sum();
    ?>
    <div class="flex gap-2 overflow-x-auto pb-2 mb-6 scroll-x">
        <a href="<?php echo e(route('pesanan')); ?>"
           class="shrink-0 flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-medium transition-colors whitespace-nowrap
                  <?php echo e(!$statusFilter ? 'bg-ink text-white' : 'bg-sand text-muted hover:bg-ink/10'); ?>">
            Semua
            <?php if($totalAll > 0): ?>
            <span class="text-xs <?php echo e(!$statusFilter ? 'bg-white/20' : 'bg-ink/10'); ?> px-1.5 py-0.5 rounded-full">
                <?php echo e($totalAll); ?>

            </span>
            <?php endif; ?>
        </a>
        <?php $__currentLoopData = $allStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $cnt = $counts->get($st, 0); ?>
        <a href="<?php echo e(route('pesanan', ['status' => $st])); ?>"
           class="shrink-0 flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-medium transition-colors whitespace-nowrap
                  <?php echo e($statusFilter === $st ? 'bg-ink text-white' : 'bg-sand text-muted hover:bg-ink/10'); ?>">
            <?php echo e($st); ?>

            <?php if($cnt > 0): ?>
            <span class="text-xs <?php echo e($statusFilter === $st ? 'bg-white/20' : 'bg-ink/10'); ?> px-1.5 py-0.5 rounded-full">
                <?php echo e($cnt); ?>

            </span>
            <?php endif; ?>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php if($orders->isEmpty()): ?>
    <div class="bg-white rounded-3xl p-12 text-center">
        <div class="w-16 h-16 bg-sand rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
        <?php if($statusFilter): ?>
        <h3 class="font-serif text-2xl font-medium text-ink mb-2">Tidak ada pesanan <?php echo e($statusFilter); ?></h3>
        <p class="text-muted mb-6">Kamu belum punya pesanan dengan status ini.</p>
        <a href="<?php echo e(route('pesanan')); ?>"
           class="inline-flex items-center gap-2 bg-sand text-ink font-semibold px-7 py-3 rounded-full hover:bg-ink/10 transition-colors">
            Lihat Semua Pesanan
        </a>
        <?php else: ?>
        <h3 class="font-serif text-2xl font-medium text-ink mb-2">Belum ada pesanan</h3>
        <p class="text-muted mb-6">Yuk mulai belanja furniture impianmu!</p>
        <a href="<?php echo e(route('katalog')); ?>"
           class="inline-flex items-center gap-2 bg-wood text-white font-semibold px-7 py-3 rounded-full hover:bg-wood-dark transition-colors">
            Lihat Katalog
        </a>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="space-y-4">
        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $statusColor = match(strtolower($order->status)) {
                'menunggu'  => 'bg-amber-100 text-amber-700',
                'diproses'  => 'bg-blue-100 text-blue-700',
                'selesai'   => 'bg-green-100 text-green-700',
                'dibatalkan'=> 'bg-red-100 text-red-700',
                default     => 'bg-sand text-muted',
            };
            $total = $order->detailReservasis->sum(fn($d) => $d->barang->harga * $d->jumlah);
        ?>
        <div class="bg-white rounded-3xl p-6 hover:shadow-md transition-shadow" id="order-<?php echo e($order->id); ?>">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <div class="flex items-center gap-3 flex-wrap">
                        <span class="font-semibold text-ink">Pesanan #<?php echo e($order->id); ?></span>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full <?php echo e($statusColor); ?>">
                            <?php echo e(ucfirst($order->status)); ?>

                        </span>
                    </div>
                    <p class="text-sm text-muted mt-1">
                        <?php echo e(\Carbon\Carbon::parse($order->tanggal_reservasi)->translatedFormat('d F Y')); ?>

                    </p>
                </div>
                <div class="text-right">
                    <p class="font-serif text-xl font-medium text-wood">
                        Rp <?php echo e(number_format($total, 0, ',', '.')); ?>

                    </p>
                    <p class="text-xs text-muted mt-0.5"><?php echo e($order->detailReservasis->count()); ?> item</p>
                </div>
            </div>

            
            <?php if(strtolower($order->status) !== 'dibatalkan'): ?>
            <?php
                $steps       = ['Menunggu', 'Diproses', 'Selesai'];
                $currentStep = array_search($order->status, $steps);
            ?>
            <div class="flex items-center gap-1.5 mb-4">
                <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-1.5 <?php echo e($i < count($steps) - 1 ? 'flex-1' : ''); ?>">
                    <div class="w-2.5 h-2.5 rounded-full shrink-0 <?php echo e($i <= $currentStep ? 'bg-wood' : 'bg-sand'); ?>"></div>
                    <?php if($i < count($steps) - 1): ?>
                    <div class="flex-1 h-0.5 <?php echo e($i < $currentStep ? 'bg-wood' : 'bg-sand'); ?>"></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <span class="text-xs text-muted ml-2 shrink-0"><?php echo e($order->status); ?></span>
            </div>
            <?php endif; ?>

            
            <div class="flex gap-2 mb-4">
                <?php $__currentLoopData = $order->detailReservasis->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="w-14 h-14 rounded-xl overflow-hidden bg-sand shrink-0">
                    <?php if($detail->barang->gambar_url): ?>
                        <img src="<?php echo e($detail->barang->gambar_url); ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-end justify-center pb-1">
                            <div class="w-7 h-7 bg-wood/50 rounded-t-lg"></div>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($order->detailReservasis->count() > 4): ?>
                <div class="w-14 h-14 rounded-xl bg-sand flex items-center justify-center shrink-0">
                    <span class="text-xs font-semibold text-muted">+<?php echo e($order->detailReservasis->count() - 4); ?></span>
                </div>
                <?php endif; ?>
            </div>

            <div class="flex items-center justify-between">
                <a href="<?php echo e(route('pesanan.show', $order->id)); ?>"
                   class="text-sm font-semibold text-wood hover:text-wood-dark transition-colors flex items-center gap-1">
                    Lihat Detail
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>

                <div class="flex items-center gap-3 flex-wrap justify-end">
                    
                    <?php if(in_array(strtolower($order->status), ['diproses','diterima']) && is_null($order->metode_pengiriman)): ?>
                    <a href="<?php echo e(route('pesanan.track', $order->id)); ?>"
                       class="text-sm font-semibold bg-wood text-white px-4 py-2 rounded-full hover:bg-wood-dark transition-colors flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
                        Pilih Pengiriman / COD
                    </a>
                    <?php endif; ?>

                    
                    <?php if($order->metode_pengiriman === 'cod' && is_null($order->tanggal_ambil)): ?>
                    <?php
                        $namaBarang = $order->detailReservasis->first()?->barang?->nama_barang ?? 'pesanan';
                        $pesanCod   = "Halo, saya ingin janjian COD untuk pesanan #{$order->id} ({$namaBarang}) atas nama ".auth()->user()->name.". Mohon info waktu dan lokasi pengambilan. Terima kasih!";
                    ?>
                    <a href="https://wa.me/<?php echo e(preg_replace('/\D/','',$whatsapp ?? '')); ?>?text=<?php echo e(urlencode($pesanCod)); ?>"
                       target="_blank"
                       class="text-sm font-semibold bg-[#25D366] text-white px-4 py-2 rounded-full flex items-center gap-1.5 hover:bg-[#1ebe5d] transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Janjian COD via WA
                    </a>
                    <?php endif; ?>

                    <?php if(strtolower($order->status) !== 'dibatalkan'): ?>
                    <a href="<?php echo e(route('pesanan.track', $order->id)); ?>"
                       class="text-sm font-medium text-muted hover:text-ink transition-colors flex items-center gap-1.5">
                        🗺️ Track
                    </a>
                    <?php endif; ?>

                    <?php if(strtolower($order->status) === 'menunggu'): ?>
                    
                    <button onclick="cancelOrder(<?php echo e($order->id); ?>)"
                            class="text-sm font-medium text-red-500 hover:text-red-700 transition-colors">
                        Batalkan
                    </button>
                    <a href="https://wa.me/<?php echo e($whatsapp ?? '62xxxxxxxxxx'); ?>?text=<?php echo e(urlencode('Halo, saya ingin konfirmasi pesanan #' . $order->id)); ?>"
                       target="_blank"
                       class="text-sm font-medium text-muted hover:text-ink transition-colors flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Konfirmasi
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
async function cancelOrder(id) {
    if (!confirm('Batalkan pesanan #' + id + '? Stok akan dikembalikan secara otomatis.')) return;

    try {
        const res  = await fetch(`/pesanan/${id}/cancel`, {
            method:  'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        });
        const data = await res.json();

        if (data.success) {
            showToast('Pesanan #' + id + ' berhasil dibatalkan.');
            // Update UI tanpa reload: ganti badge status dan sembunyikan tombol batalkan
            const card = document.getElementById('order-' + id);
            if (card) {
                // Update badge
                const badge = card.querySelector('[class*="bg-amber-100"]');
                if (badge) {
                    badge.className = badge.className.replace('bg-amber-100 text-amber-700', 'bg-red-100 text-red-700');
                    badge.textContent = 'Dibatalkan';
                }
                // Sembunyikan progress bar
                card.querySelector('.flex.items-center.gap-1\\.5.mb-4')?.remove();
                // Sembunyikan tombol batalkan & konfirmasi
                card.querySelectorAll('button, a[href*="wa.me"]').forEach(el => {
                    if (el.textContent.includes('Batalkan') || el.textContent.includes('Konfirmasi')) {
                        el.remove();
                    }
                });
            }
        } else {
            showToast(data.message ?? 'Gagal membatalkan pesanan.', true);
        }
    } catch(e) {
        showToast('Gagal terhubung ke server.', true);
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/pesanan.blade.php ENDPATH**/ ?>