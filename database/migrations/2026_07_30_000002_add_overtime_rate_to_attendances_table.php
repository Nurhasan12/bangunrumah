<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Tarif upah lemburan per jam (Rp), jika null gunakan hitung otomatis dari daily_rate/8
            $table->bigInteger('overtime_rate_per_hour')->nullable()->default(null)->after('overtime_hours');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('overtime_rate_per_hour');
        });
    }
};
