<?php $__env->startSection('title', 'Reservasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-4 py-10">

    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl font-semibold text-ink">Reservasi</h1>
            <p class="text-muted text-sm mt-1">Pesan furniture atau ajukan reservasi kunjungan ke showroom kami.</p>
        </div>
        <a href="<?php echo e(route('reservasi.custom')); ?>"
           class="inline-flex items-center gap-2 bg-ink text-white text-sm font-semibold px-5 py-2.5 rounded-full hover:bg-ink/80 transition-colors whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42"/>
            </svg>
            Pesan Custom
        </a>
    </div>

    
    <?php if(session('success')): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3 mb-6 flex items-center gap-2">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>
    <?php if($errors->has('cancel') || $errors->has('details')): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-6">
        <?php echo e($errors->first('cancel') ?: $errors->first('details')); ?>

    </div>
    <?php endif; ?>

    
    <div class="flex gap-1 bg-sand rounded-xl p-1 mb-6 w-fit">
        <button id="tab-form" onclick="switchTab('form')"
                class="tab-btn px-5 py-2 rounded-lg text-sm font-medium transition-colors bg-white text-ink shadow-sm">
            Buat Reservasi
        </button>
        <button id="tab-riwayat" onclick="switchTab('riwayat')"
                class="tab-btn px-5 py-2 rounded-lg text-sm font-medium transition-colors text-muted hover:text-ink">
            Riwayat
        </button>
    </div>

    
    <div id="panel-form">
        <form method="POST" action="<?php echo e(route('reservasi.store')); ?>" id="reservasi-form">
            <?php echo csrf_field(); ?>
            <div class="bg-white rounded-2xl border border-sand p-6 space-y-5">

                
                <div class="bg-sand/60 rounded-xl px-4 py-3 text-sm text-muted flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-wood" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Tanggal reservasi dicatat otomatis: <span class="font-semibold text-ink ml-1"><?php echo e(now()->translatedFormat('d M Y, H:i')); ?> WIB</span>
                </div>

                
                <div>
                    <label class="block text-sm font-semibold text-ink mb-2">Alamat Pengiriman</label>
                    <?php if($addresses->isEmpty()): ?>
                    
                    <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 text-sm text-amber-800 mb-3 flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 shrink-0 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                        Kamu belum punya alamat. Isi alamat di bawah atau <a href="<?php echo e(route('profil')); ?>" class="underline font-semibold">tambah di profil</a>.
                    </div>
                    <div class="space-y-2">
                        <input type="hidden" name="address_id" value="">
                        <textarea name="alamat_baru" rows="2" placeholder="Alamat lengkap..." required
                                  class="w-full bg-sand border-0 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none resize-none"><?php echo e(old('alamat_baru')); ?></textarea>
                        <input type="text" name="kota_baru" placeholder="Kota / Kabupaten" value="<?php echo e(old('kota_baru')); ?>"
                               class="w-full bg-sand border-0 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none">
                    </div>
                    <?php else: ?>
                    
                    <div id="addr-list" class="space-y-2 mb-3">
                        <?php $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $addr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="flex items-start gap-3 p-3 rounded-xl border-2 cursor-pointer transition-colors <?php echo e($addr->is_default ? 'border-wood bg-wood/5' : 'border-sand'); ?>"
                               id="addr-lbl-<?php echo e($addr->id); ?>">
                            <input type="radio" name="address_id" value="<?php echo e($addr->id); ?>"
                                   <?php echo e($addr->is_default ? 'checked' : ''); ?>

                                   class="mt-0.5 accent-wood" onchange="selectAddr(<?php echo e($addr->id); ?>)">
                            <div class="text-sm">
                                <p class="font-medium text-ink"><?php echo e($addr->label ?? 'Alamat'); ?>

                                    <?php if($addr->is_default): ?><span class="text-xs text-wood ml-1">(Utama)</span><?php endif; ?>
                                </p>
                                <p class="text-muted text-xs mt-0.5"><?php echo e($addr->alamat); ?><?php echo e($addr->kota ? ', '.$addr->kota : ''); ?></p>
                            </div>
                        </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        
                        <label class="flex items-start gap-3 p-3 rounded-xl border-2 border-dashed border-sand cursor-pointer hover:border-wood/40 transition-colors" id="addr-lbl-new">
                            <input type="radio" name="address_id" value="" class="mt-0.5 accent-wood" onchange="selectAddr('new')">
                            <span class="text-sm text-muted">+ Gunakan alamat baru</span>
                        </label>
                    </div>

                    <div id="new-addr-form" class="hidden space-y-2 mt-2">
                        <textarea name="alamat_baru" rows="2" placeholder="Alamat lengkap..."
                                  class="w-full bg-sand border-0 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none resize-none"><?php echo e(old('alamat_baru')); ?></textarea>
                        <input type="text" name="kota_baru" placeholder="Kota / Kabupaten" value="<?php echo e(old('kota_baru')); ?>"
                               class="w-full bg-sand border-0 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none">
                    </div>
                    <?php endif; ?>
                    <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <?php if(!$user->phone): ?>
                <div>
                    <label class="block text-sm font-semibold text-ink mb-1.5">Nomor Telepon <span class="text-red-500">*</span></label>
                    <input type="tel" name="no_tlp" value="<?php echo e(old('no_tlp')); ?>" required
                           placeholder="08xxxxxxxxxx"
                           class="w-full sm:w-56 bg-sand border-0 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none">
                    <p class="text-xs text-muted mt-1">Akan disimpan ke profil kamu.</p>
                    <?php $__errorArgs = ['no_tlp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <?php endif; ?>

                
                <div>
                    <label class="block text-sm font-medium text-ink mb-2">Barang yang Dipesan</label>
                    <div id="detail-list" class="space-y-2 mb-3">
                        <div class="detail-row flex gap-2 items-center">
                            <select name="details[0][barang_id]"
                                    class="flex-1 min-w-0 bg-sand border-0 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none">
                                <?php $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($b->id); ?>"><?php echo e($b->nama_barang); ?> — <?php echo e('Rp '.number_format($b->harga,0,',','.')); ?> (stok <?php echo e($b->stok_barang); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <input type="number" name="details[0][jumlah]" value="1" min="1"
                                   class="w-20 bg-sand border-0 rounded-xl px-3 py-2.5 text-sm text-center focus:ring-2 focus:ring-wood focus:outline-none">
                            <button type="button" onclick="removeRow(this)"
                                    class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-red-50 text-muted hover:text-red-500 transition-colors shrink-0 opacity-0 pointer-events-none remove-btn">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                    <button type="button" onclick="addRow()"
                            class="flex items-center gap-1.5 text-sm text-wood font-medium hover:text-wood-dark transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Tambah barang
                    </button>
                    <?php $__errorArgs = ['details'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <label class="block text-sm font-medium text-ink mb-1.5">Catatan <span class="text-muted font-normal">(opsional)</span></label>
                    <textarea name="catatan" rows="3" placeholder="Ukuran custom, warna, finishing, atau permintaan khusus lainnya..."
                              class="w-full bg-sand border-0 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-wood focus:outline-none resize-none"><?php echo e(old('catatan')); ?></textarea>
                </div>

                
                <div>
                    <label class="block text-sm font-semibold text-ink mb-2">Metode Pengiriman</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-start gap-3 p-3.5 rounded-xl border-2 cursor-pointer transition-colors border-wood bg-wood/5" id="res-lbl-noncod">
                            <input type="radio" name="metode_pengiriman" value="non-cod" checked
                                   class="mt-0.5 accent-wood" onchange="toggleResMetode('noncod')">
                            <div>
                                <p class="text-sm font-semibold text-ink">Transfer</p>
                                <p class="text-xs text-muted mt-0.5">Bayar duluan, berangkat Senin serentak</p>
                            </div>
                        </label>
                        <label class="flex items-start gap-3 p-3.5 rounded-xl border-2 cursor-pointer transition-colors border-sand" id="res-lbl-cod">
                            <input type="radio" name="metode_pengiriman" value="cod"
                                   class="mt-0.5 accent-wood" onchange="toggleResMetode('cod')">
                            <div>
                                <p class="text-sm font-semibold text-ink">COD</p>
                                <p class="text-xs text-muted mt-0.5">Janjian langsung via WhatsApp</p>
                            </div>
                        </label>
                    </div>
                    <div id="res-cod-info" class="hidden mt-3 bg-amber-50 border border-amber-100 rounded-xl px-4 py-3 text-xs text-amber-800">
                        Setelah reservasi diterima admin, kamu akan diarahkan ke WhatsApp untuk janjian waktu dan lokasi pengambilan.
                    </div>
                </div>

                
                <?php if(!$pelanggan || !$pelanggan->no_tlp || $pelanggan->no_tlp === '-'): ?>
                <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 text-sm text-amber-800 flex items-start gap-2">
                    <svg class="w-4 h-4 mt-0.5 shrink-0 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    <span>Lengkapi nomor telepon di <a href="<?php echo e(route('profil')); ?>" class="underline font-semibold">profil</a> agar tim kami bisa menghubungi kamu.</span>
                </div>
                <?php endif; ?>

                <button type="submit"
                        class="w-full sm:w-auto bg-wood hover:bg-wood-dark text-white font-semibold px-8 py-3 rounded-full transition-colors">
                    Kirim Reservasi
                </button>
            </div>
        </form>
    </div>

    
    <div id="panel-riwayat" class="hidden">
        <?php
            $pelangganId = $pelanggan?->id;
            $riwayat = $pelangganId
                ? \App\Models\Reservasi::with('detailReservasis.barang')
                    ->where('pelanggan_id', $pelangganId)
                    ->latest()
                    ->get()
                : collect();
        ?>

        <?php if($riwayat->isEmpty()): ?>
        <div class="bg-white rounded-2xl border border-sand p-12 text-center">
            <div class="w-14 h-14 bg-sand rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <p class="font-serif text-xl text-ink mb-1">Belum ada reservasi</p>
            <p class="text-sm text-muted mb-5">Buat reservasi pertama kamu sekarang.</p>
            <button onclick="switchTab('form')" class="bg-wood text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-wood-dark transition-colors">
                Buat Reservasi
            </button>
        </div>
        <?php else: ?>
        <div class="space-y-4">
            <?php $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $statusColor = match($r->status) {
                    'Menunggu'   => 'bg-amber-100 text-amber-800',
                    'Diproses'   => 'bg-blue-100 text-blue-800',
                    'Diterima'   => 'bg-indigo-100 text-indigo-800',
                    'Selesai'    => 'bg-green-100 text-green-800',
                    'Dibatalkan' => 'bg-red-100 text-red-800',
                    'Ditolak'    => 'bg-red-100 text-red-800',
                    default      => 'bg-sand text-muted',
                };
            ?>
            <div class="bg-white rounded-2xl border border-sand overflow-hidden">
                
                <div class="flex items-center justify-between px-5 py-4 border-b border-sand">
                    <div class="flex items-center gap-3 flex-wrap">
                        <span class="text-sm font-semibold text-ink">Reservasi #<?php echo e($r->id); ?></span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($statusColor); ?>"><?php echo e($r->status); ?></span>
                        <?php if($r->metode_pengiriman): ?>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($r->metode_pengiriman === 'cod' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'); ?>">
                            <?php echo e($r->metode_pengiriman === 'cod' ? 'COD' : 'Transfer'); ?>

                            <?php if($r->metode_pengiriman === 'non-cod'): ?>
                            · <?php echo e($r->sudah_dibayar ? '✓ Lunas' : 'Belum Bayar'); ?>

                            <?php endif; ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    <span class="text-xs text-muted shrink-0"><?php echo e(\Carbon\Carbon::parse($r->tanggal_reservasi)->translatedFormat('d M Y')); ?></span>
                </div>

                
                <div class="px-5 py-3 space-y-1.5">
                    <?php $__currentLoopData = $r->detailReservasis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center gap-2 min-w-0">
                            <?php if($detail->barang?->gambar_url): ?>
                            <img src="<?php echo e($detail->barang->gambar_url); ?>" class="w-8 h-8 rounded-lg object-cover shrink-0">
                            <?php else: ?>
                            <div class="w-8 h-8 rounded-lg bg-sand shrink-0"></div>
                            <?php endif; ?>
                            <span class="text-ink truncate"><?php echo e($detail->barang->nama_barang ?? '-'); ?></span>
                        </div>
                        <div class="flex items-center gap-3 shrink-0 ml-4">
                            <span class="text-muted">×<?php echo e($detail->jumlah); ?></span>
                            <span class="text-wood font-medium whitespace-nowrap">Rp <?php echo e(number_format($detail->barang->harga ?? 0, 0, ',', '.')); ?></span>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <?php if($r->catatan): ?>
                <div class="px-5 py-2 border-t border-sand">
                    <p class="text-xs text-muted">Catatan: <span class="text-ink"><?php echo e($r->catatan); ?></span></p>
                </div>
                <?php endif; ?>

                
                <?php if($r->estimasi_selesai || $r->tanggal_ambil): ?>
                <div class="px-5 py-3 border-t border-sand grid grid-cols-2 gap-3">
                    <?php if($r->estimasi_selesai): ?>
                    <div>
                        <p class="text-xs text-muted">Estimasi Selesai</p>
                        <p class="text-xs font-semibold text-ink mt-0.5">
                            <?php echo e(\Carbon\Carbon::parse($r->estimasi_selesai)->translatedFormat('d M Y')); ?>

                        </p>
                    </div>
                    <?php endif; ?>
                    <?php if($r->tanggal_ambil): ?>
                    <div>
                        <p class="text-xs text-muted">Tanggal Ambil</p>
                        <p class="text-xs font-semibold text-ink mt-0.5">
                            <?php echo e(\Carbon\Carbon::parse($r->tanggal_ambil)->translatedFormat('d M Y')); ?>

                        </p>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                
                <?php if($r->metode_pengiriman === 'non-cod'): ?>
                <div class="px-5 py-3 border-t border-sand flex items-center justify-between gap-3 flex-wrap">
                    <div class="flex items-center gap-2">
                        <?php if($r->sudah_dibayar): ?>
                        <span class="w-2 h-2 rounded-full bg-green-500 inline-block"></span>
                        <span class="text-xs text-green-700 font-medium">Sudah Dibayar</span>
                        <?php if($r->tanggal_bayar): ?>
                        <span class="text-xs text-muted">· <?php echo e(\Carbon\Carbon::parse($r->tanggal_bayar)->translatedFormat('d M Y')); ?></span>
                        <?php endif; ?>
                        <?php else: ?>
                        <span class="w-2 h-2 rounded-full bg-red-400 inline-block"></span>
                        <span class="text-xs text-red-600 font-medium">Belum Dibayar</span>
                        <?php endif; ?>
                    </div>
                    <?php if(!$r->sudah_dibayar && in_array($r->status, ['Menunggu','Diproses','Diterima'])): ?>
                    <a href="<?php echo e(route('reservasi.bayar.show', $r->id)); ?>"
                       class="text-xs font-semibold bg-wood text-white px-4 py-1.5 rounded-full hover:bg-wood-dark transition-colors flex items-center gap-1.5">
                        💳 Bayar Sekarang
                    </a>
                    <?php elseif($r->sudah_dibayar && $r->bukti_bayar): ?>
                    <a href="<?php echo e(asset('storage/' . $r->bukti_bayar)); ?>" target="_blank"
                       class="text-xs text-muted hover:text-ink underline">Lihat bukti</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                
                <div class="px-5 py-3 border-t border-sand flex items-center justify-between flex-wrap gap-2">
                    <?php
                        $total = $r->detailReservasis->sum(fn($d) => $d->jumlah * ($d->barang->harga ?? 0));
                    ?>
                    <span class="text-sm font-semibold text-ink">
                        Total: Rp <?php echo e(number_format($total, 0, ',', '.')); ?>

                    </span>

                    <div class="flex items-center gap-2 flex-wrap">
                        
                        <?php if(in_array($r->status, ['Diterima','Diproses']) && is_null($r->metode_pengiriman)): ?>
                        <a href="<?php echo e(route('reservasi.track', $r->id)); ?>"
                           class="text-xs font-semibold bg-wood text-white px-3 py-1.5 rounded-full hover:bg-wood-dark transition-colors flex items-center gap-1.5">
                            🚚 Pilih Pengiriman / COD
                        </a>
                        <?php endif; ?>

                        
                        <?php if($r->metode_pengiriman === 'cod' && is_null($r->tanggal_ambil)): ?>
                        <?php
                            $namaBarang = $r->detailReservasis->first()?->barang?->nama_barang ?? 'pesanan';
                            $pesanCod   = "Halo, saya ingin janjian COD untuk reservasi #{$r->id} ({$namaBarang}). Mohon info waktu dan lokasi pengambilan. Terima kasih!";
                            $waHref     = 'https://wa.me/'.preg_replace('/\D/','',env('STORE_WHATSAPP','')).'?text='.urlencode($pesanCod);
                        ?>
                        <a href="<?php echo e($waHref); ?>" target="_blank"
                           class="text-xs font-semibold bg-[#25D366] text-white px-3 py-1.5 rounded-full flex items-center gap-1.5 hover:bg-[#1ebe5d] transition-colors">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            Janjian COD via WA
                        </a>
                        <?php endif; ?>

                        
                        <?php if($r->status === 'Menunggu'): ?>
                        <form method="POST" action="<?php echo e(route('reservasi.cancel', $r->id)); ?>"
                              onsubmit="return confirm('Batalkan reservasi #<?php echo e($r->id); ?>?')">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                    class="text-xs text-red-600 hover:text-red-800 font-medium border border-red-200 hover:border-red-400 px-3 py-1.5 rounded-full transition-colors">
                                Batalkan
                            </button>
                        </form>
                        <?php elseif(in_array($r->status, ['Diproses','Diterima'])): ?>
                        <span class="text-xs text-muted">Pembatalan hanya bisa dilakukan admin</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// ── Metode pengiriman toggle ──────────────────────────────────
function toggleResMetode(val) {
    const isCod = val === 'cod';
    document.getElementById('res-lbl-noncod').classList.toggle('border-wood', !isCod);
    document.getElementById('res-lbl-noncod').classList.toggle('bg-wood/5', !isCod);
    document.getElementById('res-lbl-noncod').classList.toggle('border-sand', isCod);
    document.getElementById('res-lbl-cod').classList.toggle('border-wood', isCod);
    document.getElementById('res-lbl-cod').classList.toggle('bg-wood/5', isCod);
    document.getElementById('res-lbl-cod').classList.toggle('border-sand', !isCod);
    document.getElementById('res-cod-info').classList.toggle('hidden', !isCod);
}

// ── Pilih alamat ──────────────────────────────────────────────
function selectAddr(id) {
    document.querySelectorAll('[id^="addr-lbl-"]').forEach(el => {
        el.classList.remove('border-wood','bg-wood/5');
        el.classList.add('border-sand');
    });
    const target = document.getElementById('addr-lbl-' + id);
    if (target) { target.classList.add('border-wood','bg-wood/5'); target.classList.remove('border-sand'); }
    const newForm = document.getElementById('new-addr-form');
    if (newForm) newForm.classList.toggle('hidden', id !== 'new');
}

// ── Tab switch ────────────────────────────────────────────────
function switchTab(tab) {
    ['form', 'riwayat'].forEach(t => {
        document.getElementById('panel-' + t).classList.toggle('hidden', t !== tab);
        const btn = document.getElementById('tab-' + t);
        if (t === tab) {
            btn.classList.add('bg-white', 'text-ink', 'shadow-sm');
            btn.classList.remove('text-muted', 'hover:text-ink');
        } else {
            btn.classList.remove('bg-white', 'text-ink', 'shadow-sm');
            btn.classList.add('text-muted', 'hover:text-ink');
        }
    });
}

// ── Dynamic detail rows ───────────────────────────────────────
const barangOptions = `<?php echo $barangs->map(fn($b) => '<option value="'.$b->id.'" data-estimasi="7">'.$b->nama_barang.' — Rp '.number_format($b->harga,0,',','.').' (stok '.$b->stok_barang.')</option>')->implode(''); ?>`;

function reindex() {
    document.querySelectorAll('.detail-row').forEach((row, i) => {
        row.querySelector('select').name = `details[${i}][barang_id]`;
        row.querySelector('input[type=number]').name = `details[${i}][jumlah]`;
        const btn  = row.querySelector('.remove-btn');
        const rows = document.querySelectorAll('.detail-row').length;
        btn.classList.toggle('opacity-0',          rows <= 1);
        btn.classList.toggle('pointer-events-none', rows <= 1);
    });
}

function addRow() {
    const idx = document.querySelectorAll('.detail-row').length;
    const div = document.createElement('div');
    div.className = 'detail-row flex gap-2 items-center';
    div.innerHTML = `
        <select name="details[${idx}][barang_id]"
                class="flex-1 min-w-0 bg-sand border-0 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-wood focus:outline-none">
            ${barangOptions}
        </select>
        <input type="number" name="details[${idx}][jumlah]" value="1" min="1"
               class="w-20 bg-sand border-0 rounded-xl px-3 py-2.5 text-sm text-center focus:ring-2 focus:ring-wood focus:outline-none">
        <button type="button" onclick="removeRow(this)"
                class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-red-50 text-muted hover:text-red-500 transition-colors shrink-0 remove-btn">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>`;
    document.getElementById('detail-list').appendChild(div);
    reindex();
}

function removeRow(btn) {
    if (document.querySelectorAll('.detail-row').length <= 1) return;
    btn.closest('.detail-row').remove();
    reindex();
}

// Auto switch ke tab riwayat kalau ada flash success
<?php if(session('success')): ?>
switchTab('riwayat');
<?php endif; ?>

if (new URLSearchParams(location.search).get('tab') === 'riwayat') switchTab('riwayat');

reindex();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/reservasi.blade.php ENDPATH**/ ?>