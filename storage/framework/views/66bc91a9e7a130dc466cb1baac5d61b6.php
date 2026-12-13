<?php $__env->startSection('title', 'Kode Verifikasi Reset Password'); ?>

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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                    </svg>
                </div>
                <h1 class="font-serif text-3xl font-medium text-ink">Kode Verifikasi</h1>
                <p class="text-muted text-sm mt-2">
                    <?php if($user_found): ?>
                        Masukkan kode 6 digit yang dikirimkan ke<br>
                        <strong class="text-ink"><?php echo e($email); ?></strong>
                    <?php else: ?>
                        Jika email terdaftar, kode akan muncul di sini.
                    <?php endif; ?>
                </p>
            </div>

            
            <?php if($user_found && $otp_code): ?>
            <div class="bg-amber-50 border border-amber-200 rounded-2xl px-5 py-4 mb-6">
                <div class="flex items-start gap-3">
                    <svg class="w-4 h-4 text-amber-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z"/>
                    </svg>
                    <div>
                        <p class="text-xs font-semibold text-amber-800 mb-1">Mode Development</p>
                        <p class="text-xs text-amber-700">Kode OTP kamu (tidak dikirim via SMS/email):</p>
                        <p class="font-mono text-2xl font-bold text-amber-900 tracking-[0.3em] mt-2"><?php echo e($otp_code); ?></p>
                        <p class="text-xs text-amber-600 mt-1">Berlaku 10 menit · Jangan bagikan ke siapapun</p>
                    </div>
                </div>
            </div>
            <?php elseif(!$user_found): ?>
            <div class="bg-sand rounded-2xl px-5 py-4 mb-6 text-sm text-muted text-center">
                Jika email <strong class="text-ink"><?php echo e($email); ?></strong> terdaftar,<br>
                kode akan ditampilkan di sini.
            </div>
            <?php endif; ?>

            
            <?php if($errors->any()): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-5">
                <?php echo e($errors->first()); ?>

            </div>
            <?php endif; ?>

            
            <form method="POST" action="<?php echo e(route('password.verify')); ?>" class="space-y-4" id="otp-form">
                <?php echo csrf_field(); ?>

                <input type="hidden" name="email" value="<?php echo e($email); ?>">

                
                <div>
                    <label class="block text-sm font-medium text-ink mb-3 text-center">Kode OTP</label>
                    <div class="flex gap-2 justify-center mb-1" id="otp-boxes">
                        <?php for($i = 0; $i < 6; $i++): ?>
                        <input type="text"
                               maxlength="1"
                               inputmode="numeric"
                               pattern="[0-9]"
                               class="otp-digit w-11 h-14 text-center text-xl font-bold bg-sand border-2 border-transparent rounded-xl focus:border-wood focus:ring-0 focus:outline-none transition-colors text-ink"
                               autocomplete="off">
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="otp" id="otp-hidden" value="<?php echo e(old('otp')); ?>">
                    <p class="text-xs text-muted text-center mt-2" id="otp-timer"></p>
                </div>

                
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
                    <input type="password" name="password_confirmation" required
                           class="w-full bg-sand border-0 rounded-xl px-4 py-3 text-sm text-ink placeholder-muted focus:ring-2 focus:ring-wood focus:outline-none transition"
                           placeholder="Ulangi password baru">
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

                <button type="submit" id="submit-btn"
                        class="w-full bg-wood hover:bg-wood-dark text-white font-semibold py-3 rounded-full transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    Simpan Password Baru
                </button>
            </form>

            <p class="text-center text-sm text-muted mt-5">
                Kode salah atau kedaluwarsa?
                <a href="<?php echo e(route('password.request')); ?>" class="text-wood font-semibold hover:text-wood-dark transition-colors">
                    Minta kode baru
                </a>
            </p>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// ── OTP Input: navigasi antar kotak ──────────────────────────
