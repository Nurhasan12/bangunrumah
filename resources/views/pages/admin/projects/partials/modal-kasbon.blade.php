{{-- ══════════════════════ MODALS: KASBON ══════════════════════ --}}

{{-- Modal: Catat Kasbon Baru --}}
<div x-data="{ open: false }" x-show="open" @open-modal.window="if ($event.detail === 'add-kasbon-modal') open = true"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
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
        <form action="{{ route('admin.projects.kasbon.store', $project) }}" method="POST" class="p-6 space-y-4">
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
                    <label
                        class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer hover:bg-blue-50/50 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50/70 transition-all">
                        <input type="radio" name="fund_source" value="jasa" checked
                            class="text-blue-600 focus:ring-blue-500">
                        <div class="text-xs">
                            <span class="font-bold text-slate-800 block">🔵 Duit Jasa</span>
                            <span class="text-[10px] text-slate-500">Memotong Anggaran Jasa</span>
                        </div>
                    </label>
                    <label
                        class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 bg-slate-50 cursor-pointer hover:bg-emerald-50/50 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50/70 transition-all">
                        <input type="radio" name="fund_source" value="bahan"
                            class="text-emerald-600 focus:ring-emerald-500">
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
