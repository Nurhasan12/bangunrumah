<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workers', function (Blueprint $table) {
            // Tipe gaji: harian (hitng dari absen), mingguan, bulanan (tarif tetap)
            $table->enum('salary_type', ['harian', 'mingguan', 'bulanan'])
                ->default('harian')
                ->after('jabatan');

            // Tarif tetap untuk gaji mingguan/bulanan (null = tidak dipakai)
            $table->bigInteger('fixed_salary')->nullable()->default(null)->after('salary_type');
        });
    }

    public function down(): void
    {
        Schema::table('workers', function (Blueprint $table) {
            $table->dropColumn(['salary_type', 'fixed_salary']);
        });
    }
};
