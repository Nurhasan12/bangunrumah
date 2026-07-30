<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->string('item_name');
            $table->date('purchase_date');
            $table->bigInteger('unit_price')->default(0);
            $table->decimal('quantity', 10, 2)->default(1);
            $table->bigInteger('total_price')->default(0);
            $table->string('satuan')->default('pcs');
            $table->string('toko')->nullable();
            $table->text('purpose')->nullable(); // Keperluan / catatan
            $table->enum('allocation_mode', ['otomatis', 'manual'])->default('otomatis');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('material_purchase_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_purchase_id')->constrained('material_purchases')->onDelete('cascade');
            $table->foreignId('material_id')->constrained('materials')->onDelete('cascade');
            $table->bigInteger('amount')->default(0);
            $table->decimal('volume_allocated', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_purchase_allocations');
        Schema::dropIfExists('material_purchases');
    }
};
