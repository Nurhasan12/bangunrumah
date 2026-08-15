{{-- ══════════════════════ TAB OVERVIEW ══════════════════════ --}}
<div x-show="tab==='overview'" x-data="{ viewMode: 'real' }" x-cloak class="space-y-5 sm:space-y-6">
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

        $totalBudgetEstimate = $project->totalBudgetEstimate();
        $totalPengeluaranFisikPekerjaan = $project->totalPengeluaranFisikPekerjaan();
        $totalPengeluaranReal = $project->totalPengeluaranReal();
        $totalPengeluaranNett = $project->totalPengeluaranNett();

        $totalTerpakaiRealOnly = $totalTerpakaiJasa + $totalTerpakaiBahan;
        $totalPriveAll = $project->totalMandorWithdrawals();
        $totalPriveProfit = $project->totalMandorWithdrawalsProfit();
        $totalProfitBelanja = $project->totalProfitBelanja();
        $totalProfitKas = $project->totalProfitKas();
        $totalProfitGabungan = $project->totalProfitGabungan();
        $sisaProfitUnwithdrawn = max(0, $totalProfitGabungan - $totalPriveProfit);

        $totalDenganPrive = $totalTerpakaiRealOnly + $totalPriveAll;
        $totalDenganProfit = $totalDenganPrive + $sisaProfitUnwithdrawn;

        $sisaBudgetReal = $totalBudgetEstimate - $totalTerpakaiRealOnly;
        $sisaBudgetPrive = $totalBudgetEstimate - $totalDenganPrive;
        $sisaBudgetProfit = $totalBudgetEstimate - ($totalTerpakaiRealOnly + $totalPriveAll + $totalProfitGabungan);

        $totalDanaCairUmum = $project->totalDanaCairUmum();
        $totalDanaCairAll = $project->totalDanaCair();
        
        $sisaKasReal = $totalDanaCairAll - $totalPengeluaranFisikPekerjaan;
        $sisaKasPrive = $project->sisaKasTangan();
        $sisaKasProfit = $project->sisaKasNett();

        $kasbonsAktif = $project->kasbons->filter(fn($k) => $k->sisaKasbon() > 0);
        $kasbonAktifTotal = $kasbonsAktif->sum(fn($k) => $k->sisaKasbon());
        $kasbonAktifJasa = $kasbonsAktif->where('fund_source', 'jasa')->sum(fn($k) => $k->sisaKasbon());
        $kasbonAktifBahan = $kasbonsAktif->where('fund_source', 'bahan')->sum(fn($k) => $k->sisaKasbon());
    @endphp

    {{-- Filter Bar: Mode Acuan Penggunaan Dana --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-3.5 sm:p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <div class="w-8.5 h-8.5 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center shrink-0">
                <i data-lucide="sliders" class="w-4.5 h-4.5"></i>
            </div>
            <div>
                <h3 class="text-xs sm:text-sm font-bold text-slate-800">Acuan Penggunaan Dana</h3>
                <p class="text-[11px] text-slate-500">Pilih opsi komponen untuk menampilkan total terpakai & sisa anggaran</p>
            </div>
        </div>

        <div class="inline-flex p-1 bg-slate-100 rounded-xl border border-slate-200/60 self-start sm:self-auto text-xs font-semibold">
            <button type="button" @click="viewMode = 'real'"
                :class="viewMode === 'real' ? 'bg-white text-emerald-800 shadow-2xs font-bold border border-slate-200/80' : 'text-slate-500 hover:text-slate-800'"
                class="px-3 py-1.5 rounded-lg transition-all flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Real Pekerjaan (Default)
            </button>
            <button type="button" @click="viewMode = 'prive'"
                :class="viewMode === 'prive' ? 'bg-white text-purple-900 shadow-2xs font-bold border border-purple-200/80' : 'text-slate-500 hover:text-slate-800'"
                class="px-3 py-1.5 rounded-lg transition-all flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                + Prive Mandor
            </button>
            <button type="button" @click="viewMode = 'profit'"
                :class="viewMode === 'profit' ? 'bg-white text-indigo-900 shadow-2xs font-bold border border-indigo-200/80' : 'text-slate-500 hover:text-slate-800'"
                class="px-3 py-1.5 rounded-lg transition-all flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                + Profit Belanja
            </button>
        </div>
    </div>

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
                    <div class="flex justify-between gap-2 text-purple-700" x-show="viewMode !== 'real'">
                        <span>+ Prive Mandor:</span> <strong class="truncate">Rp {{ number_format($totalPriveAll) }}</strong>
                    </div>
                @endif
                @if ($totalProfitBelanja > 0)
                    <div class="flex justify-between gap-2 text-indigo-700" x-show="viewMode === 'profit'">
                        <span>+ Profit Belanja:</span> <strong class="truncate">Rp {{ number_format($totalProfitBelanja) }}</strong>
                    </div>
                @endif
                <div class="flex justify-between gap-2 text-slate-900 font-bold border-t border-slate-100 pt-0.5">
                    <span x-text="viewMode === 'real' ? 'Total Terpakai (Real):' : (viewMode === 'prive' ? 'Total (+ Prive):' : 'Total (+ Profit):')"></span>
                    <strong class="truncate" x-show="viewMode === 'real'">Rp {{ number_format($totalTerpakaiRealOnly) }}</strong>
                    <strong class="truncate text-purple-700" x-show="viewMode === 'prive'">Rp {{ number_format($totalDenganPrive) }}</strong>
                    <strong class="truncate text-indigo-700" x-show="viewMode === 'profit'">Rp {{ number_format($totalDenganProfit) }}</strong>
                </div>
                <div class="flex justify-between gap-2 border-t border-slate-100 pt-0.5 font-semibold text-primary-700">
                    <span>Sisa Anggaran:</span>
                    <strong class="truncate" x-show="viewMode === 'real'">Rp {{ number_format($sisaBudgetReal) }}</strong>
                    <strong class="truncate text-purple-700" x-show="viewMode === 'prive'">Rp {{ number_format($sisaBudgetPrive) }}</strong>
                    <strong class="truncate text-indigo-700" x-show="viewMode === 'profit'">Rp {{ number_format($sisaBudgetProfit) }}</strong>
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

            {{-- Total Pengeluaran --}}
            <div class="bg-slate-800/80 p-3.5 rounded-xl border border-slate-700/70 space-y-1">
                <div class="text-[10px] text-slate-400 uppercase font-semibold flex items-center justify-between">
                    <span>Total Pengeluaran</span>
                    <span class="text-[9px] px-1.5 py-0.5 rounded font-bold uppercase"
                          :class="viewMode === 'real' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : (viewMode === 'prive' ? 'bg-purple-500/20 text-purple-300 border border-purple-500/30' : 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30')"
                          x-text="viewMode === 'real' ? 'Real Pekerjaan' : (viewMode === 'prive' ? '+ Prive Mandor' : '+ Profit Belanja')"></span>
                </div>
                <div class="text-base font-extrabold text-amber-400" x-show="viewMode === 'real'">Rp {{ number_format($totalPengeluaranFisikPekerjaan) }}</div>
                <div class="text-base font-extrabold text-purple-300" x-show="viewMode === 'prive'">Rp {{ number_format($totalPengeluaranReal) }}</div>
                <div class="text-base font-extrabold text-indigo-300" x-show="viewMode === 'profit'">Rp {{ number_format($totalPengeluaranNett) }}</div>
                <div class="text-[10px] text-slate-400">
                    <span x-show="viewMode === 'real'">Fisik Kas: Bahan + Kasbon Keluar + Payroll Net</span>
                    <span x-show="viewMode === 'prive'">Fisik Kas + Prive Mandor (Rp {{ number_format($totalPriveAll) }})</span>
                    <span x-show="viewMode === 'profit'">Fisik Kas + Prive Mandor + Sisa Profit Proyek (Rp {{ number_format($sisaProfitUnwithdrawn) }})</span>
                </div>
            </div>

            {{-- Sisa Kas Tangan --}}
            <div class="bg-slate-800/80 p-3.5 rounded-xl border border-slate-700/70 space-y-1">
                <div class="text-[10px] text-slate-400 uppercase font-semibold flex items-center justify-between">
                    <span>Sisa Kas Tangan</span>
                    <span class="text-[9px] px-1.5 py-0.5 rounded font-bold uppercase"
                          :class="viewMode === 'real' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : (viewMode === 'prive' ? 'bg-purple-500/20 text-purple-300 border border-purple-500/30' : 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30')"
                          x-text="viewMode === 'real' ? 'Real Kas' : (viewMode === 'prive' ? 'Setelah Prive' : 'Setelah Profit')"></span>
                </div>
                <div class="text-base font-black"
                     :class="viewMode === 'real' ? '{{ $sisaKasReal >= 0 ? 'text-primary-400' : 'text-rose-400' }}' : (viewMode === 'prive' ? '{{ $sisaKasPrive >= 0 ? 'text-purple-300' : 'text-rose-400' }}' : '{{ $sisaKasProfit >= 0 ? 'text-indigo-300' : 'text-rose-400' }}')">
                    <span x-show="viewMode === 'real'">Rp {{ number_format($sisaKasReal) }}</span>
                    <span x-show="viewMode === 'prive'">Rp {{ number_format($sisaKasPrive) }}</span>
                    <span x-show="viewMode === 'profit'">Rp {{ number_format($sisaKasProfit) }}</span>
                </div>
                <div class="text-[10px] text-slate-400">
                    <span x-show="viewMode === 'real'">Dana Cair - Pengeluaran Fisik (Bahan + Kasbon + Payroll)</span>
                    <span x-show="viewMode === 'prive'">Dana Cair - Pengeluaran Real (Sisa Kas Tangan Fisik)</span>
                    <span x-show="viewMode === 'profit'">Dana Cair - Total Pengeluaran Nett (Sisa Kas Nett)</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Section --}}
    <div class="grid lg:grid-cols-2 gap-4 sm:gap-5">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs">
            <h3 class="text-xs sm:text-sm font-bold text-slate-800 mb-1">Anggaran vs Terpakai per Lantai</h3>
            <p class="text-[11px] text-slate-400 font-medium mb-3">Realisasi Fisik RAB Pekerjaan (Jasa + Bahan). Belum termasuk Prive Mandor.</p>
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
                    <tfoot class="border-t-2 border-slate-200 bg-slate-100/90 text-xs">
                        <tr class="font-bold text-slate-800 border-b border-slate-200/60" :class="viewMode === 'real' ? 'bg-emerald-50/70' : ''">
                            <td colspan="2" class="px-5 py-2.5">Subtotal Realisasi RAB Pekerjaan (Jasa + Bahan)</td>
                            <td class="px-3 py-2.5 text-right font-medium text-slate-600">Rp {{ number_format($totalBudgetJasa) }}</td>
                            <td class="px-3 py-2.5 text-right text-blue-700">Rp {{ number_format($totalTerpakaiJasa) }}</td>
                            <td class="px-3 py-2.5 text-right font-medium text-slate-600">Rp {{ number_format($totalBudgetBahan) }}</td>
                            <td class="px-3 py-2.5 text-right text-emerald-700">Rp {{ number_format($totalTerpakaiBahan) }}</td>
                            <td class="px-5 py-2.5 text-right text-emerald-800 font-extrabold">Rp {{ number_format($totalTerpakaiRealOnly) }}</td>
                        </tr>
                        @if ($totalPriveAll > 0)
                            <tr class="font-semibold text-purple-800 bg-purple-50/60 border-b border-slate-200/60" x-show="viewMode !== 'real'">
                                <td colspan="2" class="px-5 py-2.5">+ Prive / Penarikan Mandor (Kas Operasional)</td>
                                <td colspan="4" class="px-3 py-2.5 text-right text-xs text-purple-600 font-normal">Penarikan Uang Kas oleh Mandor</td>
                                <td class="px-5 py-2.5 text-right font-bold text-purple-700">Rp {{ number_format($totalPriveAll) }}</td>
                            </tr>
                        @endif
                        @if ($totalProfitBelanja > 0)
                            <tr class="font-semibold text-indigo-800 bg-indigo-50/60 border-b border-slate-200/60" x-show="viewMode === 'profit'">
                                <td colspan="2" class="px-5 py-2.5">+ Profit Belanja / Toko</td>
                                <td colspan="4" class="px-3 py-2.5 text-right text-xs text-indigo-600 font-normal">Keuntungan dari Pembelian Material</td>
                                <td class="px-5 py-2.5 text-right font-bold text-indigo-700">Rp {{ number_format($totalProfitBelanja) }}</td>
                            </tr>
                        @endif
                        <tr class="font-extrabold text-slate-900 bg-slate-200/80 text-xs sm:text-sm">
                            <td colspan="2" class="px-5 py-3">TOTAL KESELURUHAN DANA TERPAKAI</td>
                            <td colspan="4" class="px-3 py-3 text-right text-xs font-semibold text-slate-600"
                                x-text="viewMode === 'real' ? 'Realisasi Fisik RAB (Jasa + Bahan)' : (viewMode === 'prive' ? 'Realisasi RAB + Prive Mandor' : 'Realisasi RAB + Prive Mandor + Profit Belanja')"></td>
                            <td class="px-5 py-3 text-right text-emerald-800 font-black" x-show="viewMode === 'real'">Rp {{ number_format($totalTerpakaiRealOnly) }}</td>
                            <td class="px-5 py-3 text-right text-purple-800 font-black" x-show="viewMode === 'prive'">Rp {{ number_format($totalDenganPrive) }}</td>
                            <td class="px-5 py-3 text-right text-indigo-800 font-black" x-show="viewMode === 'profit'">Rp {{ number_format($totalDenganProfit) }}</td>
                        </tr>
                    </tfoot>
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
