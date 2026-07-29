{{-- ══════════════════════ MODALS: PEMBELIAN BAHAN & MATERIAL ══════════════════════ --}}

{{-- Modal: Catat Pembelian Bahan --}}
<div x-data="{
    open: false,
    mode: 'otomatis',
    itemName: '',
    purchaseCategoryId: '',
    purpose: '',
    unitPrice: 0,
    quantity: 1,
    unit: 'sak',
    supplier: '',
    allocations: {},
    get totalPrice() {
        return (parseFloat(this.unitPrice) || 0) * (parseFloat(this.quantity) || 0);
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
        <div
            class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50 to-teal-50 shrink-0">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="shopping-cart" class="w-4.5 h-4.5 text-emerald-600"></i>
                    Catat Transaksi Pembelian Bahan
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Total Pengeluaran: <strong class="text-emerald-700 font-extrabold"
                        x-text="fmt(totalPrice)"></strong>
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
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Harga Satuan (Rp) *</label>
                        <input type="number" name="unit_price" x-model.number="unitPrice" @input="autoPlot()"
                            required min="0" placeholder="75000"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah / Qty *</label>
                        <input type="number" name="quantity" x-model.number="quantity" @input="autoPlot()" required
                            min="0.01" step="0.01" value="1"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Total Harga (Rp)</label>
                        <div class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-emerald-700"
                            x-text="fmt(totalPrice)"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Satuan *</label>
                        <input type="text" name="unit" x-model="unit" required placeholder="sak, m3, btg"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Toko / Supplier
                            (Opsional)</label>
                        <input type="text" name="supplier" x-model="supplier" placeholder="Contoh: TB Bangun Jaya"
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
    quantity: 1,
    unit: 'sak',
    supplier: '',
    allocations: {},
    get totalPrice() {
        return (parseFloat(this.unitPrice) || 0) * (parseFloat(this.quantity) || 0);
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
        itemName = $event.detail.item_name;
        purchaseCategoryId = $event.detail.purchase_category_id;
        purchaseDate = $event.detail.purchase_date;
        purpose = $event.detail.purpose;
        unitPrice = $event.detail.unit_price;
        quantity = $event.detail.quantity;
        unit = $event.detail.unit;
        supplier = $event.detail.supplier;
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
                    Total Pengeluaran: <strong class="text-amber-800 font-extrabold"
                        x-text="fmt(totalPrice)"></strong>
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
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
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
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Harga Satuan (Rp) *</label>
                        <input type="number" name="unit_price" x-model.number="unitPrice" @input="autoPlot()"
                            required min="0"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah / Qty *</label>
                        <input type="number" name="quantity" x-model.number="quantity" @input="autoPlot()" required
                            min="0.01" step="0.01"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Total Harga (Rp)</label>
                        <div class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-amber-700"
                            x-text="fmt(totalPrice)"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Satuan *</label>
                        <input type="text" name="unit" x-model="unit" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-amber-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Toko / Supplier</label>
                        <input type="text" name="supplier" x-model="supplier"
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
