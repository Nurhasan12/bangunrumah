<?php

use App\Models\User;
use App\Models\Project;
use App\Models\PurchaseCategory;
use App\Models\MaterialPurchase;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'admin']);
    $this->project = Project::create([
        'name' => 'Proyek Test Kategori Pembelian',
        'client_name' => 'Bapak Budi',
        'location' => 'Jakarta',
        'start_date' => now(),
        'target_end_date' => now()->addMonths(6),
        'status' => 'berjalan',
        'total_budget_estimate' => 500000000,
        'created_by' => $this->user->id,
    ]);
});

test('user can create a purchase category for project', function () {
    $response = $this->actingAs($this->user)
        ->post(route('admin.projects.purchase-categories.store', $this->project), [
            'name' => 'Semen & Pasir',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('purchase_categories', [
        'project_id' => $this->project->id,
        'name' => 'Semen & Pasir',
    ]);
});

test('user can update purchase category name', function () {
    $cat = PurchaseCategory::create([
        'project_id' => $this->project->id,
        'name' => 'Besilama',
    ]);

    $response = $this->actingAs($this->user)
        ->put(route('admin.projects.purchase-categories.update', [$this->project, $cat]), [
            'name' => 'Besi & Baja Structural',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('purchase_categories', [
        'id' => $cat->id,
        'name' => 'Besi & Baja Structural',
    ]);
});

test('user can seed default purchase categories', function () {
    $response = $this->actingAs($this->user)
        ->post(route('admin.projects.purchase-categories.seed-defaults', $this->project));

    $response->assertRedirect();
    $this->assertDatabaseHas('purchase_categories', [
        'project_id' => $this->project->id,
        'name' => 'Semen',
    ]);
    $this->assertDatabaseHas('purchase_categories', [
        'project_id' => $this->project->id,
        'name' => 'Alat Kerja & Operasional',
    ]);
});

test('user can record material purchase with purchase category', function () {
    $cat = PurchaseCategory::create([
        'project_id' => $this->project->id,
        'name' => 'Semen & Pasir',
    ]);

    $response = $this->actingAs($this->user)
        ->post(route('admin.projects.purchases.store', $this->project), [
            'purchase_category_id' => $cat->id,
            'item_name' => 'Semen Tiga Roda 50 Sak',
            'purchase_date' => now()->toDateString(),
            'unit_price' => 70000,
            'quantity' => 50,
            'purpose' => 'Stok Semen',
            'allocation_mode' => 'otomatis',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('material_purchases', [
        'project_id' => $this->project->id,
        'purchase_category_id' => $cat->id,
        'item_name' => 'Semen Tiga Roda 50 Sak',
        'total_price' => 3500000,
    ]);

    expect($cat->fresh()->totalExpense())->toBe(3500000);
});

test('deleting purchase category sets purchase_category_id to null on associated purchases', function () {
    $cat = PurchaseCategory::create([
        'project_id' => $this->project->id,
        'name' => 'Alat Kerja',
    ]);

    $purchase = MaterialPurchase::create([
        'project_id' => $this->project->id,
        'purchase_category_id' => $cat->id,
        'item_name' => 'Cangkul & Sekop',
        'purchase_date' => now()->toDateString(),
        'unit_price' => 100000,
        'quantity' => 2,
        'total_price' => 200000,
        'allocation_mode' => 'otomatis',
    ]);

    $response = $this->actingAs($this->user)
        ->delete(route('admin.projects.purchase-categories.destroy', [$this->project, $cat]));

    $response->assertRedirect();
    $this->assertDatabaseHas('material_purchases', [
        'id' => $purchase->id,
        'purchase_category_id' => null,
    ]);
});
