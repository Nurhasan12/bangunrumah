<?php

use App\Models\User;
use App\Models\Worker;
use App\Models\WorkerHistory;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'admin']);
    $this->worker = Worker::create([
        'name' => 'Tukang Joko',
        'jabatan' => 'laden',
        'daily_rate' => 120000,
        'phone' => '08123456789',
        'is_active' => true,
    ]);
});

test('updating worker jabatan and rate logs worker history', function () {
    $response = $this->actingAs($this->user)
        ->put(route('admin.workers.update', $this->worker), [
            'name' => 'Tukang Joko',
            'phone' => '08123456789',
            'jabatan' => 'tukang',
            'salary_type' => 'harian',
            'daily_rate' => 150000,
            'is_active' => 1,
        ]);

    $response->assertRedirect();

    $this->worker->refresh();
    expect($this->worker->jabatan)->toBe('tukang');
    expect($this->worker->daily_rate)->toBe(150000);

    $history = WorkerHistory::where('worker_id', $this->worker->id)->first();
    expect($history)->not->toBeNull();
    expect($history->change_type)->toBe('promosi');
    expect($history->old_jabatan)->toBe('laden');
    expect($history->new_jabatan)->toBe('tukang');
    expect($history->old_daily_rate)->toBe(120000);
    expect($history->new_daily_rate)->toBe(150000);
    expect($history->notes)->toContain('Laden');
    expect($history->notes)->toContain('Tukang');
});
