{{-- ══════════════════════ MODALS: BAHAN (MATERIAL) ══════════════════════ --}}

{{-- Modal: Tambah Bahan (Material) --}}
<div x-data="{ open: false, categoryId: 0, volume: 1, unitPrice: 0, profitPerUnit: 0, uangTerpakaiRp: 0 }" x-show="open"
    @open-modal.window="if ($event.detail === 'add-material-modal') { open = true; uangTerpakaiRp = 0; }"
    @add-material-category.window="categoryId = $event.detail.id" @close-modal.window="open = false"
    @keydown.escape.window="open = false" class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4"
    x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col"
        @click.stop>
        {{-- Header --}}
        <div
            class="px-6 py-3.5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50 to-teal-50 shrink-0">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="package-plus" class="w-4 h-4 text-emerald-600"></i>
                Tambah Bahan / Material RAB
            </h3>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        {{-- Form Content --}}
        <form action="{{ route('admin.projects.materials.store', $project) }}" method="POST"
            class="p-6 space-y-3.5 overflow-y-auto">
            @csrf

            {{-- Row 1: Kategori & Sub-Pekerjaan --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori Pekerjaan *</label>
                    <select name="category_id" required x-model="categoryId"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">-- Pilih Kategori Pekerjaan --</option>
                        @foreach ($project->workCategories as $cat)
                            <option value="{{ $cat->id }}">
                                {{ $cat->name }} ({{ $cat->floorLabel() }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Sub-Pekerjaan / Item
                        (Opsional)</label>
                    <select name="work_item_id"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">-- Pilih Sub-Pekerjaan --</option>
                        @foreach ($project->workCategories as $cat)
                            @foreach ($cat->workItems as $wi)
                                <option value="{{ $wi->id }}"
                                    x-show="categoryId == {{ $cat->id }} || !categoryId">
                                    {{ $cat->name }} ➔ {{ $wi->name }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Row 2: Nama Bahan & Satuan --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Bahan Material *</label>
                    <input type="text" name="name" required placeholder="Contoh: Semen Tiga Roda 50kg"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Satuan *</label>
                    <input type="text" name="unit" required placeholder="Sak, m3, btg"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            {{-- Row 3: Volume & Harga Satuan --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Volume *</label>
                    <input type="number" name="volume" x-model.number="volume" required step="0.01" min="0"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Harga / Satuan Beli (Rp) *</label>
                    <input type="number" name="unit_price" x-model.number="unitPrice" required min="0"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold">
                </div>
            </div>

            {{-- Row 4: Estimasi Total RAB Box --}}
            <div
                class="rounded-xl border border-emerald-200 bg-emerald-50/70 px-4 py-2 text-xs font-extrabold text-emerald-900 flex items-center justify-between shadow-2xs">
                <span>Estimasi Total Anggaran Bahan (RAB):</span>
                <span class="text-sm font-black">Rp <span
                        x-text="new Intl.NumberFormat('id-ID').format((volume || 0) * (unitPrice || 0))">0</span></span>
            </div>

            {{-- Row 5: Status Pembelian & Uang Terpakai --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status Pembelian *</label>
                    <select name="status_pembelian" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="belum_beli">Belum Beli</option>
                        <option value="sebagian">Sebagian</option>
                        <option value="lengkap">Lengkap</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Uang Terpakai (Rp)</label>
                    <input type="number" name="uang_terpakai_rp" x-model.number="uangTerpakaiRp" min="0"
                        placeholder="0"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold">
                    <div class="text-[10px] text-emerald-700 font-semibold mt-1" x-show="unitPrice > 0">
                        ≈ <span x-text="((uangTerpakaiRp || 0) / unitPrice).toFixed(2)">0</span> terpakai dari volume
                        <span x-text="volume"></span>
                    </div>
                </div>
            </div>

            {{-- Row 6: Status RAB & Catatan Status --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status Kesepakatan RAB</label>
                    <select name="rab_status"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white font-medium">
                        <option value="rab_awal">Standard RAB (Awal)</option>
                        <option value="belum_dianggarkan">⏳ Belum Dianggarkan</option>
                        <option value="pekerjaan_tambahan">➕ Bahan Tambahan (Addendum)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Status (Opsional)</label>
                    <input type="text" name="rab_note" placeholder="Contoh: Dibelikan dulu persetujuan lisan"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            {{-- Row 7: Catatan Bahan --}}
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Tambahan (Opsional)</label>
                <input type="text" name="catatan" placeholder="Supplier, spesifikasi, merek, dll..."
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            {{-- Submit Buttons --}}
            <div class="flex gap-3 pt-3 border-t border-slate-100">
                <button type="submit"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Bahan
                </button>
                <button type="button" @click="open = false"
                    class="px-5 py-2.5 text-xs text-slate-500 rounded-xl hover:bg-slate-100 transition-all font-semibold">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Edit Bahan (Material) --}}
<div x-data="{ open: false, mat: { id: 0, category_id: 0, work_item_id: null, name: '', unit: '', volume: 0, unit_price: 0, profit_per_unit: 0, status_pembelian: 'belum_beli', bahan_terpakai: 0, catatan: '', rab_status: 'rab_awal', rab_note: '' }, uangTerpakaiRp: 0 }" x-show="open"
    @open-modal.window="if ($event.detail === 'edit-material-modal') open = true"
    @edit-material.window="
        mat = $event.detail;
        uangTerpakaiRp = Math.round((mat.bahan_terpakai || 0) * (mat.unit_price || 0));
    "
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col"
        @click.stop>
        {{-- Header --}}
        <div
            class="px-6 py-3.5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-amber-50 to-orange-50 shrink-0">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="pencil" class="w-4 h-4 text-amber-600"></i>
                Edit Bahan / Material RAB
            </h3>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        {{-- Form Content --}}
        <form :action="`/admin/projects/{{ $project->id }}/materials/${mat.id}`" method="POST"
            class="p-6 space-y-3.5 overflow-y-auto">
            @csrf @method('PUT')

            {{-- Row 1: Kategori & Sub-Pekerjaan --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori Pekerjaan *</label>
                    <select name="category_id" required x-init="$watch('mat', v => $el.value = v.category_id)"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white">
                        @foreach ($project->workCategories as $cat)
                            <option value="{{ $cat->id }}">
                                {{ $cat->name }} ({{ $cat->floorLabel() }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Sub-Pekerjaan / Item
                        (Opsional)</label>
                    <select name="work_item_id" x-init="$watch('mat', v => $el.value = v.work_item_id || '')"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white">
                        <option value="">-- Pilih Sub-Pekerjaan --</option>
                        @foreach ($project->workCategories as $cat)
                            @foreach ($cat->workItems as $wi)
                                <option value="{{ $wi->id }}">
                                    {{ $cat->name }} ➔ {{ $wi->name }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Row 2: Nama Bahan & Satuan --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Bahan Material *</label>
                    <input type="text" name="name" :value="mat.name" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 font-bold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Satuan *</label>
                    <input type="text" name="unit" :value="mat.unit" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>
            </div>

            {{-- Row 3: Volume & Harga Satuan --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Volume *</label>
                    <input type="number" name="volume" x-model.number="mat.volume" required step="0.01"
                        min="0"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 font-bold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Harga / Satuan Beli (Rp) *</label>
                    <input type="number" name="unit_price" x-model.number="mat.unit_price" required min="0"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 font-bold">
                </div>
            </div>

            {{-- Row 4: Estimasi Total RAB Box --}}
            <div
                class="rounded-xl border border-amber-200 bg-amber-50/70 px-4 py-2 text-xs font-extrabold text-amber-900 flex items-center justify-between shadow-2xs">
                <span>Estimasi Total Anggaran Bahan (RAB):</span>
                <span class="text-sm font-black">Rp <span
                        x-text="new Intl.NumberFormat('id-ID').format((mat.volume || 0) * (mat.unit_price || 0))">0</span></span>
            </div>

            {{-- Row 5: Status Pembelian & Uang Terpakai --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status Pembelian *</label>
                    <select name="status_pembelian" required x-init="$watch('mat', v => $el.value = v.status_pembelian)"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white">
                        <option value="belum_beli">Belum Beli</option>
                        <option value="sebagian">Sebagian</option>
                        <option value="lengkap">Lengkap</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Uang Terpakai (Rp)</label>
                    <input type="number" name="uang_terpakai_rp" x-model.number="uangTerpakaiRp" min="0"
                        placeholder="0"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 font-bold">
                    <div class="text-[10px] text-amber-800 font-semibold mt-1" x-show="mat.unit_price > 0">
                        ≈ <span x-text="((uangTerpakaiRp || 0) / mat.unit_price).toFixed(2)">0</span> <span
                            x-text="mat.unit"></span> terpakai dari volume <span x-text="mat.volume"></span>
                    </div>
                </div>
            </div>

            {{-- Row 6: Status RAB & Catatan Status --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status Kesepakatan RAB</label>
                    <select name="rab_status" x-init="$watch('mat', v => $el.value = v.rab_status || 'rab_awal')"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white font-medium">
                        <option value="rab_awal">Standard RAB (Awal)</option>
                        <option value="belum_dianggarkan">⏳ Belum Dianggarkan</option>
                        <option value="pekerjaan_tambahan">➕ Bahan Tambahan (Addendum)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Status (Opsional)</label>
                    <input type="text" name="rab_note" :value="mat.rab_note || ''"
                        placeholder="Contoh: Dibelikan dulu persetujuan lisan"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>
            </div>

            {{-- Row 7: Catatan Bahan --}}
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Tambahan (Opsional)</label>
                <input type="text" name="catatan" :value="mat.catatan || ''"
                    placeholder="Supplier, spesifikasi, merek, dll..."
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400">
            </div>

            {{-- Submit Buttons --}}
            <div class="flex gap-3 pt-3 border-t border-slate-100">
                <button type="submit"
                    class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-xs py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Perubahan
                </button>
                <button type="button" @click="open = false"
                    class="px-5 py-2.5 text-xs text-slate-500 rounded-xl hover:bg-slate-100 transition-all font-semibold">Batal</button>
            </div>
        </form>
    </div>
</div>
