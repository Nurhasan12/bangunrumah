{{-- ══════════════════════ TAB DETAIL BAHAN ══════════════════════ --}}
<div x-show="tab==='bahan'" x-cloak class="space-y-6">
    @php
        $floorsList = ['lantai_1' => 'Lantai 1', 'lantai_2' => 'Lantai 2', 'umum' => 'Umum / Finishing'];
        $allMaterials = $project->workCategories->flatMap->materials;
        $hasAnyMaterial = $allMaterials->isNotEmpty();
        $totalAllBudget = $allMaterials->sum(fn($m) => $m->totalAnggaran());
        $totalAllTerpakai = $allMaterials->sum('bahan_terpakai');
        $totalAllSisa = $totalAllBudget - $totalAllTerpakai;
    @endphp

    {{-- Top Action Bar & Financial Summary Cards --}}
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="package" class="w-4 h-4 text-emerald-600"></i>
                    Rincian Anggaran & Pengeluaran Bahan (RAB Material)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Dikelompokkan berdasarkan lokasi lantai dan kategori pekerjaan.</p>
            </div>
            <div class="flex items-center gap-2">
                <button @click="$dispatch('open-modal','add-material-modal')"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tambah Bahan
                </button>
            </div>
        </div>

        @if ($hasAnyMaterial)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-2xs">
                    <div class="text-[11px] font-semibold text-slate-500">Total Anggaran Bahan</div>
                    <div class="text-base font-extrabold text-slate-800 mt-0.5">Rp {{ number_format($totalAllBudget) }}</div>
                </div>
                <div class="bg-white p-3.5 rounded-2xl border border-amber-200 bg-amber-50/30 shadow-2xs">
                    <div class="text-[11px] font-semibold text-amber-700">Total Uang / Dana Terpakai</div>
                    <div class="text-base font-extrabold text-amber-800 mt-0.5">Rp {{ number_format($totalAllTerpakai) }}</div>
                </div>
                <div class="bg-white p-3.5 rounded-2xl border border-emerald-200 bg-emerald-50/30 shadow-2xs">
                    <div class="text-[11px] font-semibold text-emerald-700">Sisa Dana Bahan</div>
                    <div class="text-base font-extrabold text-emerald-800 mt-0.5">Rp {{ number_format($totalAllSisa) }}</div>
                </div>
            </div>
        @endif
    </div>

    @if (!$hasAnyMaterial)
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-14 text-center">
            <i data-lucide="package" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
            <p class="text-sm font-semibold text-slate-600 mb-1">Belum ada data bahan / material</p>
            <p class="text-xs text-slate-400 mb-4">Klik tombol di bawah untuk menambahkan item bahan proyek pertama Anda</p>
            <button @click="$dispatch('open-modal','add-material-modal')"
                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Bahan Pertama
            </button>
        </div>
    @else
        @foreach ($floorsList as $floorKey => $floorName)
            @php
                $floorCategories = $project->workCategories->where('floor', $floorKey);
                $floorMaterials = $floorCategories->flatMap->materials;
                if ($floorMaterials->isEmpty()) {
                    continue;
                }
                $floorBudget = $floorMaterials->sum(fn($m) => $m->totalAnggaran());
                $floorTerpakai = $floorMaterials->sum('bahan_terpakai');
                $floorSisa = $floorBudget - $floorTerpakai;
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div
                    class="px-5 py-3.5 bg-gradient-to-r from-amber-50 to-orange-50/60 border-b border-amber-200/80 flex flex-wrap items-center justify-between gap-2">
                    <span class="font-extrabold text-slate-800 text-sm sm:text-base">{{ strtoupper($floorName) }}
                        <span class="text-xs font-semibold text-slate-500">({{ $floorMaterials->count() }} jenis bahan)</span>
                    </span>
                    <div class="flex flex-wrap items-center gap-3 text-xs">
                        <span>Anggaran: <strong class="text-slate-800 font-bold">Rp {{ number_format($floorBudget) }}</strong></span>
                        <span class="text-slate-300">•</span>
                        <span>Terpakai: <strong class="text-amber-800 font-bold">Rp {{ number_format($floorTerpakai) }}</strong></span>
                        <span class="text-slate-300">•</span>
                        <span>Sisa: <strong class="text-emerald-700 font-bold">Rp {{ number_format($floorSisa) }}</strong></span>
                    </div>
                </div>
                <div class="divide-y divide-slate-100 p-4 space-y-4">
                    @foreach ($floorCategories as $category)
                        @if ($category->materials->isEmpty())
                            @continue
                        @endif
                        <div>
                            <div class="flex items-center justify-between mb-2 bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                                <div class="font-bold text-slate-800 text-xs flex items-center gap-2">
                                    @if ($category->kode)
                                        <span class="text-[10px] font-bold text-primary-600 bg-primary-50 px-1.5 py-0.5 rounded border border-primary-200">{{ $category->kode }}</span>
                                    @endif
                                    <span>{{ $category->name }}</span>
                                </div>
                                <button x-data
                                    @click="$dispatch('add-material-category', { id: {{ $category->id }} }); $dispatch('open-modal','add-material-modal')"
                                    class="text-[11px] font-semibold text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2.5 py-1 rounded-lg transition-all flex items-center gap-1 shadow-2xs">
                                    <i data-lucide="plus" class="w-3 h-3"></i> Tambah Bahan
                                </button>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-xs">
                                    <thead>
                                        <tr
                                            class="border-b border-slate-100 text-slate-400 font-semibold uppercase text-[10px]">
                                            <th class="text-left px-3 py-2.5">Nama Bahan</th>
                                            <th class="text-center px-2 py-2.5">Satuan</th>
                                            <th class="text-right px-2 py-2.5">Volume</th>
                                            <th class="text-right px-2 py-2.5">Harga</th>
                                            <th class="text-right px-2 py-2.5">Total Anggaran</th>
                                            <th class="text-right px-2 py-2.5 text-amber-700">Uang Terpakai</th>
                                            <th class="text-right px-2 py-2.5 text-emerald-700">Sisa Dana</th>
                                            <th class="text-center px-2 py-2.5">Status</th>
                                            <th class="text-center px-3 py-2.5 w-16">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-50">
                                        @foreach ($category->materials as $mat)
                                            @php
                                                $matTotal = $mat->totalAnggaran();
                                                $matTerpakai = (int) $mat->bahan_terpakai;
                                                $matSisa = $matTotal - $matTerpakai;
                                            @endphp
                                            <tr class="hover:bg-slate-50/70 transition-colors group">
                                                <td class="px-3 py-2.5 font-medium text-slate-800 min-w-[140px]">
                                                    {{ $mat->name }}
                                                </td>
                                                <td class="px-2 py-2.5 text-center text-slate-500 whitespace-nowrap">
                                                    {{ $mat->unit }}
                                                </td>
                                                <td class="px-2 py-2.5 text-right whitespace-nowrap font-medium text-slate-600">
                                                    {{ number_format($mat->volume, 2) }}
                                                </td>
                                                <td class="px-2 py-2.5 text-right whitespace-nowrap text-slate-600">
                                                    Rp {{ number_format($mat->unit_price) }}
                                                </td>
                                                <td class="px-2 py-2.5 text-right font-bold text-slate-800 whitespace-nowrap">
                                                    Rp {{ number_format($matTotal) }}
                                                </td>
                                                <td class="px-2 py-2.5 text-right font-semibold text-amber-700 whitespace-nowrap">
                                                    Rp {{ number_format($matTerpakai) }}
                                                </td>
                                                <td class="px-2 py-2.5 text-right font-semibold text-emerald-700 whitespace-nowrap">
                                                    Rp {{ number_format($matSisa) }}
                                                </td>
                                                <td class="px-2 py-2.5 text-center whitespace-nowrap">
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-700">
                                                        {{ $mat->statusLabel() }}
                                                    </span>
                                                </td>
                                                <td class="px-3 py-2.5 text-center whitespace-nowrap">
                                                    <div class="flex items-center justify-center gap-1 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-all">
                                                        {{-- Edit Material Button --}}
                                                        <button x-data
                                                            @click="$dispatch('edit-material', {
                                                                id: {{ $mat->id }},
                                                                category_id: {{ $category->id }},
                                                                name: '{{ addslashes($mat->name) }}',
                                                                unit: '{{ addslashes($mat->unit) }}',
                                                                volume: {{ $mat->volume }},
                                                                unit_price: {{ $mat->unit_price }},
                                                                status_pembelian: '{{ $mat->status_pembelian }}',
                                                                bahan_terpakai: {{ $mat->bahan_terpakai }},
                                                                catatan: '{{ addslashes($mat->catatan ?? '') }}'
                                                            }); $dispatch('open-modal','edit-material-modal')"
                                                            class="text-slate-400 hover:text-emerald-600 p-1.5 rounded-lg hover:bg-emerald-50 transition-all"
                                                            title="Edit Bahan">
                                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                                        </button>
                                                        {{-- Delete Material Form --}}
                                                        <form action="{{ route('admin.projects.materials.destroy', [$project, $mat]) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Hapus bahan {{ addslashes($mat->name) }}?')">
                                                            @csrf @method('DELETE')
                                                            <button type="submit"
                                                                class="text-slate-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all"
                                                                title="Hapus Bahan">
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
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif
</div>
