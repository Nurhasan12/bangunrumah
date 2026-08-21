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

            {{-- Hero Financial Card (Realisasi vs Anggaran + Sisa Pagu) --}}
            <div
                class="sm:col-span-8 bg-slate-900 text-white rounded-xl sm:rounded-2xl p-3.5 sm:p-5 shadow-sm border border-slate-800 flex flex-col justify-between relative overflow-hidden">
                <div
                    class="absolute -right-6 -bottom-6 w-28 sm:w-32 h-28 sm:h-32 bg-primary-500/10 rounded-full blur-2xl pointer-events-none">
                </div>

                {{-- Header --}}
                <div class="flex items-center justify-between gap-2 mb-2.5 sm:mb-3.5">
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <span class="w-1.5 sm:w-2 h-1.5 sm:h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            Realisasi vs Anggaran
                        </span>
                    </div>
                    <span
                        class="text-[9px] sm:text-[10px] font-semibold text-slate-300 bg-slate-800/90 px-2 sm:px-2.5 py-0.5 rounded-full border border-slate-700 max-w-[140px] sm:max-w-[200px] truncate"
                        x-text="selectedProjectId === 'all' ? 'Semua Proyek' : currentStats.name">
                        Semua Proyek
                    </span>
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

                    {{-- 2. Realisasi Terpakai --}}
                    <div class="bg-slate-800/80 border border-slate-700/60 rounded-lg sm:rounded-xl p-2 sm:p-3 min-w-0">
                        <div class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Realisasi</div>
                        <div class="text-[11px] sm:text-base font-black text-emerald-400 mt-0.5 sm:mt-1 tracking-tight truncate"
                            :title="formatRp(currentStats.total_terpakai)"
                            x-text="formatRp(currentStats.total_terpakai)">
                            Rp {{ number_format($totalJasaTerpakai + $totalBahanPriveMandor) }}
                        </div>
                    </div>

                    {{-- 3. Sisa Pagu --}}
                    <div class="bg-slate-800/80 border border-slate-700/60 rounded-lg sm:rounded-xl p-2 sm:p-3 min-w-0">
                        <div class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Sisa Pagu</div>
                        <div class="text-[11px] sm:text-base font-black text-amber-400 mt-0.5 sm:mt-1 tracking-tight truncate"
                            :title="formatRp(currentStats.sisa_pagu)"
                            x-text="formatRp(currentStats.sisa_pagu)">
                            Rp {{ number_format(max(0, $totalAnggaran - ($totalJasaTerpakai + $totalBahanPriveMandor))) }}
                        </div>
                    </div>
                </div>

                {{-- Progress Bar & Split Budget Breakdown --}}
                <div class="pt-2.5 sm:pt-3 border-t border-slate-800/80 space-y-1.5 sm:space-y-2">
                    <div class="flex items-center justify-between text-[10px] sm:text-[11px]">
                        <span class="text-slate-400 font-medium">Penyerapan Anggaran</span>
                        <span class="text-emerald-400 font-bold" x-text="currentStats.persen_terpakai + '% Terserap'">
                            {{ $overallStats['persen_terpakai'] }}% Terserap
                        </span>
                    </div>

                    <div class="w-full h-1.5 sm:h-2 bg-slate-800 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full transition-all duration-500"
                            :style="'width: ' + currentStats.persen_terpakai + '%'"
                            style="width: {{ $overallStats['persen_terpakai'] }}%"></div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-1 sm:gap-2 text-[9px] sm:text-[10px] text-slate-400 pt-0.5">
                        <span class="truncate">Jasa: <b class="text-slate-200" x-text="formatRp(currentStats.jasa_terpakai)">Rp {{ number_format($totalJasaTerpakai) }}</b></span>
                        <span class="truncate">Bahan (+Prive): <b class="text-slate-200" x-text="formatRp(currentStats.bahan_prive_mandor)">Rp {{ number_format($totalBahanPriveMandor) }}</b></span>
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

                    <div class="mt-1 sm:mt-2">
                        {{-- Overall State --}}
                        <div x-show="selectedProjectId === 'all'">
                            <div class="text-xs sm:text-lg font-black text-slate-800 tracking-tight truncate">
                                {{ $totalProyekAktif }} <span class="text-[10px] sm:text-xs font-normal text-slate-400">/
                                    {{ $projects->count() }}</span>
                            </div>
                            <p class="text-[9px] sm:text-[10px] text-slate-400 mt-0.5 truncate">Sedang berjalan</p>
                        </div>

                        {{-- Filtered State --}}
                        <div x-show="selectedProjectId !== 'all'" x-cloak>
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="text-[11px] sm:text-sm font-bold text-slate-800 capitalize truncate"
                                    x-text="currentStats.status_label"></span>
                                <span class="inline-flex items-center px-1.5 py-0.2 sm:px-2 sm:py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold"
                                    :class="{
                                        'bg-amber-100 text-amber-700': currentStats.status === 'persiapan',
                                        'bg-blue-100 text-blue-700': currentStats.status === 'berjalan',
                                        'bg-emerald-100 text-emerald-700': currentStats.status === 'selesai',
                                        'bg-red-100 text-red-700': currentStats.status === 'ditunda'
                                    }"
                                    x-text="currentStats.progress + '% Fisik'">
                                </span>
                            </div>
                            <p class="text-[9px] sm:text-[10px] text-slate-400 mt-0.5 truncate" x-text="currentStats.location || 'Lokasi proyek'"></p>
                        </div>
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
                            class="w-6 h-6 sm:w-8 sm:h-8 rounded-lg sm:rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <i data-lucide="users" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                        </div>
                    </div>

                    <div class="mt-1 sm:mt-2">
                        <div class="text-xs sm:text-lg font-black text-slate-800 tracking-tight truncate">
                            <span x-text="currentStats.workers_count">{{ $totalPekerjaAktif }}</span>
                            <span class="text-[10px] sm:text-xs font-normal text-slate-400">Orang</span>
                        </div>
                        <p class="text-[9px] sm:text-[10px] text-slate-400 mt-0.5 truncate"
                            x-text="selectedProjectId === 'all' ? 'Total pekerja aktif' : 'Pekerja di proyek ini'">
                            Total pekerja aktif
                        </p>
                    </div>
                </div>

            </div>

        </div>

        {{-- Projects Section Header --}}
        <div class="border-b border-slate-200/80 pb-2 sm:pb-2.5 flex items-center justify-between gap-2 sm:gap-3 pt-1">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <span class="w-1.5 h-3.5 sm:h-4 rounded-full bg-slate-900"></span>
                    <h2 class="text-xs sm:text-sm font-bold text-slate-900">Daftar Proyek</h2>
                </div>
                <span class="text-slate-300 hidden sm:inline">•</span>
                <span class="text-xs text-slate-400 hidden sm:inline"
                    x-text="selectedProjectId === 'all' ? 'Semua status dan operasional' : 'Menampilkan proyek terpilih'">
                    Kelola status dan operasional
                </span>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2">
                <button type="button" x-show="selectedProjectId !== 'all'" @click="selectedProjectId = 'all'" x-cloak
                    class="text-[10px] sm:text-[11px] text-primary-600 hover:text-primary-700 font-semibold px-1.5 py-0.5 hover:underline">
                    Lihat Semua
                </button>
                <a href="{{ route('admin.projects.create') }}"
                    class="inline-flex items-center gap-1 sm:gap-1.5 bg-slate-900 hover:bg-slate-800 text-white text-[10px] sm:text-xs font-semibold px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-lg transition-all">
                    <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                    <span>Buat Proyek</span>
                </a>
            </div>
        </div>

        {{-- Projects Grid --}}
        @if ($projects->isEmpty())
            <div class="bg-white rounded-xl sm:rounded-2xl border border-slate-200 border-dashed p-10 sm:p-16 text-center">
                <i data-lucide="building-2" class="w-8 h-8 sm:w-10 sm:h-10 text-slate-300 mx-auto mb-2.5"></i>
                <h3 class="text-xs sm:text-sm font-semibold text-slate-700 mb-1">Belum ada proyek</h3>
                <p class="text-[11px] sm:text-xs text-slate-400 mb-3 sm:mb-4">Mulai dengan membuat proyek baru</p>
                <a href="{{ route('admin.projects.create') }}"
                    class="inline-flex items-center gap-1.5 bg-primary-600 text-white text-xs font-semibold px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg hover:bg-primary-700 transition-all">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Buat Proyek Pertama
                </a>
            </div>
        @else
            <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-4">
                @foreach ($projects as $project)
                    @php
                        $progress = $project->overallProgress();

                        $budgetJasa = $project->totalBudgetJasa();
                        $jasaTerpakai = $project->totalJasaTerpakai();
                        $pctJasa = $budgetJasa > 0 ? min(100, round(($jasaTerpakai / $budgetJasa) * 100)) : 0;

                        $budgetBahan = $project->totalBudgetBahan();
                        $bahanTerpakai = $project->totalBahanTerpakai();
                        $bahanPriveMandor = $project->totalBahanPriveMandor();
                        $pctBahan = $budgetBahan > 0 ? min(100, round(($bahanPriveMandor / $budgetBahan) * 100)) : 0;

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
                                            <div class="text-slate-400 font-medium text-[9px] sm:text-[10px] uppercase truncate">Realisasi (J+B)
                                            </div>
                                            <div class="font-black text-slate-800 mt-0.5 truncate">
                                                Rp {{ number_format($jasaTerpakai + $bahanTerpakai) }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="space-y-1.5 sm:space-y-2 text-[10px] sm:text-[11px]">
                                        <div>
                                            <div class="flex justify-between items-center text-slate-700">
                                                <span class="font-semibold truncate">🔵 Jasa: <strong class="text-slate-900">Rp
                                                        {{ number_format($jasaTerpakai) }}</strong></span>
                                                <span class="text-[9px] sm:text-[10px] text-slate-400 font-semibold">{{ $pctJasa }}%</span>
                                            </div>
                                            @if ($budgetJasa > 0)
                                                <div class="h-1 bg-slate-200 rounded-full overflow-hidden mt-0.5">
                                                    <div class="h-full bg-blue-500 rounded-full"
                                                        style="width: {{ $pctJasa }}%"></div>
                                                </div>
                                            @endif
                                        </div>

                                        <div>
                                            <div class="flex justify-between items-center text-slate-700">
                                                <span class="font-semibold truncate">🟢 Bahan: <strong class="text-slate-900">Rp
                                                        {{ number_format($bahanTerpakai) }}</strong></span>
                                                <span class="text-[9px] sm:text-[10px] text-slate-400 font-semibold">{{ $pctBahan }}%</span>
                                            </div>
                                            @if ($budgetBahan > 0)
                                                <div class="h-1 bg-slate-200 rounded-full overflow-hidden mt-0.5">
                                                    <div class="h-full bg-emerald-500 rounded-full"
                                                        style="width: {{ $pctBahan }}%"></div>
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
                overall: data.overall || {},
                projects: data.projects || {},

                get currentStats() {
                    if (this.selectedProjectId === 'all' || !this.projects[this.selectedProjectId]) {
                        return this.overall;
                    }
                    return this.projects[this.selectedProjectId];
                },

                formatRp(val) {
                    if (val === null || val === undefined || isNaN(val)) return 'Rp 0';
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(val));
                }
            };
        }
    </script>

</x-layouts.admin>
