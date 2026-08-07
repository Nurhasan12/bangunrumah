<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->index(['project_id', 'date'], 'attendances_project_date_idx');
        });

        Schema::table('kasbons', function (Blueprint $table) {
            $table->index(['project_id', 'status'], 'kasbons_project_status_idx');
        });

        Schema::table('payroll_details', function (Blueprint $table) {
            $table->index(['payroll_id', 'status'], 'payroll_details_payroll_status_idx');
        });

        Schema::table('materials', function (Blueprint $table) {
            $table->index('category_id', 'materials_category_id_idx');
            $table->index('work_item_id', 'materials_work_item_id_idx');
        });

        Schema::table('kasbon_allocations', function (Blueprint $table) {
            $table->index('kasbon_id', 'kasbon_allocs_kasbon_id_idx');
            $table->index('material_id', 'kasbon_allocs_material_id_idx');
            $table->index('work_item_id', 'kasbon_allocs_work_item_id_idx');
        });

        Schema::table('material_purchase_allocations', function (Blueprint $table) {
            $table->index('material_purchase_id', 'mat_purch_allocs_purchase_id_idx');
            $table->index('material_id', 'mat_purch_allocs_material_id_idx');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->index('status', 'projects_status_idx');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex('attendances_project_date_idx');
        });

        Schema::table('kasbons', function (Blueprint $table) {
            $table->dropIndex('kasbons_project_status_idx');
        });

        Schema::table('payroll_details', function (Blueprint $table) {
            $table->dropIndex('payroll_details_payroll_status_idx');
        });

        Schema::table('materials', function (Blueprint $table) {
            $table->dropIndex('materials_category_id_idx');
            $table->dropIndex('materials_work_item_id_idx');
        });

        Schema::table('kasbon_allocations', function (Blueprint $table) {
            $table->dropIndex('kasbon_allocs_kasbon_id_idx');
            $table->dropIndex('kasbon_allocs_material_id_idx');
            $table->dropIndex('kasbon_allocs_work_item_id_idx');
        });

        Schema::table('material_purchase_allocations', function (Blueprint $table) {
            $table->dropIndex('mat_purch_allocs_purchase_id_idx');
            $table->dropIndex('mat_purch_allocs_material_id_idx');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex('projects_status_idx');
        });
    }
};
