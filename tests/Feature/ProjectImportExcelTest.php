<?php

use App\Models\User;
use App\Models\Project;
use App\Models\WorkCategory;
use App\Models\WorkItem;
use App\Models\Material;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'admin']);
    $this->project = Project::create([
        'name' => 'Proyek Test Import',
        'client_name' => 'Pak Diki',
        'location' => 'Bandung',
        'start_date' => '2026-01-01',
        'public_code' => 'PRJ-IMPORT-001',
        'status' => 'berjalan',
        'created_by' => $this->user->id,
    ]);
});

test('can import RAB+TRACK excel file successfully', function () {
    $filePath = '/Users/nurhasan/Documents/Work/Web/bangunrumah/RAB+TRACK.xlsx';
    if (!file_exists($filePath)) {
        $this->markTestSkipped('Sample file RAB+TRACK.xlsx not found.');
    }

    $uploadedFile = new UploadedFile(
        $filePath,
        'RAB+TRACK.xlsx',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        null,
        true
    );

    $response = $this->actingAs($this->user)
        ->post(route('admin.projects.import-excel', $this->project), [
            'excel_file' => $uploadedFile,
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $categories = WorkCategory::where('project_id', $this->project->id)->get();
    expect($categories->count())->toBeGreaterThan(0);

    $workItems = WorkItem::whereIn('category_id', $categories->pluck('id'))->get();
    expect($workItems->count())->toBeGreaterThan(0);

    $materials = Material::whereIn('category_id', $categories->pluck('id'))->get();
    expect($materials->count())->toBeGreaterThan(0);
});
