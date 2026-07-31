<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('landing_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('landing_services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('icon')->default('home');
            $table->text('image_path')->nullable();
            $table->json('features')->nullable();
            $table->string('whatsapp_text')->nullable();
            $table->string('theme_color')->default('brand');
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('landing_features', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('icon')->default('check-circle-2');
            $table->text('image_path')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('landing_portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('bangun'); // bangun, renovasi, dll
            $table->string('location')->nullable();
            $table->string('year')->nullable();
            $table->text('image_path')->nullable();
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('landing_testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('client_role')->nullable();
            $table->integer('rating')->default(5);
            $table->text('content');
            $table->text('avatar_path')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('landing_faqs', function (Blueprint $table) {
            $table->id();
            $table->text('question');
            $table->text('answer');
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_faqs');
        Schema::dropIfExists('landing_testimonials');
        Schema::dropIfExists('landing_portfolios');
        Schema::dropIfExists('landing_features');
        Schema::dropIfExists('landing_services');
        Schema::dropIfExists('landing_settings');
    }
};
