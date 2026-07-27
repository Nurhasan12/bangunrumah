<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Anggaran dipisah: jasa dan bahan
            $table->bigInteger('budget_jasa')->default(0)->after('total_budget_estimate');
            $table->bigInteger('budget_bahan')->default(0)->after('budget_jasa');
            // total_budget_estimate sekarang = budget_jasa + budget_bahan (di-sync saat save)
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['budget_jasa', 'budget_bahan']);
        });
    }
};
