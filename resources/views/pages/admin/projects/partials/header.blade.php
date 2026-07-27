{{-- Breadcrumb --}}
<nav class="flex items-center gap-2 text-xs text-slate-400 mb-5">
    <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600 transition-colors">Dashboard</a>
    <i data-lucide="chevron-right" class="w-3 h-3"></i>
    <a href="{{ route('admin.projects.index') }}" class="hover:text-primary-600 transition-colors">Proyek</a>
    <i data-lucide="chevron-right" class="w-3 h-3"></i>
    <span class="text-slate-600 font-medium truncate max-w-xs">{{ $project->name }}</span>
</nav>

{{-- Project Header --}}
<div class="bg-white rounded-2xl border border-slate-200 p-5 mb-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <h1 class="text-xl font-bold text-slate-800">{{ $project->name }}</h1>
                <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $sc }}">
                    {{ $project->statusLabel() }}
                </span>
            </div>
            <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500 mt-1">
                <span class="flex items-center gap-1"><i data-lucide="user" class="w-3 h-3"></i>
                    {{ $project->client_name }}</span>
                <span class="flex items-center gap-1"><i data-lucide="map-pin" class="w-3 h-3"></i>
                    {{ $project->location }}</span>
                <span class="flex items-center gap-1"><i data-lucide="calendar" class="w-3 h-3"></i>
                    {{ $project->start_date->format('d M Y') }}
                    @if ($project->target_end_date)
                        → {{ $project->target_end_date->format('d M Y') }}
                    @endif
                </span>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button @click="$dispatch('open-modal','import-excel-modal')"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3 py-2 rounded-xl transition-all shadow-sm">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i> Import Excel
            </button>
            <a href="{{ route('admin.projects.export-excel', $project) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary-700 bg-primary-50 hover:bg-primary-100 border border-primary-200 px-3 py-2 rounded-xl transition-all shadow-sm">
                <i data-lucide="download" class="w-4 h-4 text-primary-600"></i> Export Excel
            </a>
            <div class="text-right pl-2 border-l border-slate-200">
                <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Progress</div>
                <div class="text-2xl font-bold text-primary-600">{{ $progress }}%</div>
            </div>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.projects.edit', $project) }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 px-3 py-2 rounded-lg border border-slate-200 hover:bg-slate-50 transition-all">
                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit
                </a>
            @endif
        </div>
    </div>
    <div class="mt-4">
        <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full bg-primary-500 rounded-full transition-all duration-700"
                style="width: {{ $progress }}%"></div>
        </div>
    </div>
</div>
