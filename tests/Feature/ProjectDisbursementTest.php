<?php

use App\Models\User;
use App\Models\Project;
use App\Models\WorkCategory;
use App\Models\ProjectDisbursement;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->project = Project::create([
        'name'                  => 'Proyek Pencairan Test',
        'client_name'           => 'Pak Klien',
        'location'              => 'Bandung',
        'start_date'            => '2026-07-01',
        'status'                => 'berjalan',
        'total_budget_estimate' => 200000000,
        'created_by'            => $this->admin->id,
    ]);
    $this->category = WorkCategory::create([
        'project_id' => $this->project->id,
        'name'       => 'Pekerjaan Atap',
        'floor'      => 'lantai_2',
    ]);
});

test('admin can store project disbursement', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('admin.projects.disbursements.store', $this->project), [
            'title'             => 'DP 30% Termin Klien',
            'disbursement_date' => '2026-07-28',
            'amount'            => 60000000,
            'target_type'       => 'umum',
            'work_category_id'  => null,
            'notes'             => 'Transfer Mandiri',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('project_disbursements', [
        'project_id'  => $this->project->id,
        'title'       => 'DP 30% Termin Klien',
        'amount'      => 60000000,
        'target_type' => 'umum',
    ]);

    expect($this->project->totalDanaCair())->toEqual(60000000);
});

test('admin can update project disbursement', function () {
    $disbursement = ProjectDisbursement::create([
        'project_id'        => $this->project->id,
        'title'             => 'Termin 1 Initial',
        'disbursement_date' => '2026-07-28',
        'amount'            => 40000000,
        'target_type'       => 'jasa',
        'work_category_id'  => $this->category->id,
        'created_by'        => $this->admin->id,
    ]);

    $response = $this->actingAs($this->admin)
        ->put(route('admin.projects.disbursements.update', [$this->project, $disbursement]), [
            'title'             => 'Termin 1 Revised',
            'disbursement_date' => '2026-07-28',
            'amount'            => 50000000,
            'target_type'       => 'jasa',
            'work_category_id'  => $this->category->id,
            'notes'             => 'Disetujui Owner',
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('project_disbursements', [
        'id'     => $disbursement->id,
        'title'  => 'Termin 1 Revised',
        'amount' => 50000000,
    ]);

    expect($this->project->totalDanaCairJasa())->toEqual(50000000);
});

test('admin can delete project disbursement', function () {
    $disbursement = ProjectDisbursement::create([
        'project_id'        => $this->project->id,
        'title'             => 'Termin Canceled',
        'disbursement_date' => '2026-07-28',
        'amount'            => 10000000,
        'target_type'       => 'bahan',
        'created_by'        => $this->admin->id,
    ]);

    $response = $this->actingAs($this->admin)
        ->delete(route('admin.projects.disbursements.destroy', [$this->project, $disbursement]));

    $response->assertRedirect();
    $this->assertSoftDeleted('project_disbursements', [
        'id' => $disbursement->id,
    ]);

    expect($this->project->totalDanaCairBahan())->toEqual(0);
});
