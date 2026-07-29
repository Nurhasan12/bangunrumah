<x-layouts.admin :title="$project->name">

    @php
        $statusColors = [
            'persiapan' => 'bg-amber-100 text-amber-700 border-amber-200',
            'berjalan' => 'bg-blue-100 text-blue-700 border-blue-200',
            'selesai' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            'ditunda' => 'bg-red-100 text-red-700 border-red-200',
        ];
        $sc = $statusColors[$project->status] ?? 'bg-slate-100 text-slate-600 border-slate-200';
        $progress = $project->overallProgress();

        $tabs = [
            'overview' => ['icon' => 'bar-chart-2', 'label' => 'Overview'],
            'jasa' => ['icon' => 'clipboard-list', 'label' => 'Jasa'],
            'bahan' => ['icon' => 'package', 'label' => 'Bahan'],
            'pembelian' => ['icon' => 'shopping-cart', 'label' => 'Pembelian'],
            'pencairan' => ['icon' => 'wallet-cards', 'label' => 'Pencairan'],
            'tenaga' => ['icon' => 'users', 'label' => 'Pekerja'],
            'absensi' => ['icon' => 'calendar-range', 'label' => 'Absensi'],
            'kasbon' => ['icon' => 'wallet', 'label' => 'Kasbon'],
            'payroll' => ['icon' => 'banknote', 'label' => 'Penggajian'],
            'laporan' => ['icon' => 'file-text', 'label' => 'Laporan'],
        ];

        $floorLabels = [
            'lantai_1' => 'Lantai 1',
            'lantai_2' => 'Lantai 2',
            'umum' => 'Umum / Finishing',
        ];

        $allWorkers = $allWorkers ?? \App\Models\Worker::where('is_active', true)->get();
    @endphp

    {{-- Header & Progress Bar --}}
    @include('pages.admin.projects.partials.header')

    {{-- Main Tabs Wrapper --}}
    <div x-data="{ tab: '{{ request('tab', 'overview') }}' }">

        {{-- Tab Navigation Bar --}}
        <div
            class="flex overflow-x-auto gap-1 bg-white border border-slate-200 rounded-2xl p-1 shadow-sm mb-5 no-scrollbar">
            @foreach ($tabs as $key => $t)
                <button @click="tab='{{ $key }}'; const u = new URL(window.location); u.searchParams.set('tab', '{{ $key }}'); window.history.replaceState({}, '', u); if(window.lucide) lucide.createIcons()"
                    :class="tab === '{{ $key }}' ? 'bg-primary-600 text-white shadow-sm' :
                        'text-slate-500 hover:text-slate-800 hover:bg-slate-50'"
                    class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-all">
                    <i data-lucide="{{ $t['icon'] }}" class="w-3.5 h-3.5 shrink-0"></i>
                    <span class="hidden sm:inline">{{ $t['label'] }}</span>
                </button>
            @endforeach
        </div>

        {{-- Individual Tab Contents --}}
        @include('pages.admin.projects.partials.tab-overview')
        @include('pages.admin.projects.partials.tab-jasa')
        @include('pages.admin.projects.partials.tab-bahan')
        @include('pages.admin.projects.partials.tab-pembelian')
        @include('pages.admin.projects.partials.tab-pencairan')
        @include('pages.admin.projects.partials.tab-tenaga')
        @include('pages.admin.projects.partials.tab-absensi')
        @include('pages.admin.projects.partials.tab-kasbon')
        @include('pages.admin.projects.partials.tab-payroll')
        @include('pages.admin.projects.partials.tab-laporan')

    </div>

    {{-- All Modals, Dialogs & Scripts --}}
    @include('pages.admin.projects.partials.modals')

</x-layouts.admin>
