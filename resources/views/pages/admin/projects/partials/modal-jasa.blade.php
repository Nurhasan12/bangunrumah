{{-- ══════════════════════ MODALS: JASA / WORK CATEGORIES & WORK ITEMS ══════════════════════ --}}

{{-- Modal: Tambah Kategori Jasa --}}
<div x-data="{ open: false }" x-show="open" @open-modal.window="if ($event.detail === 'add-category-jasa') open = true"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-4 h-4 text-primary-600"></i>
                Tambah Kategori Pekerjaan Baru
            </h3>
            <button @click="open = false"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form action="{{ route('admin.projects.categories.store', $project) }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kode Kategori (Opsional)</label>
                <input type="text" name="kode" placeholder="Contoh: A, B, C / 01, 02"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Kategori Pekerjaan *</label>
                <input type="text" name="name" required
                    placeholder="Contoh: Pekerjaan Persiapan, Pasangan Dinding"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition font-bold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Lantai / Bagian *</label>
                <select name="floor" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition bg-white">
                    <option value="umum">Umum</option>
                    <option value="halaman">Halaman</option>
                    <option value="garasi">Garasi</option>
                    <option value="lantai_1">Lantai 1</option>
                    <option value="lantai_2">Lantai 2</option>
                    <option value="lantai_3">Lantai 3</option>
                    <option value="finishing">Finishing</option>
                </select>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="button" @click="open = false"
                    class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">Batal</button>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold shadow-sm transition">Simpan
                    Kategori</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Edit Kategori Jasa --}}
<div x-data="{ open: false, cat: { id: 0, kode: '', name: '', floor: 'lantai_1' } }" x-show="open" @open-modal.window="if ($event.detail === 'edit-category-jasa') open = true"
    @edit-category.window="cat = $event.detail" @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="edit-3" class="w-4 h-4 text-primary-600"></i>
                Edit Kategori Pekerjaan
            </h3>
            <button @click="open = false"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form :action="`/admin/projects/{{ $project->id }}/categories/${cat.id}`" method="POST" class="p-6 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kode Kategori</label>
                <input type="text" name="kode" :value="cat.kode" placeholder="Contoh: A, B, C"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 font-bold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Kategori *</label>
                <input type="text" name="name" :value="cat.name" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 font-bold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Lantai / Bagian *</label>
                <select name="floor" required x-init="$watch('cat', v => $el.value = v.floor)"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                    <option value="umum">Umum</option>
                    <option value="halaman">Halaman</option>
                    <option value="garasi">Garasi</option>
                    <option value="lantai_1">Lantai 1</option>
                    <option value="lantai_2">Lantai 2</option>
                    <option value="lantai_3">Lantai 3</option>
                    <option value="finishing">Finishing</option>
                </select>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="button" @click="open = false"
                    class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">Batal</button>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold shadow-sm transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Tambah Pekerjaan (Work Item) --}}
<div x-data="{ open: false, catId: 0, catName: '' }" x-show="open" @open-modal.window="if ($event.detail === 'add-workitem-modal') open = true"
    @add-workitem-category.window="catId = $event.detail.id || $event.detail.catId; catName = $event.detail.name || $event.detail.catName"
    @add-work-item.window="catId = $event.detail.id || $event.detail.catId; catName = $event.detail.name || $event.detail.catName"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-4 h-4 text-primary-600"></i>
                    Tambah Pekerjaan
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Kategori: <span class="font-semibold text-primary-600"
                        x-text="catName"></span></p>
            </div>
            <button @click="open = false"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form action="{{ route('admin.projects.work-items.store', $project) }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="work_category_id" :value="catId">
            <input type="hidden" name="category_id" :value="catId">
            <input type="hidden" name="status" value="belum_mulai">
            <input type="hidden" name="progress_percent" value="0">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Pekerjaan *</label>
                <input type="text" name="name" required
                    placeholder="Contoh: Pekerjaan Fondasi / Pasang Bata Merah"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 font-bold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Budget Jasa (Upah) Rp *</label>
                <input type="number" name="budget_jasa" value="0" min="0" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 font-bold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status Kesepakatan RAB</label>
                <select name="rab_status"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white font-medium">
                    <option value="rab_awal">Standard RAB (Awal)</option>
                    <option value="belum_dianggarkan">⏳ Belum Dianggarkan</option>
                    <option value="pekerjaan_tambahan">➕ Pekerjaan Tambahan (Addendum)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan Status (Opsional)</label>
                <input type="text" name="rab_note" placeholder="Contoh: Dikerjakan dulu atas instruksi owner"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="button" @click="open = false"
                    class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">Batal</button>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold shadow-sm transition">Simpan
                    Pekerjaan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Edit Pekerjaan (Work Item) --}}
