<?php

use App\Models\User;
use App\Models\Project;
use App\Models\Worker;
use App\Models\Kasbon;
use App\Models\WorkCategory;
use App\Models\WorkItem;
use App\Models\Material;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'admin']);
    $this->project = Project::create([
        'name' => 'Proyek Kasbon Fund Source Test',
        'client_name' => 'Bapak Rudi',
        'location' => 'Tangerang',
        'start_date' => now(),
        'target_end_date' => now()->addMonths(3),
        'status' => 'berjalan',
        'total_budget_estimate' => 100000000,
        'created_by' => $this->user->id,
    ]);

    $this->worker = Worker::create([
        'name' => 'Tukang Slamet',
        'jabatan' => 'tukang',
        'daily_rate' => 150000,
        'is_active' => true,
    ]);

    $this->project->projectWorkers()->create([
        'worker_id' => $this->worker->id,
        'assigned_date' => today()->toDateString(),
        'is_active' => true,
    ]);

    $this->category = WorkCategory::create([
        'project_id' => $this->project->id,
        'name' => 'Pekerjaan Struktur',
        'floor' => 'lantai_1',
    ]);

    $this->workItem = WorkItem::create([
        'category_id' => $this->category->id,
        'name' => 'Cor Kolom',
        'budget_jasa' => 10000000,
        'jasa_terpakai' => 0,
        'status' => 'proses',
        'progress_percent' => 50,
    ]);

    $this->material = Material::create([
        'category_id' => $this->category->id,
        'name' => 'Semen Tiga Roda',
        'unit' => 'sak',
        'volume' => 100,
        'unit_price' => 70000,
        'bahan_terpakai' => 0,
        'status_pembelian' => 'sebagian',
    ]);
});

test('user can record kasbon from Duit Jasa and deducts labor budget', function () {
    $response = $this->actingAs($this->user)
        ->post(route('admin.projects.kasbon.store', $this->project), [
            'worker_id' => $this->worker->id,
            'date' => now()->toDateString(),
            'amount' => 500000,
            'fund_source' => 'jasa',
            'reason' => 'Kasbon pegangan mingguan',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('kasbons', [
        'project_id' => $this->project->id,
        'worker_id' => $this->worker->id,
        'amount' => 500000,
        'fund_source' => 'jasa',
        'status' => 'belum_lunas',
    ]);

    expect($this->workItem->fresh()->jasa_terpakai)->toBe(500000);
});

test('user can record kasbon from Duit Bahan and deducts material budget', function () {
    $response = $this->actingAs($this->user)
        ->post(route('admin.projects.kasbon.store', $this->project), [
            'worker_id' => $this->worker->id,
            'date' => now()->toDateString(),
            'amount' => 350000, // equivalent to 5 sak semen @ 70000
            'fund_source' => 'bahan',
            'reason' => 'Kasbon pinjam dari duit bahan',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('kasbons', [
        'project_id' => $this->project->id,
        'worker_id' => $this->worker->id,
        'amount' => 350000,
        'fund_source' => 'bahan',
        'status' => 'belum_lunas',
    ]);

    // 350,000 / 70,000 = 5 volume used
    expect((float) $this->material->fresh()->bahan_terpakai)->toBe(5.0);
});

test('deleting kasbon from Duit Bahan restores material budget', function () {
    $kasbon = Kasbon::create([
        'worker_id' => $this->worker->id,
        'project_id' => $this->project->id,
        'date' => now()->toDateString(),
        'amount' => 700000, // equivalent to 10 sak
        'fund_source' => 'bahan',
        'status' => 'belum_lunas',
    ]);

    (new \App\Http\Controllers\Admin\KasbonController)->allocateKasbonToBahan($this->project, 700000);
    expect((float) $this->material->fresh()->bahan_terpakai)->toBe(10.0);

    $response = $this->actingAs($this->user)
        ->delete(route('admin.projects.kasbon.destroy', [$this->project, $kasbon]));

    $response->assertRedirect();
    expect((float) $this->material->fresh()->bahan_terpakai)->toBe(0.0);
});
