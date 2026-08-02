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
            'fund_source' => 'required|in:jasa,bahan,profit',
            'amount'      => 'required|integer|min:1',
            'date'        => 'required|date',
            'notes'       => 'nullable|string|max:500',
        ]);

        $amount = (int) $validated['amount'];
        $sisaKas = $project->sisaKasTangan();

        if ($amount > $sisaKas) {
            return back()->with('error', "Penarikan gagal! Nominal penarikan (Rp " . number_format($amount) . ") melebihi Sisa Kas Tangan proyek yang tersedia (Rp " . number_format($sisaKas) . ").");
        }

        if ($validated['fund_source'] === 'profit') {
            $sisaProfit = $project->sisaProfitBelanja();
            if ($amount > $sisaProfit) {
                return back()->with('error', "Penarikan gagal! Nominal penarikan (Rp " . number_format($amount) . ") melebihi Sisa Profit Belanja Material yang tersedia (Rp " . number_format($sisaProfit) . ").");
            }
        }

        $validated['recorded_by'] = auth()->id();

        $withdrawal = $project->mandorWithdrawals()->create($validated);

        $sourceLabel = $withdrawal->fundSourceLabel();

        return redirect()->route('admin.projects.show', [
            $project,
            'tab' => 'pencairan'
        ])->with('success', "Penarikan profit mandor (Prive {$sourceLabel}) sebesar Rp " . number_format($amount) . " berhasil dicatat!");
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
