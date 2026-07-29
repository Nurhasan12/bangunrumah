<?php

use App\Models\User;
use App\Models\Project;
use App\Models\WorkCategory;
use App\Models\WorkItem;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'admin']);
    $this->project = Project::create([
        'name' => 'Proyek Test',
        'client_name' => 'Pak Diki',
        'location' => 'Bandung',
        'start_date' => '2026-01-01',
        'public_code' => 'PRJ-TEST-001',
        'status' => 'berjalan',
        'created_by' => $this->user->id,
    ]);
    $this->category = WorkCategory::create([
        'project_id' => $this->project->id,
        'kode' => 'A',
        'name' => 'Pekerjaan Pondasi',
        'floor' => 'lantai_1',
    ]);
});

test('can create work item with category_id or work_category_id', function () {
    $response = $this->actingAs($this->user)
        ->post(route('admin.projects.work-items.store', $this->project), [
            'work_category_id' => $this->category->id,
            'name' => 'Galian Tanah Pondasi',
            'unit' => 'm3',
            'volume_plan' => 50,
            'budget_jasa' => 2500000,
            'budget_bahan' => 0,
        ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    $item = WorkItem::where('name', 'Galian Tanah Pondasi')->first();
    expect($item)->not->toBeNull();
    expect($item->category_id)->toBe($this->category->id);
    expect($item->status)->toBe('belum_mulai');
    expect($item->progress_percent)->toBe(0);
});
