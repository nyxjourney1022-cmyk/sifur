<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        // ── Share variabel toko ke semua view ──────────────────
        \Illuminate\Support\Facades\View::share([
            'store_address' => env('STORE_ADDRESS', '[ALAMAT SHOWROOM]'),
            'store_phone'   => env('STORE_PHONE', '[NOMOR TELEPON]'),
        ]);

        // ── Database: coba Aiven (online) dulu, fallback ke lokal ──
        $this->resolveDatabase();
    }

    private function resolveDatabase(): void
    {
        $onlineHost = env('DB_ONLINE_HOST');

        // Kalau tidak ada konfigurasi online, pakai lokal langsung
        if (empty($onlineHost)) {
            return;
        }

        // Coba konek ke Aiven dengan timeout singkat
        try {
            $pdo = new \PDO(
                sprintf(
                    'mysql:host=%s;port=%s;dbname=%s',
                    env('DB_ONLINE_HOST'),
                    env('DB_ONLINE_PORT', 3306),
                    env('DB_ONLINE_DATABASE')
                ),
                env('DB_ONLINE_USERNAME'),
                env('DB_ONLINE_PASSWORD'),
                [
                    \PDO::ATTR_TIMEOUT                      => 3, // 3 detik timeout
                    \PDO::MYSQL_ATTR_SSL_CA                 => base_path(env('DB_ONLINE_SSL_CA', 'storage/app/aiven-ca.pem')),
                    \PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
                    \PDO::ATTR_ERRMODE                      => \PDO::ERRMODE_EXCEPTION,
                ]
            );

            // Berhasil konek → pakai Aiven sebagai koneksi default
            config([
                'database.default'                        => 'mysql_online',
                'database.connections.mysql_online.host'  => env('DB_ONLINE_HOST'),
            ]);

            \Log::info('[DB] Menggunakan database Aiven (online)');

        } catch (\Throwable $e) {
            // Gagal konek → tetap pakai lokal (default sudah 'mysql')
            \Log::warning('[DB] Aiven tidak dapat diakses, fallback ke database lokal. Error: ' . $e->getMessage());
        }
    }
}
