{{-- ══════════════════════ MODALS: BAHAN (MATERIAL) ══════════════════════ --}}

{{-- Modal: Tambah Bahan (Material) --}}
<div x-data="{ open: false, categoryId: 0, volume: 1, unitPrice: 0 }" x-show="open"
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
                    <span>Total Estimasi:</span>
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
<div x-data="{ open: false, mat: { id: 0, category_id: 0, name: '', unit: '', volume: 0, unit_price: 0, status_pembelian: 'belum_beli', bahan_terpakai: 0, catatan: '' } }" x-show="open"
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
                    <span>Total Estimasi:</span>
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
