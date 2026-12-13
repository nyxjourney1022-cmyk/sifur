<?php $__env->startSection('title', 'Verifikasi Email'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-cream flex items-center justify-center px-4 py-16">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-[2rem] shadow-xl p-8 md:p-10">

            
            <div class="text-center mb-8">
                <a href="<?php echo e(route('home')); ?>" class="font-serif text-2xl font-semibold text-ink">
                    <?php echo e($store_name ?? config('app.name')); ?>

                </a>
                <div class="w-14 h-14 bg-wood/10 rounded-full flex items-center justify-center mx-auto mt-5 mb-4">
                    <svg class="w-7 h-7 text-wood" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>
                </div>
                <h1 class="font-serif text-3xl font-medium text-ink">Verifikasi Email</h1>
                <p class="text-muted text-sm mt-2 leading-relaxed">
                    Kode verifikasi 6 digit telah dikirim ke<br>
                    <span class="font-semibold text-ink"><?php echo e($email); ?></span>
                </p>
            </div>

            
            <?php if($errors->any()): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-5">
                <?php echo e($errors->first()); ?>

            </div>
            <?php endif; ?>

            <?php if(session('success')): ?>
            <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3 mb-5">
                <?php echo e(session('success')); ?>

            </div>
            <?php endif; ?>

            <?php if(session('info')): ?>
            <div class="bg-blue-50 border border-blue-200 text-blue-700 text-sm rounded-xl px-4 py-3 mb-5">
                <?php echo e(session('info')); ?>

            </div>
            <?php endif; ?>

            
            <form method="POST" action="<?php echo e(route('verify.email.submit')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-5">
                    <label class="block text-sm font-medium text-ink mb-2 text-center">Masukkan kode verifikasi</label>
                    
                    <div class="flex gap-2 justify-center mb-3" id="otp-boxes">
                        <?php for($i = 0; $i < 6; $i++): ?>
                        <input type="text" inputmode="numeric" maxlength="1"
                               class="otp-digit w-11 h-14 text-center text-xl font-bold bg-sand border-2 border-sand rounded-xl focus:border-wood focus:outline-none transition-colors"
                               autocomplete="off">
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="otp" id="otp-hidden">
                </div>

                <button type="submit" id="submit-btn" disabled
                        class="w-full bg-wood hover:bg-wood-dark text-white font-semibold py-3 rounded-full transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
                    Verifikasi
                </button>
            </form>

            
            <div class="mt-5 text-center">
                <p class="text-sm text-muted mb-2">Tidak dapat kode?</p>
                <form method="POST" action="<?php echo e(route('verify.email.resend')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                            class="text-sm text-wood font-semibold hover:text-wood-dark transition-colors underline">
                        Kirim ulang kode
                    </button>
                </form>
            </div>

            
            <div class="mt-4 text-center">
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-xs text-muted hover:text-ink transition-colors">
                        Keluar &amp; gunakan akun lain
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    const digits  = Array.from(document.querySelectorAll('.otp-digit'));
    const hidden  = document.getElementById('otp-hidden');
    const submit  = document.getElementById('submit-btn');

    function sync() {
        const val = digits.map(d => d.value).join('');
        hidden.value  = val;
        submit.disabled = val.length < 6;
    }

    digits.forEach((el, i) => {
        el.addEventListener('input', () => {
            // Ambil hanya angka
            el.value = el.value.replace(/\D/, '').slice(-1);
            sync();
            if (el.value && i < 5) digits[i + 1].focus();
        });

        el.addEventListener('keydown', e => {
            if (e.key === 'Backspace' && !el.value && i > 0) {
                digits[i - 1].focus();
            }
        });

        // Handle paste di box mana saja
        el.addEventListener('paste', e => {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData)
                .getData('text').replace(/\D/g, '').slice(0, 6);
            pasted.split('').forEach((ch, j) => {
                if (digits[j]) digits[j].value = ch;
            });
            const next = Math.min(pasted.length, 5);
            digits[next].focus();
            sync();
        });
    });

    // Auto focus box pertama
    digits[0]?.focus();
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/auth/verify-email.blade.php ENDPATH**/ ?>