<?php

use App\Models\User;
use App\Models\Worker;
use App\Models\Project;
use App\Models\Attendance;
use App\Models\ProjectWorker;
use App\Models\ProjectDisbursement;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'admin']);
});

test('calculates active workers daily burn rate and payroll runway accurately', function () {
    $project = Project::create([
        'name' => 'Proyek Test Runway',
        'client_name' => 'Pak Bambang',
        'location' => 'Surabaya',
        'start_date' => today(),
        'status' => 'berjalan',
        'budget_jasa' => 12000000,
        'budget_bahan' => 20000000,
        'total_budget_estimate' => 32000000,
        'created_by' => $this->user->id,
    ]);

    // Dana Cair 6.000.000 (Ready Cash)
    ProjectDisbursement::create([
        'project_id' => $project->id,
        'title' => 'Termin awal',
        'disbursement_date' => today(),
        'amount' => 6000000,
        'target_type' => 'jasa',
        'recorded_by' => $this->user->id,
    ]);

    // 2 Workers: Tukang (Rp 150k/day), Laden (Rp 100k/day) -> Total Rp 250k/day
    $w1 = Worker::create(['name' => 'Tukang 1', 'jabatan' => 'tukang', 'daily_rate' => 150000]);
    $w2 = Worker::create(['name' => 'Laden 1', 'jabatan' => 'laden', 'daily_rate' => 100000]);

    ProjectWorker::create(['project_id' => $project->id, 'worker_id' => $w1->id, 'assigned_date' => today(), 'is_active' => true]);
    ProjectWorker::create(['project_id' => $project->id, 'worker_id' => $w2->id, 'assigned_date' => today(), 'is_active' => true]);

    expect($project->activeWorkersCount())->toBe(2);
    expect($project->activeWorkersDailyBurnRate())->toBe(250000);

    // Full 100% Hadir Mode:
    // Sisa Kas: 6.000.000 / 250.000 = 24 Hari
    expect($project->payrollRunwayDaysKas('full'))->toBe(24);
    // Sisa Budget Jasa: 12.000.000 / 250.000 = 48 Hari
    expect($project->payrollRunwayDaysBudgetJasa('full'))->toBe(48);

    // Now record actual attendances:
    // Day 1: Both present -> Rp 250.000
    Attendance::create(['project_id' => $project->id, 'worker_id' => $w1->id, 'date' => today()->subDays(1), 'status' => 'hadir', 'recorded_by' => $this->user->id]);
    Attendance::create(['project_id' => $project->id, 'worker_id' => $w2->id, 'date' => today()->subDays(1), 'status' => 'hadir', 'recorded_by' => $this->user->id]);

    // Day 2: W1 absent, W2 half day (Rp 50.000) -> Day 2 total Rp 50.000
    Attendance::create(['project_id' => $project->id, 'worker_id' => $w2->id, 'date' => today(), 'status' => 'setengah_hari', 'recorded_by' => $this->user->id]);

    // Total pay over 2 days = 250.000 + 50.000 = 300.000 -> Realized average = 150.000 / day!
    expect($project->realizedAverageDailyBurnRate())->toBe(150000);

    // Sisa Kas: 6.000.000 / 150.000 = 40 Hari (kebanyakan libur membuat kas tahan lebih lama!)
    expect($project->payrollRunwayDaysKas('real'))->toBe(40);
    // Sisa Budget Jasa: 12.000.000 / 150.000 = 80 Hari
    expect($project->payrollRunwayDaysBudgetJasa('real'))->toBe(80);
});
