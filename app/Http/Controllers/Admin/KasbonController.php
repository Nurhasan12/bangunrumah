<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Kasbon;
use App\Models\KasbonPayment;
use App\Models\Material;
use App\Models\WorkItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasbonController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $v = $request->validate([
            'worker_id'   => 'required|exists:workers,id',
            'date'        => 'required|date',
            'amount'      => 'required|integer|min:1000',
            'fund_source' => 'required|in:jasa,bahan',
            'reason'      => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($project, $v) {
            Kasbon::create([
                'worker_id'   => $v['worker_id'],
                'project_id'  => $project->id,
                'date'        => $v['date'],
                'amount'      => $v['amount'],
                'fund_source' => $v['fund_source'],
                'reason'      => $v['reason'] ?? null,
                'status'      => 'belum_lunas',
            ]);

            if ($v['fund_source'] === 'bahan') {
                $this->allocateKasbonToBahan($project, $v['amount']);
            } else {
                $this->allocateKasbonToJasa($project, $v['amount']);
            }
        });

        $sourceLabel = $v['fund_source'] === 'bahan' ? 'Duit Bahan' : 'Duit Jasa';
        return redirect()->route('admin.projects.show', [$project, 'tab' => 'kasbon'])
            ->with('success', "Kasbon ({$sourceLabel}) sebesar Rp " . number_format($v['amount']) . " berhasil dicatat & memotong anggaran!");
    }

    public function update(Request $request, Project $project, Kasbon $kasbon)
    {
        $v = $request->validate([
            'worker_id'   => 'required|exists:workers,id',
            'date'        => 'required|date',
            'amount'      => 'required|integer|min:1000',
            'fund_source' => 'required|in:jasa,bahan',
            'reason'      => 'nullable|string|max:255',
        ]);

        $oldSource = $kasbon->fund_source;
        $oldAmount = $kasbon->amount;
        $oldStatus = $kasbon->status;

        DB::transaction(function () use ($project, $kasbon, $v, $oldSource, $oldAmount, $oldStatus) {
            // Rollback old budget allocation if active
            if ($oldStatus !== 'lunas') {
                if ($oldSource === 'bahan') {
                    $this->rollbackKasbonFromBahan($project, $oldAmount);
                } else {
                    $this->rollbackKasbonFromJasa($project, $oldAmount);
                }
            }

            // Update Kasbon
            $kasbon->update([
                'worker_id'   => $v['worker_id'],
                'date'        => $v['date'],
                'amount'      => $v['amount'],
                'fund_source' => $v['fund_source'],
                'reason'      => $v['reason'] ?? null,
            ]);

            $kasbon->updateStatus();

            // Allocate new budget allocation if active
            if ($kasbon->status !== 'lunas') {
                if ($v['fund_source'] === 'bahan') {
                    $this->allocateKasbonToBahan($project, $v['amount']);
                } else {
                    $this->allocateKasbonToJasa($project, $v['amount']);
                }
            }
        });

        return redirect()->route('admin.projects.show', [$project, 'tab' => 'kasbon'])
            ->with('success', 'Catatan kasbon berhasil diperbarui!');
    }

    public function destroy(Project $project, Kasbon $kasbon)
    {
        DB::transaction(function () use ($project, $kasbon) {
            if ($kasbon->status !== 'lunas') {
                if ($kasbon->fund_source === 'bahan') {
                    $this->rollbackKasbonFromBahan($project, $kasbon->amount);
                } else {
                    $this->rollbackKasbonFromJasa($project, $kasbon->amount);
                }
            }
            $kasbon->delete();
        });

        return redirect()->route('admin.projects.show', [$project, 'tab' => 'kasbon'])
            ->with('success', 'Kasbon dihapus & alokasi pemotongan anggaran dikembalikan.');
    }

    public function allocateKasbonToBahan(Project $project, int $amount): void
    {
        $remMoney = $amount;
        $materials = Material::whereHas('category', fn($q) => $q->where('project_id', $project->id))->get();
        foreach ($materials as $mat) {
            if ($remMoney <= 0) break;
            $availMoney = max(0, $mat->sisaDana());
            if ($availMoney <= 0) continue;
            $deductMoney = min($remMoney, $availMoney);
            $vol = $mat->unit_price > 0 ? round($deductMoney / $mat->unit_price, 4) : 0;
            $mat->increment('bahan_terpakai', $vol);
            $remMoney -= $deductMoney;
        }

        if ($remMoney > 0) {
            $firstMat = Material::whereHas('category', fn($q) => $q->where('project_id', $project->id))->first();
            if ($firstMat && $firstMat->unit_price > 0) {
                $vol = round($remMoney / $firstMat->unit_price, 4);
                $firstMat->increment('bahan_terpakai', $vol);
            }
        }
    }

    public function rollbackKasbonFromBahan(Project $project, int $amount): void
    {
        $remMoney = $amount;
        $materials = Material::whereHas('category', fn($q) => $q->where('project_id', $project->id))
            ->where('bahan_terpakai', '>', 0)
            ->get();

        foreach ($materials as $mat) {
            if ($remMoney <= 0) break;
            $usedMoney = (int) ($mat->bahan_terpakai * $mat->unit_price);
            if ($usedMoney <= 0) continue;
            $refundMoney = min($remMoney, $usedMoney);
            $vol = $mat->unit_price > 0 ? round($refundMoney / $mat->unit_price, 4) : 0;
            $mat->decrement('bahan_terpakai', min($mat->bahan_terpakai, $vol));
            $remMoney -= $refundMoney;
        }
    }

    public function allocateKasbonToJasa(Project $project, int $amount): void
    {
        $remMoney = $amount;
        $workItems = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))
            ->get()
            ->filter(fn($wi) => $wi->sisaDana() > 0);

        foreach ($workItems as $wi) {
            if ($remMoney <= 0) break;
            $avail = $wi->sisaDana();
            $deduct = min($remMoney, $avail);
            $wi->increment('jasa_terpakai', $deduct);
            $remMoney -= $deduct;
        }

        if ($remMoney > 0) {
            $firstItem = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))->first();
            if ($firstItem) {
                $firstItem->increment('jasa_terpakai', $remMoney);
            }
        }
    }

    public function rollbackKasbonFromJasa(Project $project, int $amount): void
    {
        $remMoney = $amount;
        $workItems = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $project->id))
            ->where('jasa_terpakai', '>', 0)
            ->get();

        foreach ($workItems as $wi) {
            if ($remMoney <= 0) break;
            $refund = min($remMoney, $wi->jasa_terpakai);
            $wi->decrement('jasa_terpakai', $refund);
            $remMoney -= $refund;
        }
    }

    public function storePayment(Request $request, Project $project, Kasbon $kasbon)
    {
        $sisa = $kasbon->sisaKasbon();
        $v = $request->validate([
            'payment_date' => 'required|date',
            'amount'       => 'required|integer|min:1000|max:' . max(1000, $sisa),
            'notes'        => 'nullable|string|max:255',
        ]);

        KasbonPayment::create([
            'kasbon_id'    => $kasbon->id,
            'payment_date' => $v['payment_date'],
            'amount'       => $v['amount'],
            'notes'        => $v['notes'] ?? 'Pembayaran Tunai / Manual',
        ]);

        $kasbon->updateStatus();

        return redirect()->route('admin.projects.show', [$project, 'tab' => 'kasbon'])
            ->with('success', 'Pembayaran kasbon sebesar Rp ' . number_format($v['amount']) . ' berhasil dicatat!');
    }

    public function destroyPayment(Project $project, Kasbon $kasbon, KasbonPayment $payment)
    {
        $payment->delete();
        $kasbon->updateStatus();

        return redirect()->route('admin.projects.show', [$project, 'tab' => 'kasbon'])
            ->with('success', 'Riwayat pembayaran kasbon berhasil dihapus!');
    }
}

