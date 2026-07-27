<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 20)->nullable();
            $table->enum('jabatan', ['tukang', 'kepala_tukang', 'laden', 'lainnya'])->default('tukang');
            $table->bigInteger('daily_rate')->default(0); // Rupiah per hari
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('project_workers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('worker_id')->constrained()->onDelete('cascade');
            $table->date('assigned_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_workers');
        Schema::dropIfExists('workers');
    }
};
