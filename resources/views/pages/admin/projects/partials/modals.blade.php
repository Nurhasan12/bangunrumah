{{-- ══════════════════════ MODALS & DIALOGS ══════════════════════ --}}
@php
    $allWorkers = $allWorkers ?? \App\Models\Worker::where('is_active', true)->get();
@endphp

{{-- Global Modal: Assign Pekerja --}}
<div x-data="{ open: false, tab: 'existing' }" x-show="open"
    @open-modal.window="if ($event.detail === 'add-worker-proj') open = true" @close-modal.window="open = false"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4 text-primary-600"></i>
                Tambah / Assign Pekerja ke Proyek
            </h3>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        {{-- Sub-tab selector inside modal --}}
        <div class="px-6 pt-3 flex border-b border-slate-100 gap-4 text-xs font-semibold">
            <button type="button" @click="tab='existing'"
                :class="tab === 'existing' ? 'text-primary-600 border-b-2 border-primary-600 pb-2' : 'text-slate-400 pb-2'">Pilih
                Dari Master</button>
            <button type="button" @click="tab='new'"
                :class="tab === 'new' ? 'text-primary-600 border-b-2 border-primary-600 pb-2' : 'text-slate-400 pb-2'">+
                Buat Pekerja Baru</button>
        </div>

        <form action="{{ route('admin.projects.workers.add', $project) }}" method="POST"
            class="p-6 space-y-4">
            @csrf

            <div x-show="tab==='existing'" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih Pekerja *</label>
                    <select name="worker_id"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                        <option value="">-- Pilih Pekerja Terdaftar --</option>
                        @foreach ($allWorkers as $w)
                            <option value="{{ $w->id }}">
                                {{ $w->name }} ({{ $w->jabatanLabel() }} — Rp
                                {{ number_format($w->daily_rate) }}/hari)
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div x-show="tab==='new'" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap Pekerja Baru
                        *</label>
                    <input type="text" name="new_worker_name"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
                        placeholder="Nama tukang / laden">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jabatan *</label>
                        <select name="jabatan"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                            <option value="tukang">Tukang</option>
                            <option value="kepala_tukang">Kepala Tukang</option>
                            <option value="laden">Laden</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Upah/Hari (Rp) *</label>
                        <input type="number" name="daily_rate" min="0" value="150000"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nomor HP</label>
                    <input type="text" name="phone"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
                        placeholder="08xx-xxxx-xxxx">
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-xs py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan & Assign Pekerja
                </button>
                <button type="button" @click="open = false"
                    class="px-5 py-2.5 text-xs text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Global Modal: Catat Kasbon Baru --}}
<div x-data="{ open: false }" x-show="open"
    @open-modal.window="if ($event.detail === 'add-kasbon-modal') open = true" @close-modal.window="open = false"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="wallet" class="w-4 h-4 text-amber-500"></i>
                Catat Pinjaman / Kasbon Pekerja
            </h3>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form action="{{ route('admin.projects.kasbon.store', $project) }}" method="POST"
            class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pekerja *</label>
                <select name="worker_id" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                    <option value="">-- Pilih Pekerja --</option>
                    @foreach ($project->projectWorkers->where('is_active', true) as $pw)
                        @if ($pw->worker)
                            <option value="{{ $pw->worker->id }}">
                                {{ $pw->worker->name }} ({{ $pw->worker->jabatanLabel() }})
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Kasbon *</label>
                    <input type="date" name="date" value="{{ today()->toDateString() }}" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jumlah Kasbon (Rp) *</label>
                    <input type="number" name="amount" required min="100" placeholder="50000"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Sumber Dana Kasbon *</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer hover:bg-blue-50/50 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50/70 transition-all">
                        <input type="radio" name="fund_source" value="jasa" checked class="text-blue-600 focus:ring-blue-500">
                        <div class="text-xs">
                            <span class="font-bold text-slate-800 block">🔵 Duit Jasa</span>
                            <span class="text-[10px] text-slate-500">Memotong Anggaran Jasa</span>
                        </div>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer hover:bg-emerald-50/50 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50/70 transition-all">
                        <input type="radio" name="fund_source" value="bahan" class="text-emerald-600 focus:ring-emerald-500">
                        <div class="text-xs">
                            <span class="font-bold text-slate-800 block">🟢 Duit Bahan</span>
                            <span class="text-[10px] text-slate-500">Memotong Anggaran Bahan</span>
                        </div>
                    </label>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Keterangan / Alasan
                    (Opsional)</label>
                <input type="text" name="reason" placeholder="Contoh: Beli obat / Keperluan keluarga"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-semibold text-xs py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Kasbon
                </button>
                <button type="button" @click="open = false"
                    class="px-5 py-2.5 text-xs text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Global Modal: Import Excel RAB --}}
<div x-data="{ open: false }" x-show="open"
    @open-modal.window="if ($event.detail === 'import-excel-modal') open = true"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i>
                Import Excel RAB (`RAB+TRACK.xlsx`)
            </h3>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form action="{{ route('admin.projects.import-excel', $project) }}" method="POST"
            enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih File Excel (.xlsx / .xls)
                    *</label>
                <input type="file" name="excel_file" accept=".xlsx, .xls" required
                    class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-all border border-slate-200 rounded-xl">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                    <i data-lucide="upload" class="w-4 h-4"></i> Process Import
                </button>
                <button type="button" @click="open = false"
                    class="px-5 py-2.5 text-sm text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════ MODAL: TAMBAH KATEGORI JASA ══════════════════════ --}}
<div x-data="{ open: false }" x-show="open"
    @open-modal.window="if ($event.detail === 'add-category-jasa') open = true" @close-modal.window="open = false"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm border border-slate-200" @click.stop>
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-primary-50 to-indigo-50">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="folder-plus" class="w-4 h-4 text-primary-600"></i>
                Tambah Kategori Pekerjaan
            </h3>
            <button @click="open = false"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form action="{{ route('admin.projects.categories.store', $project) }}" method="POST"
            class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kode (opsional)</label>
                <input type="text" name="kode" placeholder="Contoh: A.1"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Kategori *</label>
                <input type="text" name="name" required placeholder="Contoh: Pekerjaan Pondasi"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Lantai / Bagian *</label>
                <select name="floor" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition bg-white">
                    <option value="lantai_1">Lantai 1</option>
                    <option value="lantai_2">Lantai 2</option>
                    <option value="umum">Umum / Finishing</option>
                </select>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                    class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm py-2.5 rounded-xl transition-all">
                    Simpan Kategori
                </button>
                <button type="button" @click="open = false"
                    class="px-4 py-2.5 text-sm text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════ MODAL: EDIT KATEGORI JASA ══════════════════════ --}}
