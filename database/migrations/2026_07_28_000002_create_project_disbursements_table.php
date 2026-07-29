<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_disbursements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('title'); // e.g. "DP 30%", "Termin 1"
            $table->date('disbursement_date');
            $table->bigInteger('amount'); // Nominal Rp
            $table->string('target_type')->default('umum'); // 'umum', 'jasa', 'bahan'
            $table->foreignId('work_category_id')->nullable()->constrained('work_categories')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_disbursements');
    }
};
