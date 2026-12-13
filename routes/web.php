<?php

use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\barangController;
use App\Http\Controllers\kayuController;
use App\Http\Controllers\reservasiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\KerajinanController;
use App\Http\Controllers\ReservasiCustomController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// ── Kerajinan Daerah (public) ─────────────────────────────────
Route::get('/kerajinan/{slug}', [KerajinanController::class, 'show'])->name('kerajinan.show');
Route::get('/api/kerajinan',    [KerajinanController::class, 'apiIndex'])->name('kerajinan.api');

// ── GeoJSON static — cache 7 hari di browser ─────────────────
Route::get('/geojson/{file}', function (string $file) {
    $file = basename($file); // sanitasi — cegah path traversal
    $path = public_path('geojson/' . $file);
    if (!file_exists($path) || !str_ends_with($file, '.geojson')) {
        abort(404);
    }
    return response()->file($path, [
        'Content-Type'  => 'application/geo+json',
        'Cache-Control' => 'public, max-age=604800, stale-while-revalidate=86400',
        'Vary'          => 'Accept-Encoding',
    ]);
})->where('file', '.*\.geojson');

// ── OSRM Proxy — routing via server ──────────────────────────
Route::get('/api/osrm-route', function (\Illuminate\Http\Request $request) {
    $coords = $request->query('coords'); // "lng1,lat1;lng2,lat2"
    if (!$coords) return response()->json(['error' => 'coords required'], 400);

    $url = "https://router.project-osrm.org/route/v1/driving/{$coords}?overview=full&geometries=geojson";

    try {
        $response = \Illuminate\Support\Facades\Http::timeout(10)->get($url);
        return response($response->body(), $response->status())
            ->header('Content-Type', 'application/json');
    } catch (\Exception $e) {
        return response()->json(['error' => 'routing failed'], 500);
    }
})->middleware('web')->name('osrm.proxy');

// ── Public pages ──────────────────────────────────────
Route::get('/',             [HomeController::class, 'index'])->name('home');
Route::get('/katalog',      [HomeController::class, 'katalog'])->name('katalog');
Route::get('/katalog/data', [HomeController::class, 'katalogData'])->name('katalog.data');

// ── F5: Detail produk ─────────────────────────────────
Route::get('/produk/{id}',  [HomeController::class, 'showProduk'])->name('produk.show')->where('id', '[0-9]+');

// ── Auth ──────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);

    // ── F6: Lupa Password (OTP) ───────────────────────────
    Route::get('/forgot-password',         [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password',        [AuthController::class, 'sendOtp'])->name('password.email');
    Route::get('/reset-password/otp',      [AuthController::class, 'showOtpForm'])->name('password.otp');
    Route::post('/reset-password/verify',  [AuthController::class, 'verifyOtp'])->name('password.verify');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Auto-logout via GET — dipakai JS saat session idle timeout
Route::get('/logout/expired', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login')->with('expired', true);
})->name('logout.expired')->middleware('web');

// ── Verifikasi Email ──────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/email/verify',        [AuthController::class, 'showVerifyEmail'])->name('verify.email');
    Route::post('/email/verify',       [AuthController::class, 'verifyEmail'])->name('verify.email.submit');
    Route::post('/email/verify/resend',[AuthController::class, 'resendOtp'])->name('verify.email.resend');
});

// Session ping — extend session saat user masih aktif
Route::post('/session/ping', function () {
    if (auth()->check()) {
        // Cukup akses session, Laravel otomatis update last_activity
        session(['_last_ping' => now()->timestamp]);
        return response()->json(['ok' => true]);
    }
    return response()->json(['ok' => false, 'expired' => true], 401);
})->middleware('web')->name('session.ping');

// Google OAuth
Route::get('/auth/google',          [AuthController::class, 'googleRedirect'])->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'googleCallback'])->name('google.callback');

