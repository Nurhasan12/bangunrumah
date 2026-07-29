<?php

use App\Models\User;
use App\Models\Project;
use App\Models\WorkCategory;
use App\Models\WorkItem;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->project = Project::create([
        'name'                  => 'Rumah Pak Diki Test Public',
        'client_name'           => 'Pak Diki',
        'location'              => 'Ciledug',
        'start_date'            => '2026-07-01',
        'status'                => 'berjalan',
        'public_code'           => 'PRJ-TEST99',
        'total_budget_estimate' => 150000000,
        'created_by'            => $this->admin->id,
    ]);
    $this->category = WorkCategory::create([
        'project_id' => $this->project->id,
        'name'       => 'Pekerjaan Struktur',
        'floor'      => 'lantai_1',
    ]);
    $this->item = WorkItem::create([
        'category_id'      => $this->category->id,
        'name'             => 'Pasangan Batu Kali',
        'unit'             => 'm3',
        'volume'           => 50,
        'unit_price'       => 200000, // Budget 10.000.000 (Sensitive)
        'budget_jasa'      => 10000000,
        'progress_percent' => 75,
    ]);
});

test('public user can access monitoring portal index without login', function () {
    $response = $this->get(route('public.monitoring.index'));
    $response->assertOk();
    $response->assertSee('Pantau Progress Proyek Anda');
});

test('public user can submit project code and view progress details without login', function () {
    $response = $this->post(route('public.monitoring.check'), [
        'code' => 'PRJ-TEST99',
    ]);

    $response->assertRedirect(route('public.monitoring.show', 'PRJ-TEST99'));

    $showResponse = $this->get(route('public.monitoring.show', 'PRJ-TEST99'));
    $showResponse->assertOk();
    $showResponse->assertSee('Rumah Pak Diki Test Public');
    $showResponse->assertSee('Pekerjaan Struktur');
    $showResponse->assertSee('Pasangan Batu Kali');
    $showResponse->assertSee('75%');

    // Jaminan Privasi: Tidak menampilkan angka budget keuangan
    $showResponse->assertDontSee('10,000,000');
    $showResponse->assertDontSee('150,000,000');
});

test('submitting invalid project code returns validation error', function () {
    $response = $this->post(route('public.monitoring.check'), [
        'code' => 'INVALID-CODE',
    ]);

    $response->assertSessionHasErrors('code');
});
