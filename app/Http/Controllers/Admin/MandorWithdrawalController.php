<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\MandorWithdrawal;
use App\Models\MandorWithdrawalAllocation;
use App\Models\WorkItem;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MandorWithdrawalController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'fund_source' => 'required|in:jasa,bahan,profit,profit_kas',
            'amount'      => 'required|integer|min:1',
            'date'        => 'required|date',
            'notes'       => 'nullable|string|max:500',
        ]);

        $amount = (int) $validated['amount'];
        $sisaKas = $project->sisaKasTangan();

        if ($validated['fund_source'] !== 'profit_kas') {
            if ($amount > $sisaKas) {
                return back()->with('error', "Penarikan gagal! Nominal penarikan (Rp " . number_format($amount) . ") melebihi Sisa Kas Tangan proyek yang tersedia (Rp " . number_format($sisaKas) . ").");
            }
        }

        if ($validated['fund_source'] === 'profit') {
            $sisaProfit = $project->sisaProfitGabungan();
            if ($amount > $sisaProfit) {
                return back()->with('error', "Penarikan gagal! Nominal penarikan (Rp " . number_format($amount) . ") melebihi Sisa Profit Proyek yang tersedia (Rp " . number_format($sisaProfit) . ").");
            }
        }

        $withdrawal = $project->mandorWithdrawals()->create([
            'fund_source' => $validated['fund_source'],
            'amount'      => $validated['amount'],
            'date'        => $validated['date'],
            'notes'       => $validated['notes'] ?? null,
            'recorded_by' => auth()->id(),
        ]);

        $sourceLabel = $withdrawal->fundSourceLabel();

        return redirect()->route('admin.projects.show', [
            $project,
            'tab' => 'pencairan'
        ])->with('success', "Pencatatan profit / prive mandor ({$sourceLabel}) sebesar Rp " . number_format($amount) . " berhasil disimpan!");
    }

    public function destroy(Project $project, MandorWithdrawal $withdrawal)
    {
        if ($withdrawal->project_id !== $project->id) {
            abort(403);
        }

        $amount = $withdrawal->amount;
        $sourceLabel = $withdrawal->fundSourceLabel();

        $withdrawal->delete();

        return redirect()->route('admin.projects.show', [
            $project,
            'tab' => 'pencairan'
        ])->with('success', "Pencatatan prive mandor ({$sourceLabel}) sebesar Rp " . number_format($amount) . " berhasil dihapus!");
    }

    public function rollbackWithdrawalAllocations(MandorWithdrawal $withdrawal): void
    {
        $withdrawal->allocations()->delete();
    }

    public function allocateWithdrawal(MandorWithdrawal $withdrawal, Project $project, string $mode, string $targetType, ?array $manualAllocations = []): void
    {
        $manualAllocations = $manualAllocations ?? [];
        $totalToAllocate = $withdrawal->amount;
        if ($totalToAllocate <= 0) return;

        if ($targetType === 'bahan') {
            if ($mode === 'manual' && !empty($manualAllocations)) {
                foreach ($manualAllocations as $materialId => $amount) {
                    $amount = (int) $amount;
                    if ($amount <= 0) continue;

                    $mat = Material::find($materialId);
                    if (!$mat) continue;

                    $vol = $mat->unit_price > 0 ? round($amount / $mat->unit_price, 4) : 0;

                    MandorWithdrawalAllocation::create([
                        'mandor_withdrawal_id' => $withdrawal->id,
                        'material_id'          => $mat->id,
                        'amount'               => $amount,
                        'volume_allocated'     => $vol,
                    ]);
                }
            } else {
                // Otomatis (Materials waterfall)
                $materials = Material::whereHas('category', fn($q) => $q->where('project_id', $project->id))->get();
                $remMoney = $totalToAllocate;

                foreach ($materials as $mat) {
                    if ($remMoney <= 0) break;

                    $availMoney = max(0, $mat->sisaDana());
                    if ($availMoney <= 0) continue;

                    $deductMoney = min($remMoney, $availMoney);
                    $vol = $mat->unit_price > 0 ? round($deductMoney / $mat->unit_price, 4) : 0;

                    MandorWithdrawalAllocation::create([
                        'mandor_withdrawal_id' => $withdrawal->id,
                        'material_id'          => $mat->id,
                        'amount'               => $deductMoney,
                        'volume_allocated'     => $vol,
                    ]);

                    $remMoney -= $deductMoney;
                }

                if ($remMoney > 0) {
                    $firstMat = Material::whereHas('category', fn($q) => $q->where('project_id', $project->id))->first();
                    if ($firstMat && $firstMat->unit_price > 0) {
                        $vol = round($remMoney / $firstMat->unit_price, 4);
                        MandorWithdrawalAllocation::create([
                            'mandor_withdrawal_id' => $withdrawal->id,
                            'material_id'          => $firstMat->id,
                            'amount'               => $remMoney,
                            'volume_allocated'     => $vol,
                        ]);
                    }
                }
            }
        } else {
            // targetType === 'jasa'
            if ($mode === 'manual' && !empty($manualAllocations)) {
                foreach ($manualAllocations as $workItemId => $amount) {
                    $amount = (int) $amount;
                    if ($amount <= 0) continue;

                    $wi = WorkItem::find($workItemId);
                    if (!$wi) continue;

                    MandorWithdrawalAllocation::create([
                        'mandor_withdrawal_id' => $withdrawal->id,
                        'work_item_id'         => $wi->id,
                        'amount'               => $amount,
                    ]);
                }
            } else {
                // Otomatis (WorkItems waterfall)
                $workItems = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))->get();
                $remMoney = $totalToAllocate;

                foreach ($workItems as $wi) {
                    if ($remMoney <= 0) break;

                    $availMoney = max(0, $wi->sisaBudgetJasa());
                    if ($availMoney <= 0) continue;

                    $deductMoney = min($remMoney, $availMoney);

                    MandorWithdrawalAllocation::create([
                        'mandor_withdrawal_id' => $withdrawal->id,
                        'work_item_id'         => $wi->id,
                        'amount'               => $deductMoney,
                    ]);

                    $remMoney -= $deductMoney;
                }

                if ($remMoney > 0) {
                    $firstWi = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))->first();
                    if ($firstWi) {
                        MandorWithdrawalAllocation::create([
                            'mandor_withdrawal_id' => $withdrawal->id,
                            'work_item_id'         => $firstWi->id,
                            'amount'               => $remMoney,
                        ]);
                    }
                }
            }
        }
    }
}
