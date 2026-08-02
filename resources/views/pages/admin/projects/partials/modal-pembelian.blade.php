{{-- ══════════════════════ MODALS: PEMBELIAN BAHAN & MATERIAL ══════════════════════ --}}
@php
    $projectMaterialsList = $project->workCategories->flatMap(function($cat) {
        return $cat->materials->map(function($m) {
            return [
                'id' => (int) $m->id,
                'sisa' => (int) max(0, $m->sisaDana()),
            ];
        });
    })->values()->toArray();
@endphp

{{-- Modal: Catat Pembelian Bahan --}}
<div x-data="{
    open: false,
    mode: 'otomatis',
    itemName: '',
    purchaseCategoryId: '',
    purpose: '',
    unitPrice: 0,
    profitPerUnit: 0,
    profitType: 'nominal',
    profitPercent: 0,
    quantity: 1,
    unit: 'sak',
    supplier: '',
    allocations: {},
    updateFromNominal() {
        let p = parseFloat(this.profitPerUnit) || 0;
        let u = parseFloat(this.unitPrice) || 0;
        this.profitPercent = (u > 0 && p > 0) ? parseFloat(((p / u) * 100).toFixed(2)) : 0;
    },
    updateFromPercent() {
        let pct = parseFloat(this.profitPercent) || 0;
        let u = parseFloat(this.unitPrice) || 0;
        this.profitPerUnit = Math.round((u * pct) / 100);
    },
    setProfitType(type) {
        this.profitType = type;
        if (type === 'percent') {
            this.updateFromNominal();
        } else {
            this.updateFromPercent();
        }
    },
    onUnitPriceChange() {
        if (this.profitType === 'percent') {
            this.updateFromPercent();
        } else {
            this.updateFromNominal();
        }
        this.autoPlot();
    },
    get totalPrice() {
        return (parseFloat(this.unitPrice) || 0) * (parseFloat(this.quantity) || 0);
    },
    get totalProfit() {
        return (parseFloat(this.profitPerUnit) || 0) * (parseFloat(this.quantity) || 0);
    },
    get totalPriceWithProfit() {
        return this.totalPrice + this.totalProfit;
    },
    get totalAllocated() {
        return Object.values(this.allocations).reduce((sum, v) => sum + (parseInt(v) || 0), 0);
    },
    get sisaAlokasi() {
        return this.totalPriceWithProfit - this.totalAllocated;
    },
    fmt(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    },
    autoPlot() {
        let rem = this.totalPriceWithProfit;
        let newAlloc = {};
        let materials = {{ Js::from($projectMaterialsList) }};
        for (let i = 0; i < materials.length; i++) {
            let m = materials[i];
            if (rem > 0) {
                let alloc = Math.min(rem, m.sisa);
                newAlloc[m.id] = alloc;
                rem -= alloc;
            } else {
                newAlloc[m.id] = 0;
            }
        }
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
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50 to-teal-50 shrink-0">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="shopping-cart" class="w-4.5 h-4.5 text-emerald-600"></i>
                    Catat Transaksi Pembelian Bahan
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Total Real Tagihan (+Profit): <strong class="text-emerald-700 font-extrabold"
                        x-text="fmt(totalPriceWithProfit)"></strong>
                </p>
            </div>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form action="{{ route('admin.projects.purchases.store', $project) }}" method="POST"
            class="flex flex-col overflow-hidden flex-1">
            @csrf
            <input type="hidden" name="allocation_mode" :value="mode">

            <div class="p-6 overflow-y-auto space-y-4 flex-1">
                {{-- Form Fields --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Bahan yang Dibeli *</label>
                        <input type="text" name="item_name" x-model="itemName" required
                            placeholder="Contoh: Semen Tiga Roda"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori Pembelian *</label>
                        <select name="purchase_category_id" x-model="purchaseCategoryId" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500 bg-white">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($project->purchaseCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Transaksi *</label>
                        <input type="date" name="purchase_date" value="{{ today()->toDateString() }}" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Keperluan / Catatan</label>
                        <input type="text" name="purpose" x-model="purpose"
                            placeholder="Contoh: Untuk cor plat lantai 2"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Harga Satuan Beli (Rp) *</label>
                        <input type="number" name="unit_price" x-model.number="unitPrice" @input="onUnitPriceChange()" required
                            min="0" placeholder="75000"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500 font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah / Qty *</label>
                        <input type="number" name="quantity" x-model.number="quantity" @input="autoPlot()" required
                            min="0.01" step="0.01" value="1"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500 font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Total Harga Normal (Rp)</label>
                        <div class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-700"
                            x-text="fmt(totalPrice)"></div>
                    </div>
                </div>

                {{-- Profit Margin per Satuan (Opsional) --}}
                <div class="p-3 bg-purple-50/60 rounded-xl border border-purple-200 space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-purple-900">Profit / Margin per Satuan
                            (Opsional)</label>
                        <div class="flex items-center gap-2">
                            <div class="inline-flex p-0.5 bg-purple-100/80 rounded-lg border border-purple-200 text-[10px] font-bold">
                                <button type="button" @click="setProfitType('nominal')"
                                    :class="profitType === 'nominal' ? 'bg-purple-700 text-white shadow-sm' : 'text-purple-700 hover:text-purple-900'"
                                    class="px-2 py-0.5 rounded transition-all">
                                    Rp
                                </button>
                                <button type="button" @click="setProfitType('percent')"
                                    :class="profitType === 'percent' ? 'bg-purple-700 text-white shadow-sm' : 'text-purple-700 hover:text-purple-900'"
                                    class="px-2 py-0.5 rounded transition-all">
                                    %
                                </button>
                            </div>
                            <span class="text-[10px] text-purple-600 bg-purple-100 px-2 py-0.5 rounded-md font-semibold">Internal Owner</span>
                        </div>
                    </div>

                    <input type="hidden" name="profit_per_unit" :value="profitPerUnit">

                    <div x-show="profitType === 'nominal'" class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs font-bold text-purple-500">Rp</span>
                        <input type="number" x-model.number="profitPerUnit" @input="updateFromNominal(); autoPlot()"
                            min="0" placeholder="0 (cth: 1000 per sak)"
                            class="w-full rounded-lg border border-purple-200 pl-9 pr-3 py-2 text-xs font-bold text-purple-900 focus:ring-2 focus:ring-purple-500 bg-white">
                    </div>

                    <div x-show="profitType === 'percent'" class="relative">
                        <input type="number" x-model.number="profitPercent" @input="updateFromPercent(); autoPlot()"
                            min="0" max="1000" step="any" placeholder="0 (cth: 10%)"
                            class="w-full rounded-lg border border-purple-200 pl-3 pr-8 py-2 text-xs font-bold text-purple-900 focus:ring-2 focus:ring-purple-500 bg-white">
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-xs font-bold text-purple-500">%</span>
                    </div>

                    <div class="flex items-center justify-between text-[11px] font-semibold text-purple-700 pt-0.5">
                        <div>
                            <template x-if="profitType === 'percent' && unitPrice > 0 && profitPercent > 0">
                                <span class="text-purple-700 text-[10px]">
                                    <i data-lucide="calculator" class="w-3 h-3 inline"></i>
                                    <span x-text="profitPercent + '% x ' + fmt(unitPrice) + ' = ' + fmt(profitPerUnit) + '/' + (unit || 'satuan')"></span>
                                </span>
                            </template>
                            <template x-if="profitType === 'nominal' && unitPrice > 0 && profitPerUnit > 0 && profitPercent > 0">
                                <span class="text-purple-700 text-[10px]">
                                    <i data-lucide="calculator" class="w-3 h-3 inline"></i>
                                    <span x-text="'Setara ~' + profitPercent + '% dari harga beli'"></span>
                                </span>
                            </template>
                        </div>
                        <div x-show="profitPerUnit > 0">
                            <span>Estimasi Total Profit Transaksi Ini:</span>
                            <strong class="text-purple-900 font-black" x-text="fmt(totalProfit)"></strong>
                        </div>
                    </div>
                </div>

                {{-- Total Real Tagihan (+ Profit) Card --}}
                <div
                    class="p-3 bg-emerald-50/70 border border-emerald-200 rounded-xl flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-emerald-900 uppercase block">Total Harga + Profit (Yang
                            Digunakan)</span>
                        <span class="text-[10px] text-emerald-700">Dicatat & dipotong dari anggaran proyek</span>
                    </div>
                    <div class="text-right">
                        <strong class="text-sm font-black text-emerald-900" x-text="fmt(totalPriceWithProfit)"></strong>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Satuan *</label>
                        <input type="text" name="satuan" x-model="unit" required placeholder="sak, m3, btg"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Toko / Supplier
                            (Opsional)</label>
                        <input type="text" name="toko" x-model="supplier"
                            placeholder="Contoh: TB Bangun Jaya"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Status Kesepakatan RAB</label>
                        <select name="rab_status" x-model="rabStatus"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500 bg-white font-medium">
                            <option value="rab_awal">Standard RAB (Awal)</option>
                            <option value="belum_dianggarkan">⏳ Belum Dianggarkan di RAB (Dibelikan Dulu)</option>
                            <option value="pekerjaan_tambahan">➕ Belanja Tambahan (Addendum)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Status (Opsional)</label>
                        <input type="text" name="rab_note" x-model="rabNote" placeholder="Contoh: Belanja mendesak instruksi owner"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                {{-- Mode Selector Cards --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Mode
                        Pemotongan Anggaran Bahan *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" @click="mode = 'otomatis'; autoPlot();"
                            :class="mode === 'otomatis' ? 'border-emerald-500 bg-emerald-50/70 text-emerald-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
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
                            :class="mode === 'manual' ? 'border-primary-500 bg-primary-50/70 text-primary-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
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
                                <div class="font-black text-sm text-emerald-400 mt-0.5" x-text="fmt(totalPrice)">
                                </div>
                            </div>
                            <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Plotting</div>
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
                    </div>

                    {{-- Materials Allocation List --}}
                    <div class="space-y-3">
                        <div class="text-xs font-bold text-slate-700 uppercase tracking-wider">Item Bahan RAB Proyek:
                        </div>
                        @foreach ($project->workCategories as $cat)
                            @if ($cat->materials->isNotEmpty())
                                <div class="bg-slate-50 rounded-xl border border-slate-200 p-3 space-y-2">
                                    <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                                        <span class="font-bold text-slate-700 text-xs">{{ $cat->name }}
                                            ({{ $cat->floorLabel() }})</span>
                                    </div>
                                    <div class="space-y-2 pt-1">
                                        @foreach ($cat->materials as $m)
                                            @php $avail = $m->sisaDana(); @endphp
                                            <div
                                                class="flex items-center justify-between gap-3 bg-white p-2.5 rounded-lg border border-slate-200">
                                                <div class="flex-1 min-w-0">
                                                    <div class="font-semibold text-slate-800 text-xs truncate">
                                                        {{ $m->name }}</div>
                                                    <div class="text-[10px] text-slate-400">
                                                        Anggaran: Rp {{ number_format($m->totalAnggaran()) }} • Sisa:
                                                        <strong
                                                            class="{{ $avail > 0 ? 'text-emerald-600' : 'text-slate-400' }}">Rp
                                                            {{ number_format($avail) }}</strong>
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
                                                        class="text-[10px] bg-slate-100 hover:bg-slate-200 text-slate-600 px-1.5 py-1 rounded font-bold transition-all"
                                                        title="Isi sisa anggaran">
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
                    <button type="button" @click="open = false"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">Batal</button>
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                        <i data-lucide="check" class="w-4 h-4"></i> Simpan Pembelian
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Edit Pembelian Bahan --}}
<div x-data="{
    open: false,
    mode: 'otomatis',
    purchaseId: 0,
    itemName: '',
    purchaseCategoryId: '',
    purchaseDate: '',
    purpose: '',
    unitPrice: 0,
    profitPerUnit: 0,
    profitType: 'nominal',
    profitPercent: 0,
    quantity: 1,
    unit: 'sak',
    supplier: '',
    allocations: {},
    updateFromNominal() {
        let p = parseFloat(this.profitPerUnit) || 0;
        let u = parseFloat(this.unitPrice) || 0;
        this.profitPercent = (u > 0 && p > 0) ? parseFloat(((p / u) * 100).toFixed(2)) : 0;
    },
    updateFromPercent() {
        let pct = parseFloat(this.profitPercent) || 0;
        let u = parseFloat(this.unitPrice) || 0;
        this.profitPerUnit = Math.round((u * pct) / 100);
    },
    setProfitType(type) {
        this.profitType = type;
        if (type === 'percent') {
            this.updateFromNominal();
        } else {
            this.updateFromPercent();
        }
    },
    onUnitPriceChange() {
        if (this.profitType === 'percent') {
            this.updateFromPercent();
        } else {
            this.updateFromNominal();
        }
        this.autoPlot();
    },
    get totalPrice() {
        return (parseFloat(this.unitPrice) || 0) * (parseFloat(this.quantity) || 0);
    },
    get totalProfit() {
        return (parseFloat(this.profitPerUnit) || 0) * (parseFloat(this.quantity) || 0);
    },
    get totalPriceWithProfit() {
        return this.totalPrice + this.totalProfit;
    },
    get totalAllocated() {
        return Object.values(this.allocations).reduce((sum, v) => sum + (parseInt(v) || 0), 0);
    },
    get sisaAlokasi() {
        return this.totalPriceWithProfit - this.totalAllocated;
    },
    fmt(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    },
    autoPlot() {
        let rem = this.totalPriceWithProfit;
        let newAlloc = {};
        let materials = {{ Js::from($projectMaterialsList) }};
        for (let i = 0; i < materials.length; i++) {
            let m = materials[i];
            if (rem > 0) {
                let alloc = Math.min(rem, m.sisa);
                newAlloc[m.id] = alloc;
                rem -= alloc;
            } else {
                newAlloc[m.id] = 0;
            }
        }
        this.allocations = newAlloc;
    },
    resetAllocations() {
        this.allocations = {};
    }
}" x-show="open"
    @open-modal.window="if ($event.detail === 'edit-purchase-modal') open = true"
    @edit-purchase.window="
        purchaseId = $event.detail.id;
        itemName = $event.detail.item_name;
        purchaseCategoryId = $event.detail.purchase_category_id;
        purchaseDate = $event.detail.purchase_date;
        purpose = $event.detail.purpose;
        unitPrice = $event.detail.unit_price;
        profitPerUnit = $event.detail.profit_per_unit || 0;
        profitType = 'nominal';
        updateFromNominal();
        quantity = $event.detail.quantity;
        unit = $event.detail.satuan || $event.detail.unit || '';
        supplier = $event.detail.toko || $event.detail.supplier || '';
        rabStatus = $event.detail.rab_status || 'rab_awal';
        rabNote = $event.detail.rab_note || '';
        open = true;
    "
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col"
        @click.stop>
        {{-- Modal Header --}}
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-amber-50 to-orange-50 shrink-0">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="pencil" class="w-4.5 h-4.5 text-amber-600"></i>
                    Edit Transaksi Pembelian Bahan
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Total Real Tagihan (+Profit): <strong class="text-amber-800 font-extrabold"
                        x-text="fmt(totalPriceWithProfit)"></strong>
                </p>
            </div>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form :action="`/admin/projects/{{ $project->id }}/purchases/${purchaseId}`" method="POST"
            class="flex flex-col overflow-hidden flex-1">
            @csrf @method('PUT')
            <input type="hidden" name="allocation_mode" :value="mode">

            <div class="p-6 overflow-y-auto space-y-4 flex-1">
                {{-- Form Fields --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Bahan yang Dibeli
                            *</label>
                        <input type="text" name="item_name" x-model="itemName" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400 font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori Pembelian *</label>
                        <select name="purchase_category_id" x-model="purchaseCategoryId" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400 bg-white">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($project->purchaseCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Transaksi *</label>
                        <input type="date" name="purchase_date" x-model="purchaseDate" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Keperluan / Catatan</label>
                        <input type="text" name="purpose" x-model="purpose"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Harga Satuan Beli (Rp) *</label>
                        <input type="number" name="unit_price" x-model.number="unitPrice" @input="onUnitPriceChange()"
                            required min="0"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400 font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah / Qty *</label>
                        <input type="number" name="quantity" x-model.number="quantity" @input="autoPlot()" required
                            min="0.01" step="0.01"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400 font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Total Harga Normal (Rp)</label>
                        <div class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-700"
                            x-text="fmt(totalPrice)"></div>
                    </div>
                </div>

                {{-- Profit Margin per Satuan (Opsional) --}}
                <div class="p-3 bg-purple-50/60 rounded-xl border border-purple-200 space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-purple-900">Profit / Margin per Satuan
                            (Opsional)</label>
                        <div class="flex items-center gap-2">
                            <div class="inline-flex p-0.5 bg-purple-100/80 rounded-lg border border-purple-200 text-[10px] font-bold">
                                <button type="button" @click="setProfitType('nominal')"
                                    :class="profitType === 'nominal' ? 'bg-purple-700 text-white shadow-sm' : 'text-purple-700 hover:text-purple-900'"
                                    class="px-2 py-0.5 rounded transition-all">
                                    Rp
                                </button>
                                <button type="button" @click="setProfitType('percent')"
                                    :class="profitType === 'percent' ? 'bg-purple-700 text-white shadow-sm' : 'text-purple-700 hover:text-purple-900'"
                                    class="px-2 py-0.5 rounded transition-all">
                                    %
                                </button>
                            </div>
                            <span class="text-[10px] text-purple-600 bg-purple-100 px-2 py-0.5 rounded-md font-semibold">Internal Owner</span>
                        </div>
                    </div>

                    <input type="hidden" name="profit_per_unit" :value="profitPerUnit">

                    <div x-show="profitType === 'nominal'" class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs font-bold text-purple-500">Rp</span>
                        <input type="number" x-model.number="profitPerUnit" @input="updateFromNominal(); autoPlot()"
                            min="0" placeholder="0 (cth: 1000 per sak)"
                            class="w-full rounded-lg border border-purple-200 pl-9 pr-3 py-2 text-xs font-bold text-purple-900 focus:ring-2 focus:ring-purple-500 bg-white">
                    </div>

                    <div x-show="profitType === 'percent'" class="relative">
                        <input type="number" x-model.number="profitPercent" @input="updateFromPercent(); autoPlot()"
                            min="0" max="1000" step="any" placeholder="0 (cth: 10%)"
                            class="w-full rounded-lg border border-purple-200 pl-3 pr-8 py-2 text-xs font-bold text-purple-900 focus:ring-2 focus:ring-purple-500 bg-white">
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-xs font-bold text-purple-500">%</span>
                    </div>

                    <div class="flex items-center justify-between text-[11px] font-semibold text-purple-700 pt-0.5">
                        <div>
                            <template x-if="profitType === 'percent' && unitPrice > 0 && profitPercent > 0">
                                <span class="text-purple-700 text-[10px]">
                                    <i data-lucide="calculator" class="w-3 h-3 inline"></i>
                                    <span x-text="profitPercent + '% x ' + fmt(unitPrice) + ' = ' + fmt(profitPerUnit) + '/' + (unit || 'satuan')"></span>
                                </span>
                            </template>
                            <template x-if="profitType === 'nominal' && unitPrice > 0 && profitPerUnit > 0 && profitPercent > 0">
                                <span class="text-purple-700 text-[10px]">
                                    <i data-lucide="calculator" class="w-3 h-3 inline"></i>
                                    <span x-text="'Setara ~' + profitPercent + '% dari harga beli'"></span>
                                </span>
                            </template>
                        </div>
                        <div x-show="profitPerUnit > 0">
                            <span>Estimasi Total Profit Transaksi Ini:</span>
                            <strong class="text-purple-900 font-black" x-text="fmt(totalProfit)"></strong>
                        </div>
                    </div>
                </div>

                {{-- Total Real Tagihan (+ Profit) Card --}}
                <div class="p-3 bg-amber-50/70 border border-amber-200 rounded-xl flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-amber-900 uppercase block">Total Harga + Profit (Yang
                            Digunakan)</span>
                        <span class="text-[10px] text-amber-700">Dicatat & dipotong dari anggaran proyek</span>
                    </div>
                    <div class="text-right">
                        <strong class="text-sm font-black text-amber-900" x-text="fmt(totalPriceWithProfit)"></strong>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Satuan *</label>
                        <input type="text" name="satuan" x-model="unit" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Toko / Supplier</label>
                        <input type="text" name="toko" x-model="supplier"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Status Kesepakatan RAB</label>
                        <select name="rab_status" x-model="rabStatus"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400 bg-white font-medium">
                            <option value="rab_awal">Standard RAB (Awal)</option>
                            <option value="belum_dianggarkan">⏳ Belum Dianggarkan di RAB (Dibelikan Dulu)</option>
                            <option value="pekerjaan_tambahan">➕ Belanja Tambahan (Addendum)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Status (Opsional)</label>
                        <input type="text" name="rab_note" x-model="rabNote" placeholder="Contoh: Belanja mendesak instruksi owner"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                    </div>
                </div>

                {{-- Mode Selector Cards --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Mode
                        Pemotongan Anggaran Bahan *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" @click="mode = 'otomatis'; autoPlot();"
                            :class="mode === 'otomatis' ? 'border-emerald-500 bg-emerald-50/70 text-emerald-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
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
                            :class="mode === 'manual' ? 'border-primary-500 bg-primary-50/70 text-primary-900 shadow-sm' :
                                'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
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
                                <div class="font-black text-sm text-amber-400 mt-0.5" x-text="fmt(totalPrice)">
                                </div>
                            </div>
                            <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Plotting</div>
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
                    </div>

                    {{-- Materials Allocation List --}}
                    <div class="space-y-3">
                        <div class="text-xs font-bold text-slate-700 uppercase tracking-wider">Item Bahan RAB Proyek:
                        </div>
                        @foreach ($project->workCategories as $cat)
                            @if ($cat->materials->isNotEmpty())
                                <div class="bg-slate-50 rounded-xl border border-slate-200 p-3 space-y-2">
                                    <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                                        <span class="font-bold text-slate-700 text-xs">{{ $cat->name }}
                                            ({{ $cat->floorLabel() }})</span>
                                    </div>
                                    <div class="space-y-2 pt-1">
                                        @foreach ($cat->materials as $m)
                                            @php $avail = $m->sisaDana(); @endphp
                                            <div
                                                class="flex items-center justify-between gap-3 bg-white p-2.5 rounded-lg border border-slate-200">
                                                <div class="flex-1 min-w-0">
                                                    <div class="font-semibold text-slate-800 text-xs truncate">
                                                        {{ $m->name }}</div>
                                                    <div class="text-[10px] text-slate-400">
                                                        Anggaran: Rp {{ number_format($m->totalAnggaran()) }} • Sisa:
                                                        <strong
                                                            class="{{ $avail > 0 ? 'text-emerald-600' : 'text-slate-400' }}">Rp
                                                            {{ number_format($avail) }}</strong>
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
                    <button type="button" @click="open = false"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">Batal</button>
                    <button type="submit"
                        class="bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                        <i data-lucide="check" class="w-4 h-4"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Rekap Audit Profit Margin Pembelian Material --}}
<div x-data="{ open: false }" x-show="open"
    @open-modal.window="if ($event.detail === 'manage-profit-purchases-modal') open = true"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden max-h-[85vh] flex flex-col"
        @click.stop>
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-purple-900 via-indigo-900 to-slate-900 text-white shrink-0">
            <div>
                <div
                    class="inline-flex items-center gap-1 bg-purple-500/30 text-purple-300 text-[10px] font-extrabold uppercase px-2 py-0.5 rounded border border-purple-400/30 mb-1">
                    🔒 Internal Confidential
                </div>
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <i data-lucide="coins" class="w-4 h-4 text-purple-400"></i>
                    Rekapitulasi Profit Margin Belanja Material
                </h3>
                <p class="text-xs text-purple-200 mt-0.5">Daftar rincian keuntungan margin per transaksi belanja bahan
                    pada proyek {{ $project->name }}</p>
            </div>
            <button @click="open = false" type="button"
                class="text-purple-300 hover:text-white p-1.5 rounded-lg hover:bg-purple-800/50 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        @php
            $profitablePurchases = $project->materialPurchases->filter(fn($p) => $p->profit_per_unit > 0);
            $grandTotalProfitBelanja = $profitablePurchases->sum(fn($p) => $p->totalProfit());
            $priveProfitBelanja = $project->totalMandorWithdrawalsProfit();
            $sisaProfitBelanja = max(0, $grandTotalProfitBelanja - $priveProfitBelanja);
        @endphp

        <div class="p-6 overflow-y-auto space-y-4 flex-1">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="bg-purple-50 border border-purple-200 rounded-xl p-3.5">
                    <span class="text-[10px] font-bold text-purple-900 uppercase block">Total Profit Belanja</span>
                    <span class="text-base font-black text-purple-950 mt-0.5 block">Rp {{ number_format($grandTotalProfitBelanja) }}</span>
                    <span class="text-[10px] text-purple-700">Dari {{ $profitablePurchases->count() }} transaksi</span>
                </div>
                <div class="bg-purple-100/70 border border-purple-200 rounded-xl p-3.5">
                    <span class="text-[10px] font-bold text-purple-900 uppercase block">Telah Ditarik (Prive)</span>
                    <span class="text-base font-black text-purple-800 mt-0.5 block">Rp {{ number_format($priveProfitBelanja) }}</span>
                    <span class="text-[10px] text-purple-700">Prive profit ditarik</span>
                </div>
                <div class="bg-purple-50 border border-purple-200 rounded-xl p-3.5">
                    <span class="text-[10px] font-bold text-purple-900 uppercase block">Sisa Profit Belanja</span>
                    <span class="text-base font-black text-purple-700 mt-0.5 block">Rp {{ number_format($sisaProfitBelanja) }}</span>
                    <span class="text-[10px] text-purple-700">Saldo profit tersedia</span>
                </div>
            </div>

            @if ($profitablePurchases->isEmpty())
                <div class="text-center py-10 border border-dashed border-slate-200 rounded-xl">
                    <i data-lucide="coins" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                    <p class="text-xs font-semibold text-slate-600">Belum ada profit margin yang diset pada catatan
                        transaksi belanja proyek ini.</p>
                    <p class="text-[11px] text-slate-400 mt-1">Anda dapat mengisi field <strong>"Profit / Margin per
                            Satuan"</strong> saat mencatat/edit transaksi belanja bahan.</p>
                </div>
            @else
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-xs">
                        <thead>
                            <tr
                                class="bg-slate-100 text-slate-700 font-bold border-b border-slate-200 uppercase text-[10px]">
                                <th class="text-left py-2.5 px-3">Tgl / Transaksi</th>
                                <th class="text-left py-2.5 px-3">Kategori</th>
                                <th class="text-center py-2.5 px-3">Qty / Jumlah</th>
                                <th class="text-right py-2.5 px-3">Profit / Satuan</th>
                                <th class="text-right py-2.5 px-3">Total Profit Transaksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @foreach ($profitablePurchases as $p)
                                <tr class="hover:bg-purple-50/40">
                                    <td class="py-2.5 px-3 font-bold text-slate-900">
                                        <div>{{ $p->item_name }}</div>
                                        <div class="text-[10px] text-slate-400 font-normal">
                                            {{ \Carbon\Carbon::parse($p->purchase_date)->format('d M Y') }}</div>
                                    </td>
                                    <td class="py-2.5 px-3 text-slate-600">
                                        {{ $p->category ? $p->category->name : 'Tanpa Kategori' }}
                                    </td>
                                    <td class="py-2.5 px-3 text-center text-slate-700">
                                        {{ number_format($p->quantity, 2) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-bold text-purple-700">
                                        Rp {{ number_format($p->profit_per_unit) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-black text-purple-950">
                                        Rp {{ number_format($p->totalProfit()) }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="bg-purple-100/70 font-black text-purple-950 border-t-2 border-purple-300">
                                <td colspan="4" class="py-3 px-3 text-right uppercase text-[11px]">
                                    TOTAL MARGIN PROFIT BELANJA MATERIAL:
                                </td>
                                <td class="py-3 px-3 text-right text-sm">
                                    Rp {{ number_format($grandTotalProfitBelanja) }}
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

{{-- Modal: Kelola Kategori Pembelian Material --}}
<div x-data="{ open: false }" x-show="open"
    @open-modal.window="if ($event.detail === 'manage-purchase-categories-modal') open = true"
    @close-modal.window="open = false" @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-slate-200 overflow-hidden max-h-[85vh] flex flex-col"
        @click.stop>
        {{-- Header --}}
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50 to-slate-50 shrink-0">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="tags" class="w-4 h-4 text-emerald-600"></i>
                    Kelola Kategori Pembelian Material
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Tambah, ubah, atau hapus kategori untuk pengelompokan transaksi belanja bahan.</p>
            </div>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="p-6 overflow-y-auto space-y-5 flex-1">
            {{-- Form Tambah Kategori Baru --}}
            <form action="{{ route('admin.projects.purchase-categories.store', $project) }}" method="POST" class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                @csrf
                <div class="text-xs font-bold text-slate-700 flex items-center justify-between">
                    <span>➕ Tambah Kategori Baru</span>
                </div>
                <div class="flex items-center gap-2">
                    <input type="text" name="name" required placeholder="Nama Kategori (mis. Semen & Pasir)"
                        class="flex-1 rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white font-medium">
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition-all shadow-xs shrink-0">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Simpan
                    </button>
                </div>
            </form>

            @php
                $existingCategories = $project->purchaseCategories()->withCount('purchases')->get();
            @endphp

            <div>
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Daftar Kategori ({{ $existingCategories->count() }})</h4>
                    <form action="{{ route('admin.projects.purchase-categories.seed-defaults', $project) }}" method="POST">
                        @csrf
                        <button type="submit" 
                            class="text-[11px] text-emerald-700 hover:text-emerald-800 font-bold bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1 rounded-lg border border-emerald-200 transition-all">
                            ✨ Isi Kategori Standar
                        </button>
                    </form>
                </div>

                @if ($existingCategories->isEmpty())
                    <div class="text-center py-8 border border-dashed border-slate-200 rounded-xl">
                        <i data-lucide="tag" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                        <p class="text-xs font-semibold text-slate-600">Belum ada kategori pembelian</p>
                        <p class="text-[11px] text-slate-400 mt-1">Gunakan form di atas atau klik "Isi Kategori Standar" untuk memasukkan kategori umum.</p>
                    </div>
                @else
                    <div class="space-y-2">
                        @foreach ($existingCategories as $cat)
                            <div x-data="{ editing: false, editName: '{{ addslashes($cat->name) }}' }" class="p-3 bg-white rounded-xl border border-slate-200 flex items-center justify-between gap-3 hover:border-slate-300 transition-all">
                                <div x-show="!editing" class="flex items-center justify-between w-full">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                                        <span class="text-xs font-bold text-slate-800">{{ $cat->name }}</span>
                                        <span class="text-[10px] text-slate-400 font-medium">({{ $cat->purchases_count }} transaksi)</span>
                                    </div>

                                    <div class="flex items-center gap-1">
                                        <button type="button" @click="editing = true"
                                            class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100 transition-all" title="Edit Kategori">
                                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                        </button>
                                        <form action="{{ route('admin.projects.purchase-categories.destroy', [$project, $cat]) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori {{ addslashes($cat->name) }}? Transaksi dengan kategori ini akan diubah menjadi Tanpa Kategori.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-slate-400 hover:text-rose-600 p-1 rounded-lg hover:bg-slate-100 transition-all" title="Hapus Kategori">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <form x-show="editing" x-cloak action="{{ route('admin.projects.purchase-categories.update', [$project, $cat]) }}" method="POST" class="flex items-center gap-2 w-full">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" x-model="editName" required
                                        class="flex-1 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs text-slate-800 font-medium focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold px-3 py-1.5 rounded-lg transition shrink-0">
                                        Simpan
                                    </button>
                                    <button type="button" @click="editing = false; editName = '{{ addslashes($cat->name) }}'" class="bg-slate-200 hover:bg-slate-300 text-slate-700 text-[11px] font-bold px-2.5 py-1.5 rounded-lg transition shrink-0">
                                        Batal
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end">
            <button type="button" @click="open = false"
                class="px-5 py-2 text-xs font-bold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">
                Tutup
            </button>
        </div>
    </div>
</div>

