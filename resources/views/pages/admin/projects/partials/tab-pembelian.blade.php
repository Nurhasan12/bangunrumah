{{-- ══════════════════════ TAB CATATAN PEMBELIAN BAHAN ══════════════════════ --}}
@php
    $purchases = $project->materialPurchases->sortByDesc('purchase_date')->values();
    $totalPembelianWithProfit = $purchases->sum(fn($p) => $p->grossTotal());
    $totalPembelianNormal = $purchases->sum('total_price');
    $totalGrandProfitBelanja = $purchases->sum(fn($p) => $p->totalProfit());
    $purchaseCategories = $project->purchaseCategories;

    $purchasesForJs = $purchases
        ->map(function ($p) {
            return [
                'id' => $p->id,
                'cat_id' => $p->purchase_category_id ? (string) $p->purchase_category_id : 'uncategorized',
                'date' => $p->purchase_date ? $p->purchase_date->format('Y-m-d') : '',
                'item_name' => strtolower($p->item_name ?? ''),
            ];
        })
        ->values();

    // Calculate breakdown per category
    $categoryBreakdown = [];
    foreach ($purchaseCategories as $cat) {
        $catTotal = $purchases->where('purchase_category_id', $cat->id)->sum(fn($p) => $p->grossTotal());
        $catCount = $purchases->where('purchase_category_id', $cat->id)->count();
        $categoryBreakdown[] = [
            'id' => $cat->id,
            'name' => $cat->name,
            'total' => $catTotal,
            'count' => $catCount,
            'percent' => $totalPembelianWithProfit > 0 ? round(($catTotal / $totalPembelianWithProfit) * 100, 1) : 0,
        ];
    }

    // Uncategorized total
    $uncategorizedTotal = $purchases->whereNull('purchase_category_id')->sum(fn($p) => $p->grossTotal());
    $uncategorizedCount = $purchases->whereNull('purchase_category_id')->count();
    if ($uncategorizedCount > 0 || empty($categoryBreakdown)) {
        $categoryBreakdown[] = [
            'id' => 'uncategorized',
            'name' => 'Tanpa Kategori',
            'total' => $uncategorizedTotal,
            'count' => $uncategorizedCount,
            'percent' =>
                $totalPembelianWithProfit > 0 ? round(($uncategorizedTotal / $totalPembelianWithProfit) * 100, 1) : 0,
        ];
    }
@endphp

