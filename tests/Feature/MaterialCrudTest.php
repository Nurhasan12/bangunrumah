<?php

use App\Models\User;
use App\Models\Project;
use App\Models\WorkCategory;
use App\Models\Material;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->project = Project::create([
        'name'                  => 'Proyek Material Test',
        'client_name'           => 'Pak Diki',
        'location'              => 'Jakarta',
        'start_date'            => '2026-07-01',
        'status'                => 'berjalan',
        'total_budget_estimate' => 100000000,
        'created_by'            => $this->admin->id,
    ]);
    $this->category = WorkCategory::create([
        'project_id' => $this->project->id,
        'name'       => 'Pekerjaan Dinding',
        'floor'      => 'lantai_1',
        'kode'       => 'A.1',
    ]);
});

test('admin can create material', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.projects.materials.store', $this->project), [
            'category_id'      => $this->category->id,
            'name'             => 'Semen Gresik 50kg',
            'unit'             => 'Sak',
            'volume'           => 50,
            'unit_price'       => 75000,
            'status_pembelian' => 'belum_beli',
            'bahan_terpakai'   => 10,
            'catatan'          => 'Beli di Toko Bangunan Jaya',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('materials', [
        'category_id'      => $this->category->id,
        'name'             => 'Semen Gresik 50kg',
        'unit'             => 'Sak',
        'volume'           => 50,
        'unit_price'       => 75000,
        'status_pembelian' => 'belum_beli',
    ]);
});

test('admin can update material', function () {
    $material = Material::create([
        'category_id'      => $this->category->id,
        'name'             => 'Bata Merah',
        'unit'             => 'Pcs',
        'volume'           => 1000,
        'unit_price'       => 1000,
        'status_pembelian' => 'belum_beli',
    ]);

    $response = $this->actingAs($this->admin)
        ->put(route('admin.projects.materials.update', [$this->project, $material]), [
            'name'             => 'Bata Merah Oven',
            'unit'             => 'Pcs',
            'volume'           => 1200,
            'unit_price'       => 1100,
            'status_pembelian' => 'sebagian',
            'bahan_terpakai'   => 500,
            'catatan'          => 'Sudah dikirim 500 pcs',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('materials', [
        'id'               => $material->id,
        'name'             => 'Bata Merah Oven',
        'volume'           => 1200,
        'status_pembelian' => 'sebagian',
    ]);
});

test('admin can delete material', function () {
    $material = Material::create([
        'category_id'      => $this->category->id,
        'name'             => 'Pasir Pasang',
        'unit'             => 'M3',
        'volume'           => 10,
        'unit_price'       => 250000,
        'status_pembelian' => 'lengkap',
    ]);

    $response = $this->actingAs($this->admin)
        ->delete(route('admin.projects.materials.destroy', [$this->project, $material]));

    $response->assertRedirect();
    $this->assertSoftDeleted('materials', [
        'id' => $material->id,
    ]);
});
