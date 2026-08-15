<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialPurchase;
use App\Models\MaterialPurchaseAllocation;
use App\Models\Project;
use App\Models\ProjectDisbursement;
use App\Models\PurchaseCategory;
use App\Models\WorkCategory;
use App\Models\WorkItem;
use Illuminate\Http\Request;

class ProjectApiController extends Controller
{
    // ── PROYEK ─────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user && method_exists($user, 'isMandor') && $user->isMandor()) {
            $projects = $user->assignedProjects()->get();
        } else {
            $projects = Project::latest()->get();
        }

        $formatted = $projects->map(function ($p) {
            return $this->formatProject($p);
        });

        return response()->json(['success' => true, 'data' => $formatted]);
    }

    public function show($id)
    {
        $p = Project::find($id);
        if (!$p) {
            return response()->json(['success' => false, 'message' => 'Proyek tidak ditemukan'], 404);
        }

        return response()->json(['success' => true, 'data' => $this->formatProject($p)]);
    }

    public function showPublic($code)
    {
        $p = Project::where('public_code', strtoupper(trim($code)))->first();
        if (!$p) {
            return response()->json(['success' => false, 'message' => 'Kode proyek tidak ditemukan'], 404);
        }

        return response()->json(['success' => true, 'data' => $this->formatProject($p)]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'client_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'target_end_date' => 'nullable|date',
            'budget_jasa' => 'nullable|numeric',
            'budget_bahan' => 'nullable|numeric',
            'total_budget_estimate' => 'nullable|numeric',
            'description' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $project = Project::create([
            'name' => $validated['name'],
            'client_name' => $validated['client_name'],
            'location' => $validated['location'],
            'start_date' => $validated['start_date'] ?? now(),
            'target_end_date' => $validated['target_end_date'] ?? null,
            'budget_jasa' => $validated['budget_jasa'] ?? 0,
            'budget_bahan' => $validated['budget_bahan'] ?? 0,
            'total_budget_estimate' => $validated['total_budget_estimate'] ?? 0,
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? 'persiapan',
            'created_by' => $request->user() ? $request->user()->id : 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Proyek berhasil dibuat',
            'data' => $this->formatProject($project),
        ]);
    }

    public function update(Request $request, $id)
    {
        $project = Project::find($id);
        if (!$project) {
            return response()->json(['success' => false, 'message' => 'Proyek tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'client_name' => 'sometimes|string|max:255',
            'location' => 'sometimes|string|max:255',
            'start_date' => 'nullable|date',
            'target_end_date' => 'nullable|date',
            'budget_jasa' => 'nullable|numeric',
            'budget_bahan' => 'nullable|numeric',
            'total_budget_estimate' => 'nullable|numeric',
            'status' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $project->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Proyek berhasil diperbarui',
            'data' => $this->formatProject($project),
        ]);
    }

    public function destroy($id)
    {
        $project = Project::find($id);
        if (!$project) {
            return response()->json(['success' => false, 'message' => 'Proyek tidak ditemukan'], 404);
        }

        $project->delete();

        return response()->json(['success' => true, 'message' => 'Proyek berhasil dihapus']);
    }

    // ── KATEGORI PEKERJAAN (JASA) ──────────────────────────────────────────
    public function getCategories($projectId)
    {
        $cats = WorkCategory::where('project_id', $projectId)->orderBy('sort_order')->get();
        $formatted = $cats->map(fn($c) => [
            'id' => (string) $c->id,
            'project_id' => (string) $c->project_id,
            'kode' => $c->kode,
            'name' => $c->name,
            'floor' => $c->floor ?? 'lantai_1',
            'sort_order' => (int) $c->sort_order,
        ]);

        return response()->json(['success' => true, 'data' => $formatted]);
    }

    public function storeCategory(Request $request, $projectId)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'floor' => 'nullable|string',
        ]);

        $cat = WorkCategory::create([
            'project_id' => $projectId,
            'name' => $validated['name'],
            'floor' => $validated['floor'] ?? 'lantai_1',
            'sort_order' => WorkCategory::where('project_id', $projectId)->count() + 1,
        ]);

        return response()->json(['success' => true, 'data' => [
            'id' => (string) $cat->id,
            'project_id' => (string) $cat->project_id,
            'name' => $cat->name,
            'floor' => $cat->floor,
            'sort_order' => (int) $cat->sort_order,
        ]]);
    }

    // ── WORK ITEMS (JASA) ──────────────────────────────────────────────────
    public function getWorkItems($projectId)
    {
        $items = WorkItem::whereHas('category', fn($q) => $q->where('project_id', $projectId))
            ->orderBy('sort_order')
            ->get();

        $formatted = $items->map(fn($w) => [
            'id' => (string) $w->id,
            'category_id' => (string) $w->category_id,
            'project_id' => (string) $projectId,
            'name' => $w->name,
            'budget_jasa' => (float) $w->budget_jasa,
            'status' => $w->status,
            'progress_percent' => (int) $w->progress_percent,
            'detail_tahapan' => $w->detail_tahapan,
            'jasa_terpakai' => (float) $w->jasa_terpakai,
            'rab_status' => $w->rab_status ?? 'rab_awal',
            'rab_note' => $w->rab_note,
            'sort_order' => (int) $w->sort_order,
        ]);

        return response()->json(['success' => true, 'data' => $formatted]);
    }

    public function storeWorkItem(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required',
            'name' => 'required|string|max:255',
            'budget_jasa' => 'nullable|numeric',
            'status' => 'nullable|string',
            'progress_percent' => 'nullable|integer',
            'detail_tahapan' => 'nullable|string',
        ]);

        $budget = $validated['budget_jasa'] ?? 0;
        $progress = $validated['progress_percent'] ?? 0;
        $jasaTerpakai = round(($progress / 100) * $budget);

        $item = WorkItem::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'budget_jasa' => $budget,
            'status' => $validated['status'] ?? 'belum_mulai',
            'progress_percent' => $progress,
            'detail_tahapan' => $validated['detail_tahapan'] ?? null,
            'jasa_terpakai' => $jasaTerpakai,
            'sort_order' => WorkItem::where('category_id', $validated['category_id'])->count() + 1,
        ]);

        return response()->json(['success' => true, 'data' => [
            'id' => (string) $item->id,
            'category_id' => (string) $item->category_id,
            'name' => $item->name,
            'budget_jasa' => (float) $item->budget_jasa,
            'status' => $item->status,
            'progress_percent' => (int) $item->progress_percent,
            'detail_tahapan' => $item->detail_tahapan,
            'jasa_terpakai' => (float) $item->jasa_terpakai,
        ]]);
    }

    public function updateWorkItem(Request $request, $id)
    {
        $item = WorkItem::find($id);
        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Item tidak ditemukan'], 404);
        }

        $progress = $request->input('progress_percent', $item->progress_percent);
        $status = $request->input('status', $item->status);
        $detail = $request->input('detail_tahapan', $item->detail_tahapan);
        $budget = $request->input('budget_jasa', $item->budget_jasa);
        $jasaTerpakai = $request->has('jasa_terpakai') ? $request->input('jasa_terpakai') : $item->jasa_terpakai;

        $item->update([
            'progress_percent' => $progress,
            'status' => $status,
            'detail_tahapan' => $detail,
            'budget_jasa' => $budget,
            'jasa_terpakai' => $jasaTerpakai,
        ]);

        return response()->json(['success' => true, 'data' => [
            'id' => (string) $item->id,
            'category_id' => (string) $item->category_id,
            'jasa_terpakai' => (float) $item.jasa_terpakai,
        ]]);
    }

    public function destroyWorkItem($id)
    {
        $item = WorkItem::find($id);
        if ($item) $item->delete();
        return response()->json(['success' => true, 'message' => 'Item berhasil dihapus']);
    }

    // ── MATERIAL (BAHAN) ───────────────────────────────────────────────────
    public function getMaterials($projectId)
    {
        $mats = Material::whereHas('category', fn($q) => $q->where('project_id', $projectId))->get();
        $formatted = $mats->map(fn($m) => [
            'id' => (string) $m->id,
            'category_id' => (string) $m->category_id,
            'name' => $m->name,
            'unit' => $m->unit,
            'volume' => (float) $m->volume,
            'unit_price' => (float) $m->unit_price,
            'status_pembelian' => $m->status_pembelian,
            'bahan_terpakai' => (float) $m->totalUangTerpakai(),
        ]);

        return response()->json(['success' => true, 'data' => $formatted]);
    }

    public function storeMaterial(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required',
            'name' => 'required|string|max:255',
            'unit' => 'nullable|string',
            'volume' => 'nullable|numeric',
            'unit_price' => 'nullable|numeric',
            'status_pembelian' => 'nullable|string',
        ]);

        $m = Material::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'unit' => $validated['unit'] ?? 'pcs',
            'volume' => $validated['volume'] ?? 1,
            'unit_price' => $validated['unit_price'] ?? 0,
            'status_pembelian' => $validated['status_pembelian'] ?? 'belum_beli',
            'bahan_terpakai' => 0,
        ]);

        return response()->json(['success' => true, 'data' => [
            'id' => (string) $m->id,
            'category_id' => (string) $m->category_id,
            'name' => $m->name,
            'unit' => $m->unit,
            'volume' => (float) $m->volume,
            'unit_price' => (float) $m->unit_price,
            'status_pembelian' => $m->status_pembelian,
            'bahan_terpakai' => (float) $m->totalUangTerpakai(),
        ]]);
    }

    public function updateMaterial(Request $request, $id)
    {
        $m = Material::find($id);
        if (!$m) {
            return response()->json(['success' => false, 'message' => 'Material tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'category_id' => 'sometimes',
            'name' => 'sometimes|string|max:255',
            'unit' => 'nullable|string',
            'volume' => 'nullable|numeric',
            'unit_price' => 'nullable|numeric',
            'status_pembelian' => 'nullable|string',
            'bahan_terpakai' => 'nullable|numeric',
        ]);

        $m->update($validated);

        return response()->json(['success' => true, 'data' => [
            'id' => (string) $m->id,
            'category_id' => (string) $m->category_id,
            'name' => $m->name,
            'unit' => $m->unit,
            'volume' => (float) $m->volume,
            'unit_price' => (float) $m->unit_price,
            'status_pembelian' => $m->status_pembelian,
            'bahan_terpakai' => (float) $m->totalUangTerpakai(),
        ]]);
    }

    public function destroyMaterial($id)
    {
        $m = Material::find($id);
        if ($m) $m->delete();
        return response()->json(['success' => true, 'message' => 'Material berhasil dihapus']);
    }

    // ── KATEGORI PEMBELIAN (PURCHASE CATEGORIES) ─────────────────────────
    public function getPurchaseCategories($projectId)
    {
        $project = Project::find($projectId);
        if (!$project) {
            return response()->json(['success' => false, 'message' => 'Proyek tidak ditemukan'], 404);
        }

        $cats = $project->purchaseCategories()->get();
        if ($cats->isEmpty()) {
            $defaults = [
                'Semen', 'Bata Hebel', 'Pasir', 'Batu / Koral', 'Besi',
                'Pipa', 'Kelistrikan', 'Alat Kerja & Operasional',
                'Transportasi', 'Konsumsi', 'Administrasi / Perizinan', 'Tip', 'Lain-lain'
            ];
            foreach ($defaults as $catName) {
                $project->purchaseCategories()->firstOrCreate(['name' => $catName]);
            }
            $cats = $project->purchaseCategories()->get();
        }

        $formatted = $cats->map(fn($c) => [
            'id' => (string) $c->id,
            'project_id' => (string) $c->project_id,
            'name' => $c->name,
            'color' => $c->color,
        ]);

        return response()->json(['success' => true, 'data' => $formatted]);
    }

    public function storePurchaseCategory(Request $request, $projectId)
    {
        $project = Project::find($projectId);
        if (!$project) {
            return response()->json(['success' => false, 'message' => 'Proyek tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:50',
        ]);

        $c = $project->purchaseCategories()->firstOrCreate([
            'name' => trim($validated['name']),
        ], [
            'color' => $validated['color'] ?? null,
        ]);

        return response()->json(['success' => true, 'data' => [
            'id' => (string) $c->id,
            'project_id' => (string) $c->project_id,
            'name' => $c->name,
            'color' => $c->color,
        ]]);
    }

    // ── NOTA BELANJA (MATERIAL PURCHASES) ──────────────────────────────────
    public function getPurchases($projectId)
    {
        $purchases = MaterialPurchase::with('category')
            ->where('project_id', $projectId)
            ->latest('purchase_date')
            ->latest('id')
            ->get();

        $formatted = $purchases->map(function ($p) {
            $amount = $p->total_price_with_profit > 0 ? $p->total_price_with_profit : $p->total_price;
            return [
                'id' => (string) $p->id,
                'project_id' => (string) $p->project_id,
                'item_name' => $p->item_name ?: 'Pembelian Material',
                'purchase_category_id' => $p->purchase_category_id ? (string) $p->purchase_category_id : null,
                'category_name' => $p->category ? $p->category->name : 'Semen',
                'date' => $p->purchase_date ? $p->purchase_date->format('Y-m-d') : ($p->created_at ? $p->created_at->format('Y-m-d') : null),
                'unit_price' => (float) ($p->unit_price ?: $amount),
                'quantity' => (float) ($p->quantity ?: 1),
                'satuan' => $p->satuan ?: 'pcs',
                'total_amount' => (float) $amount,
                'purpose' => $p->purpose ?: '',
                'store_name' => $p->toko ?: '',
                'notes' => $p->purpose ?: $p->item_name,
                'invoice_no' => $p->item_name,
                'allocation_mode' => $p->allocation_mode ?: 'otomatis',
            ];
        });

        return response()->json(['success' => true, 'data' => $formatted]);
    }

    public function storePurchase(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required',
            'item_name' => 'required|string|max:255',
            'category_name' => 'nullable|string',
            'purchase_date' => 'nullable|date',
            'date' => 'nullable|date',
            'unit_price' => 'required|numeric',
            'quantity' => 'required|numeric',
            'satuan' => 'nullable|string',
            'unit' => 'nullable|string',
            'purpose' => 'nullable|string',
            'notes' => 'nullable|string',
            'store_name' => 'nullable|string',
            'toko' => 'nullable|string',
            'allocation_mode' => 'nullable|string',
            'manual_allocations' => 'nullable|array',
        ]);

        $unitPrice = (float) $validated['unit_price'];
        $quantity = (float) $validated['quantity'];
        $totalPrice = $unitPrice * $quantity;
        $purchaseDate = $validated['purchase_date'] ?? ($validated['date'] ?? now());

        $catName = $validated['category_name'] ?? 'Semen';
        $pCategory = PurchaseCategory::where('project_id', $validated['project_id'])
            ->where('name', $catName)
            ->first();

        if (!$pCategory) {
            $pCategory = PurchaseCategory::create([
                'project_id' => $validated['project_id'],
                'name' => $catName,
            ]);
        }

        $p = MaterialPurchase::create([
            'project_id' => $validated['project_id'],
            'purchase_category_id' => $pCategory->id,
            'item_name' => $validated['item_name'],
            'purchase_date' => $purchaseDate,
            'unit_price' => $unitPrice,
            'quantity' => $quantity,
            'total_price' => $totalPrice,
            'total_price_with_profit' => $totalPrice,
            'satuan' => $validated['satuan'] ?? ($validated['unit'] ?? 'pcs'),
            'toko' => $validated['toko'] ?? ($validated['store_name'] ?? null),
            'purpose' => $validated['purpose'] ?? ($validated['notes'] ?? null),
            'allocation_mode' => $validated['allocation_mode'] ?? 'otomatis',
            'created_by' => $request->user() ? $request->user()->id : 1,
        ]);

        $project = Project::find($validated['project_id']);
        if ($project) {
            $mode = $validated['allocation_mode'] ?? 'otomatis';
            $manuals = $validated['manual_allocations'] ?? [];
            $this->allocatePurchaseToMaterials($p, $project, $mode, $manuals);
        }

        return response()->json(['success' => true, 'data' => [
            'id' => (string) $p->id,
            'project_id' => (string) $p->project_id,
            'item_name' => $p->item_name,
            'purchase_category_id' => (string) $p->purchase_category_id,
            'category_name' => $pCategory ? $pCategory->name : 'Semen',
            'date' => $p->purchase_date ? $p->purchase_date->format('Y-m-d') : null,
            'unit_price' => (float) $p->unit_price,
            'quantity' => (float) $p->quantity,
            'satuan' => $p->satuan,
            'total_amount' => (float) $p->total_price,
            'purpose' => $p->purpose,
            'store_name' => $p->toko,
        ]]);
    }

    private function allocatePurchaseToMaterials(MaterialPurchase $purchase, Project $project, string $mode, ?array $manualAllocations = []): void
    {
        $manualAllocations = $manualAllocations ?? [];
        $totalToAllocate = $purchase->total_price;

        if ($mode === 'manual') {
            foreach ($manualAllocations as $materialId => $amount) {
                $amount = (int) $amount;
                if ($amount <= 0) continue;

                $mat = Material::find($materialId);
                if (!$mat) continue;

                $vol = $mat->unit_price > 0 ? round($amount / $mat->unit_price, 4) : 0;

                MaterialPurchaseAllocation::create([
                    'material_purchase_id' => $purchase->id,
                    'material_id'          => $mat->id,
                    'amount'               => $amount,
                    'volume_allocated'     => $vol,
                ]);

                $mat->increment('bahan_terpakai', $vol);
            }
        } else {
            // Mode Otomatis (FIFO over project materials)
            $materials = Material::whereHas('category', fn($q) => $q->where('project_id', $project->id))->get();
            $remMoney = $totalToAllocate;

            foreach ($materials as $mat) {
                if ($remMoney <= 0) break;

                $availMoney = max(0, $mat->sisaDana());
                if ($availMoney <= 0) continue;

                $deductMoney = min($remMoney, $availMoney);
                $vol = $mat->unit_price > 0 ? round($deductMoney / $mat->unit_price, 4) : 0;

                MaterialPurchaseAllocation::create([
                    'material_purchase_id' => $purchase->id,
                    'material_id'          => $mat->id,
                    'amount'               => $deductMoney,
                    'volume_allocated'     => $vol,
                ]);

                $mat->increment('bahan_terpakai', $vol);
                $remMoney -= $deductMoney;
            }
        }
    }

    // ── PENCAIRAN DANA (DISBURSEMENTS) ─────────────────────────────────────
    public function getDisbursements($projectId)
    {
        $dis = ProjectDisbursement::where('project_id', $projectId)
            ->latest('disbursement_date')
            ->latest('id')
            ->get();

        $formatted = $dis->map(function ($d) {
            return [
                'id' => (string) $d->id,
                'project_id' => (string) $d->project_id,
                'date' => $d->disbursement_date ? $d->disbursement_date->format('Y-m-d') : ($d->created_at ? $d->created_at->format('Y-m-d') : null),
                'target_type' => $d->target_type ?? 'umum',
                'amount' => (float) $d->amount,
                'note' => $d->title ? "{$d->title} - {$d->notes}" : ($d->notes ?: 'Pencairan dana'),
            ];
        });

        return response()->json(['success' => true, 'data' => $formatted]);
    }

    public function storeDisbursement(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required',
            'amount' => 'required|numeric',
            'target_type' => 'nullable|string',
            'date' => 'nullable|date',
            'note' => 'nullable|string',
        ]);

        $d = ProjectDisbursement::create([
            'project_id' => $validated['project_id'],
            'amount' => $validated['amount'],
            'target_type' => $validated['target_type'] ?? 'umum',
            'title' => 'Termin Cair',
            'disbursement_date' => $validated['date'] ?? now(),
            'notes' => $validated['note'] ?? 'Pencairan dana',
            'created_by' => $request->user() ? $request->user()->id : 1,
        ]);

        return response()->json(['success' => true, 'data' => [
            'id' => (string) $d->id,
            'project_id' => (string) $d->project_id,
            'date' => $d->disbursement_date ? $d->disbursement_date->format('Y-m-d') : null,
            'target_type' => $d->target_type,
            'amount' => (float) $d->amount,
            'note' => $d->notes,
        ]]);
    }

    // ── HELPER FORMAT ──────────────────────────────────────────────────────
    private function formatProject(Project $p)
    {
        return [
            'id' => (string) $p->id,
            'name' => $p->name,
            'client_name' => $p->client_name,
            'location' => $p->location,
            'start_date' => $p->start_date ? $p->start_date->format('Y-m-d') : null,
            'target_end_date' => $p->target_end_date ? $p->target_end_date->format('Y-m-d') : null,
            'status' => $p->status,
            'public_code' => $p->public_code,
            'budget_jasa' => (float) $p->budget_jasa,
            'budget_bahan' => (float) $p->budget_bahan,
            'total_budget_estimate' => (float) ($p->total_budget_estimate ?: ($p->budget_jasa + $p->budget_bahan)),
            'description' => $p->description,
            'totalDanaCair' => (float) $p->totalDanaCair(),
            'totalJasaTerpakai' => (float) $p->totalJasaTerpakai(),
            'totalBahanTerpakai' => (float) $p->totalBahanTerpakai(),
            'sisaKasTangan' => (float) $p->sisaKasTangan(),
            'overallProgress' => (int) $p->overallProgress(),
            'activeWorkersCount' => (int) $p->projectWorkers()->where('is_active', true)->count(),
        ];
    }
}
