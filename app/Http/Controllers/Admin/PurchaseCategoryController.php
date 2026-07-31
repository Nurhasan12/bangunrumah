<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\PurchaseCategory;
use Illuminate\Http\Request;

class PurchaseCategoryController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $v = $request->validate([
            'name'  => 'required|string|max:255',
            'color' => 'nullable|string|max:50',
        ]);

        $project->purchaseCategories()->create([
            'name'  => trim($v['name']),
            'color' => $v['color'] ?? null,
        ]);

        return back()->with('success', 'Kategori pembelian berhasil ditambahkan!');
    }

    public function update(Request $request, Project $project, PurchaseCategory $purchaseCategory)
    {
        if ($purchaseCategory->project_id !== $project->id) {
            abort(404);
        }

        $v = $request->validate([
            'name'  => 'required|string|max:255',
            'color' => 'nullable|string|max:50',
        ]);

        $purchaseCategory->update([
            'name'  => trim($v['name']),
            'color' => $v['color'] ?? null,
        ]);

        return back()->with('success', 'Kategori pembelian berhasil diperbarui!');
    }

    public function destroy(Project $project, PurchaseCategory $purchaseCategory)
    {
        if ($purchaseCategory->project_id !== $project->id) {
            abort(404);
        }

        $purchaseCategory->purchases()->update(['purchase_category_id' => null]);
        $purchaseCategory->delete();

        return back()->with('success', 'Kategori pembelian dihapus!');
    }

    public function seedDefaults(Project $project)
    {
        $defaults = [
            'Semen',
            'Bata Hebel',
            'Pasir',
            'Batu / Koral',
            'Besi',
            'Pipa',
            'Kelistrikan',
            'Alat Kerja & Operasional',
            'Transportasi',
            'Konsumsi',
            'Administrasi / Perizinan',
            'Tip',
            'Lain-lain',
        ];

        foreach ($defaults as $catName) {
            $project->purchaseCategories()->firstOrCreate(['name' => $catName]);
        }

        return back()->with('success', 'Kategori standar pembelian berhasil ditambahkan!');
    }
}