// ── Authenticated routes ──────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Cart
    Route::get('/cart',             [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add',        [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/item/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/item/{id}',[CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart',          [CartController::class, 'clear'])->name('cart.clear');

    // Checkout
    Route::get('/checkout',              [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout',             [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/payment/{id}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::get('/checkout/success/{id}', [CheckoutController::class, 'success'])->name('checkout.success');

    // Addresses
    Route::get('/addresses',                [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses',               [AddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{id}',           [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{id}',        [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::patch('/addresses/{id}/default', [AddressController::class, 'setDefault'])->name('addresses.default');

    // Profile
    Route::get('/profil',  [ProfileController::class, 'index'])->name('profil');
    Route::post('/profil', [ProfileController::class, 'update'])->name('profil.update');

    // Wishlist — wishlist/check HARUS sebelum wishlist/{barangId}
    Route::get('/wishlist',             [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/check',      [WishlistController::class, 'check'])->name('wishlist.check');
    Route::post('/wishlist/{barangId}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Reviews
    Route::get('/reviews/{barangId}',    [ReviewController::class, 'index']);
    Route::post('/reviews/{barangId}',   [ReviewController::class, 'store']);
    Route::delete('/reviews/{barangId}', [ReviewController::class, 'destroy']);

    // Pesanan
    Route::get('/pesanan',              [OrderController::class, 'index'])->name('pesanan');
    Route::get('/pesanan/{id}',         [OrderController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{id}/cancel', [OrderController::class, 'cancel'])->name('pesanan.cancel');
    Route::get('/pesanan/{id}/track',          [OrderController::class, 'track'])->name('pesanan.track');
    Route::post('/pesanan/{id}/pilih-metode',  [OrderController::class, 'pilihMetode'])->name('pesanan.pilih-metode');

    // Reservasi Custom — HARUS sebelum /reservasi/{id}/...
    Route::get('/reservasi/custom',              [ReservasiCustomController::class, 'showForm'])->name('reservasi.custom');
    Route::post('/reservasi/custom',             [ReservasiCustomController::class, 'store'])->name('reservasi.custom.store');
    Route::get('/reservasi/custom/riwayat',      [ReservasiCustomController::class, 'riwayat'])->name('reservasi.custom.riwayat');
    Route::post('/reservasi/custom/{id}/cancel', [ReservasiCustomController::class, 'cancel'])->name('reservasi.custom.cancel');

    // Reservasi pelanggan
    Route::get('/reservasi',                      [reservasiController::class, 'showForm'])->name('reservasi.index');
    Route::post('/reservasi',                     [reservasiController::class, 'storeByUser'])->name('reservasi.store');
    Route::post('/reservasi/{id}/cancel',         [reservasiController::class, 'cancelByUser'])->name('reservasi.cancel');
    Route::get('/reservasi/{id}/track',           [reservasiController::class, 'trackReservasi'])->name('reservasi.track');
    Route::post('/reservasi/{id}/pilih-metode',   [reservasiController::class, 'pilihMetodeReservasi'])->name('reservasi.pilih-metode');
    Route::get('/reservasi/{id}/bayar',           [reservasiController::class, 'showBayar'])->name('reservasi.bayar.show');
    Route::post('/reservasi/{id}/bayar',          [reservasiController::class, 'konfirmasiBayar'])->name('reservasi.bayar');
});

// ── Chat CS — rate limited ────────────────────────────────────
Route::middleware('throttle:30,1')->group(function () {
    Route::post('/chat',             [ChatController::class, 'send'])->name('chat.send');
    Route::post('/chat/rekomendasi', [ChatController::class, 'rekomendasiKategori'])->name('chat.rekomendasi');
});

// ── Admin panel (web views) ───────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/',                  [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/barang',            [AdminController::class, 'barang'])->name('barang');
    Route::get('/kayu',              [AdminController::class, 'kayu'])->name('kayu');
    Route::get('/reservasi',         [AdminController::class, 'reservasi'])->name('reservasi');
    Route::get('/transaksi',         [AdminController::class, 'transaksi'])->name('transaksi');
    Route::get('/pelanggan',         [AdminController::class, 'pelanggan'])->name('pelanggan');
    Route::get('/reservasi-custom',  [ReservasiCustomController::class, 'adminIndex'])->name('reservasi.custom');
    Route::patch('/reservasi-custom/{id}', [ReservasiCustomController::class, 'adminUpdate'])->name('reservasi.custom.update');
    Route::delete('/reservasi-custom/{id}',[ReservasiCustomController::class, 'adminDestroy'])->name('reservasi.custom.destroy');

    // Kerajinan Daerah admin
    Route::get('/kerajinan',                    [KerajinanController::class, 'adminIndex'])->name('kerajinan');
    Route::post('/kerajinan',                   [KerajinanController::class, 'adminStore'])->name('kerajinan.store');
    Route::put('/kerajinan/{id}',               [KerajinanController::class, 'adminUpdate'])->name('kerajinan.update');
    Route::delete('/kerajinan/{id}',            [KerajinanController::class, 'adminDestroy'])->name('kerajinan.destroy');
    Route::patch('/kerajinan/{id}/toggle',      [KerajinanController::class, 'adminToggle'])->name('kerajinan.toggle');
});

// ── API: Backend CRUD — admin only ───────────────────────────
Route::prefix('api')->middleware(['web', 'auth', 'admin'])->group(function () {
    Route::get('/reservasi',         [reservasiController::class, 'index']);
    Route::post('/reservasi',        [reservasiController::class, 'store']);
    Route::put('/reservasi/{id}',    [reservasiController::class, 'update']);
    Route::delete('/reservasi/{id}', [reservasiController::class, 'destroy']);
    Route::patch('/reservasi/{id}/status', [reservasiController::class, 'updateStatus']);

    Route::get('/barang',            [barangController::class, 'index']);
    Route::post('/barang',           [barangController::class, 'store']);
    Route::put('/barang/{id}',       [barangController::class, 'update']);
    Route::delete('/barang/{id}',    [barangController::class, 'destroy']);

    Route::get('/kayu',              [kayuController::class, 'index']);
    Route::post('/kayu',             [kayuController::class, 'store']);
    Route::put('/kayu/{id}',         [kayuController::class, 'update']);
    Route::delete('/kayu/{id}',      [kayuController::class, 'destroy']);
});

// ── Preview error pages (hapus setelah selesai testing) ──────
Route::get('/preview/503', fn() => response()->view('errors.503', [], 503));
Route::get('/preview/504', fn() => response()->view('errors.503', [], 503));
Route::get('/preview/502', fn() => response()->view('errors.502', [], 502));
Route::get('/preview/500', fn() => response()->view('errors.500', [], 500));
Route::get('/preview/404', fn() => response()->view('errors.404', [], 404));
Route::get('/preview/403', fn() => response()->view('errors.403', [], 403));