<div x-data="{ open: false, cat: { id: 0, kode: '', name: '', floor: 'lantai_1' } }" x-show="open"
    @open-modal.window="if ($event.detail === 'edit-category-jasa') open = true"
    @edit-category.window="cat = $event.detail" @close-modal.window="open = false"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm border border-slate-200" @click.stop>
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-amber-50 to-orange-50">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="pencil" class="w-4 h-4 text-amber-600"></i>
                Edit Kategori Pekerjaan
            </h3>
            <button @click="open = false"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form :action="`/admin/projects/{{ $project->id }}/categories/${cat.id}`" method="POST"
            class="p-6 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kode (opsional)</label>
                <input type="text" name="kode" :value="cat.kode" placeholder="Contoh: A.1"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Kategori *</label>
                <input type="text" name="name" :value="cat.name" required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Lantai / Bagian *</label>
                <select name="floor" required x-init="$watch('cat', v => $el.value = v.floor)"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition bg-white">
                    <option value="lantai_1">Lantai 1</option>
                    <option value="lantai_2">Lantai 2</option>
                    <option value="umum">Umum / Finishing</option>
                </select>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                    class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm py-2.5 rounded-xl transition-all">
                    Simpan Perubahan
                </button>
                <button type="button" @click="open = false"
                    class="px-4 py-2.5 text-sm text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════ MODAL: TAMBAH PEKERJAAN (WORK ITEM) ══════════════════════ --}}
<div x-data="{ open: false, catId: 0, catName: '' }" x-show="open"
    @open-modal.window="if ($event.detail === 'add-workitem-modal') open = true"
    @add-workitem-category.window="catId = $event.detail.id; catName = $event.detail.name"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-primary-50 to-blue-50">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-4 h-4 text-primary-600"></i>
                    Tambah Pekerjaan
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Kategori: <span
                        class="font-semibold text-primary-600" x-text="catName"></span></p>
            </div>
            <button @click="open = false"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form action="{{ route('admin.projects.work-items.store', $project) }}" method="POST"
            class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="category_id" :value="catId">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Pekerjaan *</label>
                <input type="text" name="name" required placeholder="Contoh: Pasang Bata Ring Balok"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Dana Jasa (Rp) *</label>
                    <input type="number" name="budget_jasa" required value="0" min="0"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jasa Terpakai (Rp)</label>
                    <input type="number" name="jasa_terpakai" value="0" min="0"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status *</label>
                    <select name="status" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition bg-white">
                        <option value="belum_mulai">Belum Mulai</option>
                        <option value="proses">Sedang Proses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Progress (%)</label>
                    <input type="number" name="progress_percent" value="0" min="0" max="100"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan</label>
                <textarea name="catatan" rows="2" placeholder="Catatan tambahan..."
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition resize-none"></textarea>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                    class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm py-2.5 rounded-xl transition-all">
                    Simpan Pekerjaan
                </button>
                <button type="button" @click="open = false"
                    class="px-4 py-2.5 text-sm text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════ MODAL: EDIT PEKERJAAN (WORK ITEM) ══════════════════════ --}}
<div x-data="{ open: false, item: { id: 0, name: '', budget_jasa: 0, status: 'belum_mulai', progress_percent: 0, jasa_terpakai: 0, detail_tahapan: '', catatan: '' } }" x-show="open"
    @open-modal.window="if ($event.detail === 'edit-workitem-modal') open = true"
    @edit-workitem.window="item = $event.detail" @close-modal.window="open = false"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-amber-50 to-orange-50">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="pencil" class="w-4 h-4 text-amber-600"></i>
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
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Dana Jasa (Rp) *</label>
                    <input type="number" name="budget_jasa" :value="item.budget_jasa" required min="0"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jasa Terpakai (Rp)</label>
                    <input type="number" name="jasa_terpakai" :value="item.jasa_terpakai" min="0"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status *</label>
                    <select name="status" required x-init="$watch('item', v => $el.value = v.status)"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition bg-white">
                        <option value="belum_mulai">Belum Mulai</option>
                        <option value="proses">Sedang Proses</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Progress (%)</label>
                    <input type="number" name="progress_percent" :value="item.progress_percent" min="0"
                        max="100"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan</label>
                <textarea name="catatan" rows="2"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition resize-none"
                    x-text="item.catatan"></textarea>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                    class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm py-2.5 rounded-xl transition-all">
                    Simpan Perubahan
                </button>
                <button type="button" @click="open = false"
                    class="px-4 py-2.5 text-sm text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════ MODAL: PLOTTING PEMBAYARAN GAJI & ANGGARAN JASA ══════════════════════ --}}
