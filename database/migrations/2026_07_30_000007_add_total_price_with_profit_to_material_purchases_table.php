<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_purchases', function (Blueprint $table) {
            $table->bigInteger('total_price_with_profit')->default(0)->after('total_price');
        });

        // Backfill existing records
        DB::statement('UPDATE material_purchases SET total_price_with_profit = total_price + (quantity * profit_per_unit) WHERE total_price_with_profit = 0 OR total_price_with_profit IS NULL');
    }

    public function down(): void
    {
        Schema::table('material_purchases', function (Blueprint $table) {
            $table->dropColumn('total_price_with_profit');
        });
    }
};
