<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ── Parallax will-change ─────────────────────────────── */
    #parallax-bg-main,
    #parallax-deco-1,
    #parallax-deco-2,
    #parallax-about-deco,
    #parallax-cta-1,
    #parallax-cta-2 { will-change: transform; }

    /* ── Split word ───────────────────────────────────────── */
    .split-word-wrap { overflow: hidden; display: inline-block; }
    .split-word      { display: inline-block; will-change: transform, opacity; }

    /* ── Card & feature — mulai invisible via GSAP fromTo ─── */
    .gsap-card,
    .gsap-feature,
    .gsap-stat,
    .gsap-cta        { opacity: 0; }

    /* ── Hero elements — invisible sampai GSAP jalan ─────── */
    #hero-badge,
    #hero-desc,
    #hero-cta,
    .gsap-hero-visual { opacity: 0; }

    /* ── Hover motion ─────────────────────────────────────── */
    .motion-card {
        transition: box-shadow 0.3s ease;
        cursor: pointer;
    }
    .motion-card:hover {
        box-shadow: 0 20px 48px -8px rgba(0,0,0,0.14);
    }

    /* ── Produk scroll — konversi scroll vertikal ke horizontal ── */
    #produk-scroll-wrapper {
        position: relative;
    }
    #prod-scroll {
        scroll-behavior: smooth;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<section class="relative min-h-[92vh] flex items-center overflow-hidden bg-cream">

    
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <img id="parallax-bg-main"
             src="<?php echo e(asset('image/BGUTAMA.jpeg')); ?>?v=<?php echo e(time()); ?>"
             alt=""
             class="absolute inset-0 w-full h-full object-cover opacity-80 scale-110 will-change-transform">
        <div id="parallax-deco-1" class="absolute -top-32 -right-32 w-[600px] h-[600px] rounded-full bg-sand opacity-40 will-change-transform"></div>
        <div id="parallax-deco-2" class="absolute bottom-0 -left-24 w-80 h-80 rounded-full bg-sand opacity-30 will-change-transform"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-8 w-full py-1 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

        
        <div class="gsap-hero-text">
            <span id="hero-badge" class="inline-block text-xs font-semibold tracking-[.18em] uppercase text-white mb-5 opacity-0">
                Furniture Kayu Berkualitas
            </span>
            <h1 class="font-serif text-5xl md:text-6xl lg:text-7xl font-medium text-ink leading-[1.05] mb-6" id="hero-heading">
                Ruang yang nyaman dimulai dari
                <em class="not-italic text-wood">furniture</em>
                yang tepat
            </h1>
            <p id="hero-desc" class="text-black text-lg leading-relaxed mb-10 max-w-lg opacity-0">
                Dibuat dari kayu pilihan oleh pengrajin berpengalaman, untuk rumah, kantor, dan hunian Anda.
            </p>
            <div id="hero-cta" class="flex flex-wrap gap-4 opacity-0">
                <a href="<?php echo e(url('/katalog')); ?>"
                   class="inline-flex items-center gap-2 bg-wood text-white font-semibold px-7 py-3.5 rounded-full hover:bg-wood-dark transition-colors shadow-lg shadow-wood/20">
                    Lihat Katalog
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
                <a href="#kontak"
                   class="inline-flex items-center gap-2 border-2 border-ink/20 text-ink font-semibold px-7 py-3.5 rounded-full hover:border-ink transition-colors">
                    Hubungi Kami
                </a>
            </div>

            
            <?php if(!empty($stats)): ?>
            <div class="flex flex-wrap gap-8 mt-14 pt-10 border-t border-sand">
                <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="gsap-stat">
                    <p class="font-serif text-3xl font-medium text-black"><?php echo e(data_get($stat, 'value')); ?></p>
                    <p class="text-sm text-black/70 mt-0.5"><?php echo e(data_get($stat, 'label')); ?></p>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>

        
        <div class="gsap-hero-visual relative hidden lg:block -mt-10">
            <div class="relative w-full aspect-square max-w-lg mx-auto">

               
