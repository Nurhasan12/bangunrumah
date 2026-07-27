<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('client_name');
            $table->string('location');
            $table->date('start_date');
            $table->date('target_end_date')->nullable();
            $table->enum('status', ['persiapan', 'berjalan', 'selesai', 'ditunda'])->default('persiapan');
            $table->bigInteger('total_budget_estimate')->default(0); // Rupiah, stored as integer
            $table->text('description')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
