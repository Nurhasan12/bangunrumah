{{-- ══════════════════════ TAB DETAIL BAHAN ══════════════════════ --}}
<div x-show="tab==='bahan'" class="space-y-6">
    @php
        $floorsList = ['lantai_1' => 'Lantai 1', 'lantai_2' => 'Lantai 2', 'umum' => 'Umum / Finishing'];
        $hasAnyMaterial = $project->workCategories->flatMap->materials->isNotEmpty();
    @endphp

    @if (!$hasAnyMaterial)
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-14 text-center">
            <p class="text-sm font-semibold text-slate-500">Belum ada data bahan</p>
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
                        <div class="mb-3">
                            <div
                                class="font-bold text-slate-700 text-xs mb-2 bg-slate-50 p-2 rounded-xl border border-slate-200">
                                {{ $category->name }}</div>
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
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-50">
                                        @foreach ($category->materials as $mat)
                                            <tr class="table-row-hover">
                                                <td class="px-3 py-2 font-medium text-slate-700">
                                                    {{ $mat->name }}</td>
                                                <td class="px-2 py-2 text-center text-slate-500">
                                                    {{ $mat->unit }}</td>
                                                <td class="px-2 py-2 text-right">
                                                    {{ number_format($mat->volume, 2) }}</td>
                                                <td class="px-2 py-2 text-right">Rp
                                                    {{ number_format($mat->unit_price) }}</td>
                                                <td class="px-2 py-2 text-right font-bold">Rp
                                                    {{ number_format($mat->totalAnggaran()) }}</td>
                                                <td class="px-2 py-2 text-center"><span
                                                        class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-700">{{ $mat->statusLabel() }}</span>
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
