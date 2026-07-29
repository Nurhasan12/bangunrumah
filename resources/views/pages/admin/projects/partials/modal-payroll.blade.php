{{-- ══════════════════════ MODALS: PAYROLL & PLOTTING GAJI PEKERJA ══════════════════════ --}}

{{-- Modal: Plotting Pembayaran Gaji & Anggaran Jasa --}}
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
                    <i data-lucide="check-circle-2" class="w-4.5 h-4.5 text-emerald-600"></i>
                    Bayarkan Gaji: <span x-text="workerName" class="text-primary-700"></span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Gaji Bersih Diterima: <strong class="text-emerald-700 font-extrabold" x-text="fmt(netPay)"></strong>
                </p>
            </div>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form :action="`/admin/projects/{{ $project->id }}/payroll/${payrollId}/details/${detailId}/status`" method="POST"
            class="flex flex-col overflow-hidden flex-1">
            @csrf @method('PUT')
            <input type="hidden" name="status" value="dibayar">
            <input type="hidden" name="mode" :value="mode">

            <div class="p-6 overflow-y-auto space-y-4 flex-1">
                {{-- Mode Selector Cards --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Mode
                        Pemotongan Anggaran Jasa *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" @click="mode = 'otomatis'; autoPlot();"
                            :class="mode === 'otomatis' ? 'border-emerald-500 bg-emerald-50/70 text-emerald-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                            class="p-3.5 rounded-xl border text-left transition-all relative">
                            <div class="font-bold text-xs flex items-center justify-between">
                                <span>⚡ Potong Otomatis (Pro-rata / Urut)</span>
                                <span x-show="mode === 'otomatis'" class="text-emerald-600">✓</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                Memotong sisa anggaran jasa item pekerjaan RAB yang tersedia secara berurutan.
                            </div>
                        </button>

                        <button type="button" @click="mode = 'manual'"
                            :class="mode === 'manual' ? 'border-primary-500 bg-primary-50/70 text-primary-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                            class="p-3.5 rounded-xl border text-left transition-all relative">
                            <div class="font-bold text-xs flex items-center justify-between">
                                <span>🎯 Plotting Manual</span>
                                <span x-show="mode === 'manual'" class="text-primary-600">✓</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                Pilih sendiri item pekerjaan RAB mana yang mau dipotong nominalnya.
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
                                Kalkulator Plotting Anggaran Jasa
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
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Gaji Dibayar
                                </div>
                                <div class="font-black text-sm text-emerald-400 mt-0.5" x-text="fmt(netPay)"></div>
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
                                        <span class="font-bold text-slate-700 text-xs">{{ $cat->name }}</span>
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
                                                    x-model.number="allocations[{{ $wi->id }}]" min="0"
                                                    placeholder="0"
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
            <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                <div class="text-xs text-slate-500">
                    * Anggaran jasa akan terpotong secara otomatis & akurat.
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="open = false"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">Batal</button>
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                        <i data-lucide="check" class="w-4 h-4"></i> Konfirmasi Pembayaran Gaji
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Plotting Batch Bayarkan Semua --}}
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
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50 to-teal-50 shrink-0">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="check-check" class="w-4.5 h-4.5 text-emerald-600"></i>
                    Bayarkan Semua Gaji (Periode: <span x-text="periodText" class="text-primary-700"></span>)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Total Gaji Bersih <span x-text="unpaidCount"></span> Pekerja: <strong
                        class="text-emerald-700 font-extrabold" x-text="fmt(netPay)"></strong>
                </p>
            </div>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form :action="`/admin/projects/{{ $project->id }}/payroll/${payrollId}/pay-all`" method="POST"
            class="flex flex-col overflow-hidden flex-1">
            @csrf
            <input type="hidden" name="mode" :value="mode">

            <div class="p-6 overflow-y-auto space-y-4 flex-1">
                {{-- Mode Selector Cards --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Mode
                        Pemotongan Anggaran Jasa *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" @click="mode = 'otomatis'; autoPlot();"
                            :class="mode === 'otomatis' ? 'border-emerald-500 bg-emerald-50/70 text-emerald-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                            class="p-3.5 rounded-xl border text-left transition-all relative">
                            <div class="font-bold text-xs flex items-center justify-between">
                                <span>⚡ Potong Otomatis (Pro-rata / Urut)</span>
                                <span x-show="mode === 'otomatis'" class="text-emerald-600">✓</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                Memotong sisa anggaran jasa item pekerjaan RAB yang tersedia secara berurutan.
                            </div>
                        </button>

                        <button type="button" @click="mode = 'manual'"
                            :class="mode === 'manual' ? 'border-primary-500 bg-primary-50/70 text-primary-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                            class="p-3.5 rounded-xl border text-left transition-all relative">
                            <div class="font-bold text-xs flex items-center justify-between">
                                <span>🎯 Plotting Manual</span>
                                <span x-show="mode === 'manual'" class="text-primary-600">✓</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                Pilih sendiri item pekerjaan RAB mana yang mau dipotong nominalnya.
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
                                Kalkulator Plotting Anggaran Jasa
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
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Gaji Dibayar
                                </div>
                                <div class="font-black text-sm text-emerald-400 mt-0.5" x-text="fmt(netPay)"></div>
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
                                        <span class="font-bold text-slate-700 text-xs">{{ $cat->name }}</span>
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
                                                    x-model.number="allocations[{{ $wi->id }}]" min="0"
                                                    placeholder="0"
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
            <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                <div class="text-xs text-slate-500">
                    * Seluruh <span x-text="unpaidCount"></span> pekerja yang belum dibayar akan ditandai LUNAS.
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="open = false"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">Batal</button>
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                        <i data-lucide="check-check" class="w-4 h-4"></i> Konfirmasi Bayar Semua Pekerja
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
