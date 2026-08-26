<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Convert any old 'belum_disepakati' values if MySQL stored them as string or index
        DB::statement("UPDATE work_items SET rab_status = 'rab_awal' WHERE rab_status NOT IN ('rab_awal', 'belum_dianggarkan', 'pekerjaan_tambahan')");
        DB::statement("UPDATE materials SET rab_status = 'rab_awal' WHERE rab_status NOT IN ('rab_awal', 'belum_dianggarkan', 'pekerjaan_tambahan')");
        DB::statement("UPDATE material_purchases SET rab_status = 'rab_awal' WHERE rab_status NOT IN ('rab_awal', 'belum_dianggarkan', 'pekerjaan_tambahan')");

        // 2. Modify enum definition in MySQL tables
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE work_items MODIFY COLUMN rab_status ENUM('rab_awal', 'belum_dianggarkan', 'pekerjaan_tambahan') NOT NULL DEFAULT 'rab_awal'");
            DB::statement("ALTER TABLE materials MODIFY COLUMN rab_status ENUM('rab_awal', 'belum_dianggarkan', 'pekerjaan_tambahan') NOT NULL DEFAULT 'rab_awal'");
            DB::statement("ALTER TABLE material_purchases MODIFY COLUMN rab_status ENUM('rab_awal', 'belum_dianggarkan', 'pekerjaan_tambahan') NOT NULL DEFAULT 'rab_awal'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE work_items MODIFY COLUMN rab_status ENUM('rab_awal', 'belum_disepakati', 'pekerjaan_tambahan') NOT NULL DEFAULT 'rab_awal'");
            DB::statement("ALTER TABLE materials MODIFY COLUMN rab_status ENUM('rab_awal', 'belum_disepakati', 'pekerjaan_tambahan') NOT NULL DEFAULT 'rab_awal'");
            DB::statement("ALTER TABLE material_purchases MODIFY COLUMN rab_status ENUM('rab_awal', 'belum_disepakati', 'pekerjaan_tambahan') NOT NULL DEFAULT 'rab_awal'");
        }
    }
};