<div x-data="{
    open: false,
    mode: 'otomatis',
    detailId: 0,
    payrollId: 0,
    workerName: '',
    netPay: 0,
    allocations: {},
    get totalAllocated() {
        return Object.values(this.allocations).reduce((sum, v) => sum + (parseInt(v) || 0), 0);
    },
    get sisaAlokasi() {
        return this.netPay - this.totalAllocated;
    },
    fmt(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    },
    autoPlot() {
        let rem = this.netPay;
        let newAlloc = {};
        @foreach($project->workCategories as $cat)
            @foreach($cat->workItems as $wi)
                if (rem > 0) {
                    let avail = {{ max(0, $wi->sisaDana()) }};
                    let alloc = Math.min(rem, avail);
                    newAlloc[{{ $wi->id }}] = alloc;
                    rem -= alloc;
                } else {
                    newAlloc[{{ $wi->id }}] = 0;
                }
            @endforeach
        @endforeach
        this.allocations = newAlloc;
    },
    resetAllocations() {
        this.allocations = {};
    }
}" x-show="open"
    @open-pay-modal.window="
        detailId = $event.detail.detailId;
        payrollId = $event.detail.payrollId;
        workerName = $event.detail.workerName;
        netPay = $event.detail.netPay;
        mode = 'otomatis';
        autoPlot();
        open = true;
    "
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col"
        @click.stop>
        {{-- Modal Header --}}
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50 to-teal-50 shrink-0">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="wallet" class="w-4.5 h-4.5 text-emerald-600"></i>
                    Bayarkan Gaji & Plotting Anggaran Jasa
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pekerja: <strong class="text-slate-800" x-text="workerName"></strong> • Net Gaji: <strong
                        class="text-emerald-700 font-extrabold" x-text="fmt(netPay)"></strong>
                </p>
            </div>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form :action="`/admin/projects/{{ $project->id }}/payroll/${payrollId}/details/${detailId}/status`"
            method="POST" class="flex flex-col overflow-hidden flex-1">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="dibayar">
            <input type="hidden" name="mode" :value="mode">

            <div class="p-6 overflow-y-auto space-y-5 flex-1">
                {{-- Mode Selector Cards --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Mode
                        Pemotongan Anggaran Jasa *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" @click="mode = 'otomatis'; autoPlot();"
                            :class="mode === 'otomatis' ?
                                'border-emerald-500 bg-emerald-50/70 text-emerald-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                            class="p-3.5 rounded-xl border text-left transition-all relative">
                            <div class="font-bold text-xs flex items-center justify-between">
                                <span>⚡ Potong Otomatis</span>
                                <span x-show="mode === 'otomatis'" class="text-emerald-600">✓</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                Memotong saldo anggaran yang masih tersedia secara berurutan.
                            </div>
                        </button>

                        <button type="button" @click="mode = 'manual'"
                            :class="mode === 'manual' ?
                                'border-primary-500 bg-primary-50/70 text-primary-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                            class="p-3.5 rounded-xl border text-left transition-all relative">
                            <div class="font-bold text-xs flex items-center justify-between">
                                <span>🎯 Plotting Manual</span>
                                <span x-show="mode === 'manual'" class="text-primary-600">✓</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                Pilih sendiri kategori & item pekerjaan yang mau dipotong nominalnya.
                            </div>
                        </button>
                    </div>
                </div>

                {{-- Manual Plotting Panel with Live Calculator --}}
                <div x-show="mode === 'manual'" class="space-y-4">
                    {{-- Live Calculator Stats Bar --}}
                    <div class="bg-slate-900 text-white rounded-2xl p-4 shadow-inner space-y-3">
                        <div class="flex items-center justify-between text-xs border-b border-slate-700 pb-2">
                            <span class="font-bold text-slate-300 flex items-center gap-1.5">
                                <i data-lucide="calculator" class="w-4 h-4 text-primary-400"></i>
                                Kalkulator Plotting Anggaran
                            </span>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="autoPlot()"
                                    class="text-[11px] bg-primary-600 hover:bg-primary-500 text-white px-2.5 py-1 rounded-lg font-semibold transition-all">
                                    ⚡ Auto Plot
                                </button>
                                <button type="button" @click="resetAllocations()"
                                    class="text-[11px] bg-slate-800 hover:bg-slate-700 text-slate-300 px-2 py-1 rounded-lg transition-all">
                                    ↺ Reset
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2 text-center text-xs">
                            <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Gaji Net Pekerja
                                </div>
                                <div class="font-black text-sm text-emerald-400 mt-0.5" x-text="fmt(netPay)">
                                </div>
                            </div>
                            <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Plotting
                                </div>
                                <div class="font-black text-sm text-blue-400 mt-0.5" x-text="fmt(totalAllocated)">
                                </div>
                            </div>
                            <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Sisa Alokasi</div>
                                <div class="font-black text-sm mt-0.5"
                                    :class="sisaAlokasi === 0 ? 'text-emerald-400' : (sisaAlokasi > 0 ? 'text-amber-400' :
                                        'text-rose-400')"
                                    x-text="fmt(sisaAlokasi)"></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs pt-1">
                            <div class="text-[11px] text-slate-300">Status Alokasi:</div>
                            <template x-if="sisaAlokasi === 0">
                                <span
                                    class="bg-emerald-500/20 text-emerald-300 font-extrabold px-2.5 py-0.5 rounded-full border border-emerald-500/40">
                                    ✓ Pas (Siap Dibayar)
                                </span>
                            </template>
                            <template x-if="sisaAlokasi > 0">
                                <span
                                    class="bg-amber-500/20 text-amber-300 font-bold px-2.5 py-0.5 rounded-full border border-amber-500/40">
                                    ⚠️ Masih Sisa <span x-text="fmt(sisaAlokasi)"></span> Belum Ter-plot
                                </span>
                            </template>
                            <template x-if="sisaAlokasi < 0">
                                <span
                                    class="bg-rose-500/20 text-rose-300 font-bold px-2.5 py-0.5 rounded-full border border-rose-500/40">
                                    ❌ Kelebihan <span x-text="fmt(Math.abs(sisaAlokasi))"></span>
                                </span>
                            </template>
                        </div>
                    </div>

                    {{-- Work Items Allocation List --}}
                    <div class="space-y-3">
                        <div class="text-xs font-bold text-slate-700 uppercase tracking-wider">Detail Pekerjaan
                            Proyek:</div>

                        @foreach ($project->workCategories as $cat)
                            <div class="bg-slate-50 rounded-xl border border-slate-200 p-3 space-y-2">
                                <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                                    <div class="flex items-center gap-2">
                                        @if ($cat->kode)
                                            <span
                                                class="text-[10px] font-bold text-primary-600 bg-primary-50 px-1.5 py-0.5 rounded border border-primary-200">{{ $cat->kode }}</span>
                                        @endif
                                        <span
                                            class="font-bold text-slate-700 text-xs">{{ $cat->name }}</span>
                                        <span
                                            class="text-[10px] text-slate-400 font-semibold bg-white px-1.5 py-0.5 rounded border border-slate-200">{{ $cat->floorLabel() }}</span>
                                    </div>
                                    <span class="text-[11px] text-slate-500">Available: <strong
                                            class="text-slate-700">Rp
                                            {{ number_format($cat->totalBudgetJasa() - $cat->totalJasaTerpakai()) }}</strong></span>
                                </div>

                                <div class="space-y-2 pt-1">
                                    @forelse($cat->workItems as $wi)
                                        @php $avail = $wi->sisaDana(); @endphp
                                        <div
                                            class="flex items-center justify-between gap-3 bg-white p-2.5 rounded-lg border border-slate-200">
                                            <div class="flex-1 min-w-0">
                                                <div class="font-semibold text-slate-800 text-xs truncate">
                                                    {{ $wi->name }}</div>
                                                <div class="text-[10px] text-slate-400">
                                                    Budget: Rp {{ number_format($wi->budget_jasa) }} • Sisa:
                                                    <strong
                                                        class="{{ $avail > 0 ? 'text-emerald-600' : 'text-slate-400' }}">Rp
                                                        {{ number_format($avail) }}</strong>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <span class="text-xs font-semibold text-slate-400">Rp</span>
                                                <input type="number"
                                                    :name="'allocations[' + {{ $wi->id }} + ']'"
                                                    x-model.number="allocations[{{ $wi->id }}]"
                                                    min="0" placeholder="0"
                                                    class="w-28 text-right rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-primary-500 focus:outline-none">
                                                <button type="button"
                                                    @click="allocations[{{ $wi->id }}] = Math.max(0, {{ $avail }})"
                                                    class="text-[10px] bg-slate-100 hover:bg-slate-200 text-slate-600 px-1.5 py-1 rounded font-bold transition-all"
                                                    title="Isi sisa anggaran">
                                                    Sisa
                                                </button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-[11px] text-slate-400 italic px-2">Tidak ada item
                                            pekerjaan</div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div
                class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                <div class="text-xs text-slate-500">
                    * Anggaran jasa akan terpotong secara otomatis & akurat.
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="open = false"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">
                        Batal
                    </button>
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                        <i data-lucide="check-circle" class="w-4 h-4"></i> Proses Bayar & Potong Jasa
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════ MODAL: PLOTTING BATCH BAYARKAN SEMUA ══════════════════════ --}}
<div x-data="{
    open: false,
    mode: 'otomatis',
    payrollId: 0,
    periodText: '',
    unpaidCount: 0,
    netPay: 0,
    allocations: {},
    get totalAllocated() {
        return Object.values(this.allocations).reduce((sum, v) => sum + (parseInt(v) || 0), 0);
    },
    get sisaAlokasi() {
        return this.netPay - this.totalAllocated;
    },
    fmt(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    },
    autoPlot() {
        let rem = this.netPay;
        let newAlloc = {};
        @foreach($project->workCategories as $cat)
            @foreach($cat->workItems as $wi)
                if (rem > 0) {
                    let avail = {{ max(0, $wi->sisaDana()) }};
                    let alloc = Math.min(rem, avail);
                    newAlloc[{{ $wi->id }}] = alloc;
                    rem -= alloc;
                } else {
                    newAlloc[{{ $wi->id }}] = 0;
                }
            @endforeach
        @endforeach
        this.allocations = newAlloc;
    },
    resetAllocations() {
        this.allocations = {};
    }
}" x-show="open"
    @open-pay-all-modal.window="
        payrollId = $event.detail.payrollId;
        periodText = $event.detail.periodText;
        unpaidCount = $event.detail.unpaidCount;
        netPay = $event.detail.netPay;
        mode = 'otomatis';
        autoPlot();
        open = true;
    "
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col"
        @click.stop>
        {{-- Modal Header --}}
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-600 to-teal-700 text-white shrink-0">
            <div>
                <h3 class="text-sm font-bold flex items-center gap-2">
                    <i data-lucide="check-check" class="w-4.5 h-4.5 text-emerald-200"></i>
                    Bayarkan Semua Pekerja (Batch Payroll)
                </h3>
                <p class="text-xs text-emerald-100 mt-0.5">
                    Periode: <strong x-text="periodText"></strong> • Belum Dibayar: <strong
                        x-text="unpaidCount + ' Pekerja'"></strong> • Total Net: <strong
                        class="text-white font-extrabold" x-text="fmt(netPay)"></strong>
                </p>
            </div>
            <button @click="open = false" type="button"
                class="text-emerald-200 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form :action="`/admin/projects/{{ $project->id }}/payroll/${payrollId}/pay-all`" method="POST"
            class="flex flex-col overflow-hidden flex-1">
            @csrf
            <input type="hidden" name="mode" :value="mode">

            <div class="p-6 overflow-y-auto space-y-5 flex-1">
                {{-- Mode Selector Cards --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Mode
                        Pemotongan Anggaran Jasa *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" @click="mode = 'otomatis'; autoPlot();"
                            :class="mode === 'otomatis' ?
                                'border-emerald-500 bg-emerald-50/70 text-emerald-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                            class="p-3.5 rounded-xl border text-left transition-all relative">
                            <div class="font-bold text-xs flex items-center justify-between">
                                <span>⚡ Potong Otomatis</span>
                                <span x-show="mode === 'otomatis'" class="text-emerald-600">✓</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                Memotong saldo anggaran yang tersedia secara otomatis untuk seluruh batch pekerja.
                            </div>
                        </button>

                        <button type="button" @click="mode = 'manual'"
                            :class="mode === 'manual' ?
                                'border-primary-500 bg-primary-50/70 text-primary-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                            class="p-3.5 rounded-xl border text-left transition-all relative">
                            <div class="font-bold text-xs flex items-center justify-between">
                                <span>🎯 Plotting Manual</span>
                                <span x-show="mode === 'manual'" class="text-primary-600">✓</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                Pilih sendiri kategori & item pekerjaan yang mau dipotong nominalnya untuk seluruh
                                batch.
                            </div>
                        </button>
                    </div>
                </div>

                {{-- Manual Plotting Panel with Live Calculator --}}
                <div x-show="mode === 'manual'" class="space-y-4">
                    {{-- Live Calculator Stats Bar --}}
                    <div class="bg-slate-900 text-white rounded-2xl p-4 shadow-inner space-y-3">
                        <div class="flex items-center justify-between text-xs border-b border-slate-700 pb-2">
                            <span class="font-bold text-slate-300 flex items-center gap-1.5">
                                <i data-lucide="calculator" class="w-4 h-4 text-primary-400"></i>
                                Kalkulator Plotting Batch Penggajian
                            </span>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="autoPlot()"
                                    class="text-[11px] bg-primary-600 hover:bg-primary-500 text-white px-2.5 py-1 rounded-lg font-semibold transition-all">
                                    ⚡ Auto Plot
                                </button>
                                <button type="button" @click="resetAllocations()"
                                    class="text-[11px] bg-slate-800 hover:bg-slate-700 text-slate-300 px-2 py-1 rounded-lg transition-all">
                                    ↺ Reset
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2 text-center text-xs">
                            <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Batch Gaji
                                </div>
                                <div class="font-black text-sm text-emerald-400 mt-0.5" x-text="fmt(netPay)">
                                </div>
                            </div>
                            <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Plotting
                                </div>
                                <div class="font-black text-sm text-blue-400 mt-0.5"
                                    x-text="fmt(totalAllocated)"></div>
                            </div>
                            <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Sisa Alokasi</div>
                                <div class="font-black text-sm mt-0.5"
                                    :class="sisaAlokasi === 0 ? 'text-emerald-400' : (sisaAlokasi > 0 ? 'text-amber-400' :
                                        'text-rose-400')"
                                    x-text="fmt(sisaAlokasi)"></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs pt-1">
                            <div class="text-[11px] text-slate-300">Status Alokasi:</div>
                            <template x-if="sisaAlokasi === 0">
                                <span
                                    class="bg-emerald-500/20 text-emerald-300 font-extrabold px-2.5 py-0.5 rounded-full border border-emerald-500/40">
                                    ✓ Pas (Siap Dibayar)
                                </span>
                            </template>
                            <template x-if="sisaAlokasi > 0">
                                <span
                                    class="bg-amber-500/20 text-amber-300 font-bold px-2.5 py-0.5 rounded-full border border-amber-500/40">
                                    ⚠️ Masih Sisa <span x-text="fmt(sisaAlokasi)"></span> Belum Ter-plot
                                </span>
                            </template>
                            <template x-if="sisaAlokasi < 0">
                                <span
                                    class="bg-rose-500/20 text-rose-300 font-bold px-2.5 py-0.5 rounded-full border border-rose-500/40">
                                    ❌ Kelebihan <span x-text="fmt(Math.abs(sisaAlokasi))"></span>
                                </span>
                            </template>
                        </div>
                    </div>

                    {{-- Work Items Allocation List --}}
                    <div class="space-y-3">
                        <div class="text-xs font-bold text-slate-700 uppercase tracking-wider">Detail Pekerjaan
                            Proyek:</div>

                        @foreach ($project->workCategories as $cat)
                            <div class="bg-slate-50 rounded-xl border border-slate-200 p-3 space-y-2">
                                <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                                    <div class="flex items-center gap-2">
                                        @if ($cat->kode)
                                            <span
                                                class="text-[10px] font-bold text-primary-600 bg-primary-50 px-1.5 py-0.5 rounded border border-primary-200">{{ $cat->kode }}</span>
                                        @endif
                                        <span
                                            class="font-bold text-slate-700 text-xs">{{ $cat->name }}</span>
                                        <span
                                            class="text-[10px] text-slate-400 font-semibold bg-white px-1.5 py-0.5 rounded border border-slate-200">{{ $cat->floorLabel() }}</span>
                                    </div>
                                    <span class="text-[11px] text-slate-500">Available: <strong
                                            class="text-slate-700">Rp
                                            {{ number_format($cat->totalBudgetJasa() - $cat->totalJasaTerpakai()) }}</strong></span>
                                </div>

                                <div class="space-y-2 pt-1">
                                    @forelse($cat->workItems as $wi)
                                        @php $avail = $wi->sisaDana(); @endphp
                                        <div
                                            class="flex items-center justify-between gap-3 bg-white p-2.5 rounded-lg border border-slate-200">
                                            <div class="flex-1 min-w-0">
                                                <div class="font-semibold text-slate-800 text-xs truncate">
                                                    {{ $wi->name }}</div>
                                                <div class="text-[10px] text-slate-400">
                                                    Budget: Rp {{ number_format($wi->budget_jasa) }} • Sisa:
                                                    <strong
                                                        class="{{ $avail > 0 ? 'text-emerald-600' : 'text-slate-400' }}">Rp
                                                        {{ number_format($avail) }}</strong>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <span class="text-xs font-semibold text-slate-400">Rp</span>
                                                <input type="number"
                                                    :name="'allocations[' + {{ $wi->id }} + ']'"
                                                    x-model.number="allocations[{{ $wi->id }}]"
                                                    min="0" placeholder="0"
                                                    class="w-28 text-right rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-primary-500 focus:outline-none">
                                                <button type="button"
                                                    @click="allocations[{{ $wi->id }}] = Math.max(0, {{ $avail }})"
                                                    class="text-[10px] bg-slate-100 hover:bg-slate-200 text-slate-600 px-1.5 py-1 rounded font-bold transition-all"
                                                    title="Isi sisa anggaran">
                                                    Sisa
                                                </button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-[11px] text-slate-400 italic px-2">Tidak ada item
                                            pekerjaan</div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div
                class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                <div class="text-xs text-slate-500">
                    * Seluruh <span x-text="unpaidCount"></span> pekerja yang belum dibayar akan ditandai LUNAS.
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="open = false"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">
                        Batal
                    </button>
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                        <i data-lucide="check-check" class="w-4 h-4"></i> Bayarkan Semua Pekerja
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

    {{-- ══════════════════════ MODAL: TAMBAH BAHAN (MATERIAL) ══════════════════════ --}}
    <div x-data="{ open: false, categoryId: 0 }" x-show="open"
        @open-modal.window="if ($event.detail === 'add-material-modal') open = true"
        @add-material-category.window="categoryId = $event.detail.id"
        @close-modal.window="open = false" @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50 to-teal-50">
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="package-plus" class="w-4 h-4 text-emerald-600"></i>
                    Tambah Bahan / Material
                </h3>
                <button @click="open = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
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
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Satuan *</label>
                        <input type="text" name="unit" required placeholder="Sak, m3, btg"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Volume *</label>
                        <input type="number" name="volume" required step="0.01" min="0" value="1"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Harga/Satuan *</label>
                        <input type="number" name="unit_price" required min="0" value="0"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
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
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Vol. Terpakai</label>
                        <input type="number" name="bahan_terpakai" step="0.01" min="0" value="0"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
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

    {{-- ══════════════════════ MODAL: EDIT BAHAN (MATERIAL) ══════════════════════ --}}
    <div x-data="{ open: false, mat: { id: 0, category_id: 0, name: '', unit: '', volume: 0, unit_price: 0, status_pembelian: 'belum_beli', bahan_terpakai: 0, catatan: '' } }" x-show="open"
        @open-modal.window="if ($event.detail === 'edit-material-modal') open = true"
        @edit-material.window="mat = $event.detail"
        @close-modal.window="open = false" @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-amber-50 to-orange-50">
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="pencil" class="w-4 h-4 text-amber-600"></i>
                    Edit Bahan / Material
                </h3>
                <button @click="open = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form :action="`/admin/projects/{{ $project->id }}/materials/${mat.id}`" method="POST" class="p-6 space-y-4">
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
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Satuan *</label>
                        <input type="text" name="unit" :value="mat.unit" required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Volume *</label>
                        <input type="number" name="volume" :value="mat.volume" required step="0.01" min="0"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Harga/Satuan *</label>
                        <input type="number" name="unit_price" :value="mat.unit_price" required min="0"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400">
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
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Vol. Terpakai</label>
                        <input type="number" name="bahan_terpakai" :value="mat.bahan_terpakai" step="0.01" min="0"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400">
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

    {{-- ══════════════════════ MODAL: KELOLA KATEGORI PEMBELIAN ══════════════════════ --}}
<div x-data="{ open: false, editingCategory: null, editName: '' }" x-show="open"
    @open-modal.window="if ($event.detail === 'manage-purchase-categories-modal') open = true"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-slate-200 overflow-hidden max-h-[85vh] flex flex-col" @click.stop>
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50 to-teal-50 shrink-0">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="tags" class="w-4 h-4 text-emerald-600"></i>
                    Kelola Kategori Pembelian Proyek
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Tambah & edit kategori pengeluaran bahan untuk memudahkan tracking</p>
            </div>
            <button @click="open = false" type="button" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="p-6 overflow-y-auto space-y-5 flex-1">
            {{-- Form Tambah Kategori --}}
            <form action="{{ route('admin.projects.purchase-categories.store', $project) }}" method="POST" class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                @csrf
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">+ Tambah Kategori Baru</label>
                <div class="flex gap-2">
                    <input type="text" name="name" required placeholder="Contoh: Semen & Pasir, Besi, Cat, Alat Kerja..."
                        class="flex-1 rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-4 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1 shrink-0">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Simpan
                    </button>
                </div>
            </form>

            {{-- List Kategori Terdaftar --}}
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Daftar Kategori Pembelian:</span>
                    @if ($project->purchaseCategories->isEmpty())
                        <form action="{{ route('admin.projects.purchase-categories.seed-defaults', $project) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-[11px] bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold px-2.5 py-1 rounded-lg border border-emerald-200 transition-all">
                                ⚡ Isi Kategori Standar
                            </button>
                        </form>
                    @endif
                </div>

                @if ($project->purchaseCategories->isEmpty())
                    <div class="text-center py-6 border border-dashed border-slate-200 rounded-xl">
                        <p class="text-xs text-slate-400">Belum ada kategori pembelian untuk proyek ini.</p>
                        <p class="text-[11px] text-slate-400 mt-1">Klik tombol <strong>"⚡ Isi Kategori Standar"</strong> di atas untuk membuat kategori default secara otomatis.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden bg-white">
                        @foreach ($project->purchaseCategories as $cat)
                            <div class="p-3 flex items-center justify-between gap-3 hover:bg-slate-50 transition-all">
                                <template x-if="editingCategory !== {{ $cat->id }}">
                                    <div class="flex items-center justify-between w-full">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            <span class="text-xs font-bold text-slate-800">{{ $cat->name }}</span>
                                            <span class="text-[10px] text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full font-medium">
                                                {{ $cat->purchases()->count() }} Transaksi
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <button type="button" @click="editingCategory = {{ $cat->id }}; editName = '{{ addslashes($cat->name) }}'"
                                                class="text-slate-400 hover:text-amber-600 p-1.5 rounded-lg hover:bg-amber-50 transition-all" title="Edit Nama Kategori">
                                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            </button>
                                            <form action="{{ route('admin.projects.purchase-categories.destroy', [$project, $cat]) }}" method="POST"
                                                onsubmit="return confirm('Hapus kategori {{ addslashes($cat->name) }}? Catatan transaksi tidak akan dihapus (hanya kategori di-reset).')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-slate-400 hover:text-rose-600 p-1.5 rounded-lg hover:bg-rose-50 transition-all" title="Hapus Kategori">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="editingCategory === {{ $cat->id }}">
                                    <form action="{{ route('admin.projects.purchase-categories.update', [$project, $cat]) }}" method="POST" class="flex items-center gap-2 w-full">
                                        @csrf @method('PUT')
                                        <input type="text" name="name" x-model="editName" required
                                            class="flex-1 rounded-lg border border-amber-300 px-2.5 py-1 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-amber-500 focus:outline-none">
                                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs px-3 py-1 rounded-lg transition-all">
                                            Simpan
                                        </button>
                                        <button type="button" @click="editingCategory = null" class="text-slate-400 hover:text-slate-600 px-2 py-1 text-xs font-semibold">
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
            <button type="button" @click="open = false" class="px-5 py-2 text-xs font-bold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">
                Selesai
            </button>
        </div>
    </div>
</div>

{{-- ══════════════════════ MODAL: CATAT PEMBELIAN BAHAN ══════════════════════ --}}
<div x-data="{
    open: false,
    purchaseCategoryId: '',
    itemName: '',
    purchaseDate: '{{ today()->toDateString() }}',
    unitPrice: 0,
    quantity: 1,
    purpose: '',
    mode: 'otomatis',
    allocations: {},
    get totalPrice() {
        return Math.round((parseFloat(this.unitPrice) || 0) * (parseFloat(this.quantity) || 0));
    },
    get totalAllocated() {
        return Object.values(this.allocations).reduce((sum, v) => sum + (parseInt(v) || 0), 0);
    },
    get sisaAlokasi() {
        return this.totalPrice - this.totalAllocated;
    },
    fmt(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    },
    autoPlot() {
        let rem = this.totalPrice;
        let newAlloc = {};
        @foreach($project->workCategories as $cat)
            @foreach($cat->materials as $m)
                if (rem > 0) {
                    let avail = {{ max(0, $m->sisaDana()) }};
                    let alloc = Math.min(rem, avail);
                    newAlloc[{{ $m->id }}] = alloc;
                    rem -= alloc;
                } else {
                    newAlloc[{{ $m->id }}] = 0;
                }
            @endforeach
        @endforeach
        this.allocations = newAlloc;
    },
    resetAllocations() {
        this.allocations = {};
    }
}" x-show="open"
    @open-modal.window="if ($event.detail === 'add-purchase-modal') { open = true; autoPlot(); }"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col"
        @click.stop>
        {{-- Modal Header --}}
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50 to-teal-50 shrink-0">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="shopping-cart" class="w-4.5 h-4.5 text-emerald-600"></i>
                    Catat Pembelian Bahan Material
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Total Pengeluaran: <strong class="text-emerald-700 font-extrabold" x-text="fmt(totalPrice)"></strong>
                </p>
            </div>
            <button @click="open = false" type="button" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('admin.projects.purchases.store', $project) }}" method="POST" class="flex flex-col overflow-hidden flex-1">
            @csrf
            <input type="hidden" name="allocation_mode" :value="mode">

            <div class="p-6 overflow-y-auto space-y-4 flex-1">
                {{-- Form Fields --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Bahan yang Dibeli *</label>
                        <input type="text" name="item_name" x-model="itemName" required placeholder="Contoh: Semen Tiga Roda"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Beli *</label>
                        <input type="date" name="purchase_date" x-model="purchaseDate" required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori Pembelian</label>
                        <select name="purchase_category_id" x-model="purchaseCategoryId"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500 bg-white font-medium">
                            <option value="">-- Tanpa Kategori --</option>
                            @foreach ($project->purchaseCategories as $cat)
                                <option value="{{ $cat->id }}">🏷️ {{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Keperluan / Catatan</label>
                        <input type="text" name="purpose" x-model="purpose" placeholder="Contoh: Untuk cor plat lantai 2"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Harga Satuan (Rp) *</label>
                        <input type="number" name="unit_price" x-model.number="unitPrice" @input="autoPlot()" required min="0" placeholder="75000"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah / Volume *</label>
                        <input type="number" name="quantity" x-model.number="quantity" @input="autoPlot()" required min="0.01" step="0.01" value="1"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Total Pembelian (Rp)</label>
                        <div class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-emerald-700" x-text="fmt(totalPrice)"></div>
                    </div>
                </div>

                {{-- Mode Selector Cards --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Mode Pemotongan Anggaran Bahan *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" @click="mode = 'otomatis'; autoPlot();"
                            :class="mode === 'otomatis' ? 'border-emerald-500 bg-emerald-50/70 text-emerald-900 shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                            class="p-3.5 rounded-xl border text-left transition-all relative">
                            <div class="font-bold text-xs flex items-center justify-between">
                                <span>⚡ Potong Otomatis</span>
                                <span x-show="mode === 'otomatis'" class="text-emerald-600">✓</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                Memotong sisa anggaran bahan RAB yang tersedia secara berurutan.
                            </div>
                        </button>

                        <button type="button" @click="mode = 'manual'"
                            :class="mode === 'manual' ? 'border-primary-500 bg-primary-50/70 text-primary-900 shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                            class="p-3.5 rounded-xl border text-left transition-all relative">
                            <div class="font-bold text-xs flex items-center justify-between">
                                <span>🎯 Plotting Manual</span>
                                <span x-show="mode === 'manual'" class="text-primary-600">✓</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                Pilih sendiri item bahan RAB yang mau dipotong nominalnya.
                            </div>
                        </button>
                    </div>
                </div>

                {{-- Manual Plotting Panel with Live Calculator --}}
                <div x-show="mode === 'manual'" class="space-y-4">
                    <div class="bg-slate-900 text-white rounded-2xl p-4 shadow-inner space-y-3">
                        <div class="flex items-center justify-between text-xs border-b border-slate-700 pb-2">
                            <span class="font-bold text-slate-300 flex items-center gap-1.5">
                                <i data-lucide="calculator" class="w-4 h-4 text-primary-400"></i>
                                Kalkulator Plotting Anggaran Bahan
                            </span>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="autoPlot()"
                                    class="text-[11px] bg-primary-600 hover:bg-primary-500 text-white px-2.5 py-1 rounded-lg font-semibold transition-all">
                                    ⚡ Auto Plot
                                </button>
                                <button type="button" @click="resetAllocations()"
                                    class="text-[11px] bg-slate-800 hover:bg-slate-700 text-slate-300 px-2 py-1 rounded-lg transition-all">
                                    ↺ Reset
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2 text-center text-xs">
                            <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Pembelian</div>
                                <div class="font-black text-sm text-emerald-400 mt-0.5" x-text="fmt(totalPrice)"></div>
                            </div>
                            <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Plotting</div>
                                <div class="font-black text-sm text-blue-400 mt-0.5" x-text="fmt(totalAllocated)"></div>
                            </div>
                            <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Sisa Alokasi</div>
                                <div class="font-black text-sm mt-0.5"
                                    :class="sisaAlokasi === 0 ? 'text-emerald-400' : (sisaAlokasi > 0 ? 'text-amber-400' : 'text-rose-400')"
                                    x-text="fmt(sisaAlokasi)"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Materials Allocation List --}}
                    <div class="space-y-3">
                        <div class="text-xs font-bold text-slate-700 uppercase tracking-wider">Item Bahan RAB Proyek:</div>
                        @foreach ($project->workCategories as $cat)
                            @if ($cat->materials->isNotEmpty())
                                <div class="bg-slate-50 rounded-xl border border-slate-200 p-3 space-y-2">
                                    <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                                        <span class="font-bold text-slate-700 text-xs">{{ $cat->name }} ({{ $cat->floorLabel() }})</span>
                                    </div>
                                    <div class="space-y-2 pt-1">
                                        @foreach($cat->materials as $m)
                                            @php $avail = $m->sisaDana(); @endphp
                                            <div class="flex items-center justify-between gap-3 bg-white p-2.5 rounded-lg border border-slate-200">
                                                <div class="flex-1 min-w-0">
                                                    <div class="font-semibold text-slate-800 text-xs truncate">{{ $m->name }}</div>
                                                    <div class="text-[10px] text-slate-400">
                                                        Anggaran: Rp {{ number_format($m->totalAnggaran()) }} • Sisa: <strong class="{{ $avail > 0 ? 'text-emerald-600' : 'text-slate-400' }}">Rp {{ number_format($avail) }}</strong>
                                                    </div>
                                                </div>
                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <span class="text-xs font-semibold text-slate-400">Rp</span>
                                                    <input type="number"
                                                        :name="'allocations[' + {{ $m->id }} + ']'"
                                                        x-model.number="allocations[{{ $m->id }}]"
                                                        min="0" placeholder="0"
                                                        class="w-28 text-right rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                                    <button type="button"
                                                        @click="allocations[{{ $m->id }}] = Math.max(0, {{ $avail }})"
                                                        class="text-[10px] bg-slate-100 hover:bg-slate-200 text-slate-600 px-1.5 py-1 rounded font-bold transition-all">
                                                        Sisa
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                <div class="text-xs text-slate-500">* Pemotongan anggaran akan dicatat otomatis.</div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="open = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">Batal</button>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                        <i data-lucide="check" class="w-4 h-4"></i> Simpan Pembelian
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════ MODAL: EDIT PEMBELIAN BAHAN ══════════════════════ --}}
<div x-data="{
    open: false,
    purchaseId: 0,
    purchaseCategoryId: '',
    itemName: '',
    purchaseDate: '',
    unitPrice: 0,
    quantity: 1,
    purpose: '',
    mode: 'otomatis',
    allocations: {},
    get totalPrice() {
        return Math.round((parseFloat(this.unitPrice) || 0) * (parseFloat(this.quantity) || 0));
    },
    get totalAllocated() {
        return Object.values(this.allocations).reduce((sum, v) => sum + (parseInt(v) || 0), 0);
    },
    get sisaAlokasi() {
        return this.totalPrice - this.totalAllocated;
    },
    fmt(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    },
    autoPlot() {
        let rem = this.totalPrice;
        let newAlloc = {};
        @foreach($project->workCategories as $cat)
            @foreach($cat->materials as $m)
                if (rem > 0) {
                    let avail = {{ max(0, $m->sisaDana()) }};
                    let alloc = Math.min(rem, avail);
                    newAlloc[{{ $m->id }}] = alloc;
                    rem -= alloc;
                } else {
                    newAlloc[{{ $m->id }}] = 0;
                }
            @endforeach
        @endforeach
        this.allocations = newAlloc;
    },
    resetAllocations() {
        this.allocations = {};
    }
}" x-show="open"
    @open-modal.window="if ($event.detail === 'edit-purchase-modal') open = true"
    @edit-purchase.window="
        purchaseId = $event.detail.id;
        purchaseCategoryId = $event.detail.purchase_category_id || '';
        itemName = $event.detail.item_name;
        purchaseDate = $event.detail.purchase_date;
        unitPrice = $event.detail.unit_price;
        quantity = $event.detail.quantity;
        purpose = $event.detail.purpose;
        mode = $event.detail.allocation_mode;
        allocations = $event.detail.allocations || {};
        open = true;
    "
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col"
        @click.stop>
        {{-- Modal Header --}}
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-amber-50 to-orange-50 shrink-0">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="pencil" class="w-4.5 h-4.5 text-amber-600"></i>
                    Edit Pembelian Bahan Material
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Total Pengeluaran: <strong class="text-amber-800 font-extrabold" x-text="fmt(totalPrice)"></strong>
                </p>
            </div>
            <button @click="open = false" type="button" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form :action="`/admin/projects/{{ $project->id }}/purchases/${purchaseId}`" method="POST" class="flex flex-col overflow-hidden flex-1">
            @csrf @method('PUT')
            <input type="hidden" name="allocation_mode" :value="mode">

            <div class="p-6 overflow-y-auto space-y-4 flex-1">
                {{-- Form Fields --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Bahan yang Dibeli *</label>
                        <input type="text" name="item_name" x-model="itemName" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Beli *</label>
                        <input type="date" name="purchase_date" x-model="purchaseDate" required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori Pembelian</label>
                        <select name="purchase_category_id" x-model="purchaseCategoryId"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400 bg-white font-medium">
                            <option value="">-- Tanpa Kategori --</option>
                            @foreach ($project->purchaseCategories as $cat)
                                <option value="{{ $cat->id }}">🏷️ {{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Keperluan / Catatan</label>
                        <input type="text" name="purpose" x-model="purpose"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                    </div>
                </div>

                    {{-- Mode Selector Cards --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Mode Pemotongan Anggaran Bahan *</label>
                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" @click="mode = 'otomatis'; autoPlot();"
                                :class="mode === 'otomatis' ? 'border-emerald-500 bg-emerald-50/70 text-emerald-900 shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                                class="p-3.5 rounded-xl border text-left transition-all relative">
                                <div class="font-bold text-xs flex items-center justify-between">
                                    <span>⚡ Potong Otomatis</span>
                                    <span x-show="mode === 'otomatis'" class="text-emerald-600">✓</span>
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                    Memotong sisa anggaran bahan RAB yang tersedia secara berurutan.
                                </div>
                            </button>

                            <button type="button" @click="mode = 'manual'"
                                :class="mode === 'manual' ? 'border-primary-500 bg-primary-50/70 text-primary-900 shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                                class="p-3.5 rounded-xl border text-left transition-all relative">
                                <div class="font-bold text-xs flex items-center justify-between">
                                    <span>🎯 Plotting Manual</span>
                                    <span x-show="mode === 'manual'" class="text-primary-600">✓</span>
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                    Pilih sendiri item bahan RAB yang mau dipotong nominalnya.
                                </div>
                            </button>
                        </div>
                    </div>

                    {{-- Manual Plotting Panel with Live Calculator --}}
                    <div x-show="mode === 'manual'" class="space-y-4">
                        <div class="bg-slate-900 text-white rounded-2xl p-4 shadow-inner space-y-3">
                            <div class="flex items-center justify-between text-xs border-b border-slate-700 pb-2">
                                <span class="font-bold text-slate-300 flex items-center gap-1.5">
                                    <i data-lucide="calculator" class="w-4 h-4 text-primary-400"></i>
                                    Kalkulator Plotting Anggaran Bahan
                                </span>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="autoPlot()"
                                        class="text-[11px] bg-primary-600 hover:bg-primary-500 text-white px-2.5 py-1 rounded-lg font-semibold transition-all">
                                        ⚡ Auto Plot
                                    </button>
                                    <button type="button" @click="resetAllocations()"
                                        class="text-[11px] bg-slate-800 hover:bg-slate-700 text-slate-300 px-2 py-1 rounded-lg transition-all">
                                        ↺ Reset
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 text-center text-xs">
                                <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                    <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Pembelian</div>
                                    <div class="font-black text-sm text-amber-400 mt-0.5" x-text="fmt(totalPrice)"></div>
                                </div>
                                <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                    <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Plotting</div>
                                    <div class="font-black text-sm text-blue-400 mt-0.5" x-text="fmt(totalAllocated)"></div>
                                </div>
                                <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                    <div class="text-[10px] text-slate-400 uppercase font-semibold">Sisa Alokasi</div>
                                    <div class="font-black text-sm mt-0.5"
                                        :class="sisaAlokasi === 0 ? 'text-emerald-400' : (sisaAlokasi > 0 ? 'text-amber-400' : 'text-rose-400')"
                                        x-text="fmt(sisaAlokasi)"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Materials Allocation List --}}
                        <div class="space-y-3">
                            <div class="text-xs font-bold text-slate-700 uppercase tracking-wider">Item Bahan RAB Proyek:</div>
                            @foreach ($project->workCategories as $cat)
                                @if ($cat->materials->isNotEmpty())
                                    <div class="bg-slate-50 rounded-xl border border-slate-200 p-3 space-y-2">
                                        <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                                            <span class="font-bold text-slate-700 text-xs">{{ $cat->name }} ({{ $cat->floorLabel() }})</span>
                                        </div>
                                        <div class="space-y-2 pt-1">
                                            @foreach($cat->materials as $m)
                                                @php $avail = $m->sisaDana(); @endphp
                                                <div class="flex items-center justify-between gap-3 bg-white p-2.5 rounded-lg border border-slate-200">
                                                    <div class="flex-1 min-w-0">
                                                        <div class="font-semibold text-slate-800 text-xs truncate">{{ $m->name }}</div>
                                                        <div class="text-[10px] text-slate-400">
                                                            Anggaran: Rp {{ number_format($m->totalAnggaran()) }} • Sisa: <strong class="{{ $avail > 0 ? 'text-emerald-600' : 'text-slate-400' }}">Rp {{ number_format($avail) }}</strong>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-1.5 shrink-0">
                                                        <span class="text-xs font-semibold text-slate-400">Rp</span>
                                                        <input type="number"
                                                            :name="'allocations[' + {{ $m->id }} + ']'"
                                                            x-model.number="allocations[{{ $m->id }}]"
                                                            min="0" placeholder="0"
                                                            class="w-28 text-right rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-amber-400 focus:outline-none">
                                                        <button type="button"
                                                            @click="allocations[{{ $m->id }}] = Math.max(0, {{ $avail }})"
                                                            class="text-[10px] bg-slate-100 hover:bg-slate-200 text-slate-600 px-1.5 py-1 rounded font-bold transition-all">
                                                            Sisa
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                    <div class="text-xs text-slate-500">* Pemotongan anggaran akan diperbarui otomatis.</div>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="open = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">Batal</button>
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                            <i data-lucide="check" class="w-4 h-4"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════ MODAL: CATAT PENCAIRAN DANA (TERMIN) ══════════════════════ --}}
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

        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-slate-200 overflow-hidden"
            @click.stop>
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-primary-50 to-indigo-50">
                <div>
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <i data-lucide="wallet-cards" class="w-4.5 h-4.5 text-primary-600"></i>
                        Catat Pencairan Dana (Termin Klien)
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pencairan uang masuk dari Owner ke kas proyek</p>
                </div>
                <button @click="open = false" type="button" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form action="{{ route('admin.projects.disbursements.store', $project) }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Judul / Nama Termin *</label>
                    <input type="text" name="title" x-model="title" required placeholder="Contoh: DP 30% atau Termin 1"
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
                        <input type="number" name="amount" x-model.number="amount" required min="1" placeholder="50000000"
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
                                <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->floorLabel() }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan / No. Referensi Transfer</label>
                    <input type="text" name="notes" x-model="notes" placeholder="Contoh: Transfer via Mandiri a.n Pak Diki"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-primary-500">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                    <button type="button" @click="open = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-all">Batal</button>
                    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                        <i data-lucide="check" class="w-4 h-4"></i> Simpan Pencairan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════ MODAL: EDIT PENCAIRAN DANA (TERMIN) ══════════════════════ --}}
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

        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-slate-200 overflow-hidden"
            @click.stop>
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-amber-50 to-orange-50">
                <div>
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <i data-lucide="pencil" class="w-4.5 h-4.5 text-amber-600"></i>
                        Edit Pencairan Dana (Termin)
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Perbarui catatan pencairan dana dari Klien</p>
                </div>
                <button @click="open = false" type="button" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form :action="`/admin/projects/{{ $project->id }}/disbursements/${disbursementId}`" method="POST" class="p-6 space-y-4">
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
                                <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->floorLabel() }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan / No. Referensi Transfer</label>
                    <input type="text" name="notes" x-model="notes"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                    <button type="button" @click="open = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-all">Batal</button>
                    <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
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
                <input type="text" name="notes" placeholder="Contoh: Tarik profit termin 1 untuk kebutuhan kantor"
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

