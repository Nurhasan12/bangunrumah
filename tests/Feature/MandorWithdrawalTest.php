<?php

use App\Models\User;
use App\Models\Project;
use App\Models\MandorWithdrawal;
use App\Models\ProjectDisbursement;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'admin']);
});

test('can create mandor withdrawal from jasa or bahan fund source', function () {
    $project = Project::create([
        'name' => 'Proyek Test Prive',
        'client_name' => 'Pak Ahmad',
        'location' => 'Jakarta',
        'start_date' => today(),
        'status' => 'berjalan',
        'budget_jasa' => 50000000,
        'budget_bahan' => 50000000,
        'total_budget_estimate' => 100000000,
        'created_by' => $this->user->id,
    ]);

    // Dana Cair 20.000.000
    ProjectDisbursement::create([
        'project_id' => $project->id,
        'title' => 'Termin 1',
        'disbursement_date' => today(),
        'amount' => 20000000,
        'target_type' => 'umum',
        'recorded_by' => $this->user->id,
    ]);

    // Create Prive Jasa 3.000.000
    $response = $this->actingAs($this->user)->post(route('admin.projects.prive.store', $project), [
        'fund_source' => 'jasa',
        'allocation_mode' => 'otomatis',
        'amount' => 3000000,
        'date' => today()->toDateString(),
        'notes' => 'Tarik profit termin 1',
    ]);

    $response->assertRedirect(route('admin.projects.show', [$project, 'tab' => 'pencairan']));
    expect($project->totalMandorWithdrawals())->toBe(3000000);
    expect($project->totalMandorWithdrawalsJasa())->toBe(3000000);
    expect($project->totalMandorWithdrawalsBahan())->toBe(0);
    expect($project->sisaKasTangan())->toBe(17000000); // 20M - 3M = 17M

    // Create Prive Bahan 2.000.000
    $this->actingAs($this->user)->post(route('admin.projects.prive.store', $project), [
        'fund_source' => 'bahan',
        'allocation_mode' => 'otomatis',
        'amount' => 2000000,
        'date' => today()->toDateString(),
        'notes' => 'Tarik profit dari bahan',
    ]);

    expect($project->fresh()->totalMandorWithdrawals())->toBe(5000000);
    expect($project->fresh()->totalMandorWithdrawalsBahan())->toBe(2000000);
    expect($project->fresh()->sisaKasTangan())->toBe(15000000); // 20M - 5M = 15M
    expect($project->fresh()->sisaBudgetJasa())->toBe(47000000); // 50M - 3M = 47M
    expect($project->fresh()->sisaBudgetBahan())->toBe(48000000); // 50M - 2M = 48M
    expect($project->fresh()->sisaBudgetTotal())->toBe(95000000); // 100M - 5M = 95M
});

test('can create direct profit prive kas and impact cashflow and profit report', function () {
    $project = Project::create([
        'name' => 'Proyek Test Direct Profit Kas',
        'client_name' => 'Pak Dedi',
        'location' => 'Bekasi',
        'start_date' => today(),
        'status' => 'berjalan',
        'budget_jasa' => 20000000,
        'budget_bahan' => 20000000,
        'total_budget_estimate' => 40000000,
        'created_by' => $this->user->id,
    ]);

    ProjectDisbursement::create([
        'project_id' => $project->id,
        'title' => 'Termin 1',
        'disbursement_date' => today(),
        'amount' => 10000000,
        'target_type' => 'umum',
        'recorded_by' => $this->user->id,
    ]);

    $response = $this->actingAs($this->user)->post(route('admin.projects.prive.store', $project), [
        'fund_source' => 'profit_kas',
        'allocation_mode' => 'otomatis',
        'target_budget_type' => 'jasa',
        'amount' => 2500000,
        'date' => today()->toDateString(),
        'notes' => 'Direct Profit Prive Kas',
    ]);

    $response->assertRedirect(route('admin.projects.show', [$project, 'tab' => 'pencairan']));
    expect($project->fresh()->totalMandorWithdrawalsProfitKas())->toBe(2500000);
    expect($project->fresh()->totalProfitKas())->toBe(2500000);
    expect($project->fresh()->totalProfitGabungan())->toBe(2500000);
    expect($project->fresh()->sisaKasTangan())->toBe(7500000); // 10M - 2.5M = 7.5M
});

test('can delete mandor withdrawal and restore cashflow', function () {
    $project = Project::create([
        'name' => 'Proyek Test Prive 2',
        'client_name' => 'Pak Budi',
        'location' => 'Bandung',
        'start_date' => today(),
        'status' => 'berjalan',
        'budget_jasa' => 10000000,
        'budget_bahan' => 10000000,
        'total_budget_estimate' => 20000000,
        'created_by' => $this->user->id,
    ]);

    $withdrawal = MandorWithdrawal::create([
        'project_id' => $project->id,
        'fund_source' => 'jasa',
        'amount' => 1000000,
        'date' => today(),
        'notes' => 'Tarik profit',
        'recorded_by' => $this->user->id,
    ]);

    expect($project->totalMandorWithdrawals())->toBe(1000000);

    $response = $this->actingAs($this->user)->delete(route('admin.projects.prive.destroy', [$project, $withdrawal]));

    $response->assertRedirect(route('admin.projects.show', [$project, 'tab' => 'pencairan']));
    expect($project->fresh()->totalMandorWithdrawals())->toBe(0);
});
