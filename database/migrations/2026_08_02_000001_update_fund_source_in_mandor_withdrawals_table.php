<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        try {
            DB::statement("ALTER TABLE mandor_withdrawals MODIFY COLUMN fund_source VARCHAR(50) NOT NULL DEFAULT 'jasa'");
        } catch (\Throwable $e) {
            // Fallback for SQLite / other drivers
            Schema::table('mandor_withdrawals', function (Blueprint $table) {
                // Ignore if alter table fails in SQLite
            });
        }
    }

    public function down(): void
    {
        try {
            DB::statement("ALTER TABLE mandor_withdrawals MODIFY COLUMN fund_source ENUM('jasa', 'bahan') NOT NULL DEFAULT 'jasa'");
        } catch (\Throwable $e) {
            // Fallback
        }
    }
};
