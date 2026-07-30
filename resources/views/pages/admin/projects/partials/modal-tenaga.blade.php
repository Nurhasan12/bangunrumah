{{-- ══════════════════════ MODALS: TENAGA KERJA (PEKERJA) ══════════════════════ --}}
@php
    $allWorkers = $allWorkers ?? \App\Models\Worker::where('is_active', true)->get();
@endphp

{{-- Modal: Assign Pekerja ke Proyek --}}
<div x-data="{ open: false, workerModalTab: 'existing' }" x-show="open" @open-modal.window="if ($event.detail === 'add-worker-proj') open = true"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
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
            <button type="button" @click="workerModalTab='existing'"
                :class="workerModalTab === 'existing' ? 'text-primary-600 border-b-2 border-primary-600 pb-2' :
                    'text-slate-400 pb-2'">Pilih
                Dari Master</button>
            <button type="button" @click="workerModalTab='new'"
                :class="workerModalTab === 'new' ? 'text-primary-600 border-b-2 border-primary-600 pb-2' :
                    'text-slate-400 pb-2'">+
                Buat Pekerja Baru</button>
        </div>

        <form action="{{ route('admin.projects.workers.add', $project) }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div x-show="workerModalTab==='existing'" class="space-y-4">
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

            <div x-show="workerModalTab==='new'" class="space-y-4" x-data="{ salaryTypeNew: 'harian' }">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap Pekerja Baru
                        *</label>
                    <input type="text" name="new_worker_name"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
                        placeholder="Nama">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jabatan *</label>
                        <select name="jabatan"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                            <option value="mandor">Mandor</option>
                            <option value="tukang">Tukang</option>
                            <option value="kepala_tukang">Kepala Tukang</option>
                            <option value="kenek">Kenek</option>
                            <option value="finance">Finance</option>
                            <option value="lainnya">lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Upah/Hari (Rp) *</label>
                        <input type="number" name="daily_rate" min="0" value="150000"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>

                {{-- Tipe Gaji --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tipe Penggajian *</label>
                    <div class="flex gap-2">
                        <label class="flex-1 flex items-center gap-1.5 border border-slate-200 rounded-xl px-2 py-2 cursor-pointer"
                            :class="salaryTypeNew === 'harian' ? 'border-primary-500 bg-primary-50' : ''">
                            <input type="radio" name="salary_type" value="harian" x-model="salaryTypeNew" class="hidden">
                            <div class="w-3 h-3 rounded-full border-2 border-slate-300 shrink-0"
                                :class="salaryTypeNew === 'harian' ? 'border-primary-500 bg-primary-500' : ''"></div>
                            <span class="text-[11px] font-semibold text-slate-700">Harian</span>
                        </label>
                        <label class="flex-1 flex items-center gap-1.5 border border-slate-200 rounded-xl px-2 py-2 cursor-pointer"
                            :class="salaryTypeNew === 'mingguan' ? 'border-indigo-500 bg-indigo-50' : ''">
                            <input type="radio" name="salary_type" value="mingguan" x-model="salaryTypeNew" class="hidden">
                            <div class="w-3 h-3 rounded-full border-2 border-slate-300 shrink-0"
                                :class="salaryTypeNew === 'mingguan' ? 'border-indigo-500 bg-indigo-500' : ''"></div>
                            <span class="text-[11px] font-semibold text-slate-700">Mingguan</span>
                        </label>
                        <label class="flex-1 flex items-center gap-1.5 border border-slate-200 rounded-xl px-2 py-2 cursor-pointer"
                            :class="salaryTypeNew === 'bulanan' ? 'border-indigo-500 bg-indigo-50' : ''">
                            <input type="radio" name="salary_type" value="bulanan" x-model="salaryTypeNew" class="hidden">
                            <div class="w-3 h-3 rounded-full border-2 border-slate-300 shrink-0"
                                :class="salaryTypeNew === 'bulanan' ? 'border-indigo-500 bg-indigo-500' : ''"></div>
                            <span class="text-[11px] font-semibold text-slate-700">Bulanan</span>
                        </label>
                    </div>
                </div>
                <div x-show="salaryTypeNew !== 'harian'" x-collapse>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                        <span x-text="salaryTypeNew === 'mingguan' ? 'Tarif Tetap/Minggu (Rp) *' : 'Tarif Tetap/Bulan (Rp) *'"></span>
                    </label>
                    <input type="number" name="fixed_salary" min="0" step="1000"
                        :required="salaryTypeNew !== 'harian'"
                        class="w-full rounded-xl border border-indigo-200 bg-indigo-50/40 px-3 py-2 text-xs text-indigo-800 font-bold focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        :placeholder="salaryTypeNew === 'mingguan' ? '700000' : '2500000'">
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
