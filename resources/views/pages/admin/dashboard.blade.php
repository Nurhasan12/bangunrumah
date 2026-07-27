<x-layouts.admin title="Dashboard">

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Proyek Aktif</span>
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="folder-kanban" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-slate-800">{{ $totalProyekAktif }}</div>
            <div class="text-[11px] text-slate-400 mt-1">dari {{ $projects->count() }} total proyek</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Anggaran</span>
                <div class="w-8 h-8 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center">
                    <i data-lucide="landmark" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-slate-800">Rp {{ number_format($totalAnggaran / 1000000, 1) }}M</div>
            <div class="text-[11px] text-slate-400 mt-1">estimasi seluruh proyek</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Dana Terpakai</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="hammer" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-slate-800">Rp {{ number_format($totalJasaTerpakai / 1000000, 1) }}M</div>
            <div class="text-[11px] text-slate-400 mt-1">realisasi jasa</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pekerja Aktif</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-bold text-slate-800">{{ $totalPekerjaAktif }}</div>
            <div class="text-[11px] text-slate-400 mt-1">terdaftar di sistem</div>
        </div>
    </div>

    {{-- Projects Section --}}
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-base font-bold text-slate-800">Semua Proyek</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pantau status dan progress seluruh proyek konstruksi</p>
        </div>
        <a href="{{ route('admin.projects.create') }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm">
            <i data-lucide="folder-plus" class="w-4 h-4"></i> Buat Proyek
        </a>
    </div>

    @if ($projects->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 border-dashed p-16 text-center">
            <i data-lucide="building-2" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
            <h3 class="text-sm font-semibold text-slate-700 mb-1">Belum ada proyek</h3>
            <p class="text-xs text-slate-400 mb-4">Mulai dengan membuat proyek baru</p>
            <a href="{{ route('admin.projects.create') }}"
               class="inline-flex items-center gap-2 bg-primary-600 text-white text-xs font-semibold px-4 py-2 rounded-lg hover:bg-primary-700 transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i> Buat Proyek Pertama
            </a>
        </div>
    @else
        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach ($projects as $project)
                @php
                    $progress = $project->overallProgress();
                    $budgetJasa = $project->totalBudgetJasa();
                    $jasaTerpakai = $project->totalJasaTerpakai();
                    $pctJasa = $budgetJasa > 0 ? min(100, round($jasaTerpakai / $budgetJasa * 100)) : 0;

                    $statusColors = [
                        'persiapan' => 'bg-amber-100 text-amber-700',
                        'berjalan'  => 'bg-blue-100 text-blue-700',
                        'selesai'   => 'bg-emerald-100 text-emerald-700',
                        'ditunda'   => 'bg-red-100 text-red-700',
                    ];
                    $statusColor = $statusColors[$project->status] ?? 'bg-slate-100 text-slate-600';

                    $progressColor = $progress >= 80 ? 'bg-emerald-500' : ($progress >= 40 ? 'bg-blue-500' : 'bg-amber-400');
                @endphp

                <a href="{{ route('admin.projects.show', $project) }}"
                   class="group bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md hover:border-primary-200 transition-all duration-200 block">

                    {{-- Header --}}
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1 min-w-0 pr-3">
                            <h3 class="font-bold text-slate-800 text-sm truncate group-hover:text-primary-600 transition-colors">
                                {{ $project->name }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1">
                                <i data-lucide="map-pin" class="w-3 h-3 text-slate-400"></i>
                                <span class="truncate">{{ $project->location }}</span>
                            </p>
                        </div>
                        <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $statusColor }}">
                            {{ $project->statusLabel() }}
                        </span>
                    </div>

                    {{-- Client --}}
                    <div class="text-xs text-slate-500 mb-4">
                        <span class="font-medium text-slate-600">Klien:</span> {{ $project->client_name }}
                    </div>

                    {{-- Progress --}}
                    <div class="mb-4">
                        <div class="flex justify-between items-center mb-1.5">
                            <span class="text-xs font-medium text-slate-600">Progress Pekerjaan</span>
                            <span class="text-xs font-bold {{ $progress >= 80 ? 'text-emerald-600' : ($progress >= 40 ? 'text-blue-600' : 'text-amber-600') }}">
                                {{ $progress }}%
                            </span>
                        </div>
                        <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full {{ $progressColor }} rounded-full transition-all duration-500"
                                 style="width: {{ $progress }}%"></div>
                        </div>
                    </div>

                    {{-- Budget --}}
                    <div class="bg-slate-50 rounded-xl p-3">
                        <div class="flex justify-between items-center text-xs">
                            <div>
                                <div class="text-slate-400 font-medium">Anggaran</div>
                                <div class="font-bold text-slate-700 mt-0.5">
                                    Rp {{ number_format($project->total_budget_estimate) }}
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-slate-400 font-medium">Jasa Terpakai</div>
                                <div class="font-bold text-slate-700 mt-0.5">
                                    Rp {{ number_format($jasaTerpakai) }}
                                </div>
                            </div>
                        </div>
                        @if ($budgetJasa > 0)
                            <div class="mt-2">
                                <div class="h-1 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-primary-400 rounded-full" style="width: {{ $pctJasa }}%"></div>
                                </div>
                                <div class="text-[10px] text-slate-400 mt-1">{{ $pctJasa }}% dari anggaran jasa terpakai</div>
                            </div>
                        @endif
                    </div>

                    {{-- Dates --}}
                    <div class="flex justify-between text-[11px] text-slate-400 mt-3 pt-3 border-t border-slate-100">
                        <span>Mulai: <span class="font-medium text-slate-500">{{ $project->start_date->format('d M Y') }}</span></span>
                        @if($project->target_end_date)
                            <span>Target: <span class="font-medium text-slate-500">{{ $project->target_end_date->format('d M Y') }}</span></span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @endif

</x-layouts.admin>
