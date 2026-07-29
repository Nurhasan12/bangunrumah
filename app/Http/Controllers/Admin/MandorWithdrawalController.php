<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\MandorWithdrawal;
use Illuminate\Http\Request;

class MandorWithdrawalController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'fund_source' => 'required|in:jasa,bahan',
            'amount'      => 'required|integer|min:1',
            'date'        => 'required|date',
            'notes'       => 'nullable|string|max:500',
        ]);

        $validated['recorded_by'] = auth()->id();

        $project->mandorWithdrawals()->create($validated);

        $sourceLabel = $validated['fund_source'] === 'jasa' ? 'Duit Jasa' : 'Duit Bahan';

        return redirect()->route('admin.projects.show', [
            $project,
            'tab' => 'pencairan'
        ])->with('success', "Penarikan profit mandor (Prive {$sourceLabel}) sebesar Rp " . number_format($validated['amount']) . " berhasil dicatat!");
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
}