const digits  = document.querySelectorAll('.otp-digit');
const hidden  = document.getElementById('otp-hidden');

digits.forEach((el, i) => {
    el.addEventListener('input', e => {
        // Hanya angka
        el.value = el.value.replace(/\D/g, '').slice(-1);
        syncHidden();
        if (el.value && i < digits.length - 1) digits[i + 1].focus();
    });

    el.addEventListener('keydown', e => {
        if (e.key === 'Backspace' && !el.value && i > 0) {
            digits[i - 1].focus();
            digits[i - 1].value = '';
            syncHidden();
        }
        if (e.key === 'ArrowLeft'  && i > 0)                digits[i - 1].focus();
        if (e.key === 'ArrowRight' && i < digits.length - 1) digits[i + 1].focus();
    });

    el.addEventListener('paste', e => {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
        text.split('').forEach((ch, j) => { if (digits[j]) digits[j].value = ch; });
        syncHidden();
        const next = Math.min(text.length, digits.length - 1);
        digits[next].focus();
    });
});

function syncHidden() {
    hidden.value = [...digits].map(d => d.value).join('');
}

// Pre-fill dari old() jika ada
if (hidden.value.length === 6) {
    hidden.value.split('').forEach((ch, i) => { if (digits[i]) digits[i].value = ch; });
}

// ── Timer countdown OTP ───────────────────────────────────────
const timerEl = document.getElementById('otp-timer');
let seconds = 10 * 60; // 10 menit

function tick() {
    if (seconds <= 0) {
        timerEl.textContent = 'Kode sudah kedaluwarsa. Silakan minta kode baru.';
        timerEl.className = 'text-xs text-red-500 text-center mt-2';
        document.getElementById('submit-btn').disabled = true;
        return;
    }
    const m = String(Math.floor(seconds / 60)).padStart(2, '0');
    const s = String(seconds % 60).padStart(2, '0');
    timerEl.textContent = `Kode berlaku selama ${m}:${s}`;
    seconds--;
    setTimeout(tick, 1000);
}
tick();

// ── Password strength ─────────────────────────────────────────
const pwdInput   = document.getElementById('password-input');
const pwdStrength = document.getElementById('pwd-strength');
const bars       = document.querySelectorAll('.pwd-bar');
const pwdLabel   = document.getElementById('pwd-label');

pwdInput?.addEventListener('input', () => {
    const val = pwdInput.value;
    if (!val) { pwdStrength.classList.add('hidden'); return; }
    pwdStrength.classList.remove('hidden');

    let score = 0;
    if (val.length >= 8)                        score++;
    if (/[A-Z]/.test(val))                      score++;
    if (/[0-9]/.test(val))                      score++;
    if (/[^A-Za-z0-9]/.test(val))               score++;

    const colors = ['bg-red-400', 'bg-amber-400', 'bg-yellow-400', 'bg-green-400'];
    const labels = ['Lemah', 'Cukup', 'Kuat', 'Sangat Kuat'];
    const tColors= ['text-red-500', 'text-amber-500', 'text-yellow-600', 'text-green-600'];

    bars.forEach((b, i) => {
        b.className = `pwd-bar flex-1 h-1 rounded-full transition-colors ${i < score ? colors[score - 1] : 'bg-sand'}`;
    });
    pwdLabel.textContent = labels[score - 1] ?? '';
    pwdLabel.className   = `text-xs mt-1 ${tColors[score - 1] ?? 'text-muted'}`;
});

// ── Toggle password visibility ────────────────────────────────
function togglePwd(inputId, btn) {
    const inp = document.getElementById(inputId);
    if (!inp) return;
    inp.type = inp.type === 'password' ? 'text' : 'password';
    btn.querySelector('.eye-open').style.opacity = inp.type === 'text' ? '0.4' : '1';
}

// Focus ke kotak pertama yang kosong
digits[0]?.focus();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/auth/otp.blade.php ENDPATH**/ ?>