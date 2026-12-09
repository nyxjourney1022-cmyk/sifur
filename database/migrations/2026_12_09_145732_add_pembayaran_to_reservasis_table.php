<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->boolean('sudah_dibayar')->default(false)->after('metode_pengiriman');
            $table->timestamp('tanggal_bayar')->nullable()->after('sudah_dibayar');
        });
    }

    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->dropColumn(['sudah_dibayar', 'tanggal_bayar']);
        });
    }
};
