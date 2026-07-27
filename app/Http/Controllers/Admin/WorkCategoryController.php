<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\WorkCategory;
use Illuminate\Http\Request;

class WorkCategoryController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'kode'  => 'nullable|string|max:20',
            'name'  => 'required|string|max:255',
            'floor' => 'required|in:lantai_1,lantai_2,umum',
        ]);

        $validated['project_id'] = $project->id;
        $validated['sort_order'] = $project->workCategories()->max('sort_order') + 1;

        WorkCategory::create($validated);

        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, Project $project, WorkCategory $workCategory)
    {
        $validated = $request->validate([
            'kode'  => 'nullable|string|max:20',
            'name'  => 'required|string|max:255',
            'floor' => 'required|in:lantai_1,lantai_2,umum',
        ]);
        $workCategory->update($validated);

        return back()->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Project $project, WorkCategory $workCategory)
    {
        $workCategory->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
