<?php

use App\Models\User;
use App\Models\Project;
use App\Models\Worker;
use App\Models\ProjectWorker;
use App\Models\Payroll;
use App\Models\PayrollDetail;
use App\Models\Kasbon;
use App\Models\Attendance;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->project = Project::create([
        'name'                  => 'Proyek Test Soft Delete',
        'client_name'           => 'Pak Budi',
        'location'              => 'Surabaya',
        'start_date'            => '2026-08-01',
        'status'                => 'berjalan',
        'total_budget_estimate' => 100000000,
        'created_by'            => $this->admin->id,
    ]);

    $this->worker = Worker::create([
        'name'        => 'Joko Tukang',
        'jabatan'     => 'tukang',
        'daily_rate'  => 150000,
        'salary_type' => 'harian',
        'is_active'   => true,
    ]);

    $this->pw = ProjectWorker::create([
        'project_id' => $this->project->id,
        'worker_id'  => $this->worker->id,
        'is_active'  => true,
    ]);

    $this->payroll = Payroll::create([
        'project_id'   => $this->project->id,
        'period_start' => '2026-08-01',
        'period_end'   => '2026-08-01',
        'title'        => 'Upah Cor Sesi 1',
        'type'         => 'khusus',
        'status'       => 'draft',
        'generated_by' => $this->admin->id,
    ]);

    $this->detail = PayrollDetail::create([
        'payroll_id'       => $this->payroll->id,
        'worker_id'        => $this->worker->id,
        'total_hari_hadir' => 1,
        'daily_rate'       => 150000,
        'gross_amount'     => 150000,
        'kasbon_deduction' => 0,
        'net_amount'       => 150000,
        'status'           => 'belum_dibayar',
    ]);

    $this->attendance = Attendance::create([
        'project_id'  => $this->project->id,
        'worker_id'   => $this->worker->id,
        'date'        => '2026-08-01',
        'status'      => 'hadir',
        'recorded_by' => $this->admin->id,
    ]);

    $this->kasbon = Kasbon::create([
        'worker_id'  => $this->worker->id,
        'project_id' => $this->project->id,
        'date'       => '2026-08-01',
        'amount'     => 50000,
        'status'     => 'belum_lunas',
    ]);
});

test('deleting a worker soft-deletes the worker and preserves all payroll, attendance, and kasbon history', function () {
    $response = $this->actingAs($this->admin)->delete(route('admin.workers.destroy', $this->worker));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    // 1. Worker is soft-deleted (not in default query, but in withTrashed)
    expect(Worker::find($this->worker->id))->toBeNull();
    expect(Worker::withTrashed()->find($this->worker->id))->not->toBeNull();
    expect(Worker::withTrashed()->find($this->worker->id)->trashed())->toBeTrue();

    // 2. Payroll and PayrollDetail are 100% preserved
    expect(Payroll::find($this->payroll->id))->not->toBeNull();
    $freshDetail = PayrollDetail::find($this->detail->id);
    expect($freshDetail)->not->toBeNull();
    expect($freshDetail->gross_amount)->toBe(150000);
    expect($freshDetail->net_amount)->toBe(150000);
    expect($freshDetail->worker)->not->toBeNull();
    expect($freshDetail->worker->name)->toBe('Joko Tukang');

    // 3. Attendance is preserved
    $freshAtt = Attendance::find($this->attendance->id);
    expect($freshAtt)->not->toBeNull();
    expect($freshAtt->worker->name)->toBe('Joko Tukang');

    // 4. Kasbon is preserved
    $freshKasbon = Kasbon::find($this->kasbon->id);
    expect($freshKasbon)->not->toBeNull();
    expect($freshKasbon->worker->name)->toBe('Joko Tukang');
});
