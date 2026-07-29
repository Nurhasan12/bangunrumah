{{-- ══════════════════════ MODALS: PENCAIRAN DANA & PRIVE MANDOR ══════════════════════ --}}

{{-- Modal: Catat Pencairan Dana (Termin) --}}
<div x-data="{
    open: false,
    title: '',
    disbursementDate: '{{ today()->toDateString() }}',
    amount: 0,
    targetType: 'umum',
    workCategoryId: '',
    notes: '',
    fmt(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    }
}" x-show="open"
    @open-modal.window="if ($event.detail === 'add-disbursement-modal') open = true"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-slate-200 overflow-hidden" @click.stop>
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-primary-50 to-indigo-50">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="wallet-cards" class="w-4.5 h-4.5 text-primary-600"></i>
                    Catat Pencairan Dana (Termin Klien)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Pencairan uang masuk dari Owner ke kas proyek</p>
            </div>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('admin.projects.disbursements.store', $project) }}" method="POST"
            class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Judul / Nama Termin *</label>
                <input type="text" name="title" x-model="title" required
                    placeholder="Contoh: DP 30% atau Termin 1"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-primary-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Cair *</label>
                    <input type="date" name="disbursement_date" x-model="disbursementDate" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nominal Dana Cair (Rp) *</label>
                    <input type="number" name="amount" x-model.number="amount" required min="1"
                        placeholder="50000000"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-emerald-600 focus:ring-2 focus:ring-primary-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Peruntukan Target *</label>
                    <select name="target_type" x-model="targetType" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-primary-500">
                        <option value="umum">⚪ Kas Umum Proyek</option>
                        <option value="jasa">🔵 Target Jasa / Upah</option>
                        <option value="bahan">🟢 Target Bahan / Material</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori (Opsional)</label>
                    <select name="work_category_id" x-model="workCategoryId"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-primary-500">
                        <option value="">-- Semua Kategori --</option>
                        @foreach ($project->workCategories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->floorLabel() }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan / No. Referensi
                    Transfer</label>
                <input type="text" name="notes" x-model="notes"
                    placeholder="Contoh: Transfer via Mandiri a.n Pak Diki"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-primary-500">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                <button type="button" @click="open = false"
                    class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-all">Batal</button>
                <button type="submit"
                    class="bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Pencairan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Edit Pencairan Dana (Termin) --}}
<div x-data="{
    open: false,
    disbursementId: 0,
    title: '',
    disbursementDate: '',
    amount: 0,
    targetType: 'umum',
    workCategoryId: '',
    notes: ''
}" x-show="open"
    @open-modal.window="if ($event.detail === 'edit-disbursement-modal') open = true"
    @edit-disbursement.window="
        disbursementId = $event.detail.id;
        title = $event.detail.title;
        disbursementDate = $event.detail.disbursement_date;
        amount = $event.detail.amount;
        targetType = $event.detail.target_type;
        workCategoryId = $event.detail.work_category_id;
        notes = $event.detail.notes;
        open = true;
    "
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-slate-200 overflow-hidden" @click.stop>
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-amber-50 to-orange-50">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="pencil" class="w-4.5 h-4.5 text-amber-600"></i>
                    Edit Pencairan Dana (Termin)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui catatan pencairan dana dari Klien</p>
            </div>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form :action="`/admin/projects/{{ $project->id }}/disbursements/${disbursementId}`" method="POST"
            class="p-6 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Judul / Nama Termin *</label>
                <input type="text" name="title" x-model="title" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Cair *</label>
                    <input type="date" name="disbursement_date" x-model="disbursementDate" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nominal Dana Cair (Rp) *</label>
                    <input type="number" name="amount" x-model.number="amount" required min="1"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-emerald-600 focus:ring-2 focus:ring-amber-400">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Peruntukan Target *</label>
                    <select name="target_type" x-model="targetType" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                        <option value="umum">⚪ Kas Umum Proyek</option>
                        <option value="jasa">🔵 Target Jasa / Upah</option>
                        <option value="bahan">🟢 Target Bahan / Material</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori (Opsional)</label>
                    <select name="work_category_id" x-model="workCategoryId"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                        <option value="">-- Semua Kategori --</option>
                        @foreach ($project->workCategories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->floorLabel() }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan / No. Referensi
                    Transfer</label>
                <input type="text" name="notes" x-model="notes"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                <button type="button" @click="open = false"
                    class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-all">Batal</button>
                <button type="submit"
                    class="bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Catat Penarikan Profit (Prive Mandor) --}}
<div x-data="{ open: false }" x-show="open"
    @open-modal.window="if ($event.detail === 'add-prive-modal') open = true" @close-modal.window="open = false"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="coins" class="w-4 h-4 text-purple-600"></i>
                Catat Penarikan Profit / Prive Mandor
            </h3>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('admin.projects.prive.store', $project) }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Sumber Pemotongan *</label>
                <select name="fund_source" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-purple-500 bg-white">
                    <option value="jasa">🔵 Duit Jasa (Prive Mandor dari Margin Jasa)</option>
                    <option value="bahan">🟢 Duit Bahan (Prive Mandor dari Anggaran Bahan)</option>
                </select>
                <p class="text-[10px] text-slate-400 mt-1">
                    * Penarikan ini akan mengurangi Sisa Kas Tangan dan memotong sisa margin profit yang bersangkutan.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Penarikan *</label>
                    <input type="date" name="date" value="{{ today()->toDateString() }}" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nominal (Rp) *</label>
                    <input type="number" name="amount" required min="1" placeholder="Contoh: 1000000"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-purple-700 focus:ring-2 focus:ring-purple-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan / Keperluan (Opsional)</label>
                <input type="text" name="notes"
                    placeholder="Contoh: Tarik profit termin 1 untuk kebutuhan kantor"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-purple-500">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                <button type="button" @click="open = false"
                    class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-all">Batal</button>
                <button type="submit"
                    class="bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Penarikan Profit
                </button>
            </div>
        </form>
    </div>
</div>
