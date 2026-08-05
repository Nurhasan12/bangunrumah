{{-- ══════════════════════ MODALS: KASBON ══════════════════════ --}}

{{-- Modal: Catat Kasbon Baru --}}
<div x-data="{
    open: false,
    fundSource: 'jasa',
    allocationMode: 'otomatis',
    amount: 0,
    allocations: {},
    get totalAllocated() {
        return Object.values(this.allocations).reduce((sum, v) => sum + (parseInt(v) || 0), 0);
    },
    get sisaAlokasi() {
        return (parseInt(this.amount) || 0) - this.totalAllocated;
    },
    fmt(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    },
    autoPlot() {
        let rem = parseInt(this.amount) || 0;
        let newAlloc = {};
        if (this.fundSource === 'jasa') {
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
        } else {
            @foreach($project->workCategories as $cat)
            @foreach($cat->materials as $mat)
            if (rem > 0) {
                let avail = {{ max(0, $mat->sisaDana()) }};
                let alloc = Math.min(rem, avail);
                newAlloc[{{ $mat->id }}] = alloc;
                rem -= alloc;
            } else {
                newAlloc[{{ $mat->id }}] = 0;
            }
            @endforeach
            @endforeach
        }
        this.allocations = newAlloc;
    },
    resetAllocations() {
        this.allocations = {};
    }
}" x-show="open" @open-modal.window="if ($event.detail === 'add-kasbon-modal') { open = true; autoPlot(); }"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col" @click.stop>
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-amber-50/50 shrink-0">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="wallet" class="w-4 h-4 text-amber-500"></i>
                Catat Pinjaman / Kasbon Pekerja
            </h3>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form action="{{ route('admin.projects.kasbon.store', $project) }}" method="POST" class="flex flex-col overflow-hidden flex-1">
            @csrf
            <input type="hidden" name="allocation_mode" :value="allocationMode">

            <div class="p-6 overflow-y-auto space-y-4 flex-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pekerja *</label>
                        <select name="worker_id" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500 bg-white font-semibold">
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
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Kasbon *</label>
                        <input type="date" name="date" value="{{ today()->toDateString() }}" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500 font-semibold">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jumlah Kasbon (Rp) *</label>
                        <input type="number" name="amount" x-model.number="amount" @input="if(allocationMode==='otomatis') autoPlot();" required min="1000" placeholder="500000"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-extrabold text-slate-900 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Keterangan / Alasan (Opsional)</label>
                        <input type="text" name="reason" placeholder="Contoh: Beli obat / Keperluan keluarga"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>
                </div>

                {{-- Sumber Dana Kasbon --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Sumber Dana Pemotongan *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label @click="fundSource = 'jasa'; if(allocationMode==='otomatis') autoPlot();"
                            class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer transition-all"
                            :class="fundSource === 'jasa' ? 'border-blue-500 bg-blue-50/70 text-blue-900 shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'">
                            <input type="radio" name="fund_source" value="jasa" x-model="fundSource"
                                class="text-blue-600 focus:ring-blue-500">
                            <div class="text-xs">
                                <span class="font-bold block">🔵 Duit Jasa</span>
                                <span class="text-[10px] text-slate-500">Plotting ke Item Pekerjaan</span>
                            </div>
                        </label>
                        <label @click="fundSource = 'bahan'; if(allocationMode==='otomatis') autoPlot();"
                            class="flex items-center gap-2 p-3 rounded-xl border cursor-pointer transition-all"
                            :class="fundSource === 'bahan' ? 'border-emerald-500 bg-emerald-50/70 text-emerald-900 shadow-sm' : 'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'">
                            <input type="radio" name="fund_source" value="bahan" x-model="fundSource"
                                class="text-emerald-600 focus:ring-emerald-500">
                            <div class="text-xs">
                                <span class="font-bold block">🟢 Duit Bahan</span>
                                <span class="text-[10px] text-slate-500">Plotting ke Material/Bahan</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Mode Plotting Selector --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Mode Plotting Anggaran *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" @click="allocationMode = 'otomatis'; autoPlot();"
                            :class="allocationMode === 'otomatis' ? 'border-amber-500 bg-amber-50/70 text-amber-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                            class="p-3 rounded-xl border text-left transition-all relative">
                            <div class="font-bold text-xs flex items-center justify-between">
                                <span>⚡ Plotting Otomatis</span>
                                <span x-show="allocationMode === 'otomatis'" class="text-amber-600">✓</span>
                            </div>
                            <div class="text-[10px] text-slate-500 mt-0.5 leading-snug">
                                Memotong sisa anggaran yang tersedia secara berurutan.
                            </div>
                        </button>

                        <button type="button" @click="allocationMode = 'manual'"
                            :class="allocationMode === 'manual' ? 'border-primary-500 bg-primary-50/70 text-primary-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                            class="p-3 rounded-xl border text-left transition-all relative">
                            <div class="font-bold text-xs flex items-center justify-between">
                                <span>🎯 Plotting Manual</span>
                                <span x-show="allocationMode === 'manual'" class="text-primary-600">✓</span>
                            </div>
                            <div class="text-[10px] text-slate-500 mt-0.5 leading-snug">
                                Pilih sendiri item mana yang mau dipotong nominalnya.
                            </div>
                        </button>
                    </div>
                </div>

                {{-- Panel Manual Plotting with Live Calculator --}}
                <div x-show="allocationMode === 'manual'" class="space-y-4 pt-1">
                    <div class="bg-slate-900 text-white rounded-2xl p-4 shadow-inner space-y-3">
                        <div class="flex items-center justify-between text-xs border-b border-slate-700 pb-2">
                            <span class="font-bold text-slate-300 flex items-center gap-1.5">
                                <i data-lucide="calculator" class="w-4 h-4 text-amber-400"></i>
                                Kalkulator Plotting Kasbon
                            </span>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="autoPlot()"
                                    class="text-[11px] bg-amber-600 hover:bg-amber-500 text-white px-2.5 py-1 rounded-lg font-semibold transition-all">
                                    ⚡ Auto Fill
                                </button>
                                <button type="button" @click="resetAllocations()"
                                    class="text-[11px] bg-slate-800 hover:bg-slate-700 text-slate-300 px-2 py-1 rounded-lg transition-all">
                                    ↺ Reset
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2 text-center text-xs">
                            <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Kasbon</div>
                                <div class="font-black text-sm text-amber-400 mt-0.5" x-text="fmt(amount)"></div>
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

                        <div class="flex items-center justify-between text-xs pt-1">
                            <div class="text-[11px] text-slate-300">Status Alokasi:</div>
                            <template x-if="sisaAlokasi === 0">
                                <span class="bg-emerald-500/20 text-emerald-300 font-extrabold px-2.5 py-0.5 rounded-full border border-emerald-500/40">
                                    ✓ Pas (Siap Disimpan)
                                </span>
                            </template>
                            <template x-if="sisaAlokasi > 0">
                                <span class="bg-amber-500/20 text-amber-300 font-bold px-2.5 py-0.5 rounded-full border border-amber-500/40">
                                    ⚠️ Sisa <span x-text="fmt(sisaAlokasi)"></span> Belum Ter-plot
                                </span>
                            </template>
                            <template x-if="sisaAlokasi < 0">
                                <span class="bg-rose-500/20 text-rose-300 font-bold px-2.5 py-0.5 rounded-full border border-rose-500/40">
                                    ❌ Kelebihan <span x-text="fmt(Math.abs(sisaAlokasi))"></span>
                                </span>
                            </template>
                        </div>
                    </div>

                    {{-- Work Items / Materials List --}}
                    <div class="space-y-3">
                        <div class="text-xs font-bold text-slate-700 uppercase tracking-wider">
                            <span x-show="fundSource === 'jasa'">Daftar Item Pekerjaan (Jasa):</span>
                            <span x-show="fundSource === 'bahan'">Daftar Material (Bahan):</span>
                        </div>

                        {{-- Mode Jasa --}}
                        <template x-if="fundSource === 'jasa'">
                            <div class="space-y-3">
                                @foreach ($project->workCategories as $cat)
                                    <div class="bg-slate-50 rounded-xl border border-slate-200 p-3 space-y-2">
                                        <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                                            <span class="font-bold text-slate-700 text-xs">{{ $cat->name }}</span>
                                            <span class="text-[11px] text-slate-500">Available: <strong class="text-slate-700">Rp {{ number_format($cat->totalBudgetJasa() - $cat->totalJasaTerpakai()) }}</strong></span>
                                        </div>
                                        <div class="space-y-2 pt-1">
                                            @forelse($cat->workItems as $wi)
                                                @php $avail = $wi->sisaDana(); @endphp
                                                <div class="flex items-center justify-between gap-3 bg-white p-2 rounded-lg border border-slate-200">
                                                    <div class="flex-1 min-w-0">
                                                        <div class="font-semibold text-slate-800 text-xs truncate">{{ $wi->name }}</div>
                                                        <div class="text-[10px] text-slate-400">
                                                            Budget: Rp {{ number_format($wi->budget_jasa) }} • Sisa:
                                                            <strong class="{{ $avail > 0 ? 'text-emerald-600' : 'text-slate-400' }}">Rp {{ number_format($avail) }}</strong>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-1.5 shrink-0">
                                                        <span class="text-xs font-semibold text-slate-400">Rp</span>
                                                        <input type="number"
                                                            :name="'allocations[' + {{ $wi->id }} + ']'"
                                                            x-model.number="allocations[{{ $wi->id }}]" min="0" placeholder="0"
                                                            class="w-28 text-right rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-amber-500 focus:outline-none">
                                                        <button type="button" @click="allocations[{{ $wi->id }}] = Math.max(0, {{ $avail }})"
                                                            class="text-[10px] bg-slate-100 hover:bg-slate-200 text-slate-600 px-1.5 py-1 rounded font-bold transition-all">Sisa</button>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="text-[11px] text-slate-400 italic px-2">Tidak ada item pekerjaan</div>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </template>

                        {{-- Mode Bahan --}}
                        <template x-if="fundSource === 'bahan'">
                            <div class="space-y-3">
                                @foreach ($project->workCategories as $cat)
                                    <div class="bg-slate-50 rounded-xl border border-slate-200 p-3 space-y-2">
                                        <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                                            <span class="font-bold text-slate-700 text-xs">{{ $cat->name }}</span>
                                        </div>
                                        <div class="space-y-2 pt-1">
                                            @forelse($cat->materials as $mat)
                                                @php $avail = $mat->sisaDana(); @endphp
                                                <div class="flex items-center justify-between gap-3 bg-white p-2 rounded-lg border border-slate-200">
                                                    <div class="flex-1 min-w-0">
                                                        <div class="font-semibold text-slate-800 text-xs truncate">{{ $mat->name }}</div>
                                                        <div class="text-[10px] text-slate-400">
                                                            Total: Rp {{ number_format($mat->totalAnggaran()) }} • Sisa:
                                                            <strong class="{{ $avail > 0 ? 'text-emerald-600' : 'text-slate-400' }}">Rp {{ number_format($avail) }}</strong>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-1.5 shrink-0">
                                                        <span class="text-xs font-semibold text-slate-400">Rp</span>
                                                        <input type="number"
                                                            :name="'allocations[' + {{ $mat->id }} + ']'"
                                                            x-model.number="allocations[{{ $mat->id }}]" min="0" placeholder="0"
                                                            class="w-28 text-right rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                                        <button type="button" @click="allocations[{{ $mat->id }}] = Math.max(0, {{ $avail }})"
                                                            class="text-[10px] bg-slate-100 hover:bg-slate-200 text-slate-600 px-1.5 py-1 rounded font-bold transition-all">Sisa</button>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="text-[11px] text-slate-400 italic px-2">Tidak ada material</div>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-3 shrink-0">
                <button type="button" @click="open = false"
                    class="px-5 py-2.5 text-xs text-slate-500 font-semibold rounded-xl hover:bg-slate-100 transition-all">Batal</button>
                <button type="submit"
                    class="bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i> Simpan Kasbon & Plotting
                </button>
            </div>
        </form>
    </div>
</div>
