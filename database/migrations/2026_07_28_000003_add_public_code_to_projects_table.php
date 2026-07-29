<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Project;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('public_code')->nullable()->unique()->after('status');
        });

        // Generate unique code for existing projects
        Project::whereNull('public_code')->get()->each(function ($project) {
            $project->update([
                'public_code' => 'PRJ-' . strtoupper(Str::random(6)),
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('public_code');
        });
    }
};
