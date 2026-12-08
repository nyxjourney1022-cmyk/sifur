<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            // Tanggal reservasi diisi otomatis server-side → ubah ke timestamp
            $table->timestamp('tanggal_reservasi')->nullable()->change();

            // Estimasi pengerjaan dalam hari (default 7)
            $table->unsignedSmallInteger('estimasi_hari')->default(7)->after('catatan');

            // Tanggal estimasi selesai (isi admin saat menerima)
            $table->date('estimasi_selesai')->nullable()->after('estimasi_hari');

            // Tanggal ambil yang dipilih pelanggan
            $table->date('tanggal_ambil')->nullable()->after('estimasi_selesai');
        });
    }

    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->dropColumn(['estimasi_hari', 'estimasi_selesai', 'tanggal_ambil']);
        });
    }
};
