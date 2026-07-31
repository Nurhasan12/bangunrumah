<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Material;
use App\Models\MaterialPurchase;
use App\Models\MaterialPurchaseAllocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaterialPurchaseController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $v = $request->validate([
            'purchase_category_id' => 'nullable|exists:purchase_categories,id',
            'item_name'            => 'required|string|max:255',
            'purchase_date'        => 'required|date',
            'unit_price'           => 'required|integer|min:0',
            'profit_per_unit'      => 'nullable|integer|min:0',
            'quantity'             => 'required|numeric|min:0.01',
            'purpose'              => 'nullable|string',
            'satuan'               => 'nullable|string',
            'toko'                 => 'nullable|string',
            'allocation_mode'      => 'required|in:otomatis,manual',
            'allocations'          => 'nullable|array',
            'rab_status'           => 'nullable|in:rab_awal,belum_disepakati,pekerjaan_tambahan',
            'rab_note'             => 'nullable|string',
        ]);

        $profitPerUnit = (int) ($v['profit_per_unit'] ?? 0);
        $totalPrice = (int) ($v['unit_price'] * $v['quantity']);
        $totalPriceWithProfit = (int) (($v['unit_price'] + $profitPerUnit) * $v['quantity']);
        $satuan = $v['satuan'] ?? $request->input('unit', 'pcs');
        $toko = $v['toko'] ?? $request->input('supplier');
        $rabStatus = $v['rab_status'] ?? 'rab_awal';

        DB::transaction(function () use ($project, $v, $totalPrice, $totalPriceWithProfit, $profitPerUnit, $satuan, $toko, $rabStatus, $request) {
            $purchase = MaterialPurchase::create([
                'project_id'              => $project->id,
                'purchase_category_id'    => $v['purchase_category_id'] ?? null,
                'item_name'               => $v['item_name'],
                'purchase_date'           => $v['purchase_date'],
                'unit_price'              => $v['unit_price'],
                'profit_per_unit'         => $profitPerUnit,
                'quantity'                => $v['quantity'],
                'total_price'             => $totalPrice,
                'total_price_with_profit' => $totalPriceWithProfit,
                'satuan'                  => $satuan,
                'toko'                    => $toko,
                'purpose'                 => $v['purpose'] ?? null,
                'allocation_mode'         => $v['allocation_mode'],
                'created_by'              => auth()->id(),
                'rab_status'              => $rabStatus,
                'rab_note'                => $v['rab_note'] ?? null,
            ]);

            $this->allocatePurchaseToMaterials($purchase, $project, $v['allocation_mode'], $request->input('allocations', []));
        });

        return back()->with('success', 'Catatan pembelian bahan berhasil disimpan & anggaran terpotong!');
    }

    public function update(Request $request, Project $project, MaterialPurchase $purchase)
    {
        $v = $request->validate([
            'purchase_category_id' => 'nullable|exists:purchase_categories,id',
            'item_name'            => 'required|string|max:255',
            'purchase_date'        => 'required|date',
            'unit_price'           => 'required|integer|min:0',
            'profit_per_unit'      => 'nullable|integer|min:0',
            'quantity'             => 'required|numeric|min:0.01',
            'purpose'              => 'nullable|string',
            'satuan'               => 'nullable|string',
            'toko'                 => 'nullable|string',
            'allocation_mode'      => 'required|in:otomatis,manual',
            'allocations'          => 'nullable|array',
            'rab_status'           => 'nullable|in:rab_awal,belum_disepakati,pekerjaan_tambahan',
            'rab_note'             => 'nullable|string',
        ]);

        $profitPerUnit = (int) ($v['profit_per_unit'] ?? 0);
        $totalPrice = (int) ($v['unit_price'] * $v['quantity']);
        $totalPriceWithProfit = (int) (($v['unit_price'] + $profitPerUnit) * $v['quantity']);
        $satuan = $v['satuan'] ?? $request->input('unit', 'pcs');
        $toko = $v['toko'] ?? $request->input('supplier');
        $rabStatus = $v['rab_status'] ?? 'rab_awal';

        DB::transaction(function () use ($project, $purchase, $v, $totalPrice, $totalPriceWithProfit, $profitPerUnit, $satuan, $toko, $rabStatus, $request) {
            // Revert previous allocations
            $this->rollbackPurchaseAllocations($purchase);

            // Update purchase record
            $purchase->update([
                'purchase_category_id'    => $v['purchase_category_id'] ?? null,
                'item_name'               => $v['item_name'],
                'purchase_date'           => $v['purchase_date'],
                'unit_price'              => $v['unit_price'],
                'profit_per_unit'         => $profitPerUnit,
                'quantity'                => $v['quantity'],
                'total_price'             => $totalPrice,
                'total_price_with_profit' => $totalPriceWithProfit,
                'satuan'                  => $satuan,
                'toko'                    => $toko,
                'purpose'                 => $v['purpose'] ?? null,
                'allocation_mode'         => $v['allocation_mode'],
                'rab_status'              => $rabStatus,
                'rab_note'                => $v['rab_note'] ?? null,
            ]);

            // Apply new allocations
            $this->allocatePurchaseToMaterials($purchase, $project, $v['allocation_mode'], $request->input('allocations', []));
        });

        return back()->with('success', 'Catatan pembelian bahan berhasil diperbarui!');
    }

    public function destroy(Project $project, MaterialPurchase $purchase)
    {
        DB::transaction(function () use ($purchase) {
            $this->rollbackPurchaseAllocations($purchase);
            $purchase->delete();
        });

        return back()->with('success', 'Catatan pembelian bahan dihapus & pemotongan anggaran dikembalikan.');
    }

    private function rollbackPurchaseAllocations(MaterialPurchase $purchase): void
    {
        $allocations = $purchase->allocations ?? [];
        foreach ($allocations as $alloc) {
            $mat = $alloc->material;
            if ($mat && $alloc->volume_allocated > 0) {
                $mat->decrement('bahan_terpakai', $alloc->volume_allocated);
            }
        }
        $purchase->allocations()->delete();
    }

    private function allocatePurchaseToMaterials(MaterialPurchase $purchase, Project $project, string $mode, ?array $manualAllocations = []): void
    {
        $manualAllocations = $manualAllocations ?? [];
        $totalToAllocate = $purchase->grossTotal();

        if ($mode === 'manual') {
            foreach ($manualAllocations as $materialId => $amount) {
                $amount = (int) $amount;
                if ($amount <= 0) continue;

                $mat = Material::find($materialId);
                if (!$mat) continue;

                $vol = $mat->unit_price > 0 ? round($amount / $mat->unit_price, 4) : 0;

                MaterialPurchaseAllocation::create([
                    'material_purchase_id' => $purchase->id,
                    'material_id'          => $mat->id,
                    'amount'               => $amount,
                    'volume_allocated'     => $vol,
                ]);

                $mat->increment('bahan_terpakai', $vol);
            }
        } else {
            // Mode Otomatis (FIFO over project materials)
            $materials = Material::whereHas('category', fn($q) => $q->where('project_id', $project->id))->get();

            $remMoney = $totalToAllocate;

            foreach ($materials as $mat) {
                if ($remMoney <= 0) break;

                $availMoney = max(0, $mat->sisaDana());
                if ($availMoney <= 0) continue;

                $deductMoney = min($remMoney, $availMoney);
                $vol = $mat->unit_price > 0 ? round($deductMoney / $mat->unit_price, 4) : 0;

                MaterialPurchaseAllocation::create([
                    'material_purchase_id' => $purchase->id,
                    'material_id'          => $mat->id,
                    'amount'               => $deductMoney,
                    'volume_allocated'     => $vol,
                ]);

                $mat->increment('bahan_terpakai', $vol);
                $remMoney -= $deductMoney;
            }
        }
    }
}
