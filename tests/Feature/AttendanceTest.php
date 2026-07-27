<?php

use App\Models\User;
use App\Models\Project;
use App\Models\Worker;
use App\Models\Attendance;

test('authenticated user can view global attendances page', function () {
    $user = User::factory()->create();
    $project = Project::create([
        'name' => 'Proyek Test Absensi',
        'client_name' => 'Pak Test',
        'location' => 'Jakarta',
        'start_date' => '2026-07-01',
        'status' => 'berjalan',
        'total_budget_estimate' => 100000000,
        'created_by' => $user->id,
    ]);

    $response = $this->actingAs($user)->get(route('admin.attendances.index', ['project_id' => $project->id]));

    $response->assertOk();
    $response->assertSee($project->name);
});

test('authenticated user can store attendance for project workers', function () {
    $user = User::factory()->create();
    $project = Project::create([
        'name' => 'Proyek Test Absensi 2',
        'client_name' => 'Pak Test 2',
        'location' => 'Bandung',
        'start_date' => '2026-07-01',
        'status' => 'berjalan',
        'total_budget_estimate' => 200000000,
        'created_by' => $user->id,
    ]);

    $worker = Worker::create([
        'name' => 'Tukang Budi',
        'jabatan' => 'tukang',
        'daily_rate' => 150000,
        'is_active' => true,
    ]);

    $project->projectWorkers()->create([
        'worker_id'     => $worker->id,
        'assigned_date' => today()->toDateString(),
        'is_active'     => true,
    ]);

    $response = $this->actingAs($user)->post(route('admin.projects.absensi.store', $project), [
        'date' => today()->toDateString(),
        'attendances' => [
            $worker->id => [
                'status' => 'hadir',
                'overtime_hours' => 2,
            ],
        ],
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('attendances', [
        'project_id' => $project->id,
        'worker_id'  => $worker->id,
        'status'     => 'hadir',
        'overtime_hours' => 2,
    ]);
});
