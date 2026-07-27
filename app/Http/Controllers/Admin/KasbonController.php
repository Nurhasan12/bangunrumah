<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Kasbon;
use Illuminate\Http\Request;

class KasbonController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'worker_id' => 'required|exists:workers,id',
            'date'      => 'required|date',
            'amount'    => 'required|integer|min:1000',
            'reason'    => 'nullable|string|max:255',
        ]);

        Kasbon::create([
            'worker_id'  => $request->worker_id,
            'project_id' => $project->id,
            'date'       => $request->date,
            'amount'     => $request->amount,
            'reason'     => $request->reason,
            'status'     => 'belum_lunas',
        ]);

        return back()->with('success', 'Kasbon berhasil dicatat!');
    }

    public function update(Request $request, Project $project, Kasbon $kasbon)
    {
        $request->validate(['status' => 'required|in:belum_lunas,lunas,dicicil']);
        $kasbon->update(['status' => $request->status]);

        return back()->with('success', 'Status kasbon diperbarui!');
    }

    public function destroy(Project $project, Kasbon $kasbon)
    {
        $kasbon->delete();

        return back()->with('success', 'Kasbon dihapus.');
    }
}
