{{-- ══════════════════════ TAB DETAIL BAHAN ══════════════════════ --}}
<div x-show="tab==='bahan'" x-cloak class="space-y-4">
    @php
        $allMaterials = $project->workCategories->flatMap->materials;
        $hasAnyMaterial = $allMaterials->isNotEmpty();
        $totalAllBudget = $allMaterials->sum(fn($m) => $m->totalAnggaran());
        $totalAllTerpakai = $allMaterials->sum(fn($m) => (int)($m->bahan_terpakai * $m->unit_price));
        $totalAllSisa = $totalAllBudget - $totalAllTerpakai;
        $totalCairBahan = $project->totalDanaCairBahan();
    @endphp

    {{-- Header Bar & Financial Summary Cards --}}
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="package" class="w-4 h-4 text-emerald-600"></i>
                    Rincian Anggaran & Pengeluaran Bahan (RAB Material)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Dikelompokkan berdasarkan Kategori Pekerjaan & Sub-Pekerjaan (Fondasi, Sloof, Kolom, dll).</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button @click="$dispatch('open-modal','import-excel-modal')"
                    class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold px-3 py-2 rounded-xl hover:bg-emerald-100 transition-all shadow-2xs">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i> Import Excel
                </button>
                <button @click="$dispatch('open-modal','add-category-jasa')"
                    class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold px-3 py-2 rounded-xl hover:bg-slate-200 transition-all">
                    <i data-lucide="folder-plus" class="w-4 h-4"></i> Tambah Kategori
                </button>
                <button @click="$dispatch('open-modal','add-material-modal')"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tambah Bahan
                </button>
            </div>
        </div>

        {{-- 4 Cards Summary Finansial Bahan --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-2xs">
                <div class="text-[11px] font-semibold text-slate-500">Total Anggaran Bahan</div>
                <div class="text-base font-extrabold text-slate-800 mt-0.5">Rp {{ number_format($totalAllBudget) }}</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Total Rencana RAB</div>
            </div>
            <div class="bg-white p-3.5 rounded-2xl border border-teal-200 bg-teal-50/30 shadow-2xs">
                <div class="text-[11px] font-semibold text-teal-700">Dana Cair Bahan (Owner)</div>
                <div class="text-base font-extrabold text-teal-800 mt-0.5">Rp {{ number_format($totalCairBahan) }}</div>
                <div class="text-[10px] text-teal-600/80 mt-0.5">Termin masuk khusus bahan</div>
            </div>
            <div class="bg-white p-3.5 rounded-2xl border border-amber-200 bg-amber-50/30 shadow-2xs">
                <div class="text-[11px] font-semibold text-amber-700">Total Uang / Dana Terpakai</div>
                <div class="text-base font-extrabold text-amber-800 mt-0.5">Rp {{ number_format($totalAllTerpakai) }}</div>
                <div class="text-[10px] text-amber-600/80 mt-0.5">Pengeluaran fisik bahan</div>
            </div>
            <div class="bg-white p-3.5 rounded-2xl border border-emerald-200 bg-emerald-50/30 shadow-2xs">
                <div class="text-[11px] font-semibold text-emerald-700">Sisa Dana Bahan (RAB)</div>
                <div class="text-base font-extrabold text-emerald-800 mt-0.5">Rp {{ number_format($totalAllSisa) }}</div>
                <div class="text-[10px] text-emerald-600/80 mt-0.5">Sisa alokasi RAB</div>
            </div>
        </div>
    </div>

    {{-- KATEGORI PEKERJAAN CARDS --}}
    @forelse($project->workCategories->sortBy('sort_order') as $category)
        @php
            $catMaterials = $category->materials->sortBy('sort_order');
            $catBudget = $category->totalBudgetBahan();
            $catTerpakai = $category->totalBahanTerpakai();
            $catSisa = $catBudget - $catTerpakai;

            // Group materials by workItem
            $groupedByItem = $catMaterials->groupBy(fn($m) => $m->work_item_id ?: 'uncategorized');
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden" x-data="{ open: true }">
            {{-- Category Header Card --}}
            <div class="p-3.5 sm:px-5 sm:py-3.5 bg-slate-50/90 border-b border-slate-200 space-y-2">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    {{-- Left Column: Category Name & Floor --}}
                    <div class="flex items-center gap-2 min-w-0 flex-1">
                        <button @click="open=!open" class="text-slate-400 hover:text-slate-600 transition-colors p-1 shrink-0">
                            <i :data-lucide="open ? 'chevron-down' : 'chevron-right'" class="w-4 h-4"></i>
                        </button>
                        <div class="flex flex-wrap items-center gap-1.5 min-w-0">
                            @if ($category->kode)
                                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded shrink-0">{{ $category->kode }}</span>
                            @endif
                            <h4 class="font-extrabold text-slate-900 text-xs sm:text-sm leading-snug break-words">
                                {{ $category->name }}
                            </h4>
                            <span class="text-[10px] font-semibold text-slate-500 bg-slate-200/70 px-2 py-0.5 rounded-full shrink-0">{{ $category->floorLabel() }}</span>
                            <span class="text-[10px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full shrink-0">
                                {{ $catMaterials->count() }} jenis bahan
                            </span>
                        </div>
                    </div>

                    {{-- Right Column: Status & Action Buttons --}}
                    <div class="flex items-center justify-between sm:justify-end gap-2.5 shrink-0">
                        @php
                            $lengkapCount = $catMaterials->where('status_pembelian', 'lengkap')->count();
                            $totalCount = $catMaterials->count();
                            $statusBahanLabel = $totalCount > 0 && $lengkapCount === $totalCount ? '✓ Beli Lengkap' : ($catMaterials->where('status_pembelian', 'sebagian')->count() > 0 ? '⏳ Sebagian Beli' : 'Belum Beli');
                            $statusBahanBg = $totalCount > 0 && $lengkapCount === $totalCount ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : ($catMaterials->where('status_pembelian', 'sebagian')->count() > 0 ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-slate-100 text-slate-500 border-slate-200');
                        @endphp
                        <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $statusBahanBg }} border shadow-2xs shrink-0">
                            {{ $statusBahanLabel }}
                        </span>

                        {{-- Action Buttons --}}
                        <div class="flex items-center gap-1 shrink-0 pt-0.5">
                            <button @click="$dispatch('add-material-category', { id: {{ $category->id }} }); $dispatch('open-modal','add-material-modal')"
                                class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2.5 py-1 rounded-xl transition-all flex items-center gap-1 shadow-2xs">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                <span class="hidden sm:inline">Bahan</span>
                            </button>

                            <button x-data
                                @click="$dispatch('edit-category', {
                                    id: {{ $category->id }},
                                    kode: '{{ addslashes($category->kode ?? '') }}',
                                    name: '{{ addslashes($category->name) }}',
                                    floor: '{{ $category->floor }}'
                                }); $dispatch('open-modal','edit-category-jasa')"
                                class="text-slate-500 hover:text-primary-600 p-1.5 rounded-xl hover:bg-primary-50 transition-all border border-slate-200/80 bg-white"
                                title="Edit Kategori">
                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                            </button>

                            <form action="{{ route('admin.projects.categories.destroy', [$project, $category]) }}" method="POST"
                                onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }} beserta semua bahan di dalamnya?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="text-slate-400 hover:text-red-600 p-1.5 rounded-xl hover:bg-red-50 transition-all border border-slate-200/80 bg-white"
                                    title="Hapus Kategori">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Row 2: Financial Breakdown Bar --}}
                <div class="flex flex-wrap items-center justify-between text-[11px] text-slate-500 pt-2 border-t border-slate-200/60 gap-2">
                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        <span>Anggaran Bahan: <strong class="text-slate-800 font-bold">Rp {{ number_format($catBudget) }}</strong></span>
                        <span class="text-slate-300">•</span>
                        <span>Terpakai: <strong class="text-amber-800 font-bold">Rp {{ number_format($catTerpakai) }}</strong></span>
                    </div>
                    <div>
                        <span>Sisa: <strong class="text-emerald-700 font-bold">Rp {{ number_format($catSisa) }}</strong></span>
                    </div>
                </div>
            </div>

            {{-- Collapsible Material Table Section --}}
            <div x-show="open" x-collapse>
                @if($catMaterials->isEmpty())
                    <div class="p-8 text-center bg-slate-50/50">
                        <p class="text-xs text-slate-400">Belum ada bahan material di kategori {{ $category->name }}.</p>
                        <button @click="$dispatch('add-material-category', { id: {{ $category->id }} }); $dispatch('open-modal','add-material-modal')"
                            class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3 py-1.5 rounded-xl transition-all">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Bahan Pertama
                        </button>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead>
                                <tr class="border-b border-slate-100 bg-slate-50/50 text-slate-400 font-semibold uppercase tracking-wider text-[10px]">
                                    <th class="text-left px-4 py-2.5">Nama Bahan Material</th>
                                    <th class="text-left px-3 py-2.5">Sub-Pekerjaan / Item</th>
                                    <th class="text-center px-3 py-2.5">Volume & Satuan</th>
                                    <th class="text-right px-3 py-2.5">Harga / Satuan</th>
                                    <th class="text-right px-3 py-2.5">Total Anggaran</th>
                                    <th class="text-right px-3 py-2.5">Uang Terpakai</th>
                                    <th class="text-center px-3 py-2.5 w-28">Status Beli</th>
                                    <th class="text-right px-3 py-2.5">Sisa</th>
                                    <th class="text-center px-3 py-2.5 w-16">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($groupedByItem as $itemId => $materialsInGroup)
                                    @php
                                        $workItemObj = $itemId !== 'uncategorized' ? $category->workItems->firstWhere('id', $itemId) : null;
                                    @endphp

                                    @if($workItemObj)
                                        <tr class="bg-amber-50/40 border-y border-amber-100">
                                            <td colspan="9" class="px-4 py-1.5 text-[11px] font-extrabold text-amber-900">
                                                <span class="inline-flex items-center gap-1.5">
                                                    <i data-lucide="wrench" class="w-3 h-3 text-amber-600"></i>
                                                    {{ $workItemObj->name }}
                                                </span>
                                            </td>
                                        </tr>
                                    @elseif($groupedByItem->count() > 1)
                                        <tr class="bg-slate-50 border-y border-slate-100">
                                            <td colspan="9" class="px-4 py-1.5 text-[11px] font-bold text-slate-500">
                                                📦 Bahan Kategori Umum / Lainnya
                                            </td>
                                        </tr>
                                    @endif

                                    @foreach($materialsInGroup as $mat)
                                        @php
                                            $totAngg = $mat->totalAnggaran();
                                            $matTerpakaiRp = (int) ($mat->bahan_terpakai * $mat->unit_price);
                                            $matSisa = $totAngg - $matTerpakaiRp;
                                            $badgeMap = [
                                                'belum_beli' => 'bg-slate-100 text-slate-500 border-slate-200',
                                                'sebagian'   => 'bg-amber-100 text-amber-700 border-amber-200',
                                                'lengkap'    => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                            ];
                                            $bc = $badgeMap[$mat->status_pembelian] ?? 'bg-slate-100 text-slate-500';
                                        @endphp
                                        <tr class="hover:bg-slate-50/70 transition-colors group">
                                            <td class="px-4 py-3 font-semibold text-slate-800 min-w-[150px]">
                                                <div class="flex items-center gap-1.5 flex-wrap">
                                                    <span>{{ $mat->name }}</span>
                                                    @if($mat->rab_status && $mat->rab_status !== 'rab_awal')
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] font-extrabold border {{ $mat->rabBadgeClass() }}"
                                                            @if($mat->rab_note) title="{{ $mat->rab_note }}" @endif>
                                                            {{ $mat->rabStatusLabel() }}
                                                        </span>
                                                    @endif
                                                </div>
                                                @if($mat->rab_note && $mat->rab_status !== 'rab_awal')
                                                    <div class="text-[10px] text-slate-500 font-normal italic mt-0.5">💬 {{ $mat->rab_note }}</div>
                                                @endif
                                                @if ($mat->catatan)
                                                    <div class="text-[10px] text-slate-400 font-normal italic truncate max-w-xs">{{ $mat->catatan }}</div>
                                                @endif
                                            </td>
                                            <td class="px-3 py-3 text-slate-600 whitespace-nowrap">
                                                @if($mat->workItem)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                        {{ $mat->workItem->name }}
                                                    </span>
                                                @else
                                                    <span class="text-slate-400 text-[10px]">-</span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-3 text-center whitespace-nowrap font-medium text-slate-700">
                                                {{ number_format($mat->volume, 2) }} <span class="text-slate-400 text-[10px] font-normal">{{ $mat->unit }}</span>
                                            </td>
                                            <td class="px-3 py-3 text-right text-slate-600 whitespace-nowrap">
                                                Rp {{ number_format($mat->unit_price) }}
                                            </td>
                                            <td class="px-3 py-3 text-right font-bold text-slate-800 whitespace-nowrap">
                                                Rp {{ number_format($totAngg) }}
                                            </td>
                                            <td class="px-3 py-3 text-right font-bold text-amber-700 whitespace-nowrap">
                                                Rp {{ number_format($matTerpakaiRp) }}
                                            </td>
                                            <td class="px-3 py-3 text-center whitespace-nowrap">
                                                <span class="inline-flex items-center justify-center w-24 px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $bc }}">
                                                    {{ $mat->statusLabel() }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-3 text-right font-bold {{ $matSisa >= 0 ? 'text-emerald-700' : 'text-rose-600' }} whitespace-nowrap">
                                                Rp {{ number_format($matSisa) }}
                                            </td>
                                            <td class="px-3 py-3 text-center whitespace-nowrap">
                                                <div class="flex items-center justify-center gap-1">
                                                    <button x-data
                                                        @click="$dispatch('edit-material', {
                                                            id: {{ $mat->id }},
                                                            category_id: {{ $mat->category_id }},
                                                            work_item_id: {{ $mat->work_item_id ?: 'null' }},
                                                            name: '{{ addslashes($mat->name) }}',
                                                            unit: '{{ addslashes($mat->unit) }}',
                                                            volume: {{ $mat->volume }},
                                                            unit_price: {{ $mat->unit_price }},
                                                            status_pembelian: '{{ $mat->status_pembelian }}',
                                                            bahan_terpakai: {{ $mat->bahan_terpakai }},
                                                            catatan: '{{ addslashes($mat->catatan ?? '') }}',
                                                            rab_status: '{{ $mat->rab_status ?? 'rab_awal' }}',
                                                            rab_note: '{{ addslashes($mat->rab_note ?? '') }}'
                                                        }); $dispatch('open-modal','edit-material-modal')"
                                                        class="text-slate-400 hover:text-emerald-600 p-1 rounded-lg hover:bg-emerald-50 transition-all"
                                                        title="Edit Bahan">
                                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                                    </button>
                                                    <form action="{{ route('admin.projects.materials.destroy', [$project, $mat]) }}" method="POST"
                                                        onsubmit="return confirm('Hapus bahan {{ addslashes($mat->name) }}?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit"
                                                            class="text-slate-400 hover:text-red-600 p-1 rounded-lg hover:bg-red-50 transition-all"
                                                            title="Hapus Bahan">
                                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-14 text-center">
            <i data-lucide="package" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
            <p class="text-sm font-semibold text-slate-600 mb-1">Belum ada kategori / data bahan material</p>
            <p class="text-xs text-slate-400 mb-4">Tambahkan kategori pekerjaan & bahan material untuk mulai mengelola anggaran bahan proyek</p>
            <div class="flex justify-center gap-2">
                <button @click="$dispatch('open-modal','add-category-jasa')"
                    class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                    <i data-lucide="folder-plus" class="w-4 h-4"></i> Tambah Kategori
                </button>
                <button @click="$dispatch('open-modal','add-material-modal')"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tambah Bahan
                </button>
            </div>
        </div>
    @endforelse
</div>
