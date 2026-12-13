<?php $__env->startSection('title', 'Password Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-cream flex items-center justify-center px-4 py-16">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-[2rem] shadow-xl p-8 md:p-10">

            
            <div class="text-center mb-8">
                <a href="<?php echo e(route('home')); ?>" class="font-serif text-2xl font-semibold text-ink">
                    <?php echo e($store_name ?? config('app.name')); ?>

                </a>
                <div class="w-14 h-14 bg-green-50 rounded-full flex items-center justify-center mx-auto mt-5 mb-4">
                    <svg class="w-7 h-7 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                </div>
                <h1 class="font-serif text-3xl font-medium text-ink">Password Baru</h1>
                <p class="text-muted text-sm mt-2">
                    Kode OTP sudah terverifikasi.<br>
                    Silakan buat password baru untuk akun <strong class="text-ink"><?php echo e($email); ?></strong>
                </p>
            </div>

            
            <div class="bg-green-50 border border-green-200 rounded-2xl px-5 py-3 mb-6 flex items-center gap-3">
                <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm text-green-700 font-medium">Identitas terverifikasi</p>
            </div>

            
            <?php if($errors->any()): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-5">
                <?php echo e($errors->first()); ?>

            </div>
            <?php endif; ?>

            
            <form method="POST" action="<?php echo e(route('password.verify')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="email" value="<?php echo e($email); ?>">

                <div>
                    <label class="block text-sm font-medium text-ink mb-1.5">Password Baru</label>
                    <div class="relative">
                        <input type="password" name="password" id="password-input" required
                               class="w-full bg-sand border-0 rounded-xl px-4 py-3 text-sm text-ink placeholder-muted focus:ring-2 focus:ring-wood focus:outline-none transition pr-11"
                               placeholder="Min. 8 karakter">
                        <button type="button" onclick="togglePwd('password-input', this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-ink transition-colors p-1">
                            <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-ink mb-1.5">Konfirmasi Password</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="confirm-input" required
                               class="w-full bg-sand border-0 rounded-xl px-4 py-3 text-sm text-ink placeholder-muted focus:ring-2 focus:ring-wood focus:outline-none transition pr-11"
                               placeholder="Ulangi password baru">
                        <button type="button" onclick="togglePwd('confirm-input', this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-ink transition-colors p-1">
                            <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                
                <div id="pwd-strength" class="hidden">
                    <div class="flex gap-1">
                        <div class="pwd-bar flex-1 h-1 rounded-full bg-sand transition-colors"></div>
                        <div class="pwd-bar flex-1 h-1 rounded-full bg-sand transition-colors"></div>
                        <div class="pwd-bar flex-1 h-1 rounded-full bg-sand transition-colors"></div>
                        <div class="pwd-bar flex-1 h-1 rounded-full bg-sand transition-colors"></div>
                    </div>
                    <p id="pwd-label" class="text-xs text-muted mt-1"></p>
                </div>

                <button type="submit"
                        class="w-full bg-wood hover:bg-wood-dark text-white font-semibold py-3 rounded-full transition-colors mt-2">
                    Simpan Password Baru
                </button>
            </form>

        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function togglePwd(inputId, btn) {
    const inp = document.getElementById(inputId);
    if (!inp) return;
    inp.type = inp.type === 'password' ? 'text' : 'password';
    btn.querySelector('.eye-open').style.opacity = inp.type === 'text' ? '0.4' : '1';
}

const pwdInput    = document.getElementById('password-input');
const pwdStrength = document.getElementById('pwd-strength');
const bars        = document.querySelectorAll('.pwd-bar');
const pwdLabel    = document.getElementById('pwd-label');

pwdInput?.addEventListener('input', () => {
    const val = pwdInput.value;
    if (!val) { pwdStrength.classList.add('hidden'); return; }
    pwdStrength.classList.remove('hidden');

    let score = 0;
    if (val.length >= 8)           score++;
    if (/[A-Z]/.test(val))         score++;
    if (/[0-9]/.test(val))         score++;
    if (/[^A-Za-z0-9]/.test(val))  score++;

    const colors = ['bg-red-400','bg-amber-400','bg-yellow-400','bg-green-400'];
    const labels = ['Lemah','Cukup','Kuat','Sangat Kuat'];
    const tColors= ['text-red-500','text-amber-500','text-yellow-600','text-green-600'];

    bars.forEach((b, i) => {
        b.className = `pwd-bar flex-1 h-1 rounded-full transition-colors ${i < score ? colors[score-1] : 'bg-sand'}`;
    });
    pwdLabel.textContent = labels[score-1] ?? '';
    pwdLabel.className   = `text-xs mt-1 ${tColors[score-1] ?? 'text-muted'}`;
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/auth/new-password.blade.php ENDPATH**/ ?>