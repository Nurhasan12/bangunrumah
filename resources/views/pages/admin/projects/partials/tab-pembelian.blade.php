{{-- ══════════════════════ TAB CATATAN PEMBELIAN BAHAN ══════════════════════ --}}
<div x-show="tab==='pembelian'" x-cloak x-data="{ subtab: 'pencatatan', selectedCategory: 'all' }" class="space-y-5">
    @php
        $purchases = $project->materialPurchases()->with(['category', 'allocations.material'])->latest('purchase_date')->get();
        $totalPembelian = $purchases->sum('total_price');
        $purchaseCategories = $project->purchaseCategories()->get();

        // Calculate breakdown per category
        $categoryBreakdown = [];
        foreach ($purchaseCategories as $cat) {
            $catTotal = $purchases->where('purchase_category_id', $cat->id)->sum('total_price');
            $catCount = $purchases->where('purchase_category_id', $cat->id)->count();
            $categoryBreakdown[] = [
                'id' => $cat->id,
                'name' => $cat->name,
                'total' => $catTotal,
                'count' => $catCount,
                'percent' => $totalPembelian > 0 ? round(($catTotal / $totalPembelian) * 100, 1) : 0,
            ];
        }

        // Uncategorized total
        $uncategorizedTotal = $purchases->whereNull('purchase_category_id')->sum('total_price');
        $uncategorizedCount = $purchases->whereNull('purchase_category_id')->count();
        if ($uncategorizedCount > 0 || empty($categoryBreakdown)) {
            $categoryBreakdown[] = [
                'id' => 'uncategorized',
                'name' => 'Tanpa Kategori',
                'total' => $uncategorizedTotal,
                'count' => $uncategorizedCount,
                'percent' => $totalPembelian > 0 ? round(($uncategorizedTotal / $totalPembelian) * 100, 1) : 0,
            ];
        }
    @endphp

    {{-- Top Header & Sub-Tab Button Toggle --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="shopping-cart" class="w-4 h-4 text-emerald-600"></i>
                Pembelian & Pengeluaran Bahan Material
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Pilih menu di samping untuk mengelola catatan transaksi atau memantau rekap tracking pengeluaran per kategori.
            </p>
        </div>

        {{-- Toggle Buttons --}}
        <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-xl border border-slate-200/80 shrink-0">
            <button @click="subtab = 'pencatatan'"
                :class="subtab === 'pencatatan' ? 'bg-white text-emerald-700 shadow-sm font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold'"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs transition-all">
                <i data-lucide="receipt" class="w-3.5 h-3.5"></i> Catatan Pembelian
            </button>
            <button @click="subtab = 'tracking'"
                :class="subtab === 'tracking' ? 'bg-white text-emerald-700 shadow-sm font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold'"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs transition-all">
                <i data-lucide="pie-chart" class="w-3.5 h-3.5"></i> Tracking Pengeluaran
            </button>
        </div>
    </div>

    {{-- ════════════════════ SUB-VIEW 1: CATATAN PEMBELIAN ════════════════════ --}}
    <div x-show="subtab === 'pencatatan'" class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-emerald-100 text-emerald-700 rounded-xl">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="text-[10px] uppercase font-bold text-slate-400">Total Pengeluaran Pembelian</div>
                    <div class="text-base font-black text-emerald-700">Rp {{ number_format($totalPembelian) }}</div>
                </div>
            </div>

            <div class="flex items-center gap-2">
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

        @if ($purchases->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-14 text-center">
                <i data-lucide="shopping-bag" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
                <p class="text-sm font-semibold text-slate-600 mb-1">Belum ada catatan pembelian bahan</p>
                <p class="text-xs text-slate-400 mb-4">Klik tombol di bawah untuk mencatat transaksi pembelian bahan material baru</p>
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
                {{-- Filter Bar --}}
                <div class="p-4 border-b border-slate-100 bg-slate-50/70 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div class="flex items-center gap-2 text-xs font-bold text-slate-700">
                        <i data-lucide="filter" class="w-3.5 h-3.5 text-slate-400"></i>
                        <span>Filter Berdasarkan Kategori:</span>
                    </div>
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <select x-model="selectedCategory"
                            class="w-full sm:w-64 rounded-xl border border-slate-200 px-3 py-1.5 text-xs text-slate-700 bg-white font-medium focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            <option value="all">🔍 Semua Kategori ({{ $purchases->count() }})</option>
                            @foreach ($purchaseCategories as $cat)
                                <option value="{{ $cat->id }}">🏷️ {{ $cat->name }} ({{ $purchases->where('purchase_category_id', $cat->id)->count() }})</option>
                            @endforeach
                            @if ($uncategorizedCount > 0)
                                <option value="uncategorized">⚪ Tanpa Kategori ({{ $uncategorizedCount }})</option>
                            @endif
                        </select>
                        <button x-show="selectedCategory !== 'all'" @click="selectedCategory = 'all'"
                            class="text-[11px] text-slate-500 hover:text-slate-800 bg-slate-200/80 px-2.5 py-1 rounded-lg font-semibold transition-all">
                            Reset
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase">
                                <th class="text-left px-5 py-3">Tanggal Beli</th>
                                <th class="text-left px-3 py-3">Kategori</th>
                                <th class="text-left px-3 py-3">Bahan yang Dibeli</th>
                                <th class="text-right px-3 py-3">Harga Satuan</th>
                                <th class="text-center px-3 py-3">Jumlah</th>
                                <th class="text-right px-3 py-3">Total Harga</th>
                                <th class="text-left px-3 py-3">Keperluan / Catatan</th>
                                <th class="text-left px-3 py-3">Pemotongan Anggaran</th>
                                <th class="text-center px-5 py-3 w-20">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($purchases as $p)
                                @php
                                    $catIdStr = $p->purchase_category_id ? (string) $p->purchase_category_id : 'uncategorized';
                                @endphp
                                <tr class="table-row-hover" x-show="selectedCategory === 'all' || selectedCategory === '{{ $catIdStr }}'">
                                    <td class="px-5 py-3.5 font-medium text-slate-600 whitespace-nowrap">
                                        {{ $p->purchase_date ? $p->purchase_date->format('d M Y') : '-' }}
                                    </td>
                                    <td class="px-3 py-3.5 whitespace-nowrap">
                                        @if ($p->category)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                                🏷️ {{ $p->category->name }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-slate-100 text-slate-500 border border-slate-200">
                                                ⚪ Tanpa Kategori
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3.5 font-bold text-slate-800">
                                        {{ $p->item_name }}
                                    </td>
                                    <td class="px-3 py-3.5 text-right font-medium text-slate-600 whitespace-nowrap">
                                        Rp {{ number_format($p->unit_price) }}
                                    </td>
                                    <td class="px-3 py-3.5 text-center font-bold text-slate-700 whitespace-nowrap">
                                        {{ number_format($p->quantity, 2) }}
                                    </td>
                                    <td class="px-3 py-3.5 text-right font-extrabold text-emerald-700 whitespace-nowrap">
                                        Rp {{ number_format($p->total_price) }}
                                    </td>
                                    <td class="px-3 py-3.5 text-slate-500 italic max-w-xs truncate">
                                        {{ $p->purpose ?? '-' }}
                                    </td>
                                    <td class="px-3 py-3.5">
                                        <div class="space-y-1">
                                            @if ($p->allocation_mode === 'manual')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-primary-100 text-primary-800 border border-primary-200">
                                                    🎯 Manual
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    ⚡ Otomatis
                                                </span>
                                            @endif

                                            @if ($p->allocations->isNotEmpty())
                                                <div class="text-[10px] text-slate-500 bg-slate-50 p-1.5 rounded-lg border border-slate-200 max-w-[200px]">
                                                    @foreach ($p->allocations as $alloc)
                                                        <div class="truncate">
                                                            • {{ $alloc->material ? $alloc->material->name : 'Bahan' }}:
                                                            <strong class="text-slate-700">Rp {{ number_format($alloc->amount) }}</strong>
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
                                                    quantity: {{ $p->quantity }},
                                                    total_price: {{ $p->total_price }},
                                                    purpose: '{{ addslashes($p->purpose ?? '') }}',
                                                    allocation_mode: '{{ $p->allocation_mode }}',
                                                    allocations: {{ json_encode($allocMap) }}
                                                }); $dispatch('open-modal', 'edit-purchase-modal')"
                                                class="text-slate-400 hover:text-emerald-600 p-1.5 rounded-lg hover:bg-emerald-50 transition-all"
                                                title="Edit Pembelian">
                                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            </button>

                                            <form action="{{ route('admin.projects.purchases.destroy', [$project, $p]) }}"
                                                method="POST" onsubmit="return confirm('Hapus catatan pembelian {{ addslashes($p->item_name) }}? Pemotongan anggaran akan dikembalikan.')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="text-slate-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all"
                                                    title="Hapus Pembelian">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    {{-- ════════════════════ SUB-VIEW 2: TRACKING PENGELUARAN ════════════════════ --}}
    <div x-show="subtab === 'tracking'" class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-900 text-white p-5 rounded-2xl shadow-md">
            <div>
                <div class="text-xs uppercase font-extrabold text-emerald-400 flex items-center gap-1.5 mb-1">
                    <i data-lucide="pie-chart" class="w-4 h-4"></i> Dashboard Tracking Pengeluaran
                </div>
                <h4 class="text-lg font-black">Rekap Peruntukan Dana Pembelian per Kategori</h4>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <div class="text-[10px] uppercase font-bold text-slate-400">Total Terpakai</div>
                    <div class="text-base font-black text-emerald-400">Rp {{ number_format($totalPembelian) }}</div>
                </div>
                <button @click="$dispatch('open-modal','manage-purchase-categories-modal')"
                    class="inline-flex items-center gap-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold px-3.5 py-2 rounded-xl transition-all border border-slate-700">
                    <i data-lucide="tags" class="w-3.5 h-3.5 text-emerald-400"></i> Kelola Kategori
                </button>
            </div>
        </div>

        {{-- Cards Grid per Category --}}
        @if ($purchases->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                <i data-lucide="pie-chart" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
                <p class="text-sm font-semibold text-slate-600 mb-1">Belum ada pengeluaran pembelian</p>
                <p class="text-xs text-slate-400">Silakan lakukan pencatatan pembelian terlebih dahulu di sub-menu "Catatan Pembelian".</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($categoryBreakdown as $b)
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4 flex flex-col justify-between">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-sm text-slate-800 truncate max-w-[170px]" title="{{ $b['name'] }}">
                                    🏷️ {{ $b['name'] }}
                                </span>
                                <span class="text-xs font-extrabold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $b['percent'] }}%
                                </span>
                            </div>

                            <div class="text-xl font-black text-slate-900">
                                Rp {{ number_format($b['total']) }}
                            </div>

                            <div class="text-xs text-slate-500 font-medium">
                                {{ $b['count'] }} Transaksi Pembelian
                            </div>
                        </div>

                        {{-- Progress Bar --}}
                        <div class="space-y-1.5 pt-2 border-t border-slate-100">
                            <div class="flex items-center justify-between text-[11px] text-slate-400 font-semibold">
                                <span>Porsi Pengeluaran</span>
                                <span>{{ $b['percent'] }}% dari Total</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-emerald-600 h-full rounded-full transition-all duration-500" style="width: {{ $b['percent'] }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Breakdown Detail Table per Category --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-4">
                <h4 class="text-xs font-extrabold uppercase text-slate-700 tracking-wider flex items-center gap-2">
                    <i data-lucide="table" class="w-4 h-4 text-emerald-600"></i>
                    Rincian Pembelian Berdasarkan Kategori
                </h4>

                <div class="space-y-4 divide-y divide-slate-100">
                    @foreach ($categoryBreakdown as $b)
                        @php
                            $catPurchases = $b['id'] === 'uncategorized'
                                ? $purchases->whereNull('purchase_category_id')
                                : $purchases->where('purchase_category_id', $b['id']);
                        @endphp

                        @if ($catPurchases->isNotEmpty())
                            <div class="pt-4 first:pt-0 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-xs text-slate-800">
                                        🏷️ {{ $b['name'] }}
                                    </span>
                                    <span class="text-xs font-black text-emerald-700">
                                        Subtotal: Rp {{ number_format($b['total']) }}
                                    </span>
                                </div>

                                <div class="bg-slate-50 rounded-xl border border-slate-200/80 overflow-hidden">
                                    <table class="w-full text-xs">
                                        <thead>
                                            <tr class="text-slate-400 border-b border-slate-200/60 text-[10px] uppercase font-bold text-left bg-slate-100/50">
                                                <th class="px-3 py-2">Tanggal</th>
                                                <th class="px-3 py-2">Bahan Material</th>
                                                <th class="px-3 py-2 text-right">Harga Satuan</th>
                                                <th class="px-3 py-2 text-center">Jumlah</th>
                                                <th class="px-3 py-2 text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-200/50">
                                            @foreach ($catPurchases as $cp)
                                                <tr>
                                                    <td class="px-3 py-2 text-slate-500 font-medium whitespace-nowrap">{{ $cp->purchase_date ? $cp->purchase_date->format('d M Y') : '-' }}</td>
                                                    <td class="px-3 py-2 font-bold text-slate-800">{{ $cp->item_name }}</td>
                                                    <td class="px-3 py-2 text-right text-slate-600">Rp {{ number_format($cp->unit_price) }}</td>
                                                    <td class="px-3 py-2 text-center font-bold text-slate-700">{{ number_format($cp->quantity, 2) }}</td>
                                                    <td class="px-3 py-2 text-right font-bold text-emerald-700">Rp {{ number_format($cp->total_price) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
