<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi_customs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Dimensi (cm)
            $table->decimal('panjang', 8, 2);
            $table->decimal('lebar',   8, 2);
            $table->decimal('tinggi',  8, 2);

            // Finishing
            $table->string('cat')->default('politur'); // politur / cat duco / natural / dll

            // Jenis kayu
            $table->enum('tipe_kayu', ['tunggal', 'hybrid'])->default('tunggal');
            // JSON: ["Jati"] atau ["Jati","Mahoni","Trembesi"] (maks 3 untuk hybrid)
            $table->json('jenis_kayu');

            // Referensi foto (path di storage)
            $table->string('foto_referensi')->nullable();

            // Catatan tambahan
            $table->text('catatan')->nullable();

            // Status
            $table->enum('status', ['Menunggu','Diterima','Ditolak','Selesai'])->default('Menunggu');

            // Harga dan tanggal ambil diisi admin
            $table->decimal('harga_estimasi', 15, 2)->nullable();
            $table->date('estimasi_selesai')->nullable();
            $table->date('tanggal_ambil')->nullable();

            // Catatan balasan admin
            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi_customs');
    }
};
