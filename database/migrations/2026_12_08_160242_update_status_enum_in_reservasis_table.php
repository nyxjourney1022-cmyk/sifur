<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL tidak support ALTER ENUM langsung via Blueprint di semua versi
        // Pakai raw SQL untuk ubah enum
        DB::statement("ALTER TABLE reservasis MODIFY COLUMN status ENUM('Menunggu','Diproses','Diterima','Selesai','Dibatalkan','Ditolak') NOT NULL DEFAULT 'Menunggu'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE reservasis MODIFY COLUMN status ENUM('Menunggu','Diproses','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu'");
    }
};
