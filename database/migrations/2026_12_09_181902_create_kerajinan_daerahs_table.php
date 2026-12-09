<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kerajinan_daerahs', function (Blueprint $table) {
            $table->id();

            // Identitas wilayah — cocokkan dengan GeoJSON properties.name
            $table->string('kecamatan');           // "Tahunan"
            $table->string('slug')->unique();       // "tahunan"

            // Konten utama
            $table->string('kerajinan_utama');      // "Kursi Ukir Jati"
            $table->string('tagline')->nullable();  // "Pusat Ukiran Kayu Jepara"
            $table->text('deskripsi_singkat');      // preview panel samping
            $table->longText('deskripsi_lengkap')->nullable(); // halaman detail

            // Visual
            $table->string('foto_utama')->nullable();   // path di storage
            $table->json('galeri')->nullable();         // array path foto

            // Warna polygon di peta (hex)
            $table->string('warna', 7)->default('#8A5A3B');

            // Info tambahan
            $table->string('produk_unggulan')->nullable(); // "Kursi, Meja, Lemari"
            $table->string('bahan_utama')->nullable();     // "Kayu Jati"
            $table->string('sejak')->nullable();           // "Abad ke-15"

            // Status
            $table->boolean('aktif')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kerajinan_daerahs');
    }
};
