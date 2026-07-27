{{-- ══════════════════════ TAB DETAIL BAHAN ══════════════════════ --}}
<div x-show="tab==='bahan'" class="space-y-6">
    @php
        $floorsList = ['lantai_1' => 'Lantai 1', 'lantai_2' => 'Lantai 2', 'umum' => 'Umum / Finishing'];
        $hasAnyMaterial = $project->workCategories->flatMap->materials->isNotEmpty();
    @endphp

    {{-- Top Action Bar --}}
    <div class="flex items-center justify-between">
        <div class="text-xs text-slate-500">Rincian Anggaran Bahan (RAB Material) dikelompokkan per lantai proyek.</div>
        <div class="flex gap-2">
            <button @click="$dispatch('open-modal','add-material-modal')"
                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Bahan
            </button>
        </div>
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
                $totalFloorBudget = $floorMaterials->sum(fn($m) => $m->totalAnggaran());
            @endphp
            <div class="bg-white rounded-2xl border border-amber-200 shadow-sm overflow-hidden">
                <div
                    class="px-5 py-4 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-amber-200 flex items-center justify-between">
                    <span class="font-bold text-slate-800 text-base">{{ strtoupper($floorName) }}
                        ({{ $floorMaterials->count() }} jenis bahan)
                    </span>
                    <span class="text-xs">Total: <strong class="text-amber-800 font-bold">Rp
                            {{ number_format($totalFloorBudget) }}</strong></span>
                </div>
                <div class="divide-y divide-slate-100 p-4">
                    @foreach ($floorCategories as $category)
                        @if ($category->materials->isEmpty())
                            @continue
                        @endif
                        <div class="mb-4">
                            <div class="flex items-center justify-between mb-2 bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                                <div class="font-bold text-slate-700 text-xs flex items-center gap-2">
                                    @if ($category->kode)
                                        <span class="text-[10px] font-bold text-primary-600 bg-primary-50 px-1.5 py-0.5 rounded border border-primary-200">{{ $category->kode }}</span>
                                    @endif
                                    <span>{{ $category->name }}</span>
                                </div>
                                <button x-data
                                    @click="$dispatch('add-material-category', { id: {{ $category->id }} }); $dispatch('open-modal','add-material-modal')"
                                    class="text-[11px] font-semibold text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2.5 py-1 rounded-lg transition-all flex items-center gap-1">
                                    <i data-lucide="plus" class="w-3 h-3"></i> Tambah Bahan
                                </button>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-xs">
                                    <thead>
                                        <tr
                                            class="border-b border-slate-100 text-slate-400 font-semibold uppercase">
                                            <th class="text-left px-3 py-2">Nama Bahan</th>
                                            <th class="text-center px-2 py-2">Satuan</th>
                                            <th class="text-right px-2 py-2">Volume</th>
                                            <th class="text-right px-2 py-2">Harga</th>
                                            <th class="text-right px-2 py-2">Total</th>
                                            <th class="text-center px-2 py-2">Status</th>
                                            <th class="text-center px-3 py-2 w-16">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-50">
                                        @foreach ($category->materials as $mat)
                                            <tr class="table-row-hover group">
                                                <td class="px-3 py-2 font-medium text-slate-700">
                                                    {{ $mat->name }}
                                                </td>
                                                <td class="px-2 py-2 text-center text-slate-500">
                                                    {{ $mat->unit }}
                                                </td>
                                                <td class="px-2 py-2 text-right">
                                                    {{ number_format($mat->volume, 2) }}
                                                </td>
                                                <td class="px-2 py-2 text-right">
                                                    Rp {{ number_format($mat->unit_price) }}
                                                </td>
                                                <td class="px-2 py-2 text-right font-bold">
                                                    Rp {{ number_format($mat->totalAnggaran()) }}
                                                </td>
                                                <td class="px-2 py-2 text-center">
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-700">
                                                        {{ $mat->statusLabel() }}
                                                    </span>
                                                </td>
                                                <td class="px-3 py-2 text-center">
                                                    <div class="flex items-center justify-center gap-1 opacity-0 group-hover:opacity-100 transition-all">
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
