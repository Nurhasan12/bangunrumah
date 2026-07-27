<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kasbons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')->constrained()->onDelete('cascade');
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->bigInteger('amount'); // Rupiah
            $table->string('reason')->nullable();
            $table->enum('status', ['belum_lunas', 'lunas', 'dicicil'])->default('belum_lunas');
            $table->foreignId('deducted_in_payroll_id')->nullable()->constrained('payrolls')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kasbons');
    }
};
