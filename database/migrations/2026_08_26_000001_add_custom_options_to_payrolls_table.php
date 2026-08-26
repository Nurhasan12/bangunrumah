<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->string('title')->nullable()->after('period_end');
            $table->string('type')->default('mingguan')->after('title'); // 'mingguan' or 'khusus'
            $table->boolean('include_attendance')->default(true)->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn(['title', 'type', 'include_attendance']);
        });
    }
};
