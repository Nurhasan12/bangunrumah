<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('worker_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')->constrained('workers')->onDelete('cascade');
            $table->string('change_type')->default('perubahan_data'); // promosi, kenaikan_gaji, perubahan_data
            $table->string('old_jabatan')->nullable();
            $table->string('new_jabatan')->nullable();
            $table->bigInteger('old_daily_rate')->nullable();
            $table->bigInteger('new_daily_rate')->nullable();
            $table->date('effective_date');
            $table->string('notes')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worker_histories');
    }
};
