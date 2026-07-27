{{-- ══════════════════════ TAB OVERVIEW ══════════════════════ --}}
<div x-show="tab==='overview'" class="space-y-5">
    @php
        $totalBudgetJasa = $project->totalBudgetJasa();
        $totalTerpakai = $project->totalJasaTerpakai();
        $totalBudgetBahan = $project->totalBudgetBahan();
        $sisaAnggaran = $project->total_budget_estimate - $totalTerpakai;
        $kasbonAktif = $project->kasbons->whereIn('status', ['belum_lunas', 'dicicil'])->sum('amount');

        $cards = [
            [
                'label' => 'Total Anggaran',
                'val' => 'Rp ' . number_format($project->total_budget_estimate),
                'sub' => 'estimasi proyek',
                'icon' => 'landmark',
                'color' => 'primary',
            ],
            [
                'label' => 'Anggaran Jasa',
                'val' => 'Rp ' . number_format($totalBudgetJasa),
                'sub' => 'Terpakai: Rp ' . number_format($totalTerpakai),
                'icon' => 'hammer',
                'color' => 'blue',
            ],
            [
                'label' => 'Anggaran Bahan',
                'val' => 'Rp ' . number_format($totalBudgetBahan),
                'sub' => 'material dikelompokkan per lantai',
                'icon' => 'package',
                'color' => 'emerald',
            ],
            [
                'label' => 'Kasbon Aktif',
                'val' => 'Rp ' . number_format($kasbonAktif),
                'sub' => 'belum lunas',
                'icon' => 'credit-card',
                'color' => 'amber',
            ],
        ];
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($cards as $card)
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span
                        class="text-xs font-semibold text-slate-400 uppercase tracking-wider">{{ $card['label'] }}</span>
                    <div
                        class="w-8 h-8 rounded-lg bg-{{ $card['color'] }}-50 flex items-center justify-center">
                        <i data-lucide="{{ $card['icon'] }}"
                            class="w-4 h-4 text-{{ $card['color'] }}-500"></i>
                    </div>
                </div>
                <div class="text-lg font-bold text-slate-800 leading-tight">{{ $card['val'] }}</div>
                <div class="text-[11px] text-slate-400 mt-1">{{ $card['sub'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-2 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-700 mb-4">Anggaran vs Terpakai per Lantai</h3>
            @if (isset($chartData['labels']) && count($chartData['labels']) > 0)
                <canvas id="budgetChart" height="220"></canvas>
            @else
                <div class="h-48 flex items-center justify-center text-xs text-slate-400">Belum ada data RAB
                </div>
            @endif
        </div>
        <div
            class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col items-center justify-center">
            <h3 class="text-sm font-bold text-slate-700 mb-4 self-start">Progress Keseluruhan</h3>
            <canvas id="progressChart" class="max-h-48 max-w-48"></canvas>
        </div>
    </div>

    {{-- Per-category breakdown --}}
    @if ($project->workCategories->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-700">Ringkasan per Kategori</h3>
                <span class="text-xs text-slate-400">{{ $project->workCategories->count() }} kategori
                    terdaftar</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr
                            class="border-b border-slate-100 text-slate-400 font-semibold uppercase tracking-wider">
                            <th class="text-left px-5 py-3">Kategori</th>
                            <th class="text-left px-3 py-3">Lantai</th>
                            <th class="text-right px-3 py-3">Budget Jasa</th>
                            <th class="text-right px-3 py-3">Terpakai</th>
                            <th class="text-right px-3 py-3">Budget Bahan</th>
                            <th class="text-center px-5 py-3">Avg Progress</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach ($project->workCategories as $cat)
                            @php $avgProg = $cat->workItems->avg('progress_percent') ?? 0; @endphp
                            <tr class="table-row-hover">
                                <td class="px-5 py-3 font-medium text-slate-700">
                                    @if ($cat->kode)
                                        <span
                                            class="text-[10px] font-bold text-primary-600 bg-primary-50 px-1.5 py-0.5 rounded mr-1">{{ $cat->kode }}</span>
                                    @endif
                                    {{ $cat->name }}
                                </td>
                                <td class="px-3 py-3 text-slate-500">{{ $cat->floorLabel() }}</td>
                                <td class="px-3 py-3 text-right text-slate-700 font-medium">Rp
                                    {{ number_format($cat->totalBudgetJasa()) }}</td>
                                <td class="px-3 py-3 text-right text-slate-600">Rp
                                    {{ number_format($cat->totalJasaTerpakai()) }}</td>
                                <td class="px-3 py-3 text-right text-slate-600">Rp
                                    {{ number_format($cat->totalBudgetBahan()) }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-primary-400 rounded-full"
                                                style="width:{{ round($avgProg) }}%"></div>
                                        </div>
                                        <span
                                            class="font-bold text-slate-600 w-8 text-right shrink-0">{{ round($avgProg) }}%</span>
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