<div x-data="{ open: false, item: { id: 0, name: '', budget_jasa: 0, progress: 0, progress_percent: 0, rab_status: 'rab_awal', rab_note: '' } }" x-show="open"
    @open-modal.window="if ($event.detail === 'edit-workitem-modal') open = true"
    @edit-workitem.window="item = $event.detail" @edit-work-item.window="item = $event.detail"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="edit-3" class="w-4 h-4 text-primary-600"></i>
                Edit Item Pekerjaan
            </h3>
            <button @click="open = false"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form :action="`/admin/projects/{{ $project->id }}/work-items/${item.id}`" method="POST"
            class="p-6 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Pekerjaan *</label>
                <input type="text" name="name" :value="item.name" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 font-bold">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Budget Jasa (Upah) Rp *</label>
                    <input type="number" name="budget_jasa" :value="item.budget_jasa" min="0" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 font-bold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Progress Lapangan (%) *</label>
                    <input type="number" step="0.1" min="0" max="100" name="progress_percent"
                        :value="item.progress_percent ?? item.progress ?? 0" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 font-bold">
                    <input type="hidden" name="progress" :value="item.progress_percent ?? item.progress ?? 0">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status Kesepakatan RAB</label>
                <select name="rab_status" x-init="$watch('item', v => $el.value = v.rab_status || 'rab_awal')"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white font-medium">
                    <option value="rab_awal">RAB Awal</option>
                    <option value="belum_dianggarkan">Belum Dianggarkan di RAB</option>
                    <option value="pekerjaan_tambahan">Pekerjaan Tambahan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan Status (Opsional)</label>
                <input type="text" name="rab_note" :value="item.rab_note || ''"
                    placeholder="Contoh: Dikerjakan dulu atas instruksi owner"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="button" @click="open = false"
                    class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">Batal</button>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold shadow-sm transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Update Progress Lapangan Only --}}
<div x-data="{ open: false, item: { id: 0, name: '', progress_percent: 0, catatan: '' } }" x-show="open"
    @open-modal.window="if ($event.detail === 'update-progress-modal') open = true"
    @update-progress-item.window="item = $event.detail; if(window.lucide) setTimeout(() => lucide.createIcons(), 50)" @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="percent" class="w-4 h-4 text-emerald-600"></i>
                    Update Progress Lapangan
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5" x-text="item.name"></p>
            </div>
            <button @click="open = false"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form :action="`/admin/projects/{{ $project->id }}/work-items/${item.id}/update-progress`" method="POST" class="p-6 space-y-4">
            @csrf @method('PUT')
            
            <div class="bg-emerald-50/70 border border-emerald-200/80 p-3.5 rounded-xl space-y-2">
                <div class="flex items-center justify-between">
                    <label class="text-xs font-bold text-emerald-900">Progress Lapangan (%)</label>
                    <span class="text-sm font-black text-emerald-700" x-text="`${item.progress_percent || 0}%`"></span>
                </div>
                <input type="range" min="0" max="100" step="1" x-model.number="item.progress_percent"
                    class="w-full h-2 bg-emerald-200 rounded-lg appearance-none cursor-pointer accent-emerald-600">
                <div class="flex justify-between text-[10px] text-emerald-700 font-medium">
                    <span>0% (Belum Mulai)</span>
                    <span>50% (Proses)</span>
                    <span>100% (Selesai)</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Input Persentase Manual (%)</label>
                <input type="number" step="0.1" min="0" max="100" name="progress_percent" x-model.number="item.progress_percent" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan Progress (Opsional)</label>
                <input type="text" name="catatan" x-model="item.catatan"
                    placeholder="Contoh: Pengecoran sudah selesai 80%"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="button" @click="open = false"
                    class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">Batal</button>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition flex items-center justify-center gap-1.5">
                    <i data-lucide="check-circle" class="w-4 h-4"></i> Simpan Progress
                </button>
            </div>
        </form>
    </div>
</div>
