<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\WorkItem;
use App\Models\ProgressLog;
use Illuminate\Http\Request;

class WorkItemController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $v = $request->validate([
            'category_id'      => 'required|exists:work_categories,id',
            'name'             => 'required|string|max:255',
            'budget_jasa'      => 'required|integer|min:0',
            'status'           => 'required|in:belum_mulai,proses,selesai',
            'progress_percent' => 'required|integer|min:0|max:100',
            'jasa_terpakai'    => 'nullable|integer|min:0',
            'detail_tahapan'   => 'nullable|string',
            'catatan'          => 'nullable|string',
        ]);
        $v['jasa_terpakai'] = $v['jasa_terpakai'] ?? 0;

        WorkItem::create($v);

        return back()->with('success', 'Item pekerjaan berhasil ditambahkan!');
    }

    public function update(Request $request, Project $project, WorkItem $workItem)
    {
        $v = $request->validate([
            'name'             => 'required|string|max:255',
            'budget_jasa'      => 'required|integer|min:0',
            'status'           => 'required|in:belum_mulai,proses,selesai',
            'progress_percent' => 'required|integer|min:0|max:100',
            'jasa_terpakai'    => 'nullable|integer|min:0',
            'detail_tahapan'   => 'nullable|string',
            'catatan'          => 'nullable|string',
        ]);

        $oldProgress = $workItem->progress_percent;
        $v['jasa_terpakai'] = $v['jasa_terpakai'] ?? 0;
        $workItem->update($v);

        if ($oldProgress !== (int) $v['progress_percent']) {
            ProgressLog::create([
                'work_item_id' => $workItem->id,
                'old_progress' => $oldProgress,
                'new_progress' => $v['progress_percent'],
                'note'         => $v['catatan'] ?? null,
                'updated_by'   => auth()->id(),
                'created_at'   => now(),
            ]);
        }

        return back()->with('success', 'Item pekerjaan berhasil diperbarui!');
    }

    public function destroy(Project $project, WorkItem $workItem)
    {
        $workItem->delete();

        return back()->with('success', 'Item pekerjaan dihapus.');
    }
}
