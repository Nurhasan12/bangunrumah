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
            'jasa' => ['icon' => 'clipboard-list', 'label' => 'Tracking Jasa'],
            'bahan' => ['icon' => 'package', 'label' => 'Detail Bahan (Per Lantai)'],
            'tenaga' => ['icon' => 'users', 'label' => 'Tenaga Kerja'],
            'absensi' => ['icon' => 'calendar-range', 'label' => 'Absensi Mingguan (Minggu - Sabtu)'],
            'kasbon' => ['icon' => 'wallet', 'label' => 'Kasbon'],
            'payroll' => ['icon' => 'banknote', 'label' => 'Penggajian'],
            'laporan' => ['icon' => 'file-text', 'label' => 'Laporan & Export'],
        ];

        $floorLabels = [
            'lantai_1' => 'Lantai 1',
            'lantai_2' => 'Lantai 2',
            'umum' => 'Umum / Finishing',
        ];
    @endphp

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

    {{-- Tabs --}}
    <div x-data="{ tab: '{{ request('tab', 'overview') }}' }">

        {{-- Tab Nav --}}
        <div
            class="flex overflow-x-auto gap-1 bg-white border border-slate-200 rounded-2xl p-1 shadow-sm mb-5 no-scrollbar">
            @foreach ($tabs as $key => $t)
                <button @click="tab='{{ $key }}'; if(window.lucide) lucide.createIcons()"
                    :class="tab === '{{ $key }}' ? 'bg-primary-600 text-white shadow-sm' :
                        'text-slate-500 hover:text-slate-800 hover:bg-slate-50'"
                    class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-all">
                    <i data-lucide="{{ $t['icon'] }}" class="w-3.5 h-3.5 shrink-0"></i>
                    <span class="hidden sm:inline">{{ $t['label'] }}</span>
                </button>
            @endforeach
        </div>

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

        {{-- ══════════════════════ TAB TRACKING JASA ══════════════════════ --}}
        <div x-show="tab==='jasa'" class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="text-xs text-slate-500">Tracking progress tenaga kerja / jasa per kategori pekerjaan.</div>
                <div class="flex gap-2">
                    <button @click="$dispatch('open-modal','import-excel-modal')"
                        class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold px-3 py-2 rounded-xl hover:bg-emerald-100 transition-all">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i> Import Excel
                    </button>
                    <button @click="$dispatch('open-modal','add-category-jasa')"
                        class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                        <i data-lucide="folder-plus" class="w-4 h-4"></i> Tambah Kategori
                    </button>
                </div>
            </div>

            @forelse($project->workCategories->sortBy('sort_order') as $category)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden"
                    x-data="{ open: true }">
                    {{-- Category Header --}}
                    <div class="flex items-center gap-2 px-5 py-3.5 bg-slate-50 border-b border-slate-200">
                        <button @click="open=!open" class="text-slate-400 hover:text-slate-600 transition-colors">
                            <i :data-lucide="open ? 'chevron-down' : 'chevron-right'" class="w-4 h-4"></i>
                        </button>
                        <div class="flex-1 flex items-center gap-2 min-w-0">
                            @if ($category->kode)
                                <span
                                    class="text-[10px] font-bold text-primary-600 bg-primary-50 border border-primary-200 px-1.5 py-0.5 rounded shrink-0">{{ $category->kode }}</span>
                            @endif
                            <span class="font-bold text-slate-700 text-sm truncate">{{ $category->name }}</span>
                            <span
                                class="text-[10px] font-semibold text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded-full shrink-0">{{ $category->floorLabel() }}</span>
                        </div>
                        <div class="flex items-center gap-3 text-xs text-slate-500 shrink-0">
                            <span>Budget: <strong class="text-slate-700">Rp
                                    {{ number_format($category->totalBudgetJasa()) }}</strong></span>
                            <span>Terpakai: <strong class="text-primary-600">Rp
                                    {{ number_format($category->totalJasaTerpakai()) }}</strong></span>
                        </div>
                        {{-- Tombol Edit & Hapus Kategori --}}
                        <div class="flex items-center gap-1 shrink-0 ml-2">
                            <button x-data
                                @click="$dispatch('edit-category', {
                                    id: {{ $category->id }},
                                    kode: '{{ addslashes($category->kode ?? '') }}',
                                    name: '{{ addslashes($category->name) }}',
                                    floor: '{{ $category->floor }}'
                                }); $dispatch('open-modal','edit-category-jasa')"
                                class="text-slate-400 hover:text-primary-600 p-1.5 rounded-lg hover:bg-primary-50 transition-all"
                                title="Edit Kategori">
                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                            </button>
                            <form action="{{ route('admin.projects.categories.destroy', [$project, $category]) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }} beserta semua item di dalamnya?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="text-slate-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all"
                                    title="Hapus Kategori">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div x-show="open" x-collapse>
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs">
                                <thead>
                                    <tr
                                        class="border-b border-slate-100 text-slate-400 font-semibold uppercase tracking-wider">
                                        <th class="text-left px-5 py-2.5">Nama Pekerjaan</th>
                                        <th class="text-right px-3 py-2.5">Dana Jasa</th>
                                        <th class="text-center px-3 py-2.5">Status</th>
                                        <th class="text-center px-3 py-2.5 w-36">Progress</th>
                                        <th class="text-right px-3 py-2.5">Terpakai</th>
                                        <th class="text-right px-3 py-2.5">Sisa</th>
                                        <th class="text-center px-3 py-2.5 w-16">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @forelse($category->workItems->sortBy('sort_order') as $item)
                                        @php
                                            $rowBg = $item->status === 'selesai' ? 'bg-emerald-50/40' : '';
                                            $badgeMap = [
                                                'belum_mulai' => 'bg-slate-100 text-slate-500',
                                                'proses' => 'bg-blue-100 text-blue-600',
                                                'selesai' => 'bg-emerald-100 text-emerald-600',
                                            ];
                                            $bc = $badgeMap[$item->status] ?? 'bg-slate-100 text-slate-500';
                                        @endphp
                                        <tr class="table-row-hover group {{ $rowBg }}">
                                            <td class="px-5 py-3 font-medium text-slate-700">{{ $item->name }}</td>
                                            <td class="px-3 py-3 text-right font-medium text-slate-700">Rp
                                                {{ number_format($item->budget_jasa) }}</td>
                                            <td class="px-3 py-3 text-center">
                                                <span
                                                    class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $bc }}">{{ $item->statusLabel() }}</span>
                                            </td>
                                            <td class="px-3 py-3">
                                                <div class="flex items-center gap-2">
                                                    <div
                                                        class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                                        <div class="h-full bg-blue-400 rounded-full"
                                                            style="width:{{ $item->progress_percent }}%"></div>
                                                    </div>
                                                    <span
                                                        class="font-bold text-slate-600 shrink-0">{{ $item->progress_percent }}%</span>
                                                </div>
                                            </td>
                                            <td class="px-3 py-3 text-right text-slate-600">Rp
                                                {{ number_format($item->jasa_terpakai) }}</td>
                                            <td class="px-3 py-3 text-right font-semibold text-emerald-600">Rp
                                                {{ number_format($item->sisaDana()) }}</td>
                                            <td class="px-3 py-3 text-center">
                                                <div
                                                    class="flex items-center justify-center gap-1 opacity-0 group-hover:opacity-100 transition-all">
                                                    {{-- Tombol Edit Item --}}
                                                    <button x-data
                                                        @click="$dispatch('edit-workitem', {
                                                            id: {{ $item->id }},
                                                            name: '{{ addslashes($item->name) }}',
                                                            budget_jasa: {{ $item->budget_jasa }},
                                                            status: '{{ $item->status }}',
                                                            progress_percent: {{ $item->progress_percent }},
                                                            jasa_terpakai: {{ $item->jasa_terpakai }},
                                                            detail_tahapan: '{{ addslashes($item->detail_tahapan ?? '') }}',
                                                            catatan: '{{ addslashes($item->catatan ?? '') }}'
                                                        }); $dispatch('open-modal','edit-workitem-modal')"
                                                        class="text-slate-400 hover:text-primary-600 p-1.5 rounded-lg hover:bg-primary-50 transition-all"
                                                        title="Edit">
                                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                                    </button>
                                                    {{-- Tombol Hapus Item --}}
                                                    <form
                                                        action="{{ route('admin.projects.work-items.destroy', [$project, $item]) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Hapus item {{ addslashes($item->name) }}?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit"
                                                            class="text-slate-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all"
                                                            title="Hapus">
                                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7"
                                                class="px-5 py-5 text-center text-slate-400 italic text-xs">Belum ada
                                                item pekerjaan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{-- Tombol Tambah Pekerjaan --}}
                        <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50">
                            <button x-data
                                @click="$dispatch('add-workitem-category', { id: {{ $category->id }}, name: '{{ addslashes($category->name) }}' }); $dispatch('open-modal','add-workitem-modal')"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary-600 hover:text-primary-700 px-3 py-1.5 rounded-lg hover:bg-primary-50 transition-all border border-dashed border-primary-300 hover:border-primary-400">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Pekerjaan
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-14 text-center">
                    <i data-lucide="clipboard-list" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
                    <p class="text-sm font-semibold text-slate-500 mb-1">Belum ada kategori pekerjaan</p>
                    <p class="text-xs text-slate-400">Klik "Tambah Kategori" untuk mulai</p>
                </div>
            @endforelse
        </div>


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

        {{-- ══════════════════════ TAB TENAGA KERJA ══════════════════════ --}}
        <div x-show="tab==='tenaga'" class="space-y-4">
            @php
                $assignedIds = $project->projectWorkers->pluck('worker_id')->toArray();
                $allWorkers = \App\Models\Worker::where('is_active', true)->get();
            @endphp
            <div class="flex justify-end">
                <button @click="$dispatch('open-modal','add-worker-proj')"
                    class="inline-flex items-center gap-2 bg-primary-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                    <i data-lucide="user-plus" class="w-4 h-4"></i> Assign Pekerja
                </button>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase">
                            <th class="text-left px-5 py-3">Nama Pekerja</th>
                            <th class="text-left px-3 py-3">Jabatan</th>
                            <th class="text-right px-3 py-3">Upah/Hari</th>
                            <th class="text-center px-3 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($project->projectWorkers as $pw)
                            <tr class="table-row-hover">
                                <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $pw->worker->name }}</td>
                                <td class="px-3 py-3.5 text-slate-500">{{ $pw->worker->jabatanLabel() }}</td>
                                <td class="px-3 py-3.5 text-right font-semibold text-slate-700">Rp
                                    {{ number_format($pw->worker->daily_rate) }}</td>
                                <td class="px-3 py-3.5 text-center">
                                    <span
                                        class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $pw->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $pw->is_active ? 'Aktif' : 'Selesai' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ══════════════════════ TAB ABSENSI MINGGUAN (7 HARI: MINGGU -> SABTU) ══════════════════════ --}}
        <div x-show="tab==='absensi'" class="space-y-5">
            @php
                $assignedWorkers = $project->projectWorkers->where('is_active', true);
            @endphp

            {{-- Week Navigation Header --}}
            <div
                class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <i data-lucide="calendar-range" class="w-4.5 h-4.5 text-primary-600"></i>
                        Absensi 7 Hari (Minggu s/d Sabtu)
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Periode: <strong class="text-slate-700">{{ $weekStart->translatedFormat('d M') }} —
                            {{ $weekEnd->translatedFormat('d M Y') }}</strong>
                        <span
                            class="ml-2 inline-flex items-center gap-1 bg-amber-50 text-amber-700 border border-amber-200 px-2 py-0.5 rounded-full text-[10px] font-semibold">
                            <i data-lucide="calendar-check" class="w-3 h-3"></i>
                            Mulai proyek: {{ $project->start_date->format('d M Y') }}
                        </span>
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    {{-- Tombol Minggu Lalu: disabled jika sudah di minggu pertama proyek --}}
                    @if ($isAtMinWeek)
                        <span
                            class="inline-flex items-center gap-1 text-xs font-semibold text-slate-300 bg-slate-50 border border-slate-200 px-3 py-2 rounded-xl cursor-not-allowed select-none"
                            title="Absensi dimulai sejak tanggal proyek: {{ $project->start_date->format('d M Y') }}">
                            ← Minggu Lalu
                        </span>
                    @else
                        <a href="{{ route('admin.projects.show', [$project, 'tab' => 'absensi', 'week_start' => $prevWeekStart->toDateString()]) }}"
                            class="inline-flex items-center gap-1 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 px-3 py-2 rounded-xl transition-all">
                            ← Minggu Lalu
                        </a>
                    @endif
                    <a href="{{ route('admin.projects.show', [$project, 'tab' => 'absensi', 'week_start' => today()->startOfWeek(\Carbon\Carbon::SUNDAY)->toDateString()]) }}"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-primary-700 bg-primary-50 hover:bg-primary-100 border border-primary-200 px-3 py-2 rounded-xl transition-all">
                        Minggu Ini
                    </a>
                    <a href="{{ route('admin.projects.show', [$project, 'tab' => 'absensi', 'week_start' => $nextWeekStart->toDateString()]) }}"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 px-3 py-2 rounded-xl transition-all">
                        Minggu Depan →
                    </a>
                </div>
            </div>

            @if ($assignedWorkers->isEmpty())
                <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                    <i data-lucide="users" class="w-9 h-9 text-slate-300 mx-auto mb-2"></i>
                    <p class="text-sm font-semibold text-slate-600 mb-1">Belum ada pekerja di-assign ke proyek ini</p>
                    <p class="text-xs text-slate-400">Tugaskan pekerja di tab <strong>Tenaga Kerja</strong> terlebih
                        dahulu</p>
                </div>
            @else
                <form action="{{ route('admin.projects.absensi.store-weekly', $project) }}" method="POST">
                    @csrf
                    <input type="hidden" name="week_start" value="{{ $weekStart->toDateString() }}">

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs border-collapse">
                                <thead>
                                    <tr
                                        class="border-b border-slate-200 bg-slate-50/90 text-slate-500 font-bold uppercase tracking-wider">
                                        <th class="text-left px-4 py-3.5 min-w-[160px]">Nama Pekerja</th>
                                        @foreach ($weekDays as $dayObj)
                                            <th
                                                class="text-center px-1.5 py-3.5 min-w-[95px] border-l border-slate-100 {{ $dayObj->isToday() ? 'bg-primary-50/80 text-primary-800 font-extrabold' : '' }}">
                                                <div>{{ $dayObj->translatedFormat('D') }}</div>
                                                <div class="text-[10px] font-normal text-slate-400">
                                                    {{ $dayObj->format('d/m') }}</div>
                                            </th>
                                        @endforeach
                                        <th class="text-center px-3 py-3.5 border-l border-slate-200 min-w-[70px]">
                                            Total Hari</th>
                                        <th class="text-right px-3 py-3.5 min-w-[100px]">Estimasi Upah</th>
                                        <th class="text-right px-3 py-3.5 min-w-[120px]">Pot. Kasbon</th>
                                        <th class="text-right px-4 py-3.5 min-w-[110px]">Net Diterima</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($weeklyGridData as $wId => $grid)
                                        @php $w = $grid['worker']; @endphp
                                        <tr class="table-row-hover">
                                            {{-- Worker Info --}}
                                            <td class="px-4 py-3 font-semibold text-slate-800">
                                                <div class="text-xs">{{ $w->name }}</div>
                                                <div class="text-[10px] text-slate-400 font-medium">
                                                    {{ $w->jabatanLabel() }} • Rp
                                                    {{ number_format($w->daily_rate) }}/hr</div>
                                            </td>

                                            {{-- 7 Day Dropdowns (Default NULL / Empty) --}}
                                            @foreach ($weekDays as $dayObj)
                                                @php
                                                    $dStr = $dayObj->toDateString();
                                                    $st = $grid['days_status'][$dStr]; // null, 'hadir', 'setengah_hari', or 'tidak_hadir'
                                                    $selectColors = [
                                                        '' =>
                                                            'bg-slate-50/80 text-slate-400 border-slate-200 font-normal',
                                                        'hadir' =>
                                                            'bg-emerald-50 text-emerald-700 border-emerald-300 font-bold',
                                                        'setengah_hari' =>
                                                            'bg-amber-50 text-amber-700 border-amber-300 font-bold',
                                                        'tidak_hadir' =>
                                                            'bg-rose-50 text-rose-700 border-rose-300 font-bold',
                                                    ];
                                                @endphp
                                                <td
                                                    class="px-1 py-2 text-center border-l border-slate-100 {{ $dayObj->isToday() ? 'bg-primary-50/20' : '' }}">
                                                    <select
                                                        name="weekly_attendances[{{ $w->id }}][{{ $dStr }}]"
                                                        class="w-full rounded-lg border text-[11px] py-1.5 px-1 focus:outline-none focus:ring-1 focus:ring-primary-500 cursor-pointer text-center transition-colors {{ $selectColors[$st ?? ''] ?? $selectColors[''] }}">
                                                        <option value=""
                                                            {{ is_null($st) || $st === '' ? 'selected' : '' }}>—
                                                            Kosong —
                                                        </option>
                                                        <option value="hadir"
                                                            {{ $st === 'hadir' ? 'selected' : '' }}>Hadir
                                                            (1.0)
                                                        </option>
                                                        <option value="setengah_hari"
                                                            {{ $st === 'setengah_hari' ? 'selected' : '' }}>½ Hari
                                                            (0.5)
                                                        </option>
                                                        <option value="tidak_hadir"
                                                            {{ $st === 'tidak_hadir' ? 'selected' : '' }}>Tdk Hadir
                                                            (0.0)
                                                        </option>
                                                    </select>
                                                </td>
                                            @endforeach

                                            {{-- Total Days --}}
                                            <td
                                                class="px-3 py-3 text-center border-l border-slate-200 font-extrabold text-slate-800">
                                                {{ $grid['total_days'] > 0 ? number_format($grid['total_days'], 1) . ' hr' : '-' }}
                                            </td>

                                            {{-- Gross Pay --}}
                                            <td class="px-3 py-3 text-right font-semibold text-slate-700">
                                                {{ $grid['gross_pay'] > 0 ? 'Rp ' . number_format($grid['gross_pay']) : '-' }}
                                            </td>

                                            {{-- Editable Kasbon Deduction (Dicicil) --}}
                                            <td class="px-3 py-3 text-right">
                                                @if ($grid['kasbon_total'] > 0)
                                                    <div class="space-y-0.5">
                                                        <div class="text-[10px] text-amber-600 font-semibold">Kasbon:
                                                            Rp {{ number_format($grid['kasbon_total']) }}</div>
                                                        <input type="number"
                                                            name="kasbon_deduction[{{ $w->id }}]"
                                                            value="{{ $grid['default_deduction'] }}" min="0"
                                                            max="{{ $grid['kasbon_total'] }}"
                                                            class="w-24 text-right rounded-lg border border-amber-300 bg-amber-50/60 px-2 py-1 text-xs font-bold text-red-600 focus:outline-none focus:ring-2 focus:ring-amber-500"
                                                            placeholder="Potong">
                                                    </div>
                                                @else
                                                    <span class="text-slate-300">-</span>
                                                @endif
                                            </td>

                                            {{-- Net Pay --}}
                                            <td class="px-4 py-3 text-right font-extrabold text-emerald-700 text-sm">
                                                {{ $grid['net_pay'] > 0 ? 'Rp ' . number_format($grid['net_pay']) : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                                {{-- Clean Summary Footer --}}
                                <tfoot>
                                    <tr class="bg-slate-50 border-t-2 border-slate-200 font-bold text-slate-800">
                                        <td class="px-4 py-3">Total Tim ({{ $weeklyGridData->count() }} Pekerja)</td>
                                        <td colspan="7"
                                            class="border-l border-slate-200 px-3 py-3 text-center text-xs text-slate-400 font-normal">
                                            Absensi 7 Hari (Default Kosong jika belum diabsen)
                                        </td>
                                        <td class="px-3 py-3 text-center border-l border-slate-200 text-primary-700">
                                            {{ number_format($weeklyGridData->sum('total_days'), 1) }} hr
                                        </td>
                                        <td class="px-3 py-3 text-right text-slate-800">
                                            Rp {{ number_format($weeklyGridData->sum('gross_pay')) }}
                                        </td>
                                        <td class="px-3 py-3 text-right text-red-600">
                                            (Rp {{ number_format($weeklyGridData->sum('default_deduction')) }})
                                        </td>
                                        <td class="px-4 py-3 text-right text-emerald-700 text-sm font-black">
                                            Rp {{ number_format($weeklyGridData->sum('net_pay')) }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        {{-- Form Actions Bar --}}
                        <div
                            class="p-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="text-xs text-slate-500 flex items-center gap-1.5">
                                <i data-lucide="info" class="w-4 h-4 text-primary-500 shrink-0"></i>
                                <span>Hari yang belum diabsen otomatis bertanda <strong>"— Kosong —"</strong> dan
                                    bernilai 0 hari.</span>
                            </div>

                            <div class="flex gap-2">
                                <button type="submit"
                                    class="bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition-all shadow-sm flex items-center gap-2">
                                    <i data-lucide="save" class="w-4 h-4"></i> Simpan Absensi 7 Hari
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                {{-- Instant Sabtuan Payroll Generation Widget / Notice --}}
                @if (isset($existingPayroll) && $existingPayroll)
                    <div
                        class="bg-gradient-to-r from-slate-800 to-indigo-900 text-white rounded-2xl p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h4 class="font-bold text-sm flex items-center gap-2">
                                <i data-lucide="check-circle-2" class="w-4.5 h-4.5 text-emerald-400"></i>
                                Periode Minggu Ini ({{ $weekStart->format('d M') }} —
                                {{ $weekEnd->format('d M Y') }})
                                Sudah Di-Payroll
                            </h4>
                            <p class="text-xs text-slate-300 mt-1 flex flex-wrap items-center gap-2">
                                <span>Status: <strong
                                        class="uppercase text-amber-300 bg-white/10 px-2 py-0.5 rounded text-[11px]">{{ ucfirst($existingPayroll->status) }}</strong></span>
                                <span>• Total {{ $existingPayroll->totalWorkers() }} Pekerja</span>
                                <span
                                    class="bg-emerald-500/30 text-emerald-200 px-2 py-0.5 rounded-full font-bold text-[10px]">✓
                                    {{ $existingPayroll->totalLunas() }} Lunas</span>
                                <span
                                    class="bg-amber-500/30 text-amber-200 px-2 py-0.5 rounded-full font-bold text-[10px]">⏳
                                    {{ $existingPayroll->totalBelumLunas() }} Belum Lunas</span>
                            </p>
                            <p class="text-[11px] text-slate-400 mt-1 italic">
                                * Anda masih dapat mengubah & menyimpan absensi jika ada perbaikan data.
                            </p>
                        </div>
                        <button type="button" @click="tab='payroll'"
                            class="bg-white hover:bg-slate-100 text-slate-800 font-bold text-xs px-5 py-2.5 rounded-xl transition-all shadow-md flex items-center gap-2 shrink-0">
                            <i data-lucide="banknote" class="w-4 h-4 text-primary-600"></i> Kelola Penggajian →
                        </button>
                    </div>
                @else
                    <div
                        class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white rounded-2xl p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h4 class="font-bold text-sm flex items-center gap-2">
                                <i data-lucide="calculator" class="w-4.5 h-4.5"></i>
                                Cetak Penggajian Sabtuan (Periode {{ $weekStart->format('d M') }} —
                                {{ $weekEnd->format('d M Y') }})
                            </h4>
                            <p class="text-xs text-emerald-100 mt-1">
                                Sistem akan mengompilasi total upah 7 hari dan otomatis memotong kasbon sesuai rincian
                                di atas. Status awal payroll adalah <strong>Draft</strong> sehingga dapat dibayarkan per
                                orang.
                            </p>
                        </div>
                        <form action="{{ route('admin.projects.payroll.generate', $project) }}" method="POST"
                            class="shrink-0">
                            @csrf
                            <input type="hidden" name="period_start" value="{{ $weekStart->toDateString() }}">
                            <input type="hidden" name="period_end" value="{{ $weekEnd->toDateString() }}">
                            <button type="submit"
                                class="bg-white hover:bg-emerald-50 text-emerald-800 font-bold text-xs px-5 py-2.5 rounded-xl transition-all shadow-md flex items-center gap-2">
                                <i data-lucide="banknote" class="w-4 h-4 text-emerald-600"></i> Generate Payroll
                                Sabtuan Ini
                            </button>
                        </form>
                    </div>
                @endif
            @endif
        </div>

        {{-- ══════════════════════ TAB KASBON ══════════════════════ --}}
        <div x-show="tab==='kasbon'" class="space-y-4">
            @php
                $kasbons = $project->kasbons()->with('worker')->latest('date')->get();
                $projectWorkersList = $project->projectWorkers->where('is_active', true);
            @endphp

            <div class="flex items-center justify-between">
                <div class="text-xs text-slate-500">Pencatatan pinjaman / kasbon pekerja pada proyek ini.</div>
                <button @click="$dispatch('open-modal','add-kasbon-modal')"
                    class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i> Catat Kasbon
                </button>
            </div>

            @if ($kasbons->isEmpty())
                <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                    <i data-lucide="wallet" class="w-9 h-9 text-slate-300 mx-auto mb-2"></i>
                    <p class="text-sm font-semibold text-slate-600 mb-1">Belum ada catatan kasbon</p>
                    <p class="text-xs text-slate-400 mb-4">Klik tombol di bawah untuk mencatat pinjaman kasbon baru</p>
                    <button @click="$dispatch('open-modal','add-kasbon-modal')"
                        class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                        <i data-lucide="plus" class="w-4 h-4"></i> Catat Kasbon Pertama
                    </button>
                </div>
            @else
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase">
                                <th class="text-left px-5 py-3">Nama Pekerja</th>
                                <th class="text-left px-3 py-3">Tanggal</th>
                                <th class="text-left px-3 py-3">Keterangan / Alasan</th>
                                <th class="text-right px-3 py-3">Jumlah Kasbon</th>
                                <th class="text-center px-3 py-3">Status</th>
                                <th class="text-right px-5 py-3 w-20">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($kasbons as $kb)
                                <tr class="table-row-hover">
                                    <td class="px-5 py-3.5 font-semibold text-slate-700">
                                        {{ $kb->worker ? $kb->worker->name : 'Pekerja' }}
                                    </td>
                                    <td class="px-3 py-3.5 text-slate-500">{{ $kb->date->format('d M Y') }}</td>
                                    <td class="px-3 py-3.5 text-slate-500 italic">{{ $kb->reason ?? '-' }}</td>
                                    <td class="px-3 py-3.5 text-right font-bold text-slate-800">Rp
                                        {{ number_format($kb->amount) }}</td>
                                    <td class="px-3 py-3.5 text-center">
                                        <span
                                            class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $kb->status === 'lunas' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ ucfirst(str_replace('_', ' ', $kb->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <form action="{{ route('admin.projects.kasbon.destroy', [$project, $kb]) }}"
                                            method="POST" onsubmit="return confirm('Hapus catatan kasbon ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="text-slate-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all"
                                                title="Hapus">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- ══════════════════════ TAB PENGGAJIAN ══════════════════════ --}}
        <div x-show="tab==='payroll'" class="space-y-5">
            @php
                $payrolls = $project
                    ->payrolls()
                    ->with(['details.worker', 'generatedBy'])
                    ->latest()
                    ->get();
            @endphp

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-bold text-slate-700 mb-3 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-4 h-4 text-primary-600"></i>
                    Generate Payroll Periode Baru
                </h3>
                <form action="{{ route('admin.projects.payroll.generate', $project) }}" method="POST"
                    class="flex flex-wrap gap-3 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Periode Mulai</label>
                        <input type="date" name="period_start" required
                            class="rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Periode Selesai</label>
                        <input type="date" name="period_end" required
                            class="rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-primary-500">
                    </div>
                    <button type="submit"
                        class="bg-primary-600 hover:bg-primary-700 text-white font-semibold text-xs px-4 py-2.5 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                        <i data-lucide="zap" class="w-3.5 h-3.5"></i> Generate Otomatis
                    </button>
                </form>
            </div>

            @if ($payrolls->isEmpty())
                <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-14 text-center">
                    <i data-lucide="banknote" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
                    <p class="text-sm font-semibold text-slate-500 mb-1">Belum ada rekap penggajian</p>
                    <p class="text-xs text-slate-400">Generate payroll mingguan dari tab Absensi atau form di atas</p>
                </div>
            @endif

            @foreach ($payrolls as $payroll)
                @php
                    $totalWorkers = $payroll->totalWorkers();
                    $totalLunas = $payroll->totalLunas();
                    $totalBelumLunas = $payroll->totalBelumLunas();
                    $isAllPaid = $totalWorkers > 0 && $totalLunas === $totalWorkers;
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden"
                    x-data="{ open: true }">
                    {{-- Payroll Period Card Header --}}
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between px-5 py-4 border-b border-slate-100 bg-slate-50/70 gap-3">
                        <div class="flex items-center gap-3">
                            <button @click="open = !open"
                                class="text-slate-400 hover:text-slate-600 transition-colors">
                                <i :data-lucide="open ? 'chevron-down' : 'chevron-right'" class="w-4 h-4"></i>
                            </button>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-slate-800 text-sm">
                                        Periode {{ $payroll->period_start->translatedFormat('d M Y') }} —
                                        {{ $payroll->period_end->translatedFormat('d M Y') }}
                                    </span>
                                    @if ($isAllPaid)
                                        <span
                                            class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-700 font-bold px-2.5 py-0.5 rounded-full text-[10px] border border-emerald-200">
                                            <i data-lucide="check-circle-2" class="w-3 h-3"></i> SEMUA LUNAS
                                        </span>
                                    @elseif ($totalLunas > 0)
                                        <span
                                            class="inline-flex items-center gap-1 bg-amber-100 text-amber-700 font-bold px-2.5 py-0.5 rounded-full text-[10px] border border-amber-200">
                                            <i data-lucide="clock" class="w-3 h-3"></i> SEBAGIAN DIBAYAR
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 font-bold px-2.5 py-0.5 rounded-full text-[10px] border border-slate-200">
                                            DRAFT (BELUM DIBAYAR)
                                        </span>
                                    @endif
                                </div>
                                {{-- Detail Keterangan Pekerja (User Request) --}}
                                <div class="flex flex-wrap items-center gap-2 mt-1 text-xs">
                                    <span class="text-slate-500 font-medium">Total: <strong>{{ $totalWorkers }}
                                            Pekerja</strong></span>
                                    <span class="text-slate-300">•</span>
                                    <span
                                        class="text-emerald-700 font-semibold bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md">
                                        ✓ {{ $totalLunas }} Pekerja Lunas
                                    </span>
                                    <span
                                        class="text-amber-700 font-semibold bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-md">
                                        ⏳ {{ $totalBelumLunas }} Pekerja Belum Lunas
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <span
                                class="text-xs font-extrabold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-200">
                                Net: Rp {{ number_format($payroll->totalNet()) }}
                            </span>

                            {{-- Tombol Bayarkan Semua Pekerja jika belum lunas semua (Buka Modal Plotting Batch) --}}
                            @if (!$isAllPaid)
                                @php
                                    $unpaidDetailsList = $payroll->details->filter(fn($d) => !$d->isPaid());
                                    $unpaidNetSum = $unpaidDetailsList->sum('net_amount');
                                @endphp
                                <button type="button"
                                    @click="$dispatch('open-pay-all-modal', {
                                        payrollId: {{ $payroll->id }},
                                        periodText: '{{ addslashes($payroll->period_start->translatedFormat('d M Y')) }} — {{ addslashes($payroll->period_end->translatedFormat('d M Y')) }}',
                                        unpaidCount: {{ $totalBelumLunas }},
                                        netPay: {{ $unpaidNetSum }}
                                    })"
                                    class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-3 py-1.5 rounded-xl transition-all shadow-sm"
                                    title="Bayarkan semua pekerja & plot pemotongan anggaran">
                                    <i data-lucide="check-check" class="w-3.5 h-3.5"></i> Bayarkan Semua
                                </button>
                            @endif

                            {{-- Tombol Hapus Payroll --}}
                            <form action="{{ route('admin.projects.payroll.destroy', [$project, $payroll]) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus payroll periode ini? Kasbon terpotong akan dikembalikan ke status belum lunas.')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="text-slate-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all"
                                    title="Hapus Payroll">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Table Details with Per-Worker "Bayarkan" Action --}}
                    <div x-show="open" x-collapse class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead>
                                <tr
                                    class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-100">
                                    <th class="text-left px-5 py-3">Nama Pekerja</th>
                                    <th class="text-center px-3 py-3">Hari Hadir</th>
                                    <th class="text-right px-3 py-3">Upah/Hari</th>
                                    <th class="text-right px-3 py-3">Gaji Kotor (Gross)</th>
                                    <th class="text-right px-3 py-3 text-red-600">Pot. Kasbon</th>
                                    <th class="text-right px-3 py-3 text-emerald-700">Net Diterima</th>
                                    <th class="text-center px-3 py-3">Status Gaji</th>
                                    <th class="text-center px-5 py-3 min-w-[150px]">Aksi Bayar Per Orang</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($payroll->details as $det)
                                    @php $isPaid = $det->isPaid(); @endphp
                                    <tr class="table-row-hover {{ $isPaid ? 'bg-emerald-50/20' : '' }}">
                                        <td class="px-5 py-3.5 font-bold text-slate-800">
                                            <div>{{ $det->worker ? $det->worker->name : 'Pekerja' }}</div>
                                            <div class="text-[10px] text-slate-400 font-normal">
                                                {{ $det->worker ? $det->worker->jabatanLabel() : '' }}
                                            </div>
                                        </td>
                                        <td class="px-3 py-3.5 text-center font-semibold text-slate-700">
                                            {{ $det->total_hari_hadir }} hari
                                        </td>
                                        <td class="px-3 py-3.5 text-right font-medium text-slate-600">
                                            Rp {{ number_format($det->daily_rate) }}
                                        </td>
                                        <td class="px-3 py-3.5 text-right font-semibold text-slate-800">
                                            Rp {{ number_format($det->gross_amount) }}
                                        </td>
                                        <td class="px-3 py-3.5 text-right font-bold text-red-600">
                                            {{ $det->kasbon_deduction > 0 ? '(Rp ' . number_format($det->kasbon_deduction) . ')' : '-' }}
                                        </td>
                                        <td class="px-3 py-3.5 text-right font-extrabold text-emerald-700 text-sm">
                                            Rp {{ number_format($det->net_amount) }}
                                        </td>
                                        <td class="px-3 py-3.5 text-center">
                                            @if ($isPaid)
                                                <span
                                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    <i data-lucide="check" class="w-3 h-3"></i> Lunas (Dibayar)
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                                    <i data-lucide="clock" class="w-3 h-3"></i> Belum Dibayar
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3.5 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                @if (!$isPaid)
                                                    {{-- Opsi Bayarkan Per Orang (Buka Modal Plotting & Live Calculator) --}}
                                                    <button type="button"
                                                        @click="$dispatch('open-pay-modal', {
                                                            detailId: {{ $det->id }},
                                                            payrollId: {{ $payroll->id }},
                                                            workerName: '{{ addslashes($det->worker ? $det->worker->name : 'Pekerja') }}',
                                                            netPay: {{ $det->net_amount }}
                                                        })"
                                                        class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] px-3 py-1.5 rounded-xl transition-all shadow-sm"
                                                        title="Bayarkan gaji & plot pemotongan anggaran jasa">
                                                        <i data-lucide="wallet" class="w-3.5 h-3.5"></i> Bayarkan
                                                    </button>
                                                @else
                                                    {{-- Opsi Batal Bayar & Info Pemotongan --}}
                                                    <div class="flex flex-col items-center gap-1">
                                                        <form
                                                            action="{{ route('admin.projects.payroll.detail-status', [$project, $payroll, $det]) }}"
                                                            method="POST">
                                                            @csrf @method('PUT')
                                                            <input type="hidden" name="status"
                                                                value="belum_dibayar">
                                                            <button type="submit"
                                                                class="text-slate-400 hover:text-amber-700 text-[10px] font-semibold underline px-1 py-0.5 hover:bg-amber-50 rounded"
                                                                title="Kembalikan status ke Belum Dibayar & batalkan pemotongan jasa">
                                                                Batal Bayar
                                                            </button>
                                                        </form>

                                                        @if ($det->allocations->isNotEmpty())
                                                            <div
                                                                class="text-[10px] text-slate-500 text-left bg-slate-50 p-1.5 rounded-lg border border-slate-200 mt-1 max-w-[170px]">
                                                                <div
                                                                    class="font-bold text-slate-600 text-[9px] uppercase tracking-wider mb-0.5">
                                                                    Pemotongan Jasa:</div>
                                                                @foreach ($det->allocations as $alloc)
                                                                    <div class="truncate">•
                                                                        {{ $alloc->workItem ? $alloc->workItem->name : 'Pekerjaan' }}:
                                                                        <strong class="text-slate-700">Rp
                                                                            {{ number_format($alloc->amount) }}</strong>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif

                                                {{-- Tombol Cetak Slip Gaji Per Orang --}}
                                                <a href="{{ route('admin.projects.payroll.slip', [$project, $payroll, $det]) }}"
                                                    target="_blank"
                                                    class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-700 hover:text-primary-700 bg-slate-100 hover:bg-primary-50 px-2.5 py-1.5 rounded-xl transition-all border border-slate-200"
                                                    title="Cetak Slip Gaji">
                                                    🖨️ Slip
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ══════════════════════ TAB 7: LAPORAN & EXPORT ══════════════════════ --}}
        <div x-show="tab==='laporan'" class="space-y-5">
            <div class="grid md:grid-cols-2 gap-5">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <div
                            class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                            <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                        </div>
                        <h3 class="font-bold text-slate-800 text-base mb-1">Export Laporan RAB & Tracking (.xlsx)</h3>
                        <p class="text-xs text-slate-500">
                            Unduh seluruh data proyek mencakup Sheet <strong>Tracking Jasa</strong> dan Sheet
                            <strong>Detail Bahan</strong> terformat Excel.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex justify-between items-center">
                        <span class="text-[11px] text-slate-400">Format Microsoft Excel</span>
                        <a href="{{ route('admin.projects.export-excel', $project) }}"
                            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs px-4 py-2.5 rounded-xl transition-all shadow-sm">
                            <i data-lucide="download" class="w-4 h-4"></i> Unduh File Excel
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <div
                            class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center mb-3">
                            <i data-lucide="pie-chart" class="w-5 h-5"></i>
                        </div>
                        <h3 class="font-bold text-slate-800 text-base mb-1">Rekapitulasi Keuangan Proyek</h3>
                        <div class="mt-3 space-y-2 text-xs">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Total Budget Estimasi:</span>
                                <span class="font-bold text-slate-800">Rp
                                    {{ number_format($project->total_budget_estimate) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Realisasi Jasa Terpakai:</span>
                                <span class="font-bold text-blue-600">Rp
                                    {{ number_format($project->totalJasaTerpakai()) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Anggaran Bahan Terdaftar:</span>
                                <span class="font-bold text-amber-600">Rp
                                    {{ number_format($project->totalBudgetBahan()) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex justify-between items-center">
                        <span class="text-[11px] text-slate-400">Ringkasan Otomatis</span>
                        <button onclick="window.print()"
                            class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-800 text-white font-semibold text-xs px-4 py-2.5 rounded-xl transition-all shadow-sm">
                            <i data-lucide="printer" class="w-4 h-4"></i> Cetak Halaman
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>{{-- end x-data tabs --}}

    {{-- Global Modal: Assign / Tambah Pekerja ke Proyek --}}
    <div x-data="{ open: false, tab: 'existing' }" x-show="open"
        @open-modal.window="if ($event.detail === 'add-worker-proj') open = true" @close-modal.window="open = false"
        @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-4 h-4 text-primary-600"></i>
                    Tambah / Assign Pekerja ke Proyek
                </h3>
                <button @click="open = false" type="button"
                    class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            {{-- Sub-tab selector inside modal --}}
            <div class="px-6 pt-3 flex border-b border-slate-100 gap-4 text-xs font-semibold">
                <button type="button" @click="tab='existing'"
                    :class="tab === 'existing' ? 'text-primary-600 border-b-2 border-primary-600 pb-2' : 'text-slate-400 pb-2'">Pilih
                    Dari Master</button>
                <button type="button" @click="tab='new'"
                    :class="tab === 'new' ? 'text-primary-600 border-b-2 border-primary-600 pb-2' : 'text-slate-400 pb-2'">+
                    Buat Pekerja Baru</button>
            </div>

            <form action="{{ route('admin.projects.workers.add', $project) }}" method="POST"
                class="p-6 space-y-4">
                @csrf

                <div x-show="tab==='existing'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih Pekerja *</label>
                        <select name="worker_id"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                            <option value="">-- Pilih Pekerja Terdaftar --</option>
                            @foreach ($allWorkers as $w)
                                <option value="{{ $w->id }}">
                                    {{ $w->name }} ({{ $w->jabatanLabel() }} — Rp
                                    {{ number_format($w->daily_rate) }}/hari)
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div x-show="tab==='new'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap Pekerja Baru
                            *</label>
                        <input type="text" name="new_worker_name"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
                            placeholder="Nama tukang / laden">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jabatan *</label>
                            <select name="jabatan"
                                class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                                <option value="tukang">Tukang</option>
                                <option value="kepala_tukang">Kepala Tukang</option>
                                <option value="laden">Laden</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Upah/Hari (Rp) *</label>
                            <input type="number" name="daily_rate" min="0" value="150000"
                                class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nomor HP</label>
                        <input type="text" name="phone"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
                            placeholder="08xx-xxxx-xxxx">
                    </div>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-xs py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                        <i data-lucide="check" class="w-4 h-4"></i> Simpan & Assign Pekerja
                    </button>
                    <button type="button" @click="open = false"
                        class="px-5 py-2.5 text-xs text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Global Modal: Catat Kasbon Baru --}}
    <div x-data="{ open: false }" x-show="open"
        @open-modal.window="if ($event.detail === 'add-kasbon-modal') open = true" @close-modal.window="open = false"
        @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="wallet" class="w-4 h-4 text-amber-500"></i>
                    Catat Pinjaman / Kasbon Pekerja
                </h3>
                <button @click="open = false" type="button"
                    class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form action="{{ route('admin.projects.kasbon.store', $project) }}" method="POST"
                class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pekerja *</label>
                    <select name="worker_id" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                        <option value="">-- Pilih Pekerja --</option>
                        @foreach ($project->projectWorkers->where('is_active', true) as $pw)
                            @if ($pw->worker)
                                <option value="{{ $pw->worker->id }}">
                                    {{ $pw->worker->name }} ({{ $pw->worker->jabatanLabel() }})
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Kasbon *</label>
                        <input type="date" name="date" value="{{ today()->toDateString() }}" required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jumlah Kasbon (Rp) *</label>
                        <input type="number" name="amount" required min="100" placeholder="50000"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Keterangan / Alasan
                        (Opsional)</label>
                    <input type="text" name="reason" placeholder="Contoh: Beli obat / Keperluan keluarga"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-semibold text-xs py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                        <i data-lucide="check" class="w-4 h-4"></i> Simpan Kasbon
                    </button>
                    <button type="button" @click="open = false"
                        class="px-5 py-2.5 text-xs text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Global Modal: Import Excel RAB --}}
    <div x-data="{ open: false }" x-show="open"
        @open-modal.window="if ($event.detail === 'import-excel-modal') open = true"
        @close-modal.window="open = false" @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i>
                    Import Excel RAB (`RAB+TRACK.xlsx`)
                </h3>
                <button @click="open = false" type="button"
                    class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form action="{{ route('admin.projects.import-excel', $project) }}" method="POST"
                enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih File Excel (.xlsx / .xls)
                        *</label>
                    <input type="file" name="excel_file" accept=".xlsx, .xls" required
                        class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-all border border-slate-200 rounded-xl">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit"
                        class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                        <i data-lucide="upload" class="w-4 h-4"></i> Process Import
                    </button>
                    <button type="button" @click="open = false"
                        class="px-5 py-2.5 text-sm text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Chart.js Scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartData = @json($chartData ?? ['labels' => [], 'budgetData' => [], 'terpakaiData' => []]);

            if (document.getElementById('budgetChart') && chartData.labels && chartData.labels.length > 0) {
                new Chart(document.getElementById('budgetChart'), {
                    type: 'bar',
                    data: {
                        labels: chartData.labels,
                        datasets: [{
                                label: 'Anggaran',
                                data: chartData.budgetData,
                                backgroundColor: 'rgba(99,102,241,0.18)',
                                borderColor: 'rgba(99,102,241,0.8)',
                                borderWidth: 2,
                                borderRadius: 6
                            },
                            {
                                label: 'Terpakai',
                                data: chartData.terpakaiData,
                                backgroundColor: 'rgba(245,158,11,0.18)',
                                borderColor: 'rgba(245,158,11,0.8)',
                                borderWidth: 2,
                                borderRadius: 6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    font: {
                                        size: 11
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: ctx => ' Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                                }
                            }
                        },
                        scales: {
                            y: {
                                ticks: {
                                    callback: v => 'Rp ' + (v / 1e6).toFixed(1) + 'M',
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    color: 'rgba(0,0,0,0.04)'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            if (document.getElementById('progressChart')) {
                const p = {{ $progress }};
                new Chart(document.getElementById('progressChart'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Selesai', 'Sisa'],
                        datasets: [{
                            data: [p, 100 - p],
                            backgroundColor: ['rgba(99,102,241,0.85)', 'rgba(226,232,240,0.8)'],
                            borderWidth: 0,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        cutout: '72%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    font: {
                                        size: 11
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: ctx => ctx.label + ': ' + ctx.parsed + '%'
                                }
                            }
                        }
                    },
                    plugins: [{
                        id: 'centerText',
                        beforeDraw(chart) {
                            const {
                                width,
                                height,
                                ctx
                            } = chart;
                            ctx.restore();
                            ctx.font = 'bold 28px Inter, sans-serif';
                            ctx.fillStyle = '#1e293b';
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';
                            ctx.fillText(p + '%', width / 2, height / 2);
                            ctx.save();
                        }
                    }]
                });
            }

            setTimeout(() => {
                if (window.lucide) lucide.createIcons();
            }, 100);
        });
    </script>

    {{-- ══════════════════════ MODAL: TAMBAH KATEGORI JASA ══════════════════════ --}}
    <div x-data="{ open: false }" x-show="open"
        @open-modal.window="if ($event.detail === 'add-category-jasa') open = true" @close-modal.window="open = false"
        @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm border border-slate-200" @click.stop>
            <div
                class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-primary-50 to-indigo-50">
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="folder-plus" class="w-4 h-4 text-primary-600"></i>
                    Tambah Kategori Pekerjaan
                </h3>
                <button @click="open = false"
                    class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form action="{{ route('admin.projects.categories.store', $project) }}" method="POST"
                class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kode (opsional)</label>
                    <input type="text" name="kode" placeholder="Contoh: A.1"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Kategori *</label>
                    <input type="text" name="name" required placeholder="Contoh: Pekerjaan Pondasi"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Lantai / Bagian *</label>
                    <select name="floor" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition bg-white">
                        <option value="lantai_1">Lantai 1</option>
                        <option value="lantai_2">Lantai 2</option>
                        <option value="umum">Umum / Finishing</option>
                    </select>
                </div>
                <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                    <button type="submit"
                        class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm py-2.5 rounded-xl transition-all">
                        Simpan Kategori
                    </button>
                    <button type="button" @click="open = false"
                        class="px-4 py-2.5 text-sm text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════ MODAL: EDIT KATEGORI JASA ══════════════════════ --}}
    <div x-data="{ open: false, cat: { id: 0, kode: '', name: '', floor: 'lantai_1' } }" x-show="open"
        @open-modal.window="if ($event.detail === 'edit-category-jasa') open = true"
        @edit-category.window="cat = $event.detail" @close-modal.window="open = false"
        @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm border border-slate-200" @click.stop>
            <div
                class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-amber-50 to-orange-50">
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="pencil" class="w-4 h-4 text-amber-600"></i>
                    Edit Kategori Pekerjaan
                </h3>
                <button @click="open = false"
                    class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form :action="`/admin/projects/{{ $project->id }}/categories/${cat.id}`" method="POST"
                class="p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kode (opsional)</label>
                    <input type="text" name="kode" :value="cat.kode" placeholder="Contoh: A.1"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Kategori *</label>
                    <input type="text" name="name" :value="cat.name" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Lantai / Bagian *</label>
                    <select name="floor" required x-init="$watch('cat', v => $el.value = v.floor)"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition bg-white">
                        <option value="lantai_1">Lantai 1</option>
                        <option value="lantai_2">Lantai 2</option>
                        <option value="umum">Umum / Finishing</option>
                    </select>
                </div>
                <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                    <button type="submit"
                        class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm py-2.5 rounded-xl transition-all">
                        Simpan Perubahan
                    </button>
                    <button type="button" @click="open = false"
                        class="px-4 py-2.5 text-sm text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════ MODAL: TAMBAH PEKERJAAN (WORK ITEM) ══════════════════════ --}}
    <div x-data="{ open: false, catId: 0, catName: '' }" x-show="open"
        @open-modal.window="if ($event.detail === 'add-workitem-modal') open = true"
        @add-workitem-category.window="catId = $event.detail.id; catName = $event.detail.name"
        @close-modal.window="open = false" @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
            <div
                class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-primary-50 to-blue-50">
                <div>
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-4 h-4 text-primary-600"></i>
                        Tambah Pekerjaan
                    </h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Kategori: <span
                            class="font-semibold text-primary-600" x-text="catName"></span></p>
                </div>
                <button @click="open = false"
                    class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form action="{{ route('admin.projects.work-items.store', $project) }}" method="POST"
                class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="category_id" :value="catId">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Pekerjaan *</label>
                    <input type="text" name="name" required placeholder="Contoh: Pasang Bata Ring Balok"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Dana Jasa (Rp) *</label>
                        <input type="number" name="budget_jasa" required value="0" min="0"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jasa Terpakai (Rp)</label>
                        <input type="number" name="jasa_terpakai" value="0" min="0"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status *</label>
                        <select name="status" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition bg-white">
                            <option value="belum_mulai">Belum Mulai</option>
                            <option value="proses">Sedang Proses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Progress (%)</label>
                        <input type="number" name="progress_percent" value="0" min="0" max="100"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan</label>
                    <textarea name="catatan" rows="2" placeholder="Catatan tambahan..."
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition resize-none"></textarea>
                </div>
                <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                    <button type="submit"
                        class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm py-2.5 rounded-xl transition-all">
                        Simpan Pekerjaan
                    </button>
                    <button type="button" @click="open = false"
                        class="px-4 py-2.5 text-sm text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════ MODAL: EDIT PEKERJAAN (WORK ITEM) ══════════════════════ --}}
    <div x-data="{ open: false, item: { id: 0, name: '', budget_jasa: 0, status: 'belum_mulai', progress_percent: 0, jasa_terpakai: 0, detail_tahapan: '', catatan: '' } }" x-show="open"
        @open-modal.window="if ($event.detail === 'edit-workitem-modal') open = true"
        @edit-workitem.window="item = $event.detail" @close-modal.window="open = false"
        @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
            <div
                class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-amber-50 to-orange-50">
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="pencil" class="w-4 h-4 text-amber-600"></i>
                    Edit Item Pekerjaan
                </h3>
                <button @click="open = false"
                    class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <form :action="`/admin/projects/{{ $project->id }}/work-items/${item.id}`" method="POST"
                class="p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Pekerjaan *</label>
                    <input type="text" name="name" :value="item.name" required
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Dana Jasa (Rp) *</label>
                        <input type="number" name="budget_jasa" :value="item.budget_jasa" required min="0"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jasa Terpakai (Rp)</label>
                        <input type="number" name="jasa_terpakai" :value="item.jasa_terpakai" min="0"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status *</label>
                        <select name="status" required x-init="$watch('item', v => $el.value = v.status)"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition bg-white">
                            <option value="belum_mulai">Belum Mulai</option>
                            <option value="proses">Sedang Proses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Progress (%)</label>
                        <input type="number" name="progress_percent" :value="item.progress_percent" min="0"
                            max="100"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Catatan</label>
                    <textarea name="catatan" rows="2"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition resize-none"
                        x-text="item.catatan"></textarea>
                </div>
                <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                    <button type="submit"
                        class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm py-2.5 rounded-xl transition-all">
                        Simpan Perubahan
                    </button>
                    <button type="button" @click="open = false"
                        class="px-4 py-2.5 text-sm text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════ MODAL: PLOTTING PEMBAYARAN GAJI & ANGGARAN JASA ══════════════════════ --}}
    <div x-data="{
        open: false,
        mode: 'otomatis',
        detailId: 0,
        payrollId: 0,
        workerName: '',
        netPay: 0,
        allocations: {},
        get totalAllocated() {
            return Object.values(this.allocations).reduce((sum, v) => sum + (parseInt(v) || 0), 0);
        },
        get sisaAlokasi() {
            return this.netPay - this.totalAllocated;
        },
        fmt(n) {
            return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        },
        autoPlot() {
            let rem = this.netPay;
            let newAlloc = {};
            @foreach($project->workCategories as $cat)
                @foreach($cat->workItems as $wi)
                    if (rem > 0) {
                        let avail = {{ max(0, $wi->sisaDana()) }};
                        let alloc = Math.min(rem, avail);
                        newAlloc[{{ $wi->id }}] = alloc;
                        rem -= alloc;
                    } else {
                        newAlloc[{{ $wi->id }}] = 0;
                    }
                @endforeach
            @endforeach
            this.allocations = newAlloc;
        },
        resetAllocations() {
            this.allocations = {};
        }
    }" x-show="open"
        @open-pay-modal.window="
            detailId = $event.detail.detailId;
            payrollId = $event.detail.payrollId;
            workerName = $event.detail.workerName;
            netPay = $event.detail.netPay;
            mode = 'otomatis';
            autoPlot();
            open = true;
        "
        @close-modal.window="open = false" @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>

        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col"
            @click.stop>
            {{-- Modal Header --}}
            <div
                class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-50 to-teal-50 shrink-0">
                <div>
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <i data-lucide="wallet" class="w-4.5 h-4.5 text-emerald-600"></i>
                        Bayarkan Gaji & Plotting Anggaran Jasa
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Pekerja: <strong class="text-slate-800" x-text="workerName"></strong> • Net Gaji: <strong
                            class="text-emerald-700 font-extrabold" x-text="fmt(netPay)"></strong>
                    </p>
                </div>
                <button @click="open = false" type="button"
                    class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form :action="`/admin/projects/{{ $project->id }}/payroll/${payrollId}/details/${detailId}/status`"
                method="POST" class="flex flex-col overflow-hidden flex-1">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="dibayar">
                <input type="hidden" name="mode" :value="mode">

                <div class="p-6 overflow-y-auto space-y-5 flex-1">
                    {{-- Mode Selector Cards --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Mode
                            Pemotongan Anggaran Jasa *</label>
                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" @click="mode = 'otomatis'; autoPlot();"
                                :class="mode === 'otomatis' ?
                                    'border-emerald-500 bg-emerald-50/70 text-emerald-900 shadow-sm' :
                                    'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                                class="p-3.5 rounded-xl border text-left transition-all relative">
                                <div class="font-bold text-xs flex items-center justify-between">
                                    <span>⚡ Potong Otomatis</span>
                                    <span x-show="mode === 'otomatis'" class="text-emerald-600">✓</span>
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                    Memotong saldo anggaran yang masih tersedia secara berurutan.
                                </div>
                            </button>

                            <button type="button" @click="mode = 'manual'"
                                :class="mode === 'manual' ?
                                    'border-primary-500 bg-primary-50/70 text-primary-900 shadow-sm' :
                                    'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                                class="p-3.5 rounded-xl border text-left transition-all relative">
                                <div class="font-bold text-xs flex items-center justify-between">
                                    <span>🎯 Plotting Manual</span>
                                    <span x-show="mode === 'manual'" class="text-primary-600">✓</span>
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                    Pilih sendiri kategori & item pekerjaan yang mau dipotong nominalnya.
                                </div>
                            </button>
                        </div>
                    </div>

                    {{-- Manual Plotting Panel with Live Calculator --}}
                    <div x-show="mode === 'manual'" class="space-y-4">
                        {{-- Live Calculator Stats Bar --}}
                        <div class="bg-slate-900 text-white rounded-2xl p-4 shadow-inner space-y-3">
                            <div class="flex items-center justify-between text-xs border-b border-slate-700 pb-2">
                                <span class="font-bold text-slate-300 flex items-center gap-1.5">
                                    <i data-lucide="calculator" class="w-4 h-4 text-primary-400"></i>
                                    Kalkulator Plotting Anggaran
                                </span>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="autoPlot()"
                                        class="text-[11px] bg-primary-600 hover:bg-primary-500 text-white px-2.5 py-1 rounded-lg font-semibold transition-all">
                                        ⚡ Auto Plot
                                    </button>
                                    <button type="button" @click="resetAllocations()"
                                        class="text-[11px] bg-slate-800 hover:bg-slate-700 text-slate-300 px-2 py-1 rounded-lg transition-all">
                                        ↺ Reset
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 text-center text-xs">
                                <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                    <div class="text-[10px] text-slate-400 uppercase font-semibold">Gaji Net Pekerja
                                    </div>
                                    <div class="font-black text-sm text-emerald-400 mt-0.5" x-text="fmt(netPay)">
                                    </div>
                                </div>
                                <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                    <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Plotting
                                    </div>
                                    <div class="font-black text-sm text-blue-400 mt-0.5" x-text="fmt(totalAllocated)">
                                    </div>
                                </div>
                                <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                    <div class="text-[10px] text-slate-400 uppercase font-semibold">Sisa Alokasi</div>
                                    <div class="font-black text-sm mt-0.5"
                                        :class="sisaAlokasi === 0 ? 'text-emerald-400' : (sisaAlokasi > 0 ? 'text-amber-400' :
                                            'text-rose-400')"
                                        x-text="fmt(sisaAlokasi)"></div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-xs pt-1">
                                <div class="text-[11px] text-slate-300">Status Alokasi:</div>
                                <template x-if="sisaAlokasi === 0">
                                    <span
                                        class="bg-emerald-500/20 text-emerald-300 font-extrabold px-2.5 py-0.5 rounded-full border border-emerald-500/40">
                                        ✓ Pas (Siap Dibayar)
                                    </span>
                                </template>
                                <template x-if="sisaAlokasi > 0">
                                    <span
                                        class="bg-amber-500/20 text-amber-300 font-bold px-2.5 py-0.5 rounded-full border border-amber-500/40">
                                        ⚠️ Masih Sisa <span x-text="fmt(sisaAlokasi)"></span> Belum Ter-plot
                                    </span>
                                </template>
                                <template x-if="sisaAlokasi < 0">
                                    <span
                                        class="bg-rose-500/20 text-rose-300 font-bold px-2.5 py-0.5 rounded-full border border-rose-500/40">
                                        ❌ Kelebihan <span x-text="fmt(Math.abs(sisaAlokasi))"></span>
                                    </span>
                                </template>
                            </div>
                        </div>

                        {{-- Work Items Allocation List --}}
                        <div class="space-y-3">
                            <div class="text-xs font-bold text-slate-700 uppercase tracking-wider">Detail Pekerjaan
                                Proyek:</div>

                            @foreach ($project->workCategories as $cat)
                                <div class="bg-slate-50 rounded-xl border border-slate-200 p-3 space-y-2">
                                    <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                                        <div class="flex items-center gap-2">
                                            @if ($cat->kode)
                                                <span
                                                    class="text-[10px] font-bold text-primary-600 bg-primary-50 px-1.5 py-0.5 rounded border border-primary-200">{{ $cat->kode }}</span>
                                            @endif
                                            <span
                                                class="font-bold text-slate-700 text-xs">{{ $cat->name }}</span>
                                            <span
                                                class="text-[10px] text-slate-400 font-semibold bg-white px-1.5 py-0.5 rounded border border-slate-200">{{ $cat->floorLabel() }}</span>
                                        </div>
                                        <span class="text-[11px] text-slate-500">Available: <strong
                                                class="text-slate-700">Rp
                                                {{ number_format($cat->totalBudgetJasa() - $cat->totalJasaTerpakai()) }}</strong></span>
                                    </div>

                                    <div class="space-y-2 pt-1">
                                        @forelse($cat->workItems as $wi)
                                            @php $avail = $wi->sisaDana(); @endphp
                                            <div
                                                class="flex items-center justify-between gap-3 bg-white p-2.5 rounded-lg border border-slate-200">
                                                <div class="flex-1 min-w-0">
                                                    <div class="font-semibold text-slate-800 text-xs truncate">
                                                        {{ $wi->name }}</div>
                                                    <div class="text-[10px] text-slate-400">
                                                        Budget: Rp {{ number_format($wi->budget_jasa) }} • Sisa:
                                                        <strong
                                                            class="{{ $avail > 0 ? 'text-emerald-600' : 'text-slate-400' }}">Rp
                                                            {{ number_format($avail) }}</strong>
                                                    </div>
                                                </div>

                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <span class="text-xs font-semibold text-slate-400">Rp</span>
                                                    <input type="number"
                                                        :name="'allocations[' + {{ $wi->id }} + ']'"
                                                        x-model.number="allocations[{{ $wi->id }}]"
                                                        min="0" placeholder="0"
                                                        class="w-28 text-right rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-primary-500 focus:outline-none">
                                                    <button type="button"
                                                        @click="allocations[{{ $wi->id }}] = Math.max(0, {{ $avail }})"
                                                        class="text-[10px] bg-slate-100 hover:bg-slate-200 text-slate-600 px-1.5 py-1 rounded font-bold transition-all"
                                                        title="Isi sisa anggaran">
                                                        Sisa
                                                    </button>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-[11px] text-slate-400 italic px-2">Tidak ada item
                                                pekerjaan</div>
                                        @endforelse
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div
                    class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                    <div class="text-xs text-slate-500">
                        * Anggaran jasa akan terpotong secara otomatis & akurat.
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="open = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">
                            Batal
                        </button>
                        <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                            <i data-lucide="check-circle" class="w-4 h-4"></i> Proses Bayar & Potong Jasa
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════ MODAL: PLOTTING BATCH BAYARKAN SEMUA ══════════════════════ --}}
    <div x-data="{
        open: false,
        mode: 'otomatis',
        payrollId: 0,
        periodText: '',
        unpaidCount: 0,
        netPay: 0,
        allocations: {},
        get totalAllocated() {
            return Object.values(this.allocations).reduce((sum, v) => sum + (parseInt(v) || 0), 0);
        },
        get sisaAlokasi() {
            return this.netPay - this.totalAllocated;
        },
        fmt(n) {
            return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        },
        autoPlot() {
            let rem = this.netPay;
            let newAlloc = {};
            @foreach($project->workCategories as $cat)
                @foreach($cat->workItems as $wi)
                    if (rem > 0) {
                        let avail = {{ max(0, $wi->sisaDana()) }};
                        let alloc = Math.min(rem, avail);
                        newAlloc[{{ $wi->id }}] = alloc;
                        rem -= alloc;
                    } else {
                        newAlloc[{{ $wi->id }}] = 0;
                    }
                @endforeach
            @endforeach
            this.allocations = newAlloc;
        },
        resetAllocations() {
            this.allocations = {};
        }
    }" x-show="open"
        @open-pay-all-modal.window="
            payrollId = $event.detail.payrollId;
            periodText = $event.detail.periodText;
            unpaidCount = $event.detail.unpaidCount;
            netPay = $event.detail.netPay;
            mode = 'otomatis';
            autoPlot();
            open = true;
        "
        @close-modal.window="open = false" @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>

        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden max-h-[90vh] flex flex-col"
            @click.stop>
            {{-- Modal Header --}}
            <div
                class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-emerald-600 to-teal-700 text-white shrink-0">
                <div>
                    <h3 class="text-sm font-bold flex items-center gap-2">
                        <i data-lucide="check-check" class="w-4.5 h-4.5 text-emerald-200"></i>
                        Bayarkan Semua Pekerja (Batch Payroll)
                    </h3>
                    <p class="text-xs text-emerald-100 mt-0.5">
                        Periode: <strong x-text="periodText"></strong> • Belum Dibayar: <strong
                            x-text="unpaidCount + ' Pekerja'"></strong> • Total Net: <strong
                            class="text-white font-extrabold" x-text="fmt(netPay)"></strong>
                    </p>
                </div>
                <button @click="open = false" type="button"
                    class="text-emerald-200 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition-all">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form :action="`/admin/projects/{{ $project->id }}/payroll/${payrollId}/pay-all`" method="POST"
                class="flex flex-col overflow-hidden flex-1">
                @csrf
                <input type="hidden" name="mode" :value="mode">

                <div class="p-6 overflow-y-auto space-y-5 flex-1">
                    {{-- Mode Selector Cards --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Mode
                            Pemotongan Anggaran Jasa *</label>
                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" @click="mode = 'otomatis'; autoPlot();"
                                :class="mode === 'otomatis' ?
                                    'border-emerald-500 bg-emerald-50/70 text-emerald-900 shadow-sm' :
                                    'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                                class="p-3.5 rounded-xl border text-left transition-all relative">
                                <div class="font-bold text-xs flex items-center justify-between">
                                    <span>⚡ Potong Otomatis</span>
                                    <span x-show="mode === 'otomatis'" class="text-emerald-600">✓</span>
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                    Memotong saldo anggaran yang tersedia secara otomatis untuk seluruh batch pekerja.
                                </div>
                            </button>

                            <button type="button" @click="mode = 'manual'"
                                :class="mode === 'manual' ?
                                    'border-primary-500 bg-primary-50/70 text-primary-900 shadow-sm' :
                                    'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'"
                                class="p-3.5 rounded-xl border text-left transition-all relative">
                                <div class="font-bold text-xs flex items-center justify-between">
                                    <span>🎯 Plotting Manual</span>
                                    <span x-show="mode === 'manual'" class="text-primary-600">✓</span>
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                    Pilih sendiri kategori & item pekerjaan yang mau dipotong nominalnya untuk seluruh
                                    batch.
                                </div>
                            </button>
                        </div>
                    </div>

                    {{-- Manual Plotting Panel with Live Calculator --}}
                    <div x-show="mode === 'manual'" class="space-y-4">
                        {{-- Live Calculator Stats Bar --}}
                        <div class="bg-slate-900 text-white rounded-2xl p-4 shadow-inner space-y-3">
                            <div class="flex items-center justify-between text-xs border-b border-slate-700 pb-2">
                                <span class="font-bold text-slate-300 flex items-center gap-1.5">
                                    <i data-lucide="calculator" class="w-4 h-4 text-primary-400"></i>
                                    Kalkulator Plotting Batch Penggajian
                                </span>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="autoPlot()"
                                        class="text-[11px] bg-primary-600 hover:bg-primary-500 text-white px-2.5 py-1 rounded-lg font-semibold transition-all">
                                        ⚡ Auto Plot
                                    </button>
                                    <button type="button" @click="resetAllocations()"
                                        class="text-[11px] bg-slate-800 hover:bg-slate-700 text-slate-300 px-2 py-1 rounded-lg transition-all">
                                        ↺ Reset
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 text-center text-xs">
                                <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                    <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Batch Gaji
                                    </div>
                                    <div class="font-black text-sm text-emerald-400 mt-0.5" x-text="fmt(netPay)">
                                    </div>
                                </div>
                                <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                    <div class="text-[10px] text-slate-400 uppercase font-semibold">Total Plotting
                                    </div>
                                    <div class="font-black text-sm text-blue-400 mt-0.5"
                                        x-text="fmt(totalAllocated)"></div>
                                </div>
                                <div class="bg-slate-800/80 p-2.5 rounded-xl border border-slate-700">
                                    <div class="text-[10px] text-slate-400 uppercase font-semibold">Sisa Alokasi</div>
                                    <div class="font-black text-sm mt-0.5"
                                        :class="sisaAlokasi === 0 ? 'text-emerald-400' : (sisaAlokasi > 0 ? 'text-amber-400' :
                                            'text-rose-400')"
                                        x-text="fmt(sisaAlokasi)"></div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-xs pt-1">
                                <div class="text-[11px] text-slate-300">Status Alokasi:</div>
                                <template x-if="sisaAlokasi === 0">
                                    <span
                                        class="bg-emerald-500/20 text-emerald-300 font-extrabold px-2.5 py-0.5 rounded-full border border-emerald-500/40">
                                        ✓ Pas (Siap Dibayar)
                                    </span>
                                </template>
                                <template x-if="sisaAlokasi > 0">
                                    <span
                                        class="bg-amber-500/20 text-amber-300 font-bold px-2.5 py-0.5 rounded-full border border-amber-500/40">
                                        ⚠️ Masih Sisa <span x-text="fmt(sisaAlokasi)"></span> Belum Ter-plot
                                    </span>
                                </template>
                                <template x-if="sisaAlokasi < 0">
                                    <span
                                        class="bg-rose-500/20 text-rose-300 font-bold px-2.5 py-0.5 rounded-full border border-rose-500/40">
                                        ❌ Kelebihan <span x-text="fmt(Math.abs(sisaAlokasi))"></span>
                                    </span>
                                </template>
                            </div>
                        </div>

                        {{-- Work Items Allocation List --}}
                        <div class="space-y-3">
                            <div class="text-xs font-bold text-slate-700 uppercase tracking-wider">Detail Pekerjaan
                                Proyek:</div>

                            @foreach ($project->workCategories as $cat)
                                <div class="bg-slate-50 rounded-xl border border-slate-200 p-3 space-y-2">
                                    <div class="flex items-center justify-between border-b border-slate-200 pb-1.5">
                                        <div class="flex items-center gap-2">
                                            @if ($cat->kode)
                                                <span
                                                    class="text-[10px] font-bold text-primary-600 bg-primary-50 px-1.5 py-0.5 rounded border border-primary-200">{{ $cat->kode }}</span>
                                            @endif
                                            <span
                                                class="font-bold text-slate-700 text-xs">{{ $cat->name }}</span>
                                            <span
                                                class="text-[10px] text-slate-400 font-semibold bg-white px-1.5 py-0.5 rounded border border-slate-200">{{ $cat->floorLabel() }}</span>
                                        </div>
                                        <span class="text-[11px] text-slate-500">Available: <strong
                                                class="text-slate-700">Rp
                                                {{ number_format($cat->totalBudgetJasa() - $cat->totalJasaTerpakai()) }}</strong></span>
                                    </div>

                                    <div class="space-y-2 pt-1">
                                        @forelse($cat->workItems as $wi)
                                            @php $avail = $wi->sisaDana(); @endphp
                                            <div
                                                class="flex items-center justify-between gap-3 bg-white p-2.5 rounded-lg border border-slate-200">
                                                <div class="flex-1 min-w-0">
                                                    <div class="font-semibold text-slate-800 text-xs truncate">
                                                        {{ $wi->name }}</div>
                                                    <div class="text-[10px] text-slate-400">
                                                        Budget: Rp {{ number_format($wi->budget_jasa) }} • Sisa:
                                                        <strong
                                                            class="{{ $avail > 0 ? 'text-emerald-600' : 'text-slate-400' }}">Rp
                                                            {{ number_format($avail) }}</strong>
                                                    </div>
                                                </div>

                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <span class="text-xs font-semibold text-slate-400">Rp</span>
                                                    <input type="number"
                                                        :name="'allocations[' + {{ $wi->id }} + ']'"
                                                        x-model.number="allocations[{{ $wi->id }}]"
                                                        min="0" placeholder="0"
                                                        class="w-28 text-right rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-primary-500 focus:outline-none">
                                                    <button type="button"
                                                        @click="allocations[{{ $wi->id }}] = Math.max(0, {{ $avail }})"
                                                        class="text-[10px] bg-slate-100 hover:bg-slate-200 text-slate-600 px-1.5 py-1 rounded font-bold transition-all"
                                                        title="Isi sisa anggaran">
                                                        Sisa
                                                    </button>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-[11px] text-slate-400 italic px-2">Tidak ada item
                                                pekerjaan</div>
                                        @endforelse
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div
                    class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                    <div class="text-xs text-slate-500">
                        * Seluruh <span x-text="unpaidCount"></span> pekerja yang belum dibayar akan ditandai LUNAS.
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="open = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200 rounded-xl transition-all">
                            Batal
                        </button>
                        <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-5 py-2 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                            <i data-lucide="check-check" class="w-4 h-4"></i> Bayarkan Semua Pekerja
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</x-layouts.admin>
