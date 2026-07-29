<?php

use App\Models\User;
use App\Models\Project;
use App\Models\Worker;
use App\Models\Payroll;
use App\Models\PayrollDetail;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->project = Project::create([
        'name'                  => 'Proyek Slip Test',
        'client_name'           => 'Pak Diki',
        'location'              => 'Jakarta',
        'start_date'            => '2026-07-01',
        'status'                => 'berjalan',
        'total_budget_estimate' => 100000000,
        'created_by'            => $this->admin->id,
    ]);
    $this->worker = Worker::create([
        'name'       => 'Budi Tukang',
        'jabatan'    => 'tukang',
        'daily_rate' => 150000,
    ]);
    $this->payroll = Payroll::create([
        'project_id'   => $this->project->id,
        'period_start' => '2026-07-19',
        'period_end'   => '2026-07-25',
        'status'       => 'draft',
        'generated_by' => $this->admin->id,
    ]);
    $this->detail = PayrollDetail::create([
        'payroll_id'       => $this->payroll->id,
        'worker_id'        => $this->worker->id,
        'daily_rate'       => 150000,
        'total_hari_hadir' => 6,
        'gross_amount'     => 900000,
        'kasbon_deduction' => 100000,
        'net_amount'       => 800000,
        'status'           => 'dibayar',
    ]);
});

test('admin can view individual slip with per-period and cumulative stats', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('admin.projects.payroll.slip', [$this->project, $this->payroll, $this->detail]));

    $response->assertOk();
    $response->assertSee('Budi Tukang');
    $response->assertSee('Rincian Periode Ini');
    $response->assertSee('Akumulasi Kumulatif (Periode Semuanya)');
    $response->assertSee('Rp 800,000');
});

test('admin can view period rekap slip', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('admin.projects.payroll.rekap-slip', [$this->project, $this->payroll]));

    $response->assertOk();
    $response->assertSee('REKAP SLIP PENGGAJIAN MINGGUAN');
    $response->assertSee('Budi Tukang');
    $response->assertSee('Periode Ini (Minggu Ini)');
    $response->assertSee('Periode Semuanya (Kumulatif Proyek)');
});

test('admin can view project-wide cumulative payroll rekap (semua periode)', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('admin.projects.payroll.rekap-semua', $this->project));

    $response->assertOk();
    $response->assertSee('REKAP AKUMULASI PENGGAJIAN PROYEK (DARI AWAL SAMPAI HARI INI)');
    $response->assertSee('Budi Tukang');
    $response->assertSee('Akumulasi Total Pendapatan Per Pekerja');
});