{{-- Chart.js Scripts --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chartData = @json($chartData ?? ['labels' => [], 'budgetData' => [], 'terpakaiData' => []]);

        if (document.getElementById('budgetChart') && chartData.labels && chartData.labels.length > 0) {
            new Chart(document.getElementById('budgetChart'), {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                            label: 'Anggaran',
                            data: chartData.budgetData,
                            backgroundColor: 'rgba(99,102,241,0.18)',
                            borderColor: 'rgba(99,102,241,0.8)',
                            borderWidth: 2,
                            borderRadius: 6
                        },
                        {
                            label: 'Terpakai',
                            data: chartData.terpakaiData,
                            backgroundColor: 'rgba(245,158,11,0.18)',
                            borderColor: 'rgba(245,158,11,0.8)',
                            borderWidth: 2,
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 11
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => ' Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                            }
                        }
                    },
                    scales: {
                        y: {
                            ticks: {
                                callback: v => 'Rp ' + (v / 1e6).toFixed(1) + 'M',
                                font: {
                                    size: 10
                                }
                            },
                            grid: {
                                color: 'rgba(0,0,0,0.04)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        if (document.getElementById('progressChart')) {
            const p = {{ $progress }};
            new Chart(document.getElementById('progressChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Selesai', 'Sisa'],
                    datasets: [{
                        data: [p, 100 - p],
                        backgroundColor: ['rgba(99,102,241,0.85)', 'rgba(226,232,240,0.8)'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '72%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 11
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => ctx.label + ': ' + ctx.parsed + '%'
                            }
                        }
                    }
                },
                plugins: [{
                    id: 'centerText',
                    beforeDraw(chart) {
                        const {
                            width,
                            height,
                            ctx
                        } = chart;
                        ctx.restore();
                        ctx.font = 'bold 28px Inter, sans-serif';
                        ctx.fillStyle = '#1e293b';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.fillText(p + '%', width / 2, height / 2);
                        ctx.save();
                    }
                }]
            });
        }

        setTimeout(() => {
            if (window.lucide) lucide.createIcons();
        }, 100);
    });
</script>
