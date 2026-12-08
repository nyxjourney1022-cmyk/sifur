<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->enum('metode_pengiriman', ['cod','non-cod'])->default('non-cod')->after('tanggal_ambil');
            $table->string('kota_tujuan', 100)->nullable()->after('metode_pengiriman');
            $table->string('provinsi_tujuan', 100)->nullable()->after('kota_tujuan');
            $table->unsignedSmallInteger('jarak_km')->default(0)->after('provinsi_tujuan');
            $table->date('tanggal_kirim')->nullable()->after('jarak_km');
            $table->date('tanggal_estimasi_tiba')->nullable()->after('tanggal_kirim');
        });
    }

    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->dropColumn([
                'metode_pengiriman','kota_tujuan','provinsi_tujuan',
                'jarak_km','tanggal_kirim','tanggal_estimasi_tiba',
            ]);
        });
    }
};
