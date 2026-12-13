<?php $__env->startSection('title', 'Lupa Password'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-cream flex items-center justify-center px-4 py-16">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-[2rem] shadow-xl p-8 md:p-10">

            <div class="text-center mb-8">
                <a href="<?php echo e(route('home')); ?>" class="font-serif text-2xl font-semibold text-ink">
                    <?php echo e($store_name ?? config('app.name')); ?>

                </a>
                <div class="w-14 h-14 bg-wood/10 rounded-full flex items-center justify-center mx-auto mt-5 mb-4">
                    <svg class="w-7 h-7 text-wood" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/>
                    </svg>
                </div>
                <h1 class="font-serif text-3xl font-medium text-ink">Lupa Password?</h1>
                <p class="text-muted text-sm mt-2 leading-relaxed">
                    Masukkan email akunmu. Kami akan memberikan kode verifikasi 6 digit untuk membuat password baru.
                </p>
            </div>

            <?php if($errors->any()): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-6">
                <?php echo e($errors->first()); ?>

            </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('password.email')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-sm font-medium text-ink mb-1.5">Alamat Email</label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                           class="w-full bg-sand border-0 rounded-xl px-4 py-3 text-sm text-ink placeholder-muted focus:ring-2 focus:ring-wood focus:outline-none transition"
                           placeholder="nama@email.com">
                </div>

                <button type="submit"
                        class="w-full bg-wood hover:bg-wood-dark text-white font-semibold py-3 rounded-full transition-colors">
                    Kirim Kode Verifikasi
                </button>
            </form>

            <p class="text-center text-sm text-muted mt-6">
                Ingat password?
                <a href="<?php echo e(route('login')); ?>" class="text-wood font-semibold hover:text-wood-dark transition-colors">
                    Masuk sekarang
                </a>
            </p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>