<div x-show="tab==='pembelian'" x-cloak x-data="{
    subtab: 'pencatatan',
    searchName: '',
    selectedCategory: 'all',
    startDate: '',
    endDate: '',
    currentPage: 1,
    perPage: 30,
    showProfit: false,
    allPurchases: @js($purchasesForJs),

    get filteredIndices() {
        return this.allPurchases
            .map((p, idx) => ({ ...p, originalIndex: idx }))
            .filter(p => {
                if (this.searchName.trim() !== '' && !p.item_name.includes(this.searchName.trim().toLowerCase())) return false;
                if (this.selectedCategory !== 'all' && this.selectedCategory !== p.cat_id) return false;
                if (this.startDate && p.date && p.date < this.startDate) return false;
                if (this.endDate && p.date && p.date > this.endDate) return false;
                return true;
            });
    },

    get totalFiltered() {
        return this.filteredIndices.length;
    },

    get totalPages() {
        return Math.ceil(this.totalFiltered / this.perPage) || 1;
    },

    get visibleIndices() {
        let start = (this.currentPage - 1) * this.perPage;
        return new Set(this.filteredIndices.slice(start, start + this.perPage).map(item => item.originalIndex));
    },

    isRowVisible(idx) {
        return this.visibleIndices.has(idx);
    },

    resetFilters() {
        this.searchName = '';
        this.selectedCategory = 'all';
        this.startDate = '';
        this.endDate = '';
        this.currentPage = 1;
    }
}" class="space-y-5">

    {{-- Top Header & Sub-Tab Button Toggle --}}
    <div
        class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="shopping-cart" class="w-4 h-4 text-emerald-600"></i>
                Pembelian & Pengeluaran Bahan Material
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Pilih menu di samping untuk mengelola catatan transaksi atau memantau rekap tracking pengeluaran per
                kategori.
            </p>
        </div>

        {{-- Toggle Buttons --}}
        <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-xl border border-slate-200/80 shrink-0">
            <button @click="subtab = 'pencatatan'"
                :class="subtab === 'pencatatan' ? 'bg-white text-emerald-700 shadow-sm font-extrabold' :
                    'text-slate-600 hover:text-slate-900 font-semibold'"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs transition-all">
                <i data-lucide="receipt" class="w-3.5 h-3.5"></i> Catatan Pembelian
            </button>
            <button @click="subtab = 'tracking'"
                :class="subtab === 'tracking' ? 'bg-white text-emerald-700 shadow-sm font-extrabold' :
                    'text-slate-600 hover:text-slate-900 font-semibold'"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs transition-all">
                <i data-lucide="pie-chart" class="w-3.5 h-3.5"></i> Tracking Pengeluaran
            </button>
        </div>
    </div>

    {{-- ════════════════════ SUB-VIEW 1: CATATAN PEMBELIAN ════════════════════ --}}
    <div x-show="subtab === 'pencatatan'" class="space-y-4">
        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-emerald-100 text-emerald-700 rounded-xl">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="text-[10px] uppercase font-bold text-slate-400">Total Pengeluaran Real (+Profit)</div>
                    <div class="text-base font-black text-emerald-700">Rp {{ number_format($totalPembelianWithProfit) }}
                    </div>
                    <div class="text-[10px] text-slate-500 font-medium">Harga Beli Normal: Rp
                        {{ number_format($totalPembelianNormal) }}</div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button @click="$dispatch('open-modal','manage-profit-purchases-modal')"
                    class="inline-flex items-center gap-1.5 bg-purple-50 text-purple-700 border border-purple-200 text-xs font-bold px-3 py-2 rounded-xl hover:bg-purple-100 transition-all shadow-2xs">
                    <i data-lucide="coins" class="w-3.5 h-3.5 text-purple-600"></i> 🔒 Rekap Profit Belanja
                </button>
                <button @click="$dispatch('open-modal','manage-purchase-categories-modal')"
                    class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold px-3.5 py-2 rounded-xl transition-all border border-slate-200 shadow-sm">
                    <i data-lucide="tags" class="w-3.5 h-3.5 text-slate-500"></i> Kelola Kategori
                </button>
                <button @click="$dispatch('open-modal','add-purchase-modal')"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition-all shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i> Catat Pembelian Baru
                </button>
            </div>
        </div>

        {{-- Privately Masked Profit Margin Bar with Hover-to-Reveal --}}
        <div
            class="bg-gradient-to-r from-purple-900 via-indigo-900 to-slate-900 text-white p-3.5 rounded-2xl border border-purple-700/60 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-xl bg-purple-500/20 text-purple-300 border border-purple-400/30 flex items-center justify-center shrink-0">
                    <i data-lucide="coins" class="w-5 h-5 text-purple-300"></i>
                </div>
                <div>
                    <div
                        class="text-[10px] font-extrabold uppercase tracking-wider text-purple-300 flex items-center gap-1.5">
                        <span>Total Profit Belanja Material (Kas Pemilik Internal)</span>
                        <span
                            class="bg-purple-500/30 text-purple-200 px-1.5 py-0.5 rounded text-[9px]">Confidential</span>
                    </div>
                    <div class="text-base font-black tracking-tight mt-0.5 font-mono">
                        <span x-show="showProfit" class="text-emerald-400">Rp
                            {{ number_format($totalGrandProfitBelanja) }}</span>
                        <span x-show="!showProfit" class="text-purple-300 select-none">•••••••••••••</span>
                    </div>
                </div>
            </div>
            <div class="shrink-0">
                <button type="button"
                    @click="showProfit = !showProfit; if(window.lucide) setTimeout(() => lucide.createIcons(), 50)"
                    class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-500 text-white text-xs font-bold px-4 py-2 rounded-xl transition-all shadow-md active:scale-95 cursor-pointer border border-purple-400/40 select-none">
                    <i data-lucide="eye" class="w-4 h-4" x-show="!showProfit"></i>
                    <i data-lucide="eye-off" class="w-4 h-4" x-show="showProfit" x-cloak></i>
                    <span
                        x-text="showProfit ? 'Profit Terbuka (Klik untuk Sembunyikan)' : 'Klik / Sentuh untuk Lihat Profit'"></span>
                </button>
            </div>
        </div>

        @if ($purchases->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-14 text-center">
                <i data-lucide="shopping-bag" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
                <p class="text-sm font-semibold text-slate-600 mb-1">Belum ada catatan pembelian bahan</p>
                <p class="text-xs text-slate-400 mb-4">Klik tombol di bawah untuk mencatat transaksi pembelian bahan
                    material baru</p>
                <div class="flex items-center justify-center gap-3">
                    <button @click="$dispatch('open-modal','manage-purchase-categories-modal')"
                        class="inline-flex items-center gap-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold px-4 py-2 rounded-xl transition-all border border-slate-200">
                        <i data-lucide="tags" class="w-3.5 h-3.5"></i> Kelola Kategori
                    </button>
                    <button @click="$dispatch('open-modal','add-purchase-modal')"
                        class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                        <i data-lucide="plus" class="w-4 h-4"></i> Catat Pembelian Pertama
                    </button>
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                {{-- Filter Bar: Cari Nama Bahan, Kategori & Filter Pertanggal --}}
                <div
                    class="p-4 border-b border-slate-100 bg-slate-50/80 flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                        {{-- Search Input Filter --}}
                        <div class="flex items-center gap-1.5">
                            <span class="flex items-center gap-1 text-xs font-bold text-slate-600">
                                <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400"></i> Cari Bahan:
                            </span>
                            <div class="relative w-48 sm:w-56">
                                <input type="text" x-model="searchName" @input="currentPage = 1"
                                    placeholder="Nama bahan yang dibeli..."
                                    class="w-full rounded-xl border border-slate-200 pl-8 pr-7 py-1.5 text-xs text-slate-700 bg-white font-medium focus:ring-2 focus:ring-emerald-500 focus:outline-none shadow-2xs">

                                <!-- Icon Kiri (Search) -->
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2.5">
                                    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400"></i>
                                </div>

                                <!-- Tombol / Icon Kanan (Clear X) -->
                                <div class="absolute inset-y-0 right-0 flex items-center pr-2">
                                    <button type="button" x-show="searchName !== ''"
                                        @click="searchName = ''; currentPage = 1"
                                        class="flex items-center justify-center text-slate-400 hover:text-slate-600 focus:outline-none">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Kategori Filter --}}
                        <div class="flex items-center gap-1.5">
                            <span class="text-xs font-bold text-slate-600 flex items-center gap-1">
                                <i data-lucide="filter" class="w-3.5 h-3.5 text-slate-400"></i> Kategori:
                            </span>
                            <select x-model="selectedCategory" @change="currentPage = 1"
                                class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs text-slate-700 bg-white font-medium focus:ring-2 focus:ring-emerald-500 focus:outline-none shadow-2xs">
                                <option value="all">🔍 Semua Kategori ({{ $purchases->count() }})</option>
                                @foreach ($purchaseCategories as $cat)
                                    <option value="{{ $cat->id }}">🏷️ {{ $cat->name }}
                                        ({{ $purchases->where('purchase_category_id', $cat->id)->count() }})</option>
                                @endforeach
                                @if ($uncategorizedCount > 0)
                                    <option value="uncategorized">⚪ Tanpa Kategori ({{ $uncategorizedCount }})</option>
                                @endif
                            </select>
                        </div>

                        {{-- Filter Pertanggal (Mulai & Selesai) --}}
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-bold text-slate-600 flex items-center gap-1">
                                <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i> Tanggal Beli:
                            </span>
                            <input type="date" x-model="startDate" @change="currentPage = 1"
                                class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs text-slate-700 bg-white font-medium focus:ring-2 focus:ring-emerald-500 focus:outline-none shadow-2xs">
                            <span class="text-xs text-slate-400 font-semibold">s/d</span>
                            <input type="date" x-model="endDate" @change="currentPage = 1"
                                class="rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs text-slate-700 bg-white font-medium focus:ring-2 focus:ring-emerald-500 focus:outline-none shadow-2xs">
                        </div>
                    </div>

                    {{-- Reset Filter Button --}}
                    <div class="flex items-center gap-2 shrink-0">
                        <button
                            x-show="searchName !== '' || selectedCategory !== 'all' || startDate !== '' || endDate !== ''"
                            @click="resetFilters()"
                            class="inline-flex items-center gap-1 text-[11px] text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-xl font-bold transition-all border border-rose-200/60 shadow-2xs">
                            <i data-lucide="rotate-ccw" class="w-3 h-3"></i> Reset Filter
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr
                                class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase text-[10px]">
                                <th class="text-left px-5 py-3">Tanggal Beli</th>
                                <th class="text-left px-3 py-3">Kategori</th>
                                <th class="text-left px-3 py-3">Bahan yang Dibeli</th>
                                <th class="text-right px-3 py-3">Harga Beli Normal</th>
                                <th class="text-right px-3 py-3 text-purple-700">Profit/Satuan</th>
                                <th class="text-center px-3 py-3">Qty</th>
                                <th class="text-right px-3 py-3">Total Normal</th>
                                <th class="text-right px-3 py-3 text-emerald-800 bg-emerald-50/50">Total + Profit (Ril)
                                </th>
                                <th class="text-left px-3 py-3">Keperluan / Catatan</th>
                                <th class="text-left px-3 py-3">Pemotongan Anggaran</th>
                                <th class="text-center px-5 py-3 w-20">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($purchases as $index => $p)
                                @php
                                    $catIdStr = $p->purchase_category_id
                                        ? (string) $p->purchase_category_id
                                        : 'uncategorized';
                                @endphp
                                <tr class="table-row-hover" x-show="isRowVisible({{ $index }})">
                                    <td class="px-5 py-3.5 font-medium text-slate-600 whitespace-nowrap">
                                        {{ $p->purchase_date ? $p->purchase_date->format('d M Y') : '-' }}
                                    </td>
                                    <td class="px-3 py-3.5 whitespace-nowrap">
                                        @if ($p->category)
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                                🏷️ {{ $p->category->name }}
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-slate-100 text-slate-500 border border-slate-200">
                                                ⚪ Tanpa Kategori
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3.5 font-bold text-slate-800">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span>{{ $p->item_name }}</span>
                                            @if ($p->rab_status && $p->rab_status !== 'rab_awal')
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] font-extrabold border {{ $p->rabBadgeClass() }}"
                                                    @if ($p->rab_note) title="{{ $p->rab_note }}" @endif>
                                                    {{ $p->rabStatusLabel() }}
                                                </span>
                                            @endif
                                        </div>
                                        @if ($p->rab_note && $p->rab_status !== 'rab_awal')
                                            <div class="text-[10px] text-slate-500 font-normal italic mt-0.5">💬
                                                {{ $p->rab_note }}</div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3.5 text-right font-medium text-slate-600 whitespace-nowrap">
                                        Rp {{ number_format($p->unit_price) }}
                                    </td>
                                    {{-- Privat Profit Margin Column --}}
                                    <td
                                        class="px-3 py-3.5 text-right font-bold text-purple-700 whitespace-nowrap bg-purple-50/30">
                                        @if ($p->profit_per_unit > 0)
                                            <span x-show="showProfit">Rp
                                                {{ number_format($p->profit_per_unit) }}</span>
                                            <span x-show="!showProfit"
                                                class="text-purple-300 font-mono select-none">••••••</span>
                                        @else
                                            <span class="text-slate-400 text-[10px] font-normal">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3.5 text-center font-bold text-slate-700 whitespace-nowrap">
                                        {{ number_format($p->quantity, 2) }} <span
                                            class="text-[10px] text-slate-400 font-normal">{{ $p->satuan ?? ($p->unit ?? '') }}</span>
                                    </td>
                                    <td class="px-3 py-3.5 text-right font-medium text-slate-600 whitespace-nowrap">
                                        Rp {{ number_format($p->total_price) }}
                                    </td>
                                    <td
                                        class="px-3 py-3.5 text-right font-black text-emerald-800 bg-emerald-50/40 whitespace-nowrap">
                                        Rp {{ number_format($p->grossTotal()) }}
                                    </td>
                                    <td class="px-3 py-3.5 text-slate-500 italic max-w-xs truncate">
                                        <div>{{ $p->purpose ?? '-' }}</div>
                                        @if ($p->toko ?? $p->supplier)
                                            <div class="text-[10px] text-slate-400 not-italic font-medium">🏪
                                                {{ $p->toko ?? $p->supplier }}</div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3.5">
                                        <div class="space-y-1">
                                            @if ($p->allocation_mode === 'manual')
                                                <span
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-primary-100 text-primary-800 border border-primary-200">
                                                    🎯 Manual
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    ⚡ Otomatis
                                                </span>
                                            @endif

                                            @if ($p->allocations->isNotEmpty())
                                                <div
                                                    class="text-[10px] text-slate-500 bg-slate-50 p-1.5 rounded-lg border border-slate-200 max-w-[200px]">
                                                    @foreach ($p->allocations as $alloc)
                                                        <div class="truncate">
                                                            •
                                                            {{ $alloc->material ? $alloc->material->name : 'Bahan' }}:
                                                            <strong class="text-slate-700">Rp
                                                                {{ number_format($alloc->amount) }}</strong>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-1">
                                            @php
                                                $allocMap = [];
                                                foreach ($p->allocations as $al) {
                                                    $allocMap[$al->material_id] = $al->amount;
                                                }
                                            @endphp
                                            <button type="button" x-data
                                                @click="$dispatch('edit-purchase', {
                                                    id: {{ $p->id }},
                                                    purchase_category_id: {{ $p->purchase_category_id ?? 'null' }},
                                                    item_name: '{{ addslashes($p->item_name) }}',
                                                    purchase_date: '{{ $p->purchase_date ? $p->purchase_date->toDateString() : '' }}',
                                                    unit_price: {{ $p->unit_price }},
                                                    profit_per_unit: {{ $p->profit_per_unit ?? 0 }},
                                                    quantity: {{ $p->quantity }},
                                                    satuan: '{{ addslashes($p->satuan ?? ($p->unit ?? '')) }}',
                                                    unit: '{{ addslashes($p->satuan ?? ($p->unit ?? '')) }}',
                                                    toko: '{{ addslashes($p->toko ?? ($p->supplier ?? '')) }}',
                                                    supplier: '{{ addslashes($p->toko ?? ($p->supplier ?? '')) }}',
                                                    total_price: {{ $p->total_price }},
                                                    total_price_with_profit: {{ $p->grossTotal() }},
                                                    purpose: '{{ addslashes($p->purpose ?? '') }}',
                                                    allocation_mode: '{{ $p->allocation_mode }}',
                                                    allocations: {{ json_encode($allocMap) }},
                                                    rab_status: '{{ $p->rab_status ?? 'rab_awal' }}',
                                                    rab_note: '{{ addslashes($p->rab_note ?? '') }}'
                                                })"
                                                class="text-slate-400 hover:text-emerald-600 p-1.5 rounded-xl hover:bg-emerald-50 transition-all border border-slate-200 bg-white"
                                                title="Edit Transaksi">
                                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            </button>

                                            <form
                                                action="{{ route('admin.projects.purchases.destroy', [$project, $p]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus transaksi {{ addslashes($p->item_name) }}? Pemotongan anggaran akan dikembalikan.')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="text-slate-400 hover:text-rose-600 p-1.5 rounded-xl hover:bg-rose-50 transition-all border border-slate-200 bg-white"
                                                    title="Hapus Transaksi">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            <tr x-show="totalFiltered === 0" x-cloak>
                                <td colspan="10" class="px-5 py-10 text-center text-slate-400">
                                    <i data-lucide="search-x" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                                    <p class="text-xs font-semibold text-slate-500">Tidak ada catatan pembelian yang
                                        sesuai dengan pencarian / filter.</p>
                                    <button type="button" @click="resetFilters()"
                                        class="mt-2 inline-flex items-center gap-1 text-xs text-emerald-600 font-bold hover:underline">
                                        <i data-lucide="rotate-ccw" class="w-3 h-3"></i> Reset Filter
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Controls (Max 30 row data) --}}
                <div
                    class="px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                    <div class="text-slate-500 font-medium">
                        Menampilkan <strong class="text-slate-800"
                            x-text="totalFiltered > 0 ? ((currentPage - 1) * perPage + 1) : 0"></strong>
                        s/d <strong class="text-slate-800"
                            x-text="Math.min(currentPage * perPage, totalFiltered)"></strong>
                        dari <strong class="text-slate-800" x-text="totalFiltered"></strong> data transaksi
                        <template
                            x-if="searchName !== '' || selectedCategory !== 'all' || startDate !== '' || endDate !== ''">
                            <span class="text-emerald-700 font-semibold">(difilter)</span>
                        </template>
                    </div>

                    <div class="flex items-center gap-1.5" x-show="totalPages > 1">
                        <button type="button" @click="currentPage = Math.max(1, currentPage - 1)"
                            :disabled="currentPage === 1"
                            :class="currentPage === 1 ? 'opacity-40 cursor-not-allowed bg-slate-100 text-slate-400' :
                                'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 shadow-2xs'"
                            class="px-3 py-1.5 rounded-xl font-semibold transition-all">
                            ‹ Sblm
                        </button>

                        <span class="px-2 font-bold text-slate-700">
                            Halaman <span x-text="currentPage"></span> / <span x-text="totalPages"></span>
                        </span>

                        <button type="button" @click="currentPage = Math.min(totalPages, currentPage + 1)"
                            :disabled="currentPage === totalPages"
                            :class="currentPage === totalPages ? 'opacity-40 cursor-not-allowed bg-slate-100 text-slate-400' :
                                'bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 shadow-2xs'"
                            class="px-3 py-1.5 rounded-xl font-semibold transition-all">
                            Sljt ›
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- ════════════════════ SUB-VIEW 2: TRACKING PENGELUARAN PER KATEGORI ════════════════════ --}}
    <div x-show="subtab === 'tracking'" class="space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($categoryBreakdown as $c)
                <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs flex flex-col justify-between">
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="text-xs font-bold text-slate-800">{{ $c['name'] }}</span>
                            <span class="text-[10px] text-slate-400 block mt-0.5">{{ $c['count'] }} Transaksi
                                Pembelian</span>
                        </div>
                        <span
                            class="text-xs font-black text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">
                            {{ $c['percent'] }}%
                        </span>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center text-xs">
                        <span class="text-slate-500 font-semibold">Total Pengeluaran Real (+Profit):</span>
                        <strong class="text-slate-900 font-extrabold">Rp {{ number_format($c['total']) }}</strong>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
