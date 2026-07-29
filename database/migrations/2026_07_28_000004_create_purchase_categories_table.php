<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->string('name');
            $table->string('color')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('material_purchases', function (Blueprint $table) {
            $table->foreignId('purchase_category_id')
                ->nullable()
                ->after('project_id')
                ->constrained('purchase_categories')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('material_purchases', function (Blueprint $table) {
            $table->dropForeign(['purchase_category_id']);
            $table->dropColumn('purchase_category_id');
        });

        Schema::dropIfExists('purchase_categories');
    }
};
