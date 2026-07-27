<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('work_categories')->onDelete('cascade');
            $table->string('name');
            $table->bigInteger('budget_jasa')->default(0); // Rupiah
            $table->enum('status', ['belum_mulai', 'proses', 'selesai'])->default('belum_mulai');
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->text('detail_tahapan')->nullable();
            $table->bigInteger('jasa_terpakai')->default(0);
            $table->text('catatan')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_items');
    }
};
