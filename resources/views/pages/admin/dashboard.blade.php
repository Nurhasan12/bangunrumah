<x-layouts.admin title="Dashboard">

    <div x-data="dashboardState({
        overall: @js($overallStats),
        projects: @js($projectStats)
    })" class="space-y-4 sm:space-y-5">

        {{-- Top Bar: Minimalist Title & Single Clean Filter Dropdown --}}
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 min-w-0">
                <div class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></div>
                <h1 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight truncate">
                    Ringkasan Proyek
                </h1>
                <span x-show="selectedProjectId !== 'all'" x-cloak
                    class="hidden sm:inline-flex items-center text-[10px] font-bold text-primary-700 bg-primary-50 border border-primary-200/80 px-2 py-0.5 rounded-full">
                    Filter Aktif
                </span>
            </div>

            {{-- Single Clean Custom Filter Dropdown --}}
            <div class="relative shrink-0" @click.outside="openFilter = false" @keydown.escape.window="openFilter = false">
                <button type="button" @click="openFilter = !openFilter"
                    class="group inline-flex items-center gap-1.5 sm:gap-2 bg-white hover:bg-slate-50 border border-slate-200 hover:border-slate-300 shadow-2xs hover:shadow-xs px-2.5 sm:px-3 py-1.5 rounded-xl text-[11px] sm:text-xs font-bold text-slate-700 transition-all cursor-pointer">
                    <i data-lucide="filter" class="w-3.5 h-3.5 text-primary-600 transition-transform group-hover:scale-110"></i>
                    <span class="max-w-[120px] sm:max-w-[180px] truncate"
                        x-text="selectedProjectId === 'all' ? 'Semua Proyek' : currentStats.name">
                        Semua Proyek
                    </span>
                    <i data-lucide="chevron-down"
                        class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200"
                        :class="openFilter ? 'rotate-180 text-primary-600' : ''"></i>
                </button>

                {{-- Dropdown Popup Panel --}}
                <div x-show="openFilter" x-cloak
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                    class="absolute right-0 top-full mt-1.5 w-72 sm:w-80 bg-white/98 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200 p-1.5 space-y-1 z-50 ring-1 ring-black/5">

                    <div class="px-2 py-1 border-b border-slate-100 flex items-center justify-between text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                        <span>Pilih Proyek</span>
                        <span class="text-slate-500 font-semibold bg-slate-100 px-1.5 py-0.2 rounded">{{ $projects->count() }} Total</span>
                    </div>

                    {{-- Option: Semua Proyek --}}
                    <button type="button" @click="selectedProjectId = 'all'; openFilter = false"
                        :class="selectedProjectId === 'all' ? 'bg-primary-50/90 border-primary-200 text-primary-900 font-bold' : 'hover:bg-slate-50 border-transparent text-slate-700 font-medium'"
                        class="w-full text-left p-2 rounded-xl border transition-all flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <div class="w-6 h-6 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                                <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs truncate">Semua Proyek</div>
                                <div class="text-[10px] text-slate-400 truncate">{{ $totalProyekAktif }} berjalan • Rp {{ number_format($totalAnggaran / 1000000, 1) }}M</div>
                            </div>
                        </div>
                        <div x-show="selectedProjectId === 'all'" class="text-primary-600 shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                    </button>

                    {{-- Project List Items --}}
                    <div class="max-h-56 overflow-y-auto space-y-0.5 pr-0.5">
                        @foreach ($projects as $proj)
                            @php
                                $pBudget = $proj->total_budget_estimate ?: ($proj->totalBudgetJasa() + $proj->totalBudgetBahan());
                                $pStatus = $proj->status;
                                $statusDot = match($pStatus) {
                                    'berjalan' => 'bg-blue-500',
                                    'persiapan' => 'bg-amber-500',
                                    'selesai' => 'bg-emerald-500',
                                    'ditunda' => 'bg-rose-500',
                                    default => 'bg-slate-400',
                                };
                            @endphp
                            <button type="button" @click="selectedProjectId = '{{ $proj->id }}'; openFilter = false"
                                :class="selectedProjectId == '{{ $proj->id }}' ? 'bg-primary-50/90 border-primary-200 text-primary-900 font-bold' : 'hover:bg-slate-50 border-transparent text-slate-700 font-medium'"
                                class="w-full text-left p-2 rounded-xl border transition-all flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-6 h-6 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 relative">
                                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                                        <span class="w-1.5 h-1.5 rounded-full {{ $statusDot }} absolute -top-0.5 -right-0.5 ring-2 ring-white"></span>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs truncate">{{ $proj->name }}</div>
                                        <div class="text-[10px] text-slate-400 truncate">{{ $proj->statusLabel() }} • Rp {{ number_format($pBudget / 1000000, 1) }}M</div>
                                    </div>
                                </div>
                                <div x-show="selectedProjectId == '{{ $proj->id }}'" class="text-primary-600 shrink-0" x-cloak>
                                    <i data-lucide="check" class="w-4 h-4"></i>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Summary Cards Grid --}}
        <div class="space-y-2.5 sm:space-y-0 sm:grid sm:grid-cols-12 sm:gap-4">

            {{-- Hero Financial Card (Realisasi vs Anggaran + Sisa Pagu with Filter) --}}
            <div
                class="sm:col-span-8 bg-slate-900 text-white rounded-xl sm:rounded-2xl p-3.5 sm:p-5 shadow-sm border border-slate-800 flex flex-col justify-between relative overflow-hidden">
                <div
                    class="absolute -right-6 -bottom-6 w-28 sm:w-32 h-28 sm:h-32 bg-primary-500/10 rounded-full blur-2xl pointer-events-none">
                </div>

                {{-- Header + Realisasi Mode Filter --}}
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5 sm:mb-3.5">
                    <div class="flex items-center gap-1.5 sm:gap-2 min-w-0">
                        <span class="w-1.5 sm:w-2 h-1.5 sm:h-2 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
                        <span class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider truncate">
                            Realisasi vs Anggaran
                        </span>
                        <span
                            class="text-[9px] sm:text-[10px] font-semibold text-slate-300 bg-slate-800/90 px-2 sm:px-2.5 py-0.5 rounded-full border border-slate-700 max-w-[120px] sm:max-w-[160px] truncate"
                            x-text="selectedProjectId === 'all' ? 'Semua Proyek' : currentStats.name">
                            Semua Proyek
                        </span>
                    </div>

                    {{-- Filter Tabs: Semua vs Real --}}
                    <div class="inline-flex items-center bg-slate-950/80 p-0.5 sm:p-1 rounded-lg sm:rounded-xl border border-slate-800 shrink-0">
                        <button type="button" @click="realisasiFilter = 'all'"
                            :class="realisasiFilter === 'all' ? 'bg-primary-600 text-white shadow-xs font-bold' : 'text-slate-400 hover:text-slate-200 font-medium'"
                            class="px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-md sm:rounded-lg text-[9px] sm:text-[10px] transition-all cursor-pointer">
                            Semua
                        </button>
                        <button type="button" @click="realisasiFilter = 'real'"
                            :class="realisasiFilter === 'real' ? 'bg-emerald-600 text-white shadow-xs font-bold' : 'text-slate-400 hover:text-slate-200 font-medium'"
                            class="px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-md sm:rounded-lg text-[9px] sm:text-[10px] transition-all cursor-pointer">
                            Real
                        </button>
                    </div>
                </div>

                {{-- 3 Key Financial Boxes in 3-col on Mobile & Desktop --}}
                <div class="grid grid-cols-3 gap-1.5 sm:gap-2.5 mb-2.5 sm:mb-3.5">
                    {{-- 1. Total Pagu --}}
                    <div class="bg-slate-800/80 border border-slate-700/60 rounded-lg sm:rounded-xl p-2 sm:p-3 min-w-0">
                        <div class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Pagu (RAB)</div>
                        <div class="text-[11px] sm:text-base font-black text-white mt-0.5 sm:mt-1 tracking-tight truncate"
                            :title="formatRp(currentStats.budget)"
                            x-text="formatRp(currentStats.budget)">
                            Rp {{ number_format($totalAnggaran) }}
                        </div>
                    </div>

                    {{-- 2. Realisasi / Penarikan Terpakai --}}
                    <div class="bg-slate-800/80 border border-slate-700/60 rounded-lg sm:rounded-xl p-2 sm:p-3 min-w-0">
                        <div class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate"
                            x-text="realisasiFilter === 'all' ? 'Realisasi' : 'Realisasi Real'">
                            Realisasi
                        </div>
                        <div class="text-[11px] sm:text-base font-black text-emerald-400 mt-0.5 sm:mt-1 tracking-tight truncate"
                            :title="formatRp(currentRealisasiAmount)"
                            x-text="formatRp(currentRealisasiAmount)">
                            Rp {{ number_format($totalSemuaTerpakai) }}
                        </div>
                    </div>

                    {{-- 3. Sisa Pagu --}}
                    <div class="bg-slate-800/80 border border-slate-700/60 rounded-lg sm:rounded-xl p-2 sm:p-3 min-w-0">
                        <div class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate"
                            x-text="realisasiFilter === 'real' ? 'Sisa Pagu (Real)' : 'Sisa Pagu'">
                            Sisa Pagu
                        </div>
                        <div class="text-[11px] sm:text-base font-black text-amber-400 mt-0.5 sm:mt-1 tracking-tight truncate"
                            :title="formatRp(currentSisaPagu)"
                            x-text="formatRp(currentSisaPagu)">
                            Rp {{ number_format(max(0, $totalAnggaran - $totalSemuaTerpakai)) }}
                        </div>
                    </div>
                </div>

                {{-- Progress Bar & Split Budget Breakdown --}}
                <div class="pt-2.5 sm:pt-3 border-t border-slate-800/80 space-y-1.5 sm:space-y-2">
                    <div class="flex items-center justify-between text-[10px] sm:text-[11px]">
                        <span class="text-slate-400 font-medium"
                            x-text="realisasiFilter === 'all' ? 'Penyerapan Anggaran (Semua)' : 'Penyerapan Real Fisik (Jasa + Bahan)'">
                            Penyerapan Anggaran
                        </span>
                        <span class="font-bold text-emerald-400"
                            x-text="currentPersen + '% Terserap'">
                            {{ $overallStats['persen_terpakai'] }}% Terserap
                        </span>
                    </div>

                    <div class="w-full h-1.5 sm:h-2 bg-slate-800 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full transition-all duration-500"
                            :style="'width: ' + currentPersen + '%'"
                            style="width: {{ $overallStats['persen_terpakai'] }}%"></div>
                    </div>

                    {{-- Breakdown Footer --}}
                    <div class="flex flex-wrap items-center justify-between gap-1 sm:gap-2 text-[9px] sm:text-[10px] text-slate-400 pt-0.5">
                        {{-- Mode Semua --}}
                        <template x-if="realisasiFilter === 'all'">
                            <div class="flex flex-wrap items-center justify-between w-full gap-1 sm:gap-2">
                                <span class="truncate">🔵 Jasa: <b class="text-slate-200" x-text="formatRp(currentStats.jasa_semua)">Rp {{ number_format($totalJasaSemua) }}</b></span>
                                <span class="truncate">🟢 Bahan: <b class="text-slate-200" x-text="formatRp(currentStats.bahan_semua)">Rp {{ number_format($totalBahanSemua) }}</b></span>
                            </div>
                        </template>

                        {{-- Mode Real --}}
                        <template x-if="realisasiFilter === 'real'">
                            <div class="flex flex-wrap items-center justify-between w-full gap-1 sm:gap-2">
                                <span class="truncate">🔵 Jasa (Payroll): <b class="text-slate-200" x-text="formatRp(currentStats.jasa_real)">Rp {{ number_format($totalJasaReal) }}</b></span>
                                <span class="truncate">🟢 Bahan (Material): <b class="text-slate-200" x-text="formatRp(currentStats.bahan_real)">Rp {{ number_format($totalBahanReal) }}</b></span>
                                <span class="truncate">Total Real Fisik: <b class="text-emerald-300" x-text="formatRp(currentStats.real_total)">Rp {{ number_format($totalRealFisik) }}</b></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Secondary Compact Metrics (Right Side Column) --}}
            <div class="sm:col-span-4 grid grid-cols-2 sm:grid-cols-1 sm:gap-3 gap-2">

                {{-- Metric 1: Proyek / Status Proyek --}}
                <div
                    class="bg-white rounded-xl sm:rounded-2xl border border-slate-200/80 p-2.5 sm:p-4 shadow-2xs flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-1.5">
                        <span
                            class="text-[9px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider block truncate"
                            x-text="selectedProjectId === 'all' ? 'Proyek Aktif' : 'Status Proyek'">
                            Proyek Aktif
                        </span>
                        <div
                            class="w-6 h-6 sm:w-8 sm:h-8 rounded-lg sm:rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <i data-lucide="folder-kanban" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                        </div>
                    </div>

                    <div>
                        <div class="text-xs sm:text-base font-black text-slate-800 tracking-tight mt-1 truncate"
                            x-text="selectedProjectId === 'all' ? '{{ $totalProyekAktif }} Berjalan' : currentStats.status_label">
                            {{ $totalProyekAktif }} Berjalan
                        </div>
                        <p class="text-[9px] sm:text-[11px] text-slate-400 mt-0.5 truncate"
                            x-text="selectedProjectId === 'all' ? 'Dari total {{ $projects->count() }} proyek' : (currentStats.client_name ? 'Klien: ' + currentStats.client_name : currentStats.location)">
                            Dari total {{ $projects->count() }} proyek
                        </p>
                    </div>
                </div>

                {{-- Metric 2: Tenaga Kerja --}}
                <div
                    class="bg-white rounded-xl sm:rounded-2xl border border-slate-200/80 p-2.5 sm:p-4 shadow-2xs flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-1.5">
                        <span
                            class="text-[9px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider block truncate"
                            x-text="selectedProjectId === 'all' ? 'Tenaga Kerja' : 'Tenaga Kerja Proyek'">
                            Tenaga Kerja
                        </span>
                        <div
                            class="w-6 h-6 sm:w-8 sm:h-8 rounded-lg sm:rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                            <i data-lucide="hard-hat" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                        </div>
                    </div>

                    <div>
                        <div class="text-xs sm:text-base font-black text-slate-800 tracking-tight mt-1 truncate"
                            x-text="selectedProjectId === 'all' ? '{{ $totalPekerjaAktif }} Orang' : (currentStats.workers_count || 0) + ' Orang'">
                            {{ $totalPekerjaAktif }} Orang
                        </div>
                        <p class="text-[9px] sm:text-[11px] text-slate-400 mt-0.5 truncate"
                            x-text="selectedProjectId === 'all' ? 'Di seluruh proyek aktif' : 'Ditugaskan di proyek ini'">
                            Di seluruh proyek aktif
                        </p>
                    </div>
                </div>

            </div>

        </div>

        {{-- Section 3: Daftar Proyek --}}
        <div class="flex items-center justify-between pt-2">
            <div>
                <h2 class="text-sm sm:text-base font-bold text-slate-800 tracking-tight">Daftar Proyek</h2>
                <p class="text-xs text-slate-500 mt-0.5">Monitoring progress dan penggunaan anggaran per proyek</p>
            </div>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.projects.create') }}"
                    class="inline-flex items-center gap-1.5 bg-primary-600 text-white text-xs font-semibold px-3 py-2 rounded-xl hover:bg-primary-700 transition shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Proyek Baru</span>
                </a>
            @endif
        </div>

        {{-- Projects Grid --}}
        @if ($projects->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-12 text-center">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-3 text-slate-400">
                    <i data-lucide="folder-kanban" class="w-6 h-6"></i>
                </div>
                <h3 class="font-bold text-slate-700 text-sm">Belum Ada Proyek</h3>
                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                    {{ auth()->user()->isAdmin() ? 'Mulai dengan menambahkan proyek baru untuk memantau progress dan keuangan.' : 'Belum ada proyek yang ditugaskan kepada Anda.' }}
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3.5 sm:gap-4">
                @foreach ($projects as $project)
                    @php
                        $progress = $project->overallProgress();

                        $budgetJasa = $project->totalBudgetJasa();
                        $jasaReal = $project->totalJasaTerpakai();
                        $priveJasa = (int) $project->mandorWithdrawals->where('fund_source', 'jasa')->sum('amount');
                        $jasaSemua = $jasaReal + $priveJasa;
                        $pctJasaReal = $budgetJasa > 0 ? min(100, round(($jasaReal / $budgetJasa) * 100)) : 0;
                        $pctJasaSemua = $budgetJasa > 0 ? min(100, round(($jasaSemua / $budgetJasa) * 100)) : 0;

                        $budgetBahan = $project->totalBudgetBahan();
                        $bahanReal = $project->totalBahanTerpakai();
                        $priveBahan = (int) $project->mandorWithdrawals->where('fund_source', 'bahan')->sum('amount');
                        $profitGabungan = (int) $project->totalProfitGabungan();
                        $bahanSemua = $bahanReal + $priveBahan + $profitGabungan;
                        $pctBahanReal = $budgetBahan > 0 ? min(100, round(($bahanReal / $budgetBahan) * 100)) : 0;
                        $pctBahanSemua = $budgetBahan > 0 ? min(100, round(($bahanSemua / $budgetBahan) * 100)) : 0;

                        $realTotal = $jasaReal + $bahanReal;
                        $totalTerpakaiSemua = $jasaSemua + $bahanSemua;

                        $statusColors = [
                            'persiapan' => 'bg-amber-100 text-amber-700',
                            'berjalan' => 'bg-blue-100 text-blue-700',
                            'selesai' => 'bg-emerald-100 text-emerald-700',
                            'ditunda' => 'bg-red-100 text-red-700',
                        ];
                        $statusColor = $statusColors[$project->status] ?? 'bg-slate-100 text-slate-600';

                        $progressColor =
                            $progress >= 80 ? 'bg-emerald-500' : ($progress >= 40 ? 'bg-blue-500' : 'bg-amber-400');
                    @endphp

                    <div x-show="selectedProjectId === 'all' || selectedProjectId == '{{ $project->id }}'"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-98"
                        x-transition:enter-end="opacity-100 scale-100">
                        <a href="{{ route('admin.projects.show', $project) }}"
                            class="group bg-white rounded-xl sm:rounded-2xl border border-slate-200 p-3.5 sm:p-5 shadow-sm hover:shadow-md hover:border-primary-200 transition-all duration-200 block h-full flex flex-col justify-between">

                            <div>
                                {{-- Header --}}
                                <div class="flex items-start justify-between mb-3 sm:mb-4">
                                    <div class="flex-1 min-w-0 pr-2 sm:pr-3">
                                        <h3
                                            class="font-bold text-slate-800 text-xs sm:text-sm truncate group-hover:text-primary-600 transition-colors">
                                            {{ $project->name }}
                                        </h3>
                                        <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5 flex items-center gap-1">
                                            <i data-lucide="map-pin" class="w-3 h-3 text-slate-400"></i>
                                            <span class="truncate">{{ $project->location }}</span>
                                        </p>
                                    </div>
                                    <span
                                        class="shrink-0 inline-flex items-center px-1.5 sm:px-2 py-0.5 rounded-full text-[9px] sm:text-[10px] font-semibold {{ $statusColor }}">
                                        {{ $project->statusLabel() }}
                                    </span>
                                </div>

                                {{-- Client --}}
                                <div class="text-[11px] sm:text-xs text-slate-500 mb-3 sm:mb-4">
                                    <span class="font-medium text-slate-600">Klien:</span> {{ $project->client_name }}
                                </div>

                                {{-- Progress --}}
                                <div class="mb-3 sm:mb-4">
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-[11px] sm:text-xs font-medium text-slate-600">Progress Pekerjaan</span>
                                        <span
                                            class="text-[11px] sm:text-xs font-bold {{ $progress >= 80 ? 'text-emerald-600' : ($progress >= 40 ? 'text-blue-600' : 'text-amber-600') }}">
                                            {{ $progress }}%
                                        </span>
                                    </div>
                                    <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full {{ $progressColor }} rounded-full transition-all duration-500"
                                            style="width: {{ $progress }}%"></div>
                                    </div>
                                </div>

                                {{-- Budget Breakdown --}}
                                <div class="bg-slate-50 rounded-lg sm:rounded-xl p-2.5 sm:p-3 space-y-2 sm:space-y-2.5">
                                    <div class="grid grid-cols-2 gap-1.5 sm:gap-2 text-[11px] sm:text-xs border-b border-slate-200/60 pb-1.5 sm:pb-2">
                                        <div>
                                            <div class="text-slate-400 font-medium text-[9px] sm:text-[10px] uppercase truncate">Est. Anggaran</div>
                                            <div class="font-black text-slate-800 mt-0.5 truncate">
                                                Rp {{ number_format($project->total_budget_estimate ?: ($project->totalBudgetJasa() + $project->totalBudgetBahan())) }}
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-slate-400 font-medium text-[9px] sm:text-[10px] uppercase truncate"
                                                x-text="realisasiFilter === 'all' ? 'Total Terpakai' : 'Realisasi (Real)'">
                                                Total Terpakai
                                            </div>
                                            <div class="font-black text-slate-800 mt-0.5 truncate"
                                                x-text="realisasiFilter === 'all' ? formatRp({{ $totalTerpakaiSemua }}) : formatRp({{ $realTotal }})">
                                                Rp {{ number_format($totalTerpakaiSemua) }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="space-y-1.5 sm:space-y-2 text-[10px] sm:text-[11px]">
                                        <div>
                                            <div class="flex justify-between items-center text-slate-700">
                                                <span class="font-semibold truncate">🔵 Jasa: <strong class="text-slate-900"
                                                    x-text="realisasiFilter === 'all' ? formatRp({{ $jasaSemua }}) : formatRp({{ $jasaReal }})">Rp {{ number_format($jasaSemua) }}</strong></span>
                                                <span class="text-[9px] sm:text-[10px] text-slate-400 font-semibold"
                                                    x-text="(realisasiFilter === 'all' ? '{{ $pctJasaSemua }}' : '{{ $pctJasaReal }}') + '%'">{{ $pctJasaSemua }}%</span>
                                            </div>
                                            @if ($budgetJasa > 0)
                                                <div class="h-1 bg-slate-200 rounded-full overflow-hidden mt-0.5">
                                                    <div class="h-full bg-blue-500 rounded-full transition-all duration-500"
                                                        :style="'width: ' + (realisasiFilter === 'all' ? '{{ $pctJasaSemua }}' : '{{ $pctJasaReal }}') + '%'"
                                                        style="width: {{ $pctJasaSemua }}%"></div>
                                                </div>
                                            @endif
                                        </div>

                                        <div>
                                            <div class="flex justify-between items-center text-slate-700">
                                                <span class="font-semibold truncate">🟢 Bahan: <strong class="text-slate-900"
                                                    x-text="realisasiFilter === 'all' ? formatRp({{ $bahanSemua }}) : formatRp({{ $bahanReal }})">Rp {{ number_format($bahanSemua) }}</strong></span>
                                                <span class="text-[9px] sm:text-[10px] text-slate-400 font-semibold"
                                                    x-text="(realisasiFilter === 'all' ? '{{ $pctBahanSemua }}' : '{{ $pctBahanReal }}') + '%'">{{ $pctBahanSemua }}%</span>
                                            </div>
                                            @if ($budgetBahan > 0)
                                                <div class="h-1 bg-slate-200 rounded-full overflow-hidden mt-0.5">
                                                    <div class="h-full bg-emerald-500 rounded-full transition-all duration-500"
                                                        :style="'width: ' + (realisasiFilter === 'all' ? '{{ $pctBahanSemua }}' : '{{ $pctBahanReal }}') + '%'"
                                                        style="width: {{ $pctBahanSemua }}%"></div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Dates --}}
                            <div class="flex justify-between text-[10px] sm:text-[11px] text-slate-400 mt-2.5 sm:mt-3 pt-2.5 sm:pt-3 border-t border-slate-100">
                                <span class="truncate">Mulai: <span
                                        class="font-medium text-slate-500">{{ $project->start_date ? $project->start_date->format('d M Y') : '-' }}</span></span>
                                @if ($project->target_end_date)
                                    <span class="truncate">Target: <span
                                            class="font-medium text-slate-500">{{ $project->target_end_date->format('d M Y') }}</span></span>
                                @endif
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

    </div>

    <script>
        function dashboardState(data) {
            return {
                openFilter: false,
                selectedProjectId: 'all',
                realisasiFilter: 'all', // 'all' | 'real'
                overall: data.overall || {},
                projects: data.projects || {},

                get currentStats() {
                    if (this.selectedProjectId === 'all' || !this.projects[this.selectedProjectId]) {
                        return this.overall;
                    }
                    return this.projects[this.selectedProjectId];
                },

                get currentRealisasiAmount() {
                    if (this.realisasiFilter === 'real') {
                        return this.currentStats.real_total || 0;
                    }
                    return this.currentStats.total_terpakai || 0;
                },

                get currentSisaPagu() {
                    if (this.realisasiFilter === 'real') {
                        return this.currentStats.sisa_pagu_real || 0;
                    }
                    return this.currentStats.sisa_pagu || 0;
                },

                get currentPersen() {
                    if (this.realisasiFilter === 'real') {
                        return this.currentStats.persen_real || 0;
                    }
                    return this.currentStats.persen_terpakai || 0;
                },

                formatRp(val) {
                    if (val === null || val === undefined || isNaN(val)) return 'Rp 0';
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(val));
                }
            };
        }
    </script>

</x-layouts.admin>
