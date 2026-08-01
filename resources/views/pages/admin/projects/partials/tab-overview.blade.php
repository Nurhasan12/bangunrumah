{{-- ══════════════════════ TAB OVERVIEW ══════════════════════ --}}
<div x-show="tab==='overview'" x-cloak class="space-y-5 sm:space-y-6">
    @php
        $totalBudgetJasa = $project->totalBudgetJasa();
        $totalTerpakaiJasa = $project->totalJasaTerpakai();
        $totalDanaCairJasa = $project->totalDanaCairJasa();
        $totalPriveJasa = $project->totalMandorWithdrawalsJasa();
        $sisaBudgetJasa = $project->sisaBudgetJasa();
        $sisaDanaCairJasa = $totalDanaCairJasa - $totalTerpakaiJasa;

        $totalBudgetBahan = $project->totalBudgetBahan();
        $totalTerpakaiBahan = $project->totalBahanTerpakai();
        $totalDanaCairBahan = $project->totalDanaCairBahan();
        $totalPriveBahan = $project->totalMandorWithdrawalsBahan();
        $sisaBudgetBahan = $project->sisaBudgetBahan();
        $sisaDanaCairBahan = $totalDanaCairBahan - $totalTerpakaiBahan;

        $totalBudgetEstimate = $project->total_budget_estimate;
        $totalTerpakaiRealOnly = $totalTerpakaiJasa + $totalTerpakaiBahan;
        $totalPriveAll = $project->totalMandorWithdrawals();
        $totalTerpakaiAll = $totalTerpakaiRealOnly + $totalPriveAll;
        $sisaBudgetTotal = $project->sisaBudgetTotal();

        $totalDanaCairUmum = $project->totalDanaCairUmum();
        $totalDanaCairAll = $project->totalDanaCair();
        $pengeluaranReal = $project->totalPengeluaranReal();
        $sisaKas = $project->sisaKasTangan();

        $kasbonsAktif = $project->kasbons->filter(fn($k) => $k->sisaKasbon() > 0);
        $kasbonAktifTotal = $kasbonsAktif->sum(fn($k) => $k->sisaKasbon());
        $kasbonAktifJasa = $kasbonsAktif->where('fund_source', 'jasa')->sum(fn($k) => $k->sisaKasbon());
        $kasbonAktifBahan = $kasbonsAktif->where('fund_source', 'bahan')->sum(fn($k) => $k->sisaKasbon());
    @endphp

    {{-- Top Metric Cards Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">

        {{-- Card 1: Total Anggaran --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-3.5 sm:p-5 shadow-xs space-y-1.5 sm:space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-wider">Total
                    Anggaran</span>
                <div
                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center shrink-0">
                    <i data-lucide="landmark" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-base sm:text-xl font-extrabold text-slate-900 tracking-tight truncate">
                Rp {{ number_format($totalBudgetEstimate) }}
            </div>
            <div class="space-y-0.5 text-[10px] sm:text-[11px]">
                <div class="flex justify-between gap-2 text-slate-600">
                    <span>Terpakai (Real):</span> <strong class="text-slate-700 truncate">Rp
                        {{ number_format($totalTerpakaiRealOnly) }}</strong>
                </div>
                @if ($totalPriveAll > 0)
                    <div class="flex justify-between gap-2 text-purple-700">
                        <span>Prive Mandor:</span> <strong class="truncate">Rp {{ number_format($totalPriveAll) }}</strong>
                    </div>
                @endif
                <div class="flex justify-between gap-2 text-slate-900 font-bold border-t border-slate-100 pt-0.5">
                    <span>Total Terpakai (Semua):</span> <strong class="truncate">Rp
                        {{ number_format($totalTerpakaiAll) }}</strong>
                </div>
                <div class="flex justify-between gap-2 border-t border-slate-100 pt-0.5 font-semibold text-primary-700">
                    <span>Sisa Anggaran:</span> <strong class="truncate">Rp {{ number_format($sisaBudgetTotal) }}</strong>
                </div>
            </div>
        </div>

        {{-- Card 2: Anggaran & Realisasi Jasa --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-3.5 sm:p-5 shadow-xs space-y-1.5 sm:space-y-2">
            <div class="flex items-center justify-between">
                <span
                    class="text-[10px] sm:text-xs font-semibold text-blue-600 uppercase tracking-wider flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-blue-500 shrink-0"></span> <span class="truncate">Anggaran
                        Jasa</span>
                </span>
                <div
                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <i data-lucide="hammer" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-base sm:text-xl font-extrabold text-slate-900 tracking-tight truncate">
                Rp {{ number_format($totalBudgetJasa) }}
            </div>
            <div class="space-y-0.5 text-[10px] sm:text-[11px]">
                <div class="flex justify-between gap-2 text-slate-600">
                    <span>Terpakai:</span> <strong class="text-blue-700 truncate">Rp
                        {{ number_format($totalTerpakaiJasa) }}</strong>
                </div>
                <div class="flex justify-between gap-2 text-slate-500">
                    <span>Dana Cair:</span> <strong class="text-emerald-700 truncate">Rp
                        {{ number_format($totalDanaCairJasa) }}</strong>
                </div>
                @if ($totalPriveJasa > 0)
                    <div class="flex justify-between gap-2 text-purple-700">
                        <span>Prive Mandor:</span> <strong class="truncate">Rp {{ number_format($totalPriveJasa) }}</strong>
                    </div>
                @endif
                <div class="flex justify-between gap-2 border-t border-slate-100 pt-0.5 font-semibold {{ $sisaBudgetJasa >= 0 ? 'text-blue-700' : 'text-rose-600' }}">
                    <span>Sisa Anggaran:</span> <strong class="truncate">Rp {{ number_format($sisaBudgetJasa) }}</strong>
                </div>
            </div>
        </div>

        {{-- Card 3: Anggaran & Realisasi Bahan --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-3.5 sm:p-5 shadow-xs space-y-1.5 sm:space-y-2">
            <div class="flex items-center justify-between">
                <span
                    class="text-[10px] sm:text-xs font-semibold text-emerald-600 uppercase tracking-wider flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span> <span class="truncate">Anggaran
                        Bahan</span>
                </span>
                <div
                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i data-lucide="package" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-base sm:text-xl font-extrabold text-slate-900 tracking-tight truncate">
                Rp {{ number_format($totalBudgetBahan) }}
            </div>
            <div class="space-y-0.5 text-[10px] sm:text-[11px]">
                <div class="flex justify-between gap-2 text-slate-600">
                    <span>Terpakai:</span> <strong class="text-emerald-700 truncate">Rp
                        {{ number_format($totalTerpakaiBahan) }}</strong>
                </div>
                <div class="flex justify-between gap-2 text-slate-500">
                    <span>Dana Cair:</span> <strong class="text-emerald-700 truncate">Rp
                        {{ number_format($totalDanaCairBahan) }}</strong>
                </div>
                @if ($totalPriveBahan > 0)
                    <div class="flex justify-between gap-2 text-purple-700">
                        <span>Prive Mandor:</span> <strong class="truncate">Rp {{ number_format($totalPriveBahan) }}</strong>
                    </div>
                @endif
                <div class="flex justify-between gap-2 border-t border-slate-100 pt-0.5 font-semibold {{ $sisaBudgetBahan >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                    <span>Sisa Anggaran:</span> <strong class="truncate">Rp {{ number_format($sisaBudgetBahan) }}</strong>
                </div>
            </div>
        </div>

        {{-- Card 4: Kasbon Pekerja --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-3.5 sm:p-5 shadow-xs space-y-1.5 sm:space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[10px] sm:text-xs font-semibold text-amber-600 uppercase tracking-wider">Kasbon
                    Aktif</span>
                <div
                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <i data-lucide="wallet" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-base sm:text-xl font-extrabold text-amber-700 tracking-tight truncate">
                Rp {{ number_format($kasbonAktifTotal) }}
            </div>
            <div class="space-y-0.5 text-[10px] sm:text-[11px]">
                <div class="flex justify-between gap-2 text-slate-600">
                    <span>Kasbon Jasa:</span> <strong class="text-amber-700 truncate">Rp
                        {{ number_format($kasbonAktifJasa) }}</strong>
                </div>
                <div class="flex justify-between gap-2 text-slate-600">
                    <span>Kasbon Bahan:</span> <strong class="text-amber-700 truncate">Rp
                        {{ number_format($kasbonAktifBahan) }}</strong>
                </div>
            </div>
        </div>

    </div>

    {{-- Cashflow Real-time Section --}}
    <div class="bg-slate-900 text-white rounded-2xl p-4 sm:p-5 shadow-xs space-y-4 border border-slate-800">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-800 pb-3.5">
            <div>
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <i data-lucide="wallet-cards" class="w-4.5 h-4.5 text-emerald-400"></i>
                    Ringkasan Arus Kas & Dana Cair (Termin)
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">
                    Perbandingan akumulasi dana yang ditransfer Owner vs Realisasi Pengeluaran Lapangan & Prive Mandor
                </p>
            </div>
            <button @click="tab = 'pencairan'; if(window.lucide) lucide.createIcons()"
                class="inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs px-3.5 py-2 rounded-xl transition-all shadow-2xs shrink-0">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i> Kelola Pencairan Dana
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            {{-- Total Cair --}}
            <div class="bg-slate-800/80 p-3.5 rounded-xl border border-slate-700/70 space-y-1">
                <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Dana Cair (Owner)</div>
                <div class="text-base font-extrabold text-emerald-400">Rp {{ number_format($totalDanaCairAll) }}</div>
                <div class="text-[10px] text-slate-400 leading-snug">
                    Jasa: <strong>Rp {{ number_format($totalDanaCairJasa) }}</strong> • Bahan: <strong>Rp
                        {{ number_format($totalDanaCairBahan) }}</strong>
                    @if ($totalDanaCairUmum > 0)
                        • Umum: <strong>Rp {{ number_format($totalDanaCairUmum) }}</strong>
                    @endif
                </div>
            </div>

            {{-- Total Pengeluaran Real --}}
            <div class="bg-slate-800/80 p-3.5 rounded-xl border border-slate-700/70 space-y-1">
                <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Pengeluaran Real</div>
                <div class="text-base font-extrabold text-amber-400">Rp {{ number_format($pengeluaranReal) }}</div>
                <div class="text-[10px] text-slate-400">
                    Bahan + Kasbon + Gaji Net Dibayar
                    @if ($totalPriveAll > 0)
                        + Prive Mandor (Rp {{ number_format($totalPriveAll) }})
                    @endif
                </div>
            </div>

            {{-- Sisa Kas Tangan --}}
            <div class="bg-slate-800/80 p-3.5 rounded-xl border border-slate-700/70 space-y-1">
                <div class="text-[10px] text-slate-400 uppercase font-semibold">Sisa Kas Tangan (Ready Cash)</div>
                <div class="text-base font-black {{ $sisaKas >= 0 ? 'text-primary-400' : 'text-rose-400' }}">
                    Rp {{ number_format($sisaKas) }}
                </div>
                <div class="text-[10px] text-slate-400">
                    {{ $sisaKas >= 0 ? 'Kas dalam batas aman' : '⚠️ Pengeluaran melebihi dana cair' }}
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Section --}}
    <div class="grid lg:grid-cols-2 gap-4 sm:gap-5">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs">
            <h3 class="text-xs sm:text-sm font-bold text-slate-800 mb-4">Anggaran vs Terpakai per Lantai</h3>
            @if (isset($chartData['labels']) && count($chartData['labels']) > 0)
                <canvas id="budgetChart" height="220"></canvas>
            @else
                <div class="h-48 flex items-center justify-center text-xs text-slate-400">Belum ada data RAB</div>
            @endif
        </div>

        <div
            class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs flex flex-col items-center justify-center">
            <h3 class="text-xs sm:text-sm font-bold text-slate-800 mb-4 self-start">Progress Keseluruhan Proyek</h3>
            <canvas id="progressChart" class="max-h-48 max-w-48"></canvas>
        </div>
    </div>

    {{-- Per-category Breakdown --}}
    @if ($project->workCategories->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-4 sm:px-5 py-3.5 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between">
                <h3 class="text-xs sm:text-sm font-bold text-slate-800">Ringkasan per Kategori Pekerjaan</h3>
                <span class="text-[11px] sm:text-xs text-slate-400 font-medium">{{ $project->workCategories->count() }}
                    Kategori</span>
            </div>

            {{-- Desktop / tablet: table --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead>
                        <tr
                            class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider text-[10px] bg-slate-50/50">
                            <th class="px-5 py-3">Kategori</th>
                            <th class="px-3 py-3">Lantai</th>
                            <th class="px-3 py-3 text-right">Budget Jasa</th>
                            <th class="px-3 py-3 text-right text-blue-700">Jasa Terpakai</th>
                            <th class="px-3 py-3 text-right">Budget Bahan</th>
                            <th class="px-3 py-3 text-right text-emerald-700">Bahan Terpakai</th>
                            <th class="px-5 py-3 text-center">Avg Progress</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($project->workCategories as $cat)
                            @php $avgProg = $cat->workItems->avg('progress_percent') ?? 0; @endphp
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-5 py-3 font-semibold text-slate-800">
                                    @if ($cat->kode)
                                        <span
                                            class="text-[10px] font-bold text-primary-600 bg-primary-50 border border-primary-200 px-1.5 py-0.5 rounded mr-1">
                                            {{ $cat->kode }}
                                        </span>
                                    @endif
                                    {{ $cat->name }}
                                </td>
                                <td class="px-3 py-3 text-slate-500 font-medium">{{ $cat->floorLabel() }}</td>
                                <td class="px-3 py-3 text-right text-slate-700 font-medium">Rp
                                    {{ number_format($cat->totalBudgetJasa()) }}</td>
                                <td class="px-3 py-3 text-right text-blue-700 font-bold">Rp
                                    {{ number_format($cat->totalJasaTerpakai()) }}</td>
                                <td class="px-3 py-3 text-right text-slate-700 font-medium">Rp
                                    {{ number_format($cat->totalBudgetBahan()) }}</td>
                                <td class="px-3 py-3 text-right text-emerald-700 font-bold">Rp
                                    {{ number_format($cat->totalBahanTerpakai()) }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-primary-500 rounded-full"
                                                style="width:{{ round($avgProg) }}%"></div>
                                        </div>
                                        <span
                                            class="font-bold text-slate-700 w-8 text-right shrink-0 text-[11px]">{{ round($avgProg) }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile: stacked cards --}}
            <div class="sm:hidden divide-y divide-slate-100">
                @foreach ($project->workCategories as $cat)
                    @php $avgProg = $cat->workItems->avg('progress_percent') ?? 0; @endphp
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-slate-800 text-xs truncate">
                                @if ($cat->kode)
                                    <span
                                        class="text-[10px] font-bold text-primary-600 bg-primary-50 border border-primary-200 px-1.5 py-0.5 rounded mr-1">
                                        {{ $cat->kode }}
                                    </span>
                                @endif
                                {{ $cat->name }}
                            </div>
                            <span class="text-[11px] text-slate-500 shrink-0">{{ $cat->floorLabel() }}</span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-[11px]">
                            <div class="bg-slate-50 rounded-lg px-2.5 py-2">
                                <div class="text-slate-400 text-[10px] uppercase font-semibold mb-0.5">Jasa</div>
                                <div class="text-slate-700 font-medium">Rp
                                    {{ number_format($cat->totalBudgetJasa()) }}</div>
                                <div class="text-blue-700 font-bold">Terpakai Rp
                                    {{ number_format($cat->totalJasaTerpakai()) }}</div>
                            </div>
                            <div class="bg-slate-50 rounded-lg px-2.5 py-2">
                                <div class="text-slate-400 text-[10px] uppercase font-semibold mb-0.5">Bahan</div>
                                <div class="text-slate-700 font-medium">Rp
                                    {{ number_format($cat->totalBudgetBahan()) }}</div>
                                <div class="text-emerald-700 font-bold">Terpakai Rp
                                    {{ number_format($cat->totalBahanTerpakai()) }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-primary-500 rounded-full" style="width:{{ round($avgProg) }}%">
                                </div>
                            </div>
                            <span
                                class="font-bold text-slate-700 w-9 text-right shrink-0 text-[11px]">{{ round($avgProg) }}%</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