<div class="absolute inset-0 rounded-[3rem] overflow-hidden shadow-2xl">
    <img src="<?php echo e(asset('image/furniture-ruang-tamu-kayu.jpg')); ?>"
         alt="Ruang tamu furniture kayu"
         class="w-full h-full object-cover">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-ink/20 via-transparent to-transparent"></div>
                </div>

                
                <div class="absolute -right-6 top-8 bg-white rounded-2xl shadow-xl px-5 py-3.5 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-wood/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-wood" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-muted">Kualitas</p>
                        <p class="text-sm font-semibold text-ink">Premium Wood</p>
                    </div>
                </div>

                
                <div class="absolute -left-6 bottom-10 bg-white rounded-2xl shadow-xl px-5 py-3.5 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-olive/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-olive" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-muted">Garansi</p>
                        <p class="text-sm font-semibold text-ink">2 Tahun</p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>


<section id="koleksi" class="py-24 bg-sand">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="mb-12">
            <span class="text-xs font-semibold tracking-widest uppercase text-olive split-heading">Koleksi Kami</span>
            <h2 class="font-serif text-4xl md:text-5xl font-medium text-ink mt-2 split-heading">Belanja berdasarkan kategori</h2>
            <p class="text-muted mt-3 max-w-xl split-heading">Pilih furniture sesuai ruangan yang ingin Anda lengkapi.</p>
        </div>

        <?php if($categories->isNotEmpty()): ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $colors = [
                    'bg-wood',
                    'bg-olive',
                    'bg-ink',
                    'bg-wood-dark',
                ];
                $color = $colors[$i % 4];

    // Mapping kategori ke file gambar
