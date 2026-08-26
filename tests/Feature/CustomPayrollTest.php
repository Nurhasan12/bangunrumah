<?php

use App\Models\User;
use App\Models\Project;
use App\Models\Worker;
use App\Models\ProjectWorker;
use App\Models\Payroll;
use App\Models\Attendance;
use App\Models\Kasbon;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->project = Project::create([
        'name'                  => 'Proyek Uji Payroll Custom',
        'client_name'           => 'Ibu Sinta',
        'location'              => 'Bandung',
        'start_date'            => '2026-08-01',
        'status'                => 'berjalan',
        'total_budget_estimate' => 200000000,
        'budget_jasa'           => 80000000,
        'budget_bahan'          => 120000000,
        'created_by'            => $this->admin->id,
    ]);

    $this->worker1 = Worker::create([
        'name'        => 'Asep Tukang',
        'jabatan'     => 'tukang',
        'daily_rate'  => 160000,
        'salary_type' => 'harian',
        'is_active'   => true,
    ]);

    $this->worker2 = Worker::create([
        'name'        => 'Cecep Kenek',
        'jabatan'     => 'laden',
        'daily_rate'  => 120000,
        'salary_type' => 'harian',
        'is_active'   => true,
    ]);

    ProjectWorker::create([
        'project_id' => $this->project->id,
        'worker_id'  => $this->worker1->id,
        'is_active'  => true,
    ]);

    ProjectWorker::create([
        'project_id' => $this->project->id,
        'worker_id'  => $this->worker2->id,
        'is_active'  => true,
    ]);
});

test('admin can generate 1-day custom payroll for coring without affecting attendance', function () {
    // Record regular attendance for worker 1 on 2026-08-01
    Attendance::create([
        'project_id'  => $this->project->id,
        'worker_id'   => $this->worker1->id,
        'date'        => '2026-08-01',
        'status'      => 'hadir',
        'recorded_by' => $this->admin->id,
    ]);

    $response = $this->actingAs($this->admin)->post(route('admin.projects.payroll.generate', $this->project), [
        'period_start'       => '2026-08-01',
        'period_end'         => '2026-08-01',
        'payroll_type'       => 'khusus',
        'include_attendance' => '0',
        'title'              => 'Upah Pengecoran Dak Lantai 2',
        'selected_workers'   => [$this->worker1->id, $this->worker2->id],
        'custom_gross'       => [
            $this->worker1->id => 200000, // custom rate for coring
            $this->worker2->id => 150000,
        ],
    ]);

    // Should redirect to tab=payroll
    $response->assertRedirect(route('admin.projects.show', ['project' => $this->project, 'tab' => 'payroll']));
    $response->assertSessionHas('success');

    // Payroll record assertion
    $payroll = Payroll::where('project_id', $this->project->id)->latest()->first();
    expect($payroll)->not->toBeNull();
    expect($payroll->title)->toBe('Upah Pengecoran Dak Lantai 2');
    expect($payroll->type)->toBe('khusus');
    expect($payroll->include_attendance)->toBeFalse();
    expect($payroll->isCustom())->toBeTrue();
    expect($payroll->details->count())->toBe(2);

    $detail1 = $payroll->details->firstWhere('worker_id', $this->worker1->id);
    expect($detail1->gross_amount)->toBe(200000);
    expect($detail1->kasbon_deduction)->toBe(0);
    expect($detail1->net_amount)->toBe(200000);

    // Attendance record for 2026-08-01 should remain intact
    $att = Attendance::where('worker_id', $this->worker1->id)->where('date', '2026-08-01')->first();
    expect($att)->not->toBeNull();
    expect($att->status)->toBe('hadir');
});

test('custom payroll does not block creating another custom payroll on the same date', function () {
    $this->actingAs($this->admin)->post(route('admin.projects.payroll.generate', $this->project), [
        'period_start'       => '2026-08-01',
        'period_end'         => '2026-08-01',
        'payroll_type'       => 'khusus',
        'include_attendance' => '0',
        'title'              => 'Pengecoran Sesi 1',
        'selected_workers'   => [$this->worker1->id],
        'custom_gross'       => [$this->worker1->id => 160000],
    ]);

    // Create another custom payroll on the same date (e.g. Sesi 2)
    $response = $this->actingAs($this->admin)->post(route('admin.projects.payroll.generate', $this->project), [
        'period_start'       => '2026-08-01',
        'period_end'         => '2026-08-01',
        'payroll_type'       => 'khusus',
        'include_attendance' => '0',
        'title'              => 'Pengecoran Sesi 2 Malam',
        'selected_workers'   => [$this->worker1->id],
        'custom_gross'       => [$this->worker1->id => 200000],
    ]);

    $response->assertRedirect(route('admin.projects.show', ['project' => $this->project, 'tab' => 'payroll']));
    $response->assertSessionHasNoErrors();

    expect(Payroll::where('project_id', $this->project->id)->count())->toBe(2);
});

test('project show page with custom payroll displays custom title and does not lock weekly attendance', function () {
    Payroll::create([
        'project_id'         => $this->project->id,
        'period_start'       => '2026-08-02',
        'period_end'         => '2026-08-02',
        'title'              => 'Upah Cor Balok',
        'type'               => 'khusus',
        'include_attendance' => false,
        'status'             => 'draft',
        'generated_by'       => $this->admin->id,
    ]);

    $response = $this->actingAs($this->admin)
        ->get(route('admin.projects.show', [$this->project, 'tab' => 'payroll']));

    $response->assertOk();
    $response->assertSee('Upah Cor Balok');
    $response->assertSee('KHUSUS');
    $response->assertSee('Bebas Absensi');
});
