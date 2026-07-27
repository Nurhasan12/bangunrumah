<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('work_categories')->onDelete('cascade');
            $table->string('name');
            $table->string('unit', 30)->default('unit'); // m2, m3, kg, pcs, ls
            $table->decimal('volume', 10, 2)->default(0);
            $table->bigInteger('unit_price')->default(0); // Rupiah per unit
            $table->enum('status_pembelian', ['belum_beli', 'sebagian', 'lengkap'])->default('belum_beli');
            $table->decimal('bahan_terpakai', 10, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