$imageMap = [
    'ruang tamu'  => 'ruang-tamu.jpg',
    'kamar tidur' => 'kamar-tidur.jpg',
    'ruang makan' => 'ruang-makan.jpg',
    'ruang kerja' => 'ruang-kerja.jpg',
];
$imgFile = $imageMap[strtolower(data_get($category, 'name'))] ?? null;
$imgUrl  = $imgFile ? asset('image/kategori/' . $imgFile) : null;
            ?>
            <a href="<?php echo e(url('/katalog')); ?>?kategori=<?php echo e(urlencode(data_get($category, 'name'))); ?>"
               class="group relative <?php echo e($color); ?> rounded-3xl min-h-[160px] flex flex-col justify-end overflow-hidden motion-card gsap-card">

                
                <?php if($imgUrl): ?>
                <img src="<?php echo e($imgUrl); ?>"
                     alt="<?php echo e(data_get($category, 'name')); ?>"
                     class="absolute inset-0 w-full h-full object-cover opacity-40 group-hover:opacity-50 transition-opacity duration-300">
                <?php endif; ?>

                
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>

                
                <div class="relative p-7">
                    <strong class="font-serif text-2xl font-medium block leading-tight text-white"><?php echo e(data_get($category, 'name')); ?></strong>
                    <span class="text-sm text-white/70 mt-1 block"><?php echo e(data_get($category, 'room')); ?></span>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php else: ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php $__currentLoopData = [
                ['Ruang Tamu',  'Living Room',  'bg-wood',      'Ruang tamu.jpg'],
                ['Kamar Tidur', 'Bedroom',      'bg-olive',     'Kamar tidur.jpg'],
                ['Ruang Makan', 'Dining Room',  'bg-ink',       'Ruang Makan.jpg'],
                ['Ruang Kerja', 'Home Office',  'bg-wood-dark', 'Ruang kantor.jpg'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="relative <?php echo e($cat[2]); ?> text-white rounded-3xl min-h-[160px] flex flex-col justify-end overflow-hidden">
                <img src="<?php echo e(asset('storage/image/' . $cat[3])); ?>"
                     alt="<?php echo e($cat[0]); ?>"
                     class="absolute inset-0 w-full h-full object-cover opacity-40">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                <div class="relative p-7">
                    <strong class="font-serif text-2xl font-medium text-white"><?php echo e($cat[0]); ?></strong>
                    <span class="text-sm text-white/70 mt-1 block"><?php echo e($cat[1]); ?></span>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
    </div>
</section>


<section id="produk" class="py-24 bg-cream overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <span class="text-xs font-semibold tracking-widest uppercase text-olive split-heading">Pilihan Terbaik</span>
                <h2 class="font-serif text-4xl md:text-5xl font-medium text-ink mt-2 split-heading">Produk unggulan</h2>
            </div>
            <a href="<?php echo e(url('/katalog')); ?>"
               class="hidden sm:inline-flex items-center gap-2 text-sm font-semibold text-wood hover:text-wood-dark transition-colors">
                Lihat semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
        </div>
    </div>

    
    <div class="relative" id="produk-scroll-wrapper">
        <div id="prod-scroll"
             class="flex gap-6 overflow-x-auto scroll-x pb-4 px-6 lg:px-8"
             style="scroll-padding-left: 2rem; scroll-behavior: auto;">
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="shrink-0 w-72 group gsap-card motion-card rounded-3xl">
                
                <div class="w-full h-64 rounded-3xl overflow-hidden bg-sand mb-5 relative">
                    <?php if(data_get($product, 'image')): ?>
                        <img src="<?php echo e(data_get($product, 'image')); ?>"
                             alt="<?php echo e(data_get($product, 'name')); ?>"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <?php else: ?>
                        <div class="w-full h-full flex items-end justify-center pb-6">
                            <div class="w-3/5 h-28 bg-wood rounded-t-2xl rounded-b-lg"></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(data_get($product, 'stok') <= 3): ?>
                    <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-semibold px-2.5 py-1 rounded-full">
                        Stok Terbatas
                    </span>
                    <?php endif; ?>
                </div>
                
                <div class="px-1">
                    <span class="text-xs font-medium text-olive uppercase tracking-wider"><?php echo e(data_get($product, 'kategori')); ?></span>
                    <h3 class="font-semibold text-ink text-lg mt-1 mb-1 leading-snug"><?php echo e(data_get($product, 'name')); ?></h3>
                    <?php if(data_get($product, 'kayu')): ?>
                    <p class="text-xs text-muted mb-2">Kayu <?php echo e(data_get($product, 'kayu')); ?></p>
                    <?php endif; ?>
                    <div class="flex items-center justify-between mt-3">
                        <p class="font-serif text-xl font-medium text-wood">
                            Rp <?php echo e(number_format((float) data_get($product, 'price', 0), 0, ',', '.')); ?>

                        </p>
                        <a href="https://wa.me/<?php echo e($whatsapp ?? '62xxxxxxxxxx'); ?>?text=<?php echo e(urlencode('Halo, saya tertarik dengan produk ' . data_get($product, 'name'))); ?>"
                           target="_blank"
                           class="w-9 h-9 flex items-center justify-center bg-wood/10 hover:bg-wood hover:text-white text-wood rounded-full transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="w-full text-center py-16 text-muted">
                <p>Produk belum tersedia.</p>
            </div>
            <?php endif; ?>

            
            <div class="shrink-0 w-72 flex items-center justify-center">
                <a href="<?php echo e(url('/katalog')); ?>"
                   class="flex flex-col items-center gap-4 p-10 rounded-3xl border-2 border-dashed border-sand hover:border-wood transition-colors group text-center">
                    <div class="w-14 h-14 rounded-full bg-sand group-hover:bg-wood/10 flex items-center justify-center transition-colors">
                        <svg class="w-6 h-6 text-muted group-hover:text-wood transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </div>
                    <span class="font-semibold text-muted group-hover:text-wood transition-colors text-sm">Lihat semua produk</span>
                </a>
            </div>
        </div>

        
        <button id="scroll-left"
                class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white shadow-lg rounded-full flex items-center justify-center hover:bg-sand transition-colors z-10 opacity-0 pointer-events-none"
                aria-label="Scroll kiri">
            <svg class="w-5 h-5 text-ink" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button id="scroll-right"
                class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white shadow-lg rounded-full flex items-center justify-center hover:bg-sand transition-colors z-10"
                aria-label="Scroll kanan">
            <svg class="w-5 h-5 text-ink" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>
</section>


<section id="tentang" class="py-24 bg-olive text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center relative">
            
            <div id="parallax-about-deco"
                 class="absolute -right-24 -top-24 w-96 h-96 rounded-full bg-white/5 pointer-events-none will-change-transform hidden lg:block"></div>
            <div>
                <span class="text-xs font-semibold tracking-widest uppercase text-white/60 mb-4 block split-heading">Tentang Kami</span>
                <h2 class="font-serif text-4xl md:text-5xl font-medium leading-tight mb-6 split-heading">
                    Dibuat dengan teliti,<br>dipakai bertahun-tahun
                </h2>
                <p id="about-desc" class="text-white/80 text-lg leading-relaxed mb-8">
                    <?php echo e($about ?? 'Kami adalah toko furniture kayu pilihan yang telah berdiri sejak 2019.'); ?>

                </p>
                <a href="https://wa.me/<?php echo e($whatsapp ?? '62xxxxxxxxxx'); ?>"
                   target="_blank"
                   class="inline-flex items-center gap-2 bg-white text-olive font-semibold px-7 py-3.5 rounded-full hover:bg-cream transition-colors">
                    Konsultasi Gratis
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </div>

            <?php if(!empty($stats)): ?>
            <div class="grid grid-cols-3 gap-6">
                <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white/10 rounded-3xl p-6 text-center backdrop-blur-sm gsap-stat">
                    <p class="font-serif text-4xl font-medium text-white mb-1"><?php echo e(data_get($stat, 'value')); ?></p>
                    <p class="text-sm text-white/70"><?php echo e(data_get($stat, 'label')); ?></p>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>



<?php echo $__env->make('partials.peta-kerajinan', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<section class="py-24 bg-cream">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="text-xs font-semibold tracking-widest uppercase text-olive split-heading">Kenapa Kami</span>
            <h2 class="font-serif text-4xl md:text-5xl font-medium text-ink mt-2 split-heading" id="heading-keunggulan">Keunggulan kami</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php $__currentLoopData = [
                ['icon'=>'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title'=>'Bahan Berkualitas', 'desc'=>'Kayu pilihan yang telah melewati seleksi ketat untuk ketahanan dan keindahan.'],
                ['icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'title'=>'Pengerjaan Cepat', 'desc'=>'Estimasi pengerjaan yang jelas dan tepat waktu sesuai perjanjian.'],
                ['icon'=>'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z', 'title'=>'Harga Transparan', 'desc'=>'Tidak ada biaya tersembunyi. Harga yang kami tawarkan sudah final.'],
                ['icon'=>'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z', 'title'=>'Garansi 2 Tahun', 'desc'=>'Kami percaya diri dengan kualitas produk kami, buktikan sendiri.'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-sand rounded-3xl p-7 gsap-feature motion-card">
                <div class="w-12 h-12 bg-wood/10 rounded-2xl flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-wood" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($item['icon']); ?>"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-ink text-lg mb-2"><?php echo e($item['title']); ?></h3>
                <p class="text-muted text-sm leading-relaxed"><?php echo e($item['desc']); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section id="kontak" class="py-24 bg-sand">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="bg-ink rounded-[2.5rem] px-8 md:px-16 py-16 text-center relative overflow-hidden gsap-cta">
            
            <div id="parallax-cta-1" class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-wood/10 will-change-transform"></div>
            <div id="parallax-cta-2" class="absolute -bottom-16 -left-16 w-64 h-64 rounded-full bg-olive/10 will-change-transform"></div>

            <div class="relative">
                <span class="text-xs font-semibold tracking-widest uppercase text-white/50 mb-4 block split-heading">Hubungi Kami</span>
                <h2 class="font-serif text-4xl md:text-5xl font-medium text-white mb-5 split-heading">
                    Ingin furniture custom?
                </h2>
                <p class="text-white/60 text-lg mb-10 max-w-xl mx-auto split-heading">
                    Ceritakan kebutuhan Anda, kami bantu dari desain sampai pengiriman ke seluruh Indonesia.
                </p>
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="https://wa.me/<?php echo e($whatsapp ?? '62xxxxxxxxxx'); ?>"
                       target="_blank"
                       class="inline-flex items-center gap-3 bg-white text-ink font-semibold px-8 py-4 rounded-full hover:bg-cream transition-colors shadow-lg">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Chat via WhatsApp
                    </a>
                    <a href="<?php echo e(url('/katalog')); ?>"
                       class="inline-flex items-center gap-2 border-2 border-white/20 text-white font-semibold px-8 py-4 rounded-full hover:border-white/50 transition-colors">
                        Lihat Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// ── Product scroll buttons ─────────────────────────────────
const scrollEl = document.getElementById('prod-scroll');
const btnLeft  = document.getElementById('scroll-left');
const btnRight = document.getElementById('scroll-right');
const STEP     = 320;

function updateButtons() {
    if (!scrollEl) return;
    const atStart = scrollEl.scrollLeft <= 10;
    const atEnd   = scrollEl.scrollLeft + scrollEl.clientWidth >= scrollEl.scrollWidth - 10;
    btnLeft.classList.toggle('opacity-0', atStart);
    btnLeft.classList.toggle('pointer-events-none', atStart);
    btnRight.classList.toggle('opacity-0', atEnd);
    btnRight.classList.toggle('pointer-events-none', atEnd);
}
btnLeft?.addEventListener('click',  () => scrollEl.scrollBy({ left: -STEP, behavior: 'smooth' }));
btnRight?.addEventListener('click', () => scrollEl.scrollBy({ left:  STEP, behavior: 'smooth' }));
scrollEl?.addEventListener('scroll', updateButtons);
updateButtons();

// ── Scroll vertikal → horizontal di section produk ────────
(function () {
    const section = document.getElementById('produk');
    const rail    = document.getElementById('prod-scroll');
    if (!section || !rail) return;

    const isMouse = () => window.matchMedia('(pointer: fine)').matches;

    // Target scroll — dianimasikan dengan lerp (linear interpolation)
    let targetX  = 0;
    let currentX = 0;
    let rafId    = null;
    let inView   = false;
    let pending  = 0; // akumulasi scroll sebelum threshold tercapai

    // IntersectionObserver — aktif saat section 70% terlihat di viewport
    const observer = new IntersectionObserver((entries) => {
        inView = entries[0].isIntersecting;
        // Flush delta yang sudah terkumpul saat baru masuk viewport
        if (inView && pending !== 0) {
            const maxScroll = rail.scrollWidth - rail.clientWidth;
            targetX = Math.max(0, Math.min(maxScroll, targetX + pending));
            pending = 0;
            if (!rafId) rafId = requestAnimationFrame(animate);
        }
    }, { threshold: 0.68 });
    observer.observe(section);

    // Animasi lerp — lebih lambat (0.08)
    function animate() {
        const diff = targetX - currentX;
        if (Math.abs(diff) < 0.5) {
            currentX = targetX;
            rail.scrollLeft = currentX;
            updateButtons();
            rafId = null;
            return;
        }
        currentX += diff * 0.08;
        rail.scrollLeft = currentX;
        updateButtons();
        rafId = requestAnimationFrame(animate);
    }

    window.addEventListener('wheel', (e) => {
        if (!isMouse()) return;

        const maxScroll = rail.scrollWidth - rail.clientWidth;

        if (!inView) {
            // Belum masuk viewport — akumulasi delta kalau section sudah dekat
            const rect = section.getBoundingClientRect();
            const nearSection = rect.top < window.innerHeight && rect.bottom > 0;
            if (nearSection) pending += e.deltaY;
            return;
        }

        const goingDown = e.deltaY > 0;
        const goingUp   = e.deltaY < 0;
        const canRight  = currentX < maxScroll - 2;
        const canLeft   = currentX > 2;

        if ((goingDown && canRight) || (goingUp && canLeft)) {
            e.preventDefault();
            targetX = Math.max(0, Math.min(maxScroll, targetX + e.deltaY * 1.8));

            if (!rafId) rafId = requestAnimationFrame(animate);
        }
        // Kalau sudah ujung → scroll vertikal normal
    }, { passive: false });

    // Sync currentX & targetX saat user swipe manual (touch/trackpad)
    rail.addEventListener('scroll', () => {
        if (!rafId) {
            currentX = rail.scrollLeft;
            targetX  = rail.scrollLeft;
        }
    });
})();

// ═══════════════════════════════════════════════════════════
// GSAP + ScrollTrigger + Rough Notation
// Tunggu semua library defer selesai load sebelum init
// ═══════════════════════════════════════════════════════════
function waitLibs(cb) {
    if (typeof gsap !== 'undefined' &&
        typeof ScrollTrigger !== 'undefined' &&
        typeof RoughNotation !== 'undefined') {
        cb();
    } else {
        setTimeout(() => waitLibs(cb), 60);
    }
}

waitLibs(function () {
    gsap.registerPlugin(ScrollTrigger);

    // ── Split teks jadi span per kata ─────────────────────
    function splitWords(el) {
        if (!el) return [];
        // Simpan innerHTML asli untuk em/strong
        const raw = el.innerHTML;
        // Pecah berdasarkan tag, spasi, entitas
        const tokens = raw.split(/(<[^>]+>|&[^;]+;|\s+)/);
        el.innerHTML = tokens.map(t => {
            if (!t || /^(<[^>]+>|&[^;]+;)$/.test(t)) return t;
            if (/^\s+$/.test(t)) return ' ';
            return `<span class="split-word-wrap"><span class="split-word">${t}</span></span>`;
        }).join('');
        return Array.from(el.querySelectorAll('.split-word'));
    }

    // Semua .split-word mulai invisible
    document.querySelectorAll('.split-word').forEach(w => {
        gsap.set(w, { opacity: 0, y: 22 });
    });

    // ── HERO — jalankan segera (tidak tunggu scroll) ───────
    const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    // Badge
    heroTl.fromTo('#hero-badge',
        { opacity: 0, y: 16 },
        { opacity: 1, y: 0, duration: 0.5 },
        0
    );

    // Heading hero — split per kata
    const heroWords = splitWords(document.getElementById('hero-heading'));
    if (heroWords.length) {
        gsap.set(heroWords, { opacity: 0, y: 24 });
        heroTl.to(heroWords, {
            opacity: 1, y: 0,
            duration: 0.55,
            stagger: 0.045,
        }, 0.18);
    }

    // Desc & CTA
    heroTl.fromTo('#hero-desc',
        { opacity: 0, y: 20 },
        { opacity: 1, y: 0, duration: 0.5 },
        0.52
    );
    heroTl.fromTo('#hero-cta',
        { opacity: 0, y: 20 },
        { opacity: 1, y: 0, duration: 0.5 },
        0.68
    );

    // Visual foto masuk dari kanan
    heroTl.fromTo('.gsap-hero-visual',
        { opacity: 0, x: 56 },
        { opacity: 1, x: 0, duration: 0.85, ease: 'power2.out' },
        0.1
    );

    // Stats di bawah hero
    const heroStats = document.querySelectorAll('.gsap-hero-text .gsap-stat');
    if (heroStats.length) {
        heroTl.fromTo(heroStats,
            { opacity: 0, y: 20 },
            { opacity: 1, y: 0, duration: 0.4, stagger: 0.1 },
            0.78
        );
    }

    // ── Rough Notation — highlight kata kunci di hero ──────
    // Jalankan setelah hero selesai (~1.4 detik)
    heroTl.call(() => {
        // Kata "furniture" di heading (em tag)
        const em = document.querySelector('#hero-heading em');
        if (em && RoughNotation) {
            const a = RoughNotation.annotate(em, {
                type: 'underline',
                color: '#8B5E3C',
                strokeWidth: 3,
                iterations: 2,
                animationDuration: 600,
            });
            a.show();
        }
    }, [], 1.4);

    // ── ScrollTrigger per .split-heading ──────────────────
    document.querySelectorAll('.split-heading').forEach(el => {
        const words = splitWords(el);
        if (!words.length) return;
        gsap.set(words, { opacity: 0, y: 22 });

        gsap.to(words, {
            opacity: 1, y: 0,
            duration: 0.55,
            stagger: 0.05,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 88%',
                toggleActions: 'play none none none',
            }
        });
    });

    // ── Card entrance (.gsap-card) ────────────────────────
    document.querySelectorAll('.gsap-card').forEach((card, i) => {
        gsap.fromTo(card,
            { opacity: 0, y: 40 },
            {
                opacity: 1, y: 0,
                duration: 0.6,
                ease: 'power3.out',
                delay: (i % 4) * 0.08,
                scrollTrigger: {
                    trigger: card,
                    start: 'top 90%',
                    toggleActions: 'play none none none',
                }
            }
        );
    });

    // ── Feature cards (.gsap-feature) ────────────────────
    const features = document.querySelectorAll('.gsap-feature');
    if (features.length) {
        gsap.fromTo(features,
            { opacity: 0, y: 32 },
            {
                opacity: 1, y: 0,
                duration: 0.55,
                stagger: 0.1,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: features[0],
                    start: 'top 88%',
                    toggleActions: 'play none none none',
                }
            }
        );
    }

    // ── Rough Notation — box di heading "Keunggulan kami" ───
    ScrollTrigger.create({
        trigger: '#heading-keunggulan',
        start: 'top 80%',
        once: true,
        onEnter: () => {
            if (!RoughNotation) return;
            RoughNotation.annotate(document.getElementById('heading-keunggulan'), {
                type: 'box',
                color: '#8B5E3C',
                strokeWidth: 2,
                animationDuration: 600,
                padding: 6,
            }).show();
        }
    });

    // ── Stat cards (.gsap-stat di tentang) ───────────────
    const aboutStats = document.querySelectorAll('#tentang .gsap-stat');
    if (aboutStats.length) {
        gsap.fromTo(aboutStats,
            { opacity: 0, y: 20 },
            {
                opacity: 1, y: 0,
                duration: 0.5,
                stagger: 0.12,
                ease: 'back.out(1.4)',
                scrollTrigger: {
                    trigger: aboutStats[0],
                    start: 'top 88%',
                    toggleActions: 'play none none none',
                }
            }
        );
    }

    // ── CTA block ─────────────────────────────────────────
    const ctaEl = document.querySelector('.gsap-cta');
    if (ctaEl) {
        gsap.fromTo(ctaEl,
            { opacity: 0, scale: 0.96 },
            {
                opacity: 1, scale: 1,
                duration: 0.7,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: ctaEl,
                    start: 'top 88%',
                    toggleActions: 'play none none none',
                }
            }
        );
        // Rough Notation pada teks CTA
        ScrollTrigger.create({
            trigger: ctaEl,
            start: 'top 80%',
            once: true,
            onEnter: () => {
                const ctaH = ctaEl.querySelector('h2');
                if (ctaH && RoughNotation) {
                    RoughNotation.annotate(ctaH, {
                        type: 'circle',
                        color: '#c97d4e',
                        strokeWidth: 2,
                        animationDuration: 700,
                        padding: 12,
                    }).show();
                }
            }
        });
    }

    // ── Hover motion (.motion-card) ───────────────────────
    document.querySelectorAll('.motion-card').forEach(card => {
        card.addEventListener('mouseenter', () =>
            gsap.to(card, { y: -6, scale: 1.025, duration: 0.28, ease: 'power2.out' })
        );
        card.addEventListener('mouseleave', () =>
            gsap.to(card, { y: 0, scale: 1, duration: 0.32, ease: 'power2.inOut' })
        );
    });

    // ── About desc fade ───────────────────────────────────
    const aboutDesc = document.getElementById('about-desc');
    if (aboutDesc) {
        gsap.fromTo(aboutDesc,
            { opacity: 0, y: 24 },
            {
                opacity: 1, y: 0, duration: 0.6, ease: 'power3.out',
                scrollTrigger: { trigger: aboutDesc, start: 'top 88%', toggleActions: 'play none none none' }
            }
        );
    }

    // ── Rough Notation — "Dibuat dengan teliti" ───────────
    ScrollTrigger.create({
        trigger: '#tentang',
        start: 'top 75%',
        once: true,
        onEnter: () => {
            const h = document.querySelector('#tentang h2.split-heading');
            if (h && RoughNotation) {
                // highlight "teliti"
                const spans = h.querySelectorAll('.split-word');
                const target = Array.from(spans).find(s => s.textContent.includes('teliti'));
                if (target) {
                    RoughNotation.annotate(target, {
                        type: 'highlight',
                        color: 'rgba(201,125,78,0.25)',
                        strokeWidth: 1,
                        animationDuration: 600,
                    }).show();
                }
            }
        }
    });

    // ── Parallax (desktop only) ───────────────────────────
    const isDesktop = () => window.innerWidth >= 1024;
    const parallaxTargets = [
        { id: 'parallax-bg-main',    speed: 0.25 },
        { id: 'parallax-deco-1',     speed: 0.20 },
        { id: 'parallax-deco-2',     speed: -0.15 },
        { id: 'parallax-about-deco', speed: 0.25 },
        { id: 'parallax-cta-1',      speed: 0.30 },
        { id: 'parallax-cta-2',      speed: -0.20 },
    ];
    let rafPending = false;
    function applyParallax() {
        if (!isDesktop()) return;
        const sy = window.scrollY;
        parallaxTargets.forEach(({ id, speed }) => {
            const el = document.getElementById(id);
            if (!el) return;
            const rect = el.closest('section')?.getBoundingClientRect();
            if (rect && (rect.bottom < -window.innerHeight || rect.top > window.innerHeight * 2)) return;
            el.style.transform = `translateY(${sy * speed}px)`;
        });
        rafPending = false;
    }
    window.addEventListener('scroll', () => {
        if (!rafPending) { requestAnimationFrame(applyParallax); rafPending = true; }
    }, { passive: true });
    window.addEventListener('resize', () => {
        if (!isDesktop()) parallaxTargets.forEach(({ id }) => {
            const el = document.getElementById(id);
            if (el) el.style.transform = '';
        });
    });
    applyParallax();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/home.blade.php ENDPATH**/ ?>