<?php

use App\Models\User;
use App\Models\Project;
use App\Models\Worker;
use App\Models\Kasbon;
use App\Models\KasbonPayment;
use App\Models\Payroll;
use App\Models\Attendance;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'admin']);
    $this->project = Project::create([
        'name' => 'Proyek Tes Riwayat Kasbon',
        'client_name' => 'Bapak Budi',
        'location' => 'Jakarta',
        'start_date' => now(),
        'target_end_date' => now()->addMonths(3),
        'status' => 'berjalan',
        'total_budget_estimate' => 50000000,
        'created_by' => $this->user->id,
    ]);

    $this->worker = Worker::create([
        'name' => 'Tukang Agun',
        'jabatan' => 'tukang',
        'daily_rate' => 150000,
        'is_active' => true,
    ]);

    $this->project->projectWorkers()->create([
        'worker_id' => $this->worker->id,
        'assigned_date' => today()->toDateString(),
        'is_active' => true,
    ]);
});

test('generating payroll records kasbon payment history with date and period info', function () {
    // Record kasbon of 500k
    $kasbon = Kasbon::create([
        'worker_id' => $this->worker->id,
        'project_id' => $this->project->id,
        'date' => '2026-07-01',
        'amount' => 500000,
        'fund_source' => 'jasa',
        'reason' => 'Pinjaman awal bulan',
        'status' => 'belum_lunas',
    ]);

    // Record attendance for 6 days (gross 900k)
    for ($i = 1; $i <= 6; $i++) {
        Attendance::create([
            'worker_id' => $this->worker->id,
            'project_id' => $this->project->id,
            'date' => "2026-07-0$i",
            'status' => 'hadir',
            'recorded_by' => $this->user->id,
        ]);
    }

    // Generate payroll with partial deduction of 200k
    $response = $this->actingAs($this->user)
        ->post(route('admin.projects.payroll.generate', $this->project), [
            'period_start' => '2026-07-01',
            'period_end'   => '2026-07-06',
            'kasbon_deduction' => [
                $this->worker->id => 200000,
            ],
        ]);

    $response->assertRedirect();

    $payroll = Payroll::first();
    expect($payroll)->not->toBeNull();

    $kasbon->refresh();
    expect($kasbon->amount)->toBe(500000); // Original amount preserved!
    expect($kasbon->totalPaid())->toBe(200000);
    expect($kasbon->sisaKasbon())->toBe(300000);
    expect($kasbon->status)->toBe('dicicil');

    // Check KasbonPayment record created
    $payment = KasbonPayment::where('kasbon_id', $kasbon->id)->first();
    expect($payment)->not->toBeNull();
    expect($payment->payroll_id)->toBe($payroll->id);
    expect($payment->amount)->toBe(200000);
    expect($payment->payment_date->toDateString())->toBe('2026-07-06');
    expect($payment->notes)->toContain('Dipotong dari Payroll Periode');
});

test('user can record manual kasbon payment', function () {
    $kasbon = Kasbon::create([
        'worker_id' => $this->worker->id,
        'project_id' => $this->project->id,
        'date' => '2026-07-10',
        'amount' => 400000,
        'fund_source' => 'jasa',
        'status' => 'belum_lunas',
    ]);

    $response = $this->actingAs($this->user)
        ->post(route('admin.projects.kasbon.payments.store', [$this->project, $kasbon]), [
            'payment_date' => '2026-07-15',
            'amount' => 400000,
            'notes' => 'Bayar tunai di lokasi',
        ]);

    $response->assertRedirect();

    $kasbon->refresh();
    expect($kasbon->totalPaid())->toBe(400000);
    expect($kasbon->sisaKasbon())->toBe(0);
    expect($kasbon->status)->toBe('lunas');

    $this->assertDatabaseHas('kasbon_payments', [
        'kasbon_id' => $kasbon->id,
        'payroll_id' => null,
        'amount' => 400000,
        'notes' => 'Bayar tunai di lokasi',
    ]);
});

test('deleting payroll removes linked kasbon payment history and updates status', function () {
    $kasbon = Kasbon::create([
        'worker_id' => $this->worker->id,
        'project_id' => $this->project->id,
        'date' => '2026-07-01',
        'amount' => 300000,
        'fund_source' => 'jasa',
        'status' => 'belum_lunas',
    ]);

    // 2 days attendance @ 150k = 300k gross
    Attendance::create([
        'worker_id' => $this->worker->id,
        'project_id' => $this->project->id,
        'date' => '2026-07-01',
        'status' => 'hadir',
        'recorded_by' => $this->user->id,
    ]);
    Attendance::create([
        'worker_id' => $this->worker->id,
        'project_id' => $this->project->id,
        'date' => '2026-07-02',
        'status' => 'hadir',
        'recorded_by' => $this->user->id,
    ]);

    $this->actingAs($this->user)
        ->post(route('admin.projects.payroll.generate', $this->project), [
            'period_start' => '2026-07-01',
            'period_end'   => '2026-07-02',
        ]);

    $payroll = Payroll::first();
    $kasbon->refresh();
    expect($kasbon->status)->toBe('lunas');

    // Delete payroll
    $response = $this->actingAs($this->user)
        ->delete(route('admin.projects.payroll.destroy', [$this->project, $payroll]));

    $response->assertRedirect();

    $kasbon->refresh();
    expect($kasbon->status)->toBe('belum_lunas');
    expect($kasbon->totalPaid())->toBe(0);
    expect(KasbonPayment::count())->toBe(0);
});
