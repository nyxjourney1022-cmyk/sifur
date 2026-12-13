<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordOtp;
use App\Mail\VerifyEmailOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    private function storeName(): string
    {
        return \App\Models\Furniture::value('nama_toko') ?? config('app.name');
    }

    // ── Helper: kirim OTP verifikasi email ───────────────────
    private function sendVerificationOtp(User $user): void
    {
        $otp = $user->generateEmailOtp();
        Mail::to($user->email)->send(new VerifyEmailOtp($user, $otp, $this->storeName()));
    }

    // ── Register ─────────────────────────────────────────────
    public function showRegister()
    {
        return view('auth.register', ['store_name' => $this->storeName()]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            // email_verified_at sengaja NULL — belum verified
        ]);

        // Login dulu agar session ada, tapi akses dibatasi middleware
        Auth::login($user);

        // Kirim OTP verifikasi
        $this->sendVerificationOtp($user);

        return redirect()->route('verify.email')
            ->with('success', 'Akun berhasil dibuat! Cek email kamu untuk kode verifikasi.');
    }

    // ── Login ─────────────────────────────────────────────────
    public function showLogin()
    {
        return view('auth.login', ['store_name' => $this->storeName()]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Kalau belum verified, arahkan ke halaman verifikasi
            if (!auth()->user()->isEmailVerified()) {
                // Kirim ulang OTP kalau sudah expired
                $user = auth()->user();
                if (!$user->email_otp_expires_at || now()->gt($user->email_otp_expires_at)) {
                    $this->sendVerificationOtp($user);
                }
                return redirect()->route('verify.email')
                    ->with('info', 'Silakan verifikasi email kamu terlebih dahulu.');
            }

            return redirect()->intended(route('home'))
                ->with('success', 'Selamat datang kembali!');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    // ── Logout ────────────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // ── Google OAuth ──────────────────────────────────────────
    public function googleRedirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function googleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Login Google gagal. Silakan coba lagi.']);
        }

        $isNewUser = !User::where('google_id', $googleUser->getId())
                          ->orWhere('email', $googleUser->getEmail())
                          ->exists();

        // Cari dulu by google_id, fallback by email (akun lama yang belum punya google_id)
        $user = User::where('google_id', $googleUser->getId())
                    ->orWhere('email', $googleUser->getEmail())
                    ->first();

        if ($user) {
            // Update data Google, dan verified kalau belum
            $updates = [
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ];
            if (!$user->isEmailVerified()) {
                $updates['email_verified_at'] = now();
            }
            $user->update($updates);
        } else {
            // User baru via Google — password random karena tidak dipakai
            $user = User::create([
                'name'             => $googleUser->getName(),
                'email'            => $googleUser->getEmail(),
                'google_id'        => $googleUser->getId(),
                'avatar'           => $googleUser->getAvatar(),
                'password'         => \Illuminate\Support\Str::random(32),
                // Google sudah verifikasi email → langsung verified
                'email_verified_at' => now(),
            ]);
        }

        Auth::login($user, true);

        // Refresh dari DB supaya middleware baca data terbaru
        $user = $user->fresh();

        // Akun lama yang belum verified (misalnya daftar manual dulu) → verified sekarang
        if (!$user->isEmailVerified()) {
            $user->update(['email_verified_at' => now()]);
            Auth::setUser($user->fresh()); // update user di session
        }

        return redirect()->intended(route('home'))
            ->with('success', $isNewUser ? 'Akun berhasil dibuat!' : 'Selamat datang kembali!');
    }

    // ── Verifikasi Email ──────────────────────────────────────
    public function showVerifyEmail()
    {
        // Kalau sudah verified, tidak perlu di sini
        if (auth()->check() && auth()->user()->isEmailVerified()) {
            return redirect()->route('home');
        }

        return view('auth.verify-email', [
            'store_name' => $this->storeName(),
            'email'      => auth()->check() ? auth()->user()->email : '',
        ]);
    }

    public function verifyEmail(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|digits:6',
        ]);

        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Sudah verified
        if ($user->isEmailVerified()) {
            return redirect()->route('home');
        }

        $maxAttempts = 5;
        $attempts    = (int) $user->email_otp_attempts;

        // Terlalu banyak percobaan
        if ($attempts >= $maxAttempts) {
            Auth::logout();
            $request->session()->invalidate();
            return redirect()->route('register')
                ->withErrors(['otp' => 'Terlalu banyak percobaan. Silakan daftar ulang.']);
        }

        // OTP expired
        if (!$user->email_otp_expires_at || now()->gt($user->email_otp_expires_at)) {
            return back()->withErrors(['otp' => 'Kode sudah kedaluwarsa. Minta kode baru di bawah.']);
        }

        // OTP salah
        if ($request->otp !== $user->email_otp) {
            $user->increment('email_otp_attempts');
            $sisa = $maxAttempts - $attempts - 1;
            return back()->withErrors(['otp' => "Kode salah. Sisa percobaan: {$sisa}."]);
        }

        // ✅ Verifikasi berhasil
        $user->update([
            'email_verified_at'    => now(),
            'email_otp'            => null,
            'email_otp_expires_at' => null,
            'email_otp_attempts'   => 0,
        ]);

        return redirect()->route('home')
            ->with('success', 'Email berhasil diverifikasi. Selamat berbelanja!');
    }

    public function resendOtp(Request $request)
    {
        $user = auth()->user();
        if (!$user || $user->isEmailVerified()) {
            return redirect()->route('home');
        }

        // Rate limit: tunggu 1 menit sebelum kirim ulang
        if ($user->email_otp_expires_at && now()->lt($user->email_otp_expires_at->subMinutes(9))) {
            return back()->withErrors(['otp' => 'Tunggu 1 menit sebelum meminta kode baru.']);
        }

        $this->sendVerificationOtp($user);

        return back()->with('success', 'Kode baru telah dikirim ke ' . $user->email);
    }

    // ══════════════════════════════════════════════════════════
    // LUPA PASSWORD — OTP SESSION BASED
    // ══════════════════════════════════════════════════════════

    private const OTP_SESSION_KEY    = 'pwd_reset_otp';
    private const OTP_EMAIL_KEY      = 'pwd_reset_email';
    private const OTP_EXPIRES_KEY    = 'pwd_reset_expires';
    private const OTP_ATTEMPTS_KEY   = 'pwd_reset_attempts';
    private const OTP_TTL_MINUTES    = 10;
    private const OTP_MAX_ATTEMPTS   = 5;

    public function showForgotPassword()
    {
        return view('auth.forgot-password', ['store_name' => $this->storeName()]);
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = $request->input('email');
        $user  = User::where('email', $email)->first();

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        if ($user) {
            session([
                self::OTP_SESSION_KEY  => Hash::make($otp),
                self::OTP_EMAIL_KEY    => $email,
                self::OTP_EXPIRES_KEY  => now()->addMinutes(self::OTP_TTL_MINUTES)->timestamp,
                self::OTP_ATTEMPTS_KEY => 0,
                'pwd_reset_email_show' => $email, // simpan permanen untuk form
            ]);

            // Kirim OTP via email
            try {
                Mail::to($email)->send(new ResetPasswordOtp($otp, $email, $this->storeName()));
            } catch (\Exception $e) {
                // Log error tapi jangan expose ke user
                \Illuminate\Support\Facades\Log::error('Reset password email failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('password.otp')
            ->with([
                'otp_email'  => $email,
                'otp_code'   => app()->environment('local') && $user ? $otp : null,
                'user_found' => (bool) $user,
            ]);
    }

    public function showOtpForm(Request $request)
    {
        // Baca email dari session permanen (bukan flash) supaya tidak hilang saat error
        $email     = session('pwd_reset_email_show', session(self::OTP_EMAIL_KEY, ''));
        $otpCode   = session('otp_code');
        $userFound = session('user_found', true);

        // Kalau tidak ada email sama sekali, kembalikan ke forgot password
        if (!$email && !session(self::OTP_SESSION_KEY)) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Silakan masukkan email terlebih dahulu.']);
        }

        return view('auth.otp', [
            'store_name' => $this->storeName(),
            'email'      => $email,
            'otp_code'   => $otpCode,
            'user_found' => $userFound,
        ]);
    }

    // ── Step 1: Verifikasi OTP saja (belum ganti password) ───────
    public function checkOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|string|size:6',
        ]);

        $email       = $request->input('email');
        $inputOtp    = $request->input('otp');
        $storedHash  = session(self::OTP_SESSION_KEY);
        $storedEmail = session(self::OTP_EMAIL_KEY);
        $expires     = session(self::OTP_EXPIRES_KEY);
        $attempts    = (int) session(self::OTP_ATTEMPTS_KEY, 0);

        if (!$storedHash || !$storedEmail || !$expires) {
            return back()->withErrors(['otp' => 'Sesi kode OTP tidak valid. Silakan minta kode baru.'])->withInput();
        }
        if ($storedEmail !== $email) {
            return back()->withErrors(['otp' => 'Email tidak sesuai dengan kode OTP.'])->withInput();
        }
        if (now()->timestamp > $expires) {
            session()->forget([self::OTP_SESSION_KEY, self::OTP_EMAIL_KEY, self::OTP_EXPIRES_KEY, self::OTP_ATTEMPTS_KEY]);
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.'])->withInput();
        }
        if ($attempts >= self::OTP_MAX_ATTEMPTS) {
            session()->forget([self::OTP_SESSION_KEY, self::OTP_EMAIL_KEY, self::OTP_EXPIRES_KEY, self::OTP_ATTEMPTS_KEY]);
            return back()->withErrors(['otp' => 'Terlalu banyak percobaan. Silakan minta kode baru.'])->withInput();
        }
        if (!Hash::check($inputOtp, $storedHash)) {
            session([self::OTP_ATTEMPTS_KEY => $attempts + 1]);
            $sisa = self::OTP_MAX_ATTEMPTS - $attempts - 1;
            return back()->withErrors(['otp' => "Kode OTP salah. Sisa percobaan: {$sisa}."])->withInput();
        }

        // OTP benar — tandai di session, arahkan ke form password baru
        session(['pwd_otp_verified' => true, self::OTP_EMAIL_KEY => $email]);
        session()->forget('pwd_reset_email_show');

        return redirect()->route('password.new')
            ->with('otp_email', $email);
    }

    // ── Step 2: Tampilkan form password baru (setelah OTP verified) ──
    public function showNewPasswordForm(Request $request)
    {
        // Hanya boleh masuk kalau OTP sudah diverifikasi
        if (!session('pwd_otp_verified')) {
            return redirect()->route('password.request')
                ->withErrors(['otp' => 'Silakan verifikasi kode OTP terlebih dahulu.']);
        }

        $email = session(self::OTP_EMAIL_KEY, '');

        return view('auth.new-password', [
            'store_name' => $this->storeName(),
            'email'      => $email,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Pastikan OTP sudah diverifikasi di step sebelumnya
        if (!session('pwd_otp_verified')) {
            return redirect()->route('password.request')
                ->withErrors(['otp' => 'Silakan verifikasi kode OTP terlebih dahulu.']);
        }

        $email = $request->input('email');

        // Pastikan email sesuai session
        if (session(self::OTP_EMAIL_KEY) !== $email) {
            return redirect()->route('password.request')
                ->withErrors(['otp' => 'Sesi tidak valid. Silakan mulai ulang.']);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Akun tidak ditemukan.'])->withInput();
        }

        $user->forceFill(['password' => Hash::make($request->input('password'))])->save();

        // Bersihkan semua session reset password
        session()->forget([
            self::OTP_SESSION_KEY,
            self::OTP_EMAIL_KEY,
            self::OTP_EXPIRES_KEY,
            self::OTP_ATTEMPTS_KEY,
            'pwd_otp_verified',
            'pwd_reset_email_show',
        ]);

        return redirect()->route('login')
            ->with('success', 'Password berhasil diubah! Silakan masuk dengan password baru.');
    }
}
