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
            'name'             => 'required|string|max:255',
            'unit'             => 'required|string|max:30',
            'volume'           => 'required|numeric|min:0',
            'unit_price'       => 'required|integer|min:0',
            'status_pembelian' => 'required|in:belum_beli,sebagian,lengkap',
            'bahan_terpakai'   => 'nullable|numeric|min:0',
            'catatan'          => 'nullable|string',
        ]);
        $v['bahan_terpakai'] = $v['bahan_terpakai'] ?? 0;

        Material::create($v);

        return back()->with('success', 'Bahan berhasil ditambahkan!');
    }

    public function update(Request $request, Project $project, Material $material)
    {
        $v = $request->validate([
            'category_id'      => 'nullable|exists:work_categories,id',
            'name'             => 'required|string|max:255',
            'unit'             => 'required|string|max:30',
            'volume'           => 'required|numeric|min:0',
            'unit_price'       => 'required|integer|min:0',
            'status_pembelian' => 'required|in:belum_beli,sebagian,lengkap',
            'bahan_terpakai'   => 'nullable|numeric|min:0',
            'catatan'          => 'nullable|string',
        ]);
        $v['bahan_terpakai'] = $v['bahan_terpakai'] ?? 0;

        $material->update(array_filter($v, fn($val) => !is_null($val)));

        return back()->with('success', 'Bahan berhasil diperbarui!');
    }

    public function destroy(Project $project, Material $material)
    {
        $material->delete();

        return back()->with('success', 'Bahan dihapus.');
    }
}
