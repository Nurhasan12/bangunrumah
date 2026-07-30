{{-- ══════════════════════ MODALS: BAHAN (MATERIAL) ══════════════════════ --}}

{{-- Modal: Tambah Bahan (Material) --}}
<div x-data="{ open: false, categoryId: 0, volume: 1, unitPrice: 0, profitPerUnit: 0 }" x-show="open"
    @open-modal.window="if ($event.detail === 'add-material-modal') open = true"
    @add-material-category.window="categoryId = $event.detail.id" @close-modal.window="open = false"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50 to-teal-50">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="package-plus" class="w-4 h-4 text-emerald-600"></i>
                Tambah Bahan / Material
            </h3>
            <button @click="open = false"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form action="{{ route('admin.projects.materials.store', $project) }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kategori Pekerjaan *</label>
                <select name="category_id" required x-model="categoryId"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="">-- Pilih Kategori Pekerjaan --</option>
                    @foreach ($project->workCategories as $cat)
                        <option value="{{ $cat->id }}">
                            {{ $cat->name }} ({{ $cat->floorLabel() }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Sub-Pekerjaan / Item Pekerjaan (Opsional)</label>
                <select name="work_item_id"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                    <option value="">-- Pilih Sub-Pekerjaan (Misal: Fondasi, Sloof, Kolom) --</option>
                    @foreach ($project->workCategories as $cat)
                        @foreach ($cat->workItems as $wi)
                            <option value="{{ $wi->id }}" x-show="categoryId == {{ $cat->id }} || !categoryId">
                                {{ $cat->name }} ➔ {{ $wi->name }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Bahan *</label>
                <input type="text" name="name" required placeholder="Contoh: Semen Tiga Roda 50kg"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold">
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Satuan *</label>
                    <input type="text" name="unit" required placeholder="Sak, m3, btg"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Volume *</label>
                    <input type="number" name="volume" x-model.number="volume" required step="0.01" min="0"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Harga/Satuan *</label>
                    <input type="number" name="unit_price" x-model.number="unitPrice" required min="0"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Total Anggaran Bahan (Rp)</label>
                <div
                    class="w-full rounded-xl border border-emerald-200 bg-emerald-50/60 px-3.5 py-2 text-xs font-extrabold text-emerald-800 flex items-center justify-between shadow-2xs">
                    <span>Total Estimasi RAB:</span>
                    <span>Rp <span x-text="new Intl.NumberFormat('id-ID').format((volume || 0) * (unitPrice || 0))">0</span></span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status Pembelian *</label>
                    <select name="status_pembelian" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="belum_beli">Belum Beli</option>
                        <option value="sebagian">Sebagian</option>
                        <option value="lengkap">Lengkap</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Uang Terpakai (Rp)</label>
                    <input type="number" name="bahan_terpakai" min="0" value="0" placeholder="0"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan (Opsional)</label>
                <textarea name="catatan" rows="2" placeholder="Catatan supplier, merek, dll..."
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 resize-none"></textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Bahan
                </button>
                <button type="button" @click="open = false"
                    class="px-5 py-2.5 text-xs text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Edit Bahan (Material) --}}
<div x-data="{ open: false, mat: { id: 0, category_id: 0, work_item_id: null, name: '', unit: '', volume: 0, unit_price: 0, profit_per_unit: 0, status_pembelian: 'belum_beli', bahan_terpakai: 0, catatan: '' } }" x-show="open"
    @open-modal.window="if ($event.detail === 'edit-material-modal') open = true"
    @edit-material.window="mat = $event.detail" @close-modal.window="open = false"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-amber-50 to-orange-50">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="pencil" class="w-4 h-4 text-amber-600"></i>
                Edit Bahan / Material
            </h3>
            <button @click="open = false"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form :action="`/admin/projects/{{ $project->id }}/materials/${mat.id}`" method="POST"
            class="p-6 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kategori Pekerjaan *</label>
                <select name="category_id" required x-init="$watch('mat', v => $el.value = v.category_id)"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white">
                    @foreach ($project->workCategories as $cat)
                        <option value="{{ $cat->id }}">
                            {{ $cat->name }} ({{ $cat->floorLabel() }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Sub-Pekerjaan / Item Pekerjaan (Opsional)</label>
                <select name="work_item_id" x-init="$watch('mat', v => $el.value = v.work_item_id || '')"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white">
                    <option value="">-- Pilih Sub-Pekerjaan (Misal: Fondasi, Sloof, Kolom) --</option>
                    @foreach ($project->workCategories as $cat)
                        @foreach ($cat->workItems as $wi)
                            <option value="{{ $wi->id }}">
                                {{ $cat->name }} ➔ {{ $wi->name }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Bahan *</label>
                <input type="text" name="name" :value="mat.name" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 font-bold">
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Satuan *</label>
                    <input type="text" name="unit" :value="mat.unit" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Volume *</label>
                    <input type="number" name="volume" x-model.number="mat.volume" required step="0.01"
                        min="0"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 font-bold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Harga/Satuan *</label>
                    <input type="number" name="unit_price" x-model.number="mat.unit_price" required min="0"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 font-bold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Total Anggaran Bahan (Rp)</label>
                <div
                    class="w-full rounded-xl border border-amber-200 bg-amber-50/60 px-3.5 py-2 text-xs font-extrabold text-amber-900 flex items-center justify-between shadow-2xs">
                    <span>Total Estimasi RAB:</span>
                    <span>Rp <span x-text="new Intl.NumberFormat('id-ID').format((mat.volume || 0) * (mat.unit_price || 0))">0</span></span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status Pembelian *</label>
                    <select name="status_pembelian" required x-init="$watch('mat', v => $el.value = v.status_pembelian)"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white">
                        <option value="belum_beli">Belum Beli</option>
                        <option value="sebagian">Sebagian</option>
                        <option value="lengkap">Lengkap</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Uang Terpakai (Rp)</label>
                    <input type="number" name="bahan_terpakai" :value="mat.bahan_terpakai" step="0.01"
                        min="0"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 font-bold">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan (Opsional)</label>
                <textarea name="catatan" rows="2" x-text="mat.catatan"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 resize-none"></textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-xs py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Perubahan
                </button>
                <button type="button" @click="open = false"
                    class="px-5 py-2.5 text-xs text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Kelola Kategori Pembelian --}}
<div x-data="{ open: false, editingCategory: null, editName: '' }" x-show="open"
    @open-modal.window="if ($event.detail === 'manage-purchase-categories-modal') open = true"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-slate-200 overflow-hidden max-h-[85vh] flex flex-col"
        @click.stop>
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50 to-teal-50 shrink-0">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="tags" class="w-4 h-4 text-emerald-600"></i>
                    Kelola Kategori Pembelian Bahan
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Tambah & edit kategori pengeluaran bahan untuk memudahkan
                    tracking</p>
            </div>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="p-6 overflow-y-auto space-y-5 flex-1">
            {{-- Form Tambah Kategori --}}
            <form action="{{ route('admin.projects.purchase-categories.store', $project) }}" method="POST"
                class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                @csrf
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">+ Tambah Kategori
                    Baru</label>
                <div class="flex gap-2">
                    <input type="text" name="name" required
                        placeholder="Contoh: Semen & Pasir, Besi, Cat, Alat Kerja..."
                        class="flex-1 rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-4 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1 shrink-0">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Simpan
                    </button>
                </div>
            </form>

            {{-- List Kategori Terdaftar --}}
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Daftar Kategori
                        Pembelian:</span>
                    @if ($project->purchaseCategories->isEmpty())
                        <form action="{{ route('admin.projects.purchase-categories.seed-defaults', $project) }}"
                            method="POST">
                            @csrf
                            <button type="submit"
                                class="text-[11px] bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold px-2.5 py-1 rounded-lg border border-emerald-200 transition-all">
                                ⚡ Isi Kategori Standar
                            </button>
                        </form>
                    @endif
                </div>

                @if ($project->purchaseCategories->isEmpty())
                    <div class="text-center py-6 border border-dashed border-slate-200 rounded-xl">
                        <p class="text-xs text-slate-400">Belum ada kategori pembelian untuk proyek ini.</p>
                        <p class="text-[11px] text-slate-400 mt-1">Klik tombol <strong>"⚡ Isi Kategori
                                Standar"</strong> di atas untuk membuat kategori default secara otomatis.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden bg-white">
                        @foreach ($project->purchaseCategories as $cat)
                            <div class="p-3 flex items-center justify-between hover:bg-slate-50/80 transition-all">
                                <template x-if="editingCategory !== {{ $cat->id }}">
                                    <div class="flex items-center justify-between w-full">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            <span class="text-xs font-bold text-slate-800">{{ $cat->name }}</span>
                                            <span
                                                class="text-[10px] text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full font-medium">
                                                {{ $cat->purchases()->count() }} Transaksi
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <button type="button"
                                                @click="editingCategory = {{ $cat->id }}; editName = '{{ addslashes($cat->name) }}'"
                                                class="text-slate-400 hover:text-amber-600 p-1.5 rounded-lg hover:bg-amber-50 transition-all"
                                                title="Edit Nama Kategori">
                                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            </button>
                                            <form
                                                action="{{ route('admin.projects.purchase-categories.destroy', [$project, $cat]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus kategori {{ addslashes($cat->name) }}? Catatan transaksi tidak akan dihapus (hanya kategori di-reset).')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="text-slate-400 hover:text-rose-600 p-1.5 rounded-lg hover:bg-rose-50 transition-all"
                                                    title="Hapus Kategori">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="editingCategory === {{ $cat->id }}">
                                    <form
                                        action="{{ route('admin.projects.purchase-categories.update', [$project, $cat]) }}"
                                        method="POST" class="flex items-center gap-2 w-full">
                                        @csrf @method('PUT')
                                        <input type="text" name="name" x-model="editName" required
                                            class="flex-1 rounded-lg border border-amber-300 px-2.5 py-1 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-amber-500 focus:outline-none">
                                        <button type="submit"
                                            class="bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs px-3 py-1 rounded-lg transition-all">
                                            Simpan
                                        </button>
                                        <button type="button" @click="editingCategory = null"
                                            class="text-slate-400 hover:text-slate-600 px-2 py-1 text-xs font-semibold">
                                            Batal
                                        </button>
                                    </form>
                                </template>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end">
            <button type="button" @click="open = false"
                class="px-5 py-2 text-xs font-bold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">
                Selesai
            </button>
        </div>
    </div>
</div>

{{-- Modal: Rekap Audit Profit Margin Material --}}
<div x-data="{ open: false }" x-show="open"
    @open-modal.window="if ($event.detail === 'manage-profit-materials-modal') open = true"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden max-h-[85vh] flex flex-col"
        @click.stop>
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-purple-900 via-indigo-900 to-slate-900 text-white shrink-0">
            <div>
                <div class="inline-flex items-center gap-1 bg-purple-500/30 text-purple-300 text-[10px] font-extrabold uppercase px-2 py-0.5 rounded border border-purple-400/30 mb-1">
                    🔒 Internal Confidential
                </div>
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <i data-lucide="coins" class="w-4 h-4 text-purple-400"></i>
                    Rekapitulasi Profit Margin Pengadaan Material
                </h3>
                <p class="text-xs text-purple-200 mt-0.5">Daftar rincian keuntungan margin per satuan bahan pada proyek {{ $project->name }}</p>
            </div>
            <button @click="open = false" type="button"
                class="text-purple-300 hover:text-white p-1.5 rounded-lg hover:bg-purple-800/50 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        @php
            $profitableMaterials = $project->workCategories->flatMap->materials->filter(fn($m) => $m->profit_per_unit > 0);
            $grandTotalProfit = $profitableMaterials->sum(fn($m) => $m->totalProfit());
        @endphp

        <div class="p-6 overflow-y-auto space-y-4 flex-1">
            <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-purple-900 uppercase block">Total Akumulasi Profit Material Proyek</span>
                    <span class="text-[10px] text-purple-700">Dihitung dari {{ $profitableMaterials->count() }} item bahan yang disetting margin profit</span>
                </div>
                <div class="text-right">
                    <span class="text-lg font-black text-purple-950 block">Rp {{ number_format($grandTotalProfit) }}</span>
                </div>
            </div>

            @if ($profitableMaterials->isEmpty())
                <div class="text-center py-10 border border-dashed border-slate-200 rounded-xl">
                    <i data-lucide="coins" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                    <p class="text-xs font-semibold text-slate-600">Belum ada profit margin yang diset pada bahan proyek ini.</p>
                    <p class="text-[11px] text-slate-400 mt-1">Anda dapat mengisi field <strong>"Profit / Margin per Satuan"</strong> saat menambah/edit bahan.</p>
                </div>
            @else
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="bg-slate-100 text-slate-700 font-bold border-b border-slate-200 uppercase text-[10px]">
                                <th class="text-left py-2.5 px-3">Nama Bahan</th>
                                <th class="text-left py-2.5 px-3">Kategori / Sub-Item</th>
                                <th class="text-center py-2.5 px-3">Volume</th>
                                <th class="text-right py-2.5 px-3">Profit / Satuan</th>
                                <th class="text-right py-2.5 px-3">Total Profit Item</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @foreach ($profitableMaterials as $m)
                                <tr class="hover:bg-purple-50/40">
                                    <td class="py-2.5 px-3 font-bold text-slate-900">
                                        {{ $m->name }}
                                    </td>
                                    <td class="py-2.5 px-3 text-slate-600">
                                        {{ $m->category ? $m->category->name : '-' }}
                                        @if($m->workItem)
                                            <span class="text-[10px] text-indigo-600 font-semibold block">➔ {{ $m->workItem->name }}</span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3 text-center text-slate-700">
                                        {{ number_format($m->volume, 2) }} {{ $m->unit }}
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-bold text-purple-700">
                                        Rp {{ number_format($m->profit_per_unit) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-black text-purple-950">
                                        Rp {{ number_format($m->totalProfit()) }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="bg-purple-100/70 font-black text-purple-950 border-t-2 border-purple-300">
                                <td colspan="4" class="py-3 px-3 text-right uppercase text-[11px]">
                                    TOTAL MARGIN PROFIT MATERIAL:
                                </td>
                                <td class="py-3 px-3 text-right text-sm">
                                    Rp {{ number_format($grandTotalProfit) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end">
            <button type="button" @click="open = false"
                class="px-5 py-2 text-xs font-bold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">
                Tutup
            </button>
        </div>
    </div>
</div>

