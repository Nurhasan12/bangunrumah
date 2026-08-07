<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mandor_withdrawals', function (Blueprint $table) {
            if (!Schema::hasColumn('mandor_withdrawals', 'allocation_mode')) {
                $table->enum('allocation_mode', ['otomatis', 'manual'])->default('otomatis')->after('notes');
            }
        });

        Schema::create('mandor_withdrawal_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mandor_withdrawal_id')->constrained('mandor_withdrawals')->onDelete('cascade');
            $table->foreignId('work_item_id')->nullable()->constrained('work_items')->onDelete('cascade');
            $table->foreignId('material_id')->nullable()->constrained('materials')->onDelete('cascade');
            $table->bigInteger('amount')->default(0);
            $table->decimal('volume_allocated', 10, 4)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mandor_withdrawal_allocations');

        Schema::table('mandor_withdrawals', function (Blueprint $table) {
            if (Schema::hasColumn('mandor_withdrawals', 'allocation_mode')) {
                $table->dropColumn('allocation_mode');
            }
        });
    }
};
