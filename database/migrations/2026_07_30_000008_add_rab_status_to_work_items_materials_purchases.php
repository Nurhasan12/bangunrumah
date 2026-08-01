<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_items', function (Blueprint $table) {
            $table->enum('rab_status', ['rab_awal', 'belum_dianggarkan', 'pekerjaan_tambahan'])->default('rab_awal')->after('progress_percent');
            $table->string('rab_note')->nullable()->after('rab_status');
        });

        Schema::table('materials', function (Blueprint $table) {
            $table->enum('rab_status', ['rab_awal', 'belum_dianggarkan', 'pekerjaan_tambahan'])->default('rab_awal')->after('bahan_terpakai');
            $table->string('rab_note')->nullable()->after('rab_status');
        });

        Schema::table('material_purchases', function (Blueprint $table) {
            $table->enum('rab_status', ['rab_awal', 'belum_dianggarkan', 'pekerjaan_tambahan'])->default('rab_awal')->after('toko');
            $table->string('rab_note')->nullable()->after('rab_status');
        });
    }

    public function down(): void
    {
        Schema::table('work_items', function (Blueprint $table) {
            $table->dropColumn(['rab_status', 'rab_note']);
        });

        Schema::table('materials', function (Blueprint $table) {
            $table->dropColumn(['rab_status', 'rab_note']);
        });

        Schema::table('material_purchases', function (Blueprint $table) {
            $table->dropColumn(['rab_status', 'rab_note']);
        });
    }
};
