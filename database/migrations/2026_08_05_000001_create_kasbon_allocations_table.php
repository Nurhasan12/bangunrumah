<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kasbons', function (Blueprint $table) {
            if (!Schema::hasColumn('kasbons', 'allocation_mode')) {
                $table->enum('allocation_mode', ['otomatis', 'manual'])->default('otomatis')->after('reason');
            }
        });

        if (!Schema::hasTable('kasbon_allocations')) {
            Schema::create('kasbon_allocations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kasbon_id')->constrained('kasbons')->onDelete('cascade');
                $table->foreignId('work_item_id')->nullable()->constrained('work_items')->onDelete('cascade');
                $table->foreignId('material_id')->nullable()->constrained('materials')->onDelete('cascade');
                $table->bigInteger('amount')->default(0);
                $table->decimal('volume_allocated', 10, 4)->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kasbon_allocations');

        Schema::table('kasbons', function (Blueprint $table) {
            if (Schema::hasColumn('kasbons', 'allocation_mode')) {
                $table->dropColumn('allocation_mode');
            }
        });
    }
};
