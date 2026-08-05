<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Kasbon;
use App\Models\KasbonPayment;
use App\Models\KasbonAllocation;
use App\Models\Material;
use App\Models\WorkItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasbonController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $v = $request->validate([
            'worker_id'       => 'required|exists:workers,id',
            'date'            => 'required|date',
            'amount'          => 'required|integer|min:1000',
            'fund_source'     => 'required|in:jasa,bahan',
            'allocation_mode' => 'required|in:otomatis,manual',
            'allocations'     => 'nullable|array',
            'reason'          => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($project, $v, $request) {
            $kasbon = Kasbon::create([
                'worker_id'       => $v['worker_id'],
                'project_id'      => $project->id,
                'date'            => $v['date'],
                'amount'          => $v['amount'],
                'fund_source'     => $v['fund_source'],
                'allocation_mode' => $v['allocation_mode'],
                'reason'          => $v['reason'] ?? null,
                'status'          => 'belum_lunas',
            ]);

            $this->allocateKasbon($kasbon, $project, $v['allocation_mode'], $request->input('allocations', []));
        });

        $sourceLabel = $v['fund_source'] === 'bahan' ? 'Duit Bahan' : 'Duit Jasa';
        return redirect()->route('admin.projects.show', [$project, 'tab' => 'kasbon'])
            ->with('success', "Kasbon ({$sourceLabel}) sebesar Rp " . number_format($v['amount']) . " berhasil dicatat & diprofilkan ke anggaran!");
    }

    public function update(Request $request, Project $project, Kasbon $kasbon)
    {
        $v = $request->validate([
            'worker_id'       => 'required|exists:workers,id',
            'date'            => 'required|date',
            'amount'          => 'required|integer|min:1000',
            'fund_source'     => 'required|in:jasa,bahan',
            'allocation_mode' => 'required|in:otomatis,manual',
            'allocations'     => 'nullable|array',
            'reason'          => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($project, $kasbon, $v, $request) {
            // Revert previous allocations
            $this->rollbackKasbonAllocations($kasbon);

            // Update Kasbon
            $kasbon->update([
                'worker_id'       => $v['worker_id'],
                'date'            => $v['date'],
                'amount'          => $v['amount'],
                'fund_source'     => $v['fund_source'],
                'allocation_mode' => $v['allocation_mode'],
                'reason'          => $v['reason'] ?? null,
            ]);

            $kasbon->updateStatus();

            // Re-allocate if not lunas
            if ($kasbon->status !== 'lunas') {
                $this->allocateKasbon($kasbon, $project, $v['allocation_mode'], $request->input('allocations', []));
            }
        });

        return redirect()->route('admin.projects.show', [$project, 'tab' => 'kasbon'])
            ->with('success', 'Catatan kasbon & alokasi anggaran berhasil diperbarui!');
    }

    public function destroy(Project $project, Kasbon $kasbon)
    {
        DB::transaction(function () use ($kasbon) {
            $this->rollbackKasbonAllocations($kasbon);
            $kasbon->delete();
        });

        return redirect()->route('admin.projects.show', [$project, 'tab' => 'kasbon'])
            ->with('success', 'Kasbon dihapus & alokasi pemotongan anggaran dikembalikan.');
    }

    public function rollbackKasbonAllocations(Kasbon $kasbon): void
    {
        $allocations = $kasbon->allocations;
        foreach ($allocations as $alloc) {
            if ($alloc->work_item_id) {
                $wi = WorkItem::find($alloc->work_item_id);
                if ($wi) {
                    $wi->decrement('jasa_terpakai', min($wi->jasa_terpakai, $alloc->amount));
                }
            } elseif ($alloc->material_id) {
                $mat = Material::find($alloc->material_id);
                if ($mat && $alloc->volume_allocated > 0) {
                    $mat->decrement('bahan_terpakai', min($mat->bahan_terpakai, $alloc->volume_allocated));
                }
            }
        }
        $kasbon->allocations()->delete();
    }

    public function allocateKasbon(Kasbon $kasbon, Project $project, string $mode, ?array $manualAllocations = []): void
    {
        $manualAllocations = $manualAllocations ?? [];
        $totalToAllocate = $kasbon->amount;
        if ($totalToAllocate <= 0) return;

        if ($kasbon->fund_source === 'bahan') {
            if ($mode === 'manual' && !empty($manualAllocations)) {
                foreach ($manualAllocations as $materialId => $amount) {
                    $amount = (int) $amount;
                    if ($amount <= 0) continue;

                    $mat = Material::find($materialId);
                    if (!$mat) continue;

                    $vol = $mat->unit_price > 0 ? round($amount / $mat->unit_price, 4) : 0;

                    KasbonAllocation::create([
                        'kasbon_id'        => $kasbon->id,
                        'material_id'      => $mat->id,
                        'amount'           => $amount,
                        'volume_allocated' => $vol,
                    ]);

                    $mat->increment('bahan_terpakai', $vol);
                }
            } else {
                // Mode Otomatis (Materials waterfall)
                $materials = Material::whereHas('category', fn($q) => $q->where('project_id', $project->id))->get();
                $remMoney = $totalToAllocate;

                foreach ($materials as $mat) {
                    if ($remMoney <= 0) break;

                    $availMoney = max(0, $mat->sisaDana());
                    if ($availMoney <= 0) continue;

                    $deductMoney = min($remMoney, $availMoney);
                    $vol = $mat->unit_price > 0 ? round($deductMoney / $mat->unit_price, 4) : 0;

                    KasbonAllocation::create([
                        'kasbon_id'        => $kasbon->id,
                        'material_id'      => $mat->id,
                        'amount'           => $deductMoney,
                        'volume_allocated' => $vol,
                    ]);

                    $mat->increment('bahan_terpakai', $vol);
                    $remMoney -= $deductMoney;
                }

                if ($remMoney > 0) {
                    $firstMat = Material::whereHas('category', fn($q) => $q->where('project_id', $project->id))->first();
                    if ($firstMat && $firstMat->unit_price > 0) {
                        $vol = round($remMoney / $firstMat->unit_price, 4);
                        KasbonAllocation::create([
                            'kasbon_id'        => $kasbon->id,
                            'material_id'      => $firstMat->id,
                            'amount'           => $remMoney,
                            'volume_allocated' => $vol,
                        ]);
                        $firstMat->increment('bahan_terpakai', $vol);
                    }
                }
            }
        } else {
            // fund_source === 'jasa'
            if ($mode === 'manual' && !empty($manualAllocations)) {
                foreach ($manualAllocations as $workItemId => $amount) {
                    $amount = (int) $amount;
                    if ($amount <= 0) continue;

                    $wi = WorkItem::find($workItemId);
                    if (!$wi) continue;

                    KasbonAllocation::create([
                        'kasbon_id'    => $kasbon->id,
                        'work_item_id' => $wi->id,
                        'amount'       => $amount,
                    ]);

                    $wi->increment('jasa_terpakai', $amount);
                }
            } else {
                // Mode Otomatis (WorkItems waterfall)
                $workItems = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))
                    ->get()
                    ->filter(fn($wi) => $wi->sisaDana() > 0);

                $remMoney = $totalToAllocate;

                foreach ($workItems as $wi) {
                    if ($remMoney <= 0) break;

                    $avail = $wi->sisaDana();
                    $deduct = min($remMoney, $avail);

                    KasbonAllocation::create([
                        'kasbon_id'    => $kasbon->id,
                        'work_item_id' => $wi->id,
                        'amount'       => $deduct,
                    ]);

                    $wi->increment('jasa_terpakai', $deduct);
                    $remMoney -= $deduct;
                }

                if ($remMoney > 0) {
                    $firstItem = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))->first();
                    if ($firstItem) {
                        KasbonAllocation::create([
                            'kasbon_id'    => $kasbon->id,
                            'work_item_id' => $firstItem->id,
                            'amount'       => $remMoney,
                        ]);
                        $firstItem->increment('jasa_terpakai', $remMoney);
                    }
                }
            }
        }
    }

    // Helper compatibility wrappers
    public function allocateKasbonToBahan(Project $project, int $amount): void
    {
        $dummy = new Kasbon(['amount' => $amount, 'fund_source' => 'bahan']);
        $dummy->project_id = $project->id;
        $this->allocateKasbon($dummy, $project, 'otomatis');
    }

    public function rollbackKasbonFromBahan(Project $project, int $amount): void
    {
        $remMoney = $amount;
        $materials = Material::whereHas('category', fn($q) => $q->where('project_id', $project->id))
            ->where('bahan_terpakai', '>', 0)
            ->get();

        foreach ($materials as $mat) {
            if ($remMoney <= 0) break;
            $usedMoney = (int) ($mat->bahan_terpakai * $mat->unit_price);
            if ($usedMoney <= 0) continue;
            $refundMoney = min($remMoney, $usedMoney);
            $vol = $mat->unit_price > 0 ? round($refundMoney / $mat->unit_price, 4) : 0;
            $mat->decrement('bahan_terpakai', min($mat->bahan_terpakai, $vol));
            $remMoney -= $refundMoney;
        }
    }

    public function allocateKasbonToJasa(Project $project, int $amount): void
    {
        $dummy = new Kasbon(['amount' => $amount, 'fund_source' => 'jasa']);
        $dummy->project_id = $project->id;
        $this->allocateKasbon($dummy, $project, 'otomatis');
    }

    public function rollbackKasbonFromJasa(Project $project, int $amount): void
    {
        $remMoney = $amount;
        $workItems = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))
            ->where('jasa_terpakai', '>', 0)
            ->get();

        foreach ($workItems as $wi) {
            if ($remMoney <= 0) break;
            $refund = min($remMoney, $wi->jasa_terpakai);
            $wi->decrement('jasa_terpakai', $refund);
            $remMoney -= $refund;
        }
    }

    public function storePayment(Request $request, Project $project, Kasbon $kasbon)
    {
        $sisa = $kasbon->sisaKasbon();
        $v = $request->validate([
            'payment_date' => 'required|date',
            'amount'       => 'required|integer|min:1000|max:' . max(1000, $sisa),
            'notes'        => 'nullable|string|max:255',
        ]);

        KasbonPayment::create([
            'kasbon_id'    => $kasbon->id,
            'payment_date' => $v['payment_date'],
            'amount'       => $v['amount'],
            'notes'        => $v['notes'] ?? 'Pembayaran Tunai / Manual',
        ]);

        $oldStatus = $kasbon->status;
        $kasbon->updateStatus();

        if ($kasbon->status === 'lunas' && $oldStatus !== 'lunas') {
            $this->rollbackKasbonAllocations($kasbon);
        }

        return redirect()->route('admin.projects.show', [$project, 'tab' => 'kasbon'])
            ->with('success', 'Pembayaran kasbon sebesar Rp ' . number_format($v['amount']) . ' berhasil dicatat!');
    }

    public function destroyPayment(Project $project, Kasbon $kasbon, KasbonPayment $payment)
    {
        $payment->delete();
        $oldStatus = $kasbon->status;
        $kasbon->updateStatus();

        if ($oldStatus === 'lunas' && $kasbon->status !== 'lunas') {
            $this->allocateKasbon($kasbon, $project, $kasbon->allocation_mode ?? 'otomatis');
        }

        return redirect()->route('admin.projects.show', [$project, 'tab' => 'kasbon'])
            ->with('success', 'Riwayat pembayaran kasbon berhasil dihapus!');
    }
}
