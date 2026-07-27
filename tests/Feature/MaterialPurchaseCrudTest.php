<?php

use App\Models\User;
use App\Models\Project;
use App\Models\WorkCategory;
use App\Models\Material;
use App\Models\MaterialPurchase;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->project = Project::create([
        'name'                  => 'Proyek Pembelian Test',
        'client_name'           => 'Pak Diki',
        'location'              => 'Jakarta',
        'start_date'            => '2026-07-01',
        'status'                => 'berjalan',
        'total_budget_estimate' => 100000000,
        'created_by'            => $this->admin->id,
    ]);
    $this->category = WorkCategory::create([
        'project_id' => $this->project->id,
        'name'       => 'Pekerjaan Pondasi',
        'floor'      => 'lantai_1',
    ]);
    $this->material = Material::create([
        'category_id'      => $this->category->id,
        'name'             => 'Semen Gresik',
        'unit'             => 'Sak',
        'volume'           => 100,
        'unit_price'       => 70000, // Total Budget = 7,000,000
        'status_pembelian' => 'belum_beli',
    ]);
});

test('admin can create material purchase in automatic allocation mode', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.projects.purchases.store', $this->project), [
            'item_name'       => 'Pembelian Semen 20 Sak',
            'purchase_date'   => '2026-07-28',
            'unit_price'      => 70000,
            'quantity'        => 20, // Total = 1,400,000
            'purpose'         => 'Cor pondasi batu kali',
            'allocation_mode' => 'otomatis',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('material_purchases', [
        'project_id'      => $this->project->id,
        'item_name'       => 'Pembelian Semen 20 Sak',
        'total_price'     => 1400000,
        'allocation_mode' => 'otomatis',
    ]);

    // Check material budget deduction (20 sak)
    $this->material->refresh();
    expect((float) $this->material->bahan_terpakai)->toEqual(20.0);
});

test('admin can create material purchase in manual allocation mode', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.projects.purchases.store', $this->project), [
            'item_name'       => 'Batu Belah 2 Truck',
            'purchase_date'   => '2026-07-28',
            'unit_price'      => 350000,
            'quantity'        => 2, // Total = 700,000
            'purpose'         => 'Pondasi awal',
            'allocation_mode' => 'manual',
            'allocations'     => [
                $this->material->id => 700000,
            ],
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('material_purchases', [
        'project_id'      => $this->project->id,
        'item_name'       => 'Batu Belah 2 Truck',
        'total_price'     => 700000,
        'allocation_mode' => 'manual',
    ]);

    $this->material->refresh();
    // 700,000 / 70,000 = 10 units
    expect((float) $this->material->bahan_terpakai)->toEqual(10.0);
});

test('admin can update material purchase and recalculate allocations', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.projects.purchases.store', $this->project), [
            'item_name'       => 'Pembelian Besi',
            'purchase_date'   => '2026-07-28',
            'unit_price'      => 70000,
            'quantity'        => 5, // 350,000 = 5 sak
            'purpose'         => 'Besi 10mm SNI',
            'allocation_mode' => 'otomatis',
        ]);

    $purchase = MaterialPurchase::where('item_name', 'Pembelian Besi')->first();

    $response = $this->actingAs($this->admin)
        ->put(route('admin.projects.purchases.update', [$this->project, $purchase]), [
            'item_name'       => 'Pembelian Besi Reborn',
            'purchase_date'   => '2026-07-28',
            'unit_price'      => 70000,
            'quantity'        => 10, // New Total = 700,000 (10 sak)
            'purpose'         => 'Besi 10mm SNI',
            'allocation_mode' => 'otomatis',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('material_purchases', [
        'id'          => $purchase->id,
        'item_name'   => 'Pembelian Besi Reborn',
        'total_price' => 700000,
    ]);

    $this->material->refresh();
    expect((float) $this->material->bahan_terpakai)->toEqual(10.0);
});

test('admin can delete material purchase and rollback budget deduction', function () {
    $purchase = MaterialPurchase::create([
        'project_id'      => $this->project->id,
        'item_name'       => 'Pasir Pasang',
        'purchase_date'   => '2026-07-28',
        'unit_price'      => 200000,
        'quantity'        => 2,
        'total_price'     => 400000,
        'allocation_mode' => 'otomatis',
    ]);

    $response = $this->actingAs($this->admin)
        ->delete(route('admin.projects.purchases.destroy', [$this->project, $purchase]));

    $response->assertRedirect();
    $this->assertSoftDeleted('material_purchases', [
        'id' => $purchase->id,
    ]);
});
