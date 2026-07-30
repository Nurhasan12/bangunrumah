{{-- Breadcrumb --}}
<nav class="flex items-center gap-2 text-xs text-slate-400 mb-4">
    <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600 transition-colors">Dashboard</a>
    <i data-lucide="chevron-right" class="w-3 h-3"></i>
    <a href="{{ route('admin.projects.index') }}" class="hover:text-primary-600 transition-colors">Proyek</a>
    <i data-lucide="chevron-right" class="w-3 h-3"></i>
    <span class="text-slate-600 font-medium truncate max-w-[160px] sm:max-w-xs">{{ $project->name }}</span>
</nav>

{{-- Project Header --}}
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm mb-5 overflow-hidden">

    <div class="p-4 sm:p-5">
        {{-- Title row --}}
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                    <h1 class="text-lg sm:text-xl font-bold text-slate-800 truncate">{{ $project->name }}</h1>
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $sc }}">
                        {{ $project->statusLabel() }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                    <span class="flex items-center gap-1">
                        <i data-lucide="user" class="w-3 h-3"></i> {{ $project->client_name }}
                    </span>
                    <span class="flex items-center gap-1">
                        <i data-lucide="map-pin" class="w-3 h-3"></i> {{ $project->location }}
                    </span>
                    <span class="flex items-center gap-1">
                        <i data-lucide="calendar" class="w-3 h-3"></i>
                        {{ $project->start_date ? $project->start_date->format('d M Y') : '—' }}
                        @if ($project->target_end_date)
                            → {{ $project->target_end_date->format('d M Y') }}
                        @endif
                    </span>
                </div>
            </div>

            {{-- Progress, always visible top-right, compact --}}
            <div class="text-right shrink-0 pl-2">
                <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Progress</div>
                <div class="text-xl sm:text-2xl font-bold text-primary-600 leading-tight">{{ $progress }}%</div>
            </div>
        </div>

        {{-- Progress bar --}}
        <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden mt-3 mb-4">
            <div class="h-full bg-primary-500 rounded-full transition-all duration-700"
                style="width: {{ $progress }}%"></div>
        </div>

        {{-- Owner code + actions --}}
        <div class="flex flex-wrap items-center gap-2">
            <span
                class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 bg-slate-100 px-2.5 py-1.5 rounded-lg border border-slate-200"
                title="Kode Akses Monitoring Klien/Owner">
                <i data-lucide="key" class="w-3.5 h-3.5 text-amber-500"></i> {{ $project->public_code }}
            </span>

            <div class="flex-1"></div>

            <div class="flex items-center gap-1.5 flex-wrap">
                <a href="{{ $project->publicUrl() }}" target="_blank"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 px-2.5 sm:px-3 py-2 rounded-xl transition-all"
                    title="Buka Halaman Monitoring Progress Online untuk Owner">
                    <i data-lucide="globe" class="w-4 h-4 text-indigo-600"></i>
                    <span class="hidden sm:inline">Monitoring Owner</span>
                </a>

                <button @click="$dispatch('open-modal','import-excel-modal')"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2.5 sm:px-3 py-2 rounded-xl transition-all">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i>
                    <span class="hidden sm:inline">Import Excel</span>
                </button>

                <a href="{{ route('admin.projects.export-excel', $project) }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary-700 bg-primary-50 hover:bg-primary-100 border border-primary-200 px-2.5 sm:px-3 py-2 rounded-xl transition-all">
                    <i data-lucide="download" class="w-4 h-4 text-primary-600"></i>
                    <span class="hidden sm:inline">Export Excel</span>
                </a>

                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.projects.edit', $project) }}"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 px-2.5 sm:px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition-all">
                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                        <span class="hidden sm:inline">Edit</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
