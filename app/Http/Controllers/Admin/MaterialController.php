<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $v = $request->validate([
            'category_id'      => 'required|exists:work_categories,id',
            'work_item_id'     => 'nullable|exists:work_items,id',
            'name'             => 'required|string|max:255',
            'unit'             => 'required|string|max:30',
            'volume'           => 'required|numeric|min:0',
            'unit_price'       => 'required|integer|min:0',
            'profit_per_unit'  => 'nullable|integer|min:0',
            'status_pembelian' => 'required|in:belum_beli,sebagian,lengkap',
            'bahan_terpakai'   => 'nullable|numeric|min:0',
            'uang_terpakai_rp' => 'nullable|numeric|min:0',
            'catatan'          => 'nullable|string',
            'rab_status'       => 'nullable',
            'rab_note'         => 'nullable|string',
        ]);

        $unitPrice = $v['unit_price'];

        // Smart Conversion: Uang Terpakai (Rp) to Volume Terpakai
        if ($request->filled('uang_terpakai_rp')) {
            $uangRp = (float) $request->input('uang_terpakai_rp');
            $v['bahan_terpakai'] = $unitPrice > 0 ? round($uangRp / $unitPrice, 4) : 0;
        } else {
            $val = (float) ($v['bahan_terpakai'] ?? 0);
            if ($unitPrice > 0 && $val > ($v['volume'] * 2) && $val >= 1000) {
                $v['bahan_terpakai'] = round($val / $unitPrice, 4);
            } else {
                $v['bahan_terpakai'] = $val;
            }
        }

        $v['profit_per_unit'] = $v['profit_per_unit'] ?? 0;
        $v['work_item_id']    = $v['work_item_id'] ?: null;
        $v['rab_status']      = $v['rab_status'] ?? 'rab_awal';

        Material::create($v);

        return back()->with('success', 'Bahan berhasil ditambahkan!');
    }

    public function update(Request $request, Project $project, Material $material)
    {
        $v = $request->validate([
            'category_id'      => 'nullable|exists:work_categories,id',
            'work_item_id'     => 'nullable|exists:work_items,id',
            'name'             => 'required|string|max:255',
            'unit'             => 'required|string|max:30',
            'volume'           => 'required|numeric|min:0',
            'unit_price'       => 'required|integer|min:0',
            'profit_per_unit'  => 'nullable|integer|min:0',
            'status_pembelian' => 'required|in:belum_beli,sebagian,lengkap',
            'bahan_terpakai'   => 'nullable|numeric|min:0',
            'uang_terpakai_rp' => 'nullable|numeric|min:0',
            'catatan'          => 'nullable|string',
            'rab_status'       => 'nullable',
            'rab_note'         => 'nullable|string',
        ]);

        $unitPrice = $v['unit_price'];

        // Smart Conversion: Uang Terpakai (Rp) to Volume Terpakai
        if ($request->filled('uang_terpakai_rp')) {
            $uangRp = (float) $request->input('uang_terpakai_rp');
            $v['bahan_terpakai'] = $unitPrice > 0 ? round($uangRp / $unitPrice, 4) : 0;
        } elseif ($request->has('bahan_terpakai') && $request->input('bahan_terpakai') !== null) {
            $val = (float) $v['bahan_terpakai'];
            if ($unitPrice > 0 && $val > ($v['volume'] * 2) && $val >= 1000) {
                $v['bahan_terpakai'] = round($val / $unitPrice, 4);
            } else {
                $v['bahan_terpakai'] = $val;
            }
        } else {
            $v['bahan_terpakai'] = $material->bahan_terpakai;
        }

        $v['profit_per_unit'] = $v['profit_per_unit'] ?? 0;
        $v['work_item_id']    = $v['work_item_id'] ?: null;

        $material->update($v);

        return back()->with('success', 'Bahan berhasil diperbarui!');
    }

    public function destroy(Project $project, Material $material)
    {
        $material->delete();

        return back()->with('success', 'Bahan dihapus.');
    }
}
