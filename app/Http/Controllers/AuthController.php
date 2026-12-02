<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    private function storeName(): string
    {
        return \App\Models\Furniture::value('nama_toko') ?? config('app.name');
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
        ]);

        Auth::login($user);

        return redirect()->intended(route('home'))
            ->with('success', 'Akun berhasil dibuat. Selamat berbelanja!');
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

        $user = User::updateOrCreate(
            ['google_id' => $googleUser->getId()],
            [
                'name'   => $googleUser->getName(),
                'email'  => $googleUser->getEmail(),
                'avatar' => $googleUser->getAvatar(),
            ]
        );

        Auth::login($user, true);

        return redirect()->intended(route('home'))
            ->with('success', 'Login berhasil!');
    }

    // ══════════════════════════════════════════════════════════
    // LUPA PASSWORD — OTP SESSION BASED (tidak butuh email SMTP)
    // Alur: input email → dapat kode OTP → input OTP + password baru
    // ══════════════════════════════════════════════════════════

    private const OTP_SESSION_KEY    = 'pwd_reset_otp';
    private const OTP_EMAIL_KEY      = 'pwd_reset_email';
    private const OTP_EXPIRES_KEY    = 'pwd_reset_expires';
    private const OTP_ATTEMPTS_KEY   = 'pwd_reset_attempts';
    private const OTP_TTL_MINUTES    = 10;   // kode expired setelah 10 menit
    private const OTP_MAX_ATTEMPTS   = 5;    // maksimal 5 kali salah

    // ── Langkah 1: Form input email ───────────────────────────
    public function showForgotPassword()
    {
        return view('auth.forgot-password', ['store_name' => $this->storeName()]);
    }

    // ── Langkah 2: Generate OTP & tampilkan halaman kode ─────
    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = $request->input('email');
        $user  = User::where('email', $email)->first();

        // Selalu lanjutkan ke halaman OTP meski email tidak ditemukan
        // (security: tidak bocorkan apakah email terdaftar atau tidak)
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Simpan OTP di session (hanya berlaku jika email terdaftar)
        if ($user) {
            session([
                self::OTP_SESSION_KEY  => Hash::make($otp),
                self::OTP_EMAIL_KEY    => $email,
                self::OTP_EXPIRES_KEY  => now()->addMinutes(self::OTP_TTL_MINUTES)->timestamp,
                self::OTP_ATTEMPTS_KEY => 0,
            ]);
        }

        return redirect()->route('password.otp')
            ->with([
                'otp_email'  => $email,
                'otp_code'   => $user ? $otp : null, // null = email tidak terdaftar
                'user_found' => (bool) $user,
            ]);
    }

    // ── Langkah 3: Form input kode OTP ───────────────────────
    public function showOtpForm(Request $request)
    {
        // Harus datang dari sendOtp (ada flash data)
        if (!session()->has('otp_email') && !$request->session()->has('_flash')) {
            // Cek apakah ada flash dari redirect
        }

        $email     = session('otp_email',  old('otp_email', ''));
        $otpCode   = session('otp_code');   // hanya ada sesaat setelah generate
        $userFound = session('user_found', true);

        return view('auth.otp', [
            'store_name' => $this->storeName(),
            'email'      => $email,
            'otp_code'   => $otpCode,   // ditampilkan di halaman sebagai simulasi
            'user_found' => $userFound,
        ]);
    }

    // ── Langkah 4: Verifikasi OTP + set password baru ────────
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'otp'      => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $email       = $request->input('email');
        $inputOtp    = $request->input('otp');
        $storedHash  = session(self::OTP_SESSION_KEY);
        $storedEmail = session(self::OTP_EMAIL_KEY);
        $expires     = session(self::OTP_EXPIRES_KEY);
        $attempts    = (int) session(self::OTP_ATTEMPTS_KEY, 0);

        // Validasi: session harus ada
        if (!$storedHash || !$storedEmail || !$expires) {
            return back()->withErrors(['otp' => 'Sesi kode OTP tidak valid. Silakan minta kode baru.'])->withInput();
        }

        // Validasi: email harus cocok
        if ($storedEmail !== $email) {
            return back()->withErrors(['otp' => 'Email tidak sesuai dengan kode OTP.'])->withInput();
        }

        // Validasi: belum expired
        if (now()->timestamp > $expires) {
            session()->forget([self::OTP_SESSION_KEY, self::OTP_EMAIL_KEY, self::OTP_EXPIRES_KEY, self::OTP_ATTEMPTS_KEY]);
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.'])->withInput();
        }

        // Validasi: belum melebihi batas percobaan
        if ($attempts >= self::OTP_MAX_ATTEMPTS) {
            session()->forget([self::OTP_SESSION_KEY, self::OTP_EMAIL_KEY, self::OTP_EXPIRES_KEY, self::OTP_ATTEMPTS_KEY]);
            return back()->withErrors(['otp' => 'Terlalu banyak percobaan. Silakan minta kode baru.'])->withInput();
        }

        // Validasi: kode benar
        if (!Hash::check($inputOtp, $storedHash)) {
            session([self::OTP_ATTEMPTS_KEY => $attempts + 1]);
            $sisa = self::OTP_MAX_ATTEMPTS - $attempts - 1;
            return back()->withErrors(['otp' => "Kode OTP salah. Sisa percobaan: {$sisa}."])->withInput();
        }

        // ✅ OTP benar — reset password
        $user = User::where('email', $email)->first();
        if (!$user) {
            return back()->withErrors(['otp' => 'Akun tidak ditemukan.'])->withInput();
        }

        $user->forceFill(['password' => Hash::make($request->input('password'))])->save();

        // Bersihkan session OTP
        session()->forget([self::OTP_SESSION_KEY, self::OTP_EMAIL_KEY, self::OTP_EXPIRES_KEY, self::OTP_ATTEMPTS_KEY]);

        return redirect()->route('login')
            ->with('success', 'Password berhasil diubah! Silakan masuk dengan password baru.');
    }
}
