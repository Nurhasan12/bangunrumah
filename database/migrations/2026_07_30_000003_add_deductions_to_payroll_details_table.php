<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll_details', function (Blueprint $table) {
            // Potongan gaji tambahan (selain kasbon) — opsional
            $table->bigInteger('other_deduction')->default(0)->after('kasbon_deduction');
            $table->string('other_deduction_reason')->nullable()->after('other_deduction');

            // Tambah info tipe gaji saat payroll digenerate (snapshot)
            $table->string('salary_type', 20)->default('harian')->after('daily_rate');
        });
    }

    public function down(): void
    {
        Schema::table('payroll_details', function (Blueprint $table) {
            $table->dropColumn(['other_deduction', 'other_deduction_reason', 'salary_type']);
        });
    }
};
