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
        if (!$request->has('category_id') && $request->has('work_category_id')) {
            $request->merge(['category_id' => $request->work_category_id]);
        }

        if (!$request->has('progress_percent')) {
            $progress = $request->input('progress', 0);
            $request->merge(['progress_percent' => (int) $progress]);
        }

        if (!$request->has('status')) {
            $prog = (int) $request->input('progress_percent', 0);
            $status = 'belum_mulai';
            if ($prog >= 100) {
                $status = 'selesai';
            } elseif ($prog > 0) {
                $status = 'proses';
            }
            $request->merge(['status' => $status]);
        }

        $v = $request->validate([
            'category_id'      => 'required|exists:work_categories,id',
            'name'             => 'required|string|max:255',
            'budget_jasa'      => 'required|integer|min:0',
            'status'           => 'required|in:belum_mulai,proses,selesai',
            'progress_percent' => 'required|integer|min:0|max:100',
            'jasa_terpakai'    => 'nullable|integer|min:0',
            'detail_tahapan'   => 'nullable|string',
            'catatan'          => 'nullable|string',
            'rab_status'       => 'nullable|in:rab_awal,belum_dianggarkan,pekerjaan_tambahan',
            'rab_note'         => 'nullable|string',
        ]);
        $v['jasa_terpakai'] = $v['jasa_terpakai'] ?? 0;
        $v['rab_status'] = $v['rab_status'] ?? 'rab_awal';

        WorkItem::create($v);

        return back()->with('success', 'Item pekerjaan berhasil ditambahkan!');
    }

    public function update(Request $request, Project $project, WorkItem $workItem)
    {
        if (!$request->has('progress_percent') && $request->has('progress')) {
            $request->merge(['progress_percent' => (int) $request->progress]);
        }

        if (!$request->has('status')) {
            $prog = (int) $request->input('progress_percent', $workItem->progress_percent);
            $status = 'proses';
            if ($prog <= 0) {
                $status = 'belum_mulai';
            } elseif ($prog >= 100) {
                $status = 'selesai';
            }
            $request->merge(['status' => $status]);
        }

        $v = $request->validate([
            'name'             => 'required|string|max:255',
            'budget_jasa'      => 'required|integer|min:0',
            'status'           => 'required|in:belum_mulai,proses,selesai',
            'progress_percent' => 'required|integer|min:0|max:100',
            'jasa_terpakai'    => 'nullable|integer|min:0',
            'detail_tahapan'   => 'nullable|string',
            'catatan'          => 'nullable|string',
            'rab_status'       => 'nullable|in:rab_awal,belum_dianggarkan,pekerjaan_tambahan',
            'rab_note'         => 'nullable|string',
        ]);

        $oldProgress = $workItem->progress_percent;
        if ($request->has('jasa_terpakai') && $request->input('jasa_terpakai') !== null) {
            $v['jasa_terpakai'] = (int) $request->input('jasa_terpakai');
        } else {
            $v['jasa_terpakai'] = $workItem->jasa_terpakai;
        }

        $payrollAllocSum = (int) \App\Models\PayrollWorkItemAllocation::where('work_item_id', $workItem->id)->sum('amount');
        $kasbonAllocSum  = (int) \App\Models\KasbonAllocation::where('work_item_id', $workItem->id)->sum('amount');
        $allocSum        = $payrollAllocSum + $kasbonAllocSum;
        if ($allocSum > $v['jasa_terpakai']) {
            $v['jasa_terpakai'] = $allocSum;
        }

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

    public function updateProgress(Request $request, Project $project, WorkItem $workItem)
    {
        $v = $request->validate([
            'progress_percent' => 'required|numeric|min:0|max:100',
            'catatan'          => 'nullable|string',
        ]);

        $oldProgress = $workItem->progress_percent;
        $newProgress = (int) round($v['progress_percent']);

        $status = 'proses';
        if ($newProgress <= 0) {
            $status = 'belum_mulai';
        } elseif ($newProgress >= 100) {
            $status = 'selesai';
        }

        // MURNI HANYA UPDATE PROGRESS & STATUS (TIDAK MENYENTUH BUDGET / JASA TERPAKAI)
        $workItem->update([
            'progress_percent' => $newProgress,
            'status'           => $status,
        ]);

        if ($oldProgress !== $newProgress) {
            ProgressLog::create([
                'work_item_id' => $workItem->id,
                'old_progress' => $oldProgress,
                'new_progress' => $newProgress,
                'note'         => $v['catatan'] ?? null,
                'updated_by'   => auth()->id() ?? 1,
                'created_at'   => now(),
            ]);
        }

        return back()->with('success', 'Progress fisik ' . $workItem->name . ' berhasil diperbarui menjadi ' . $newProgress . '%!');
    }

    public function destroy(Project $project, WorkItem $workItem)
    {
        $workItem->delete();

        return back()->with('success', 'Item pekerjaan dihapus.');
    }
}
