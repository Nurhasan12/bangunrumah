{{-- ══════════════════════ TAB TRACKING JASA ══════════════════════ --}}
<div x-show="tab==='jasa'" x-cloak x-data="{ jasaSubtab: 'daftar' }" class="space-y-4">
    {{-- Header Bar & Subtab Switcher --}}
    <div
        class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
        {{-- Sub-tab Switcher Buttons --}}
        <div
            class="flex items-center gap-1.5 bg-slate-100/90 p-1.5 rounded-xl border border-slate-200/60 text-xs shrink-0">
            <button type="button"
                @click="jasaSubtab = 'daftar'; if (window.lucide) setTimeout(() => lucide.createIcons(), 50)"
                :class="jasaSubtab === 'daftar' ? 'bg-emerald-600 text-white font-bold shadow-xs' :
                    'text-slate-600 hover:text-slate-900 font-semibold'"
                class="flex items-center gap-2 px-3.5 py-2 rounded-lg transition-all">
                <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                <span>Daftar Pekerjaan Jasa</span>
            </button>
            <button type="button"
                @click="jasaSubtab = 'simulasi'; if (window.lucide) setTimeout(() => lucide.createIcons(), 50)"
                :class="jasaSubtab === 'simulasi' ? 'bg-emerald-600 text-white font-bold shadow-xs' :
                    'text-slate-600 hover:text-slate-900 font-semibold'"
                class="flex items-center gap-2 px-3.5 py-2 rounded-lg transition-all">
                <i data-lucide="calculator" class="w-4 h-4"></i>
                <span>Perhitungan & Simulasi</span>
            </button>
        </div>

        {{-- Action Buttons (Only visible when in 'daftar' subtab) --}}
        <div x-show="jasaSubtab === 'daftar'" class="flex items-center gap-2 shrink-0">
            <button @click="$dispatch('open-modal','import-excel-modal')"
                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold px-3 py-2 rounded-xl hover:bg-emerald-100 transition-all shadow-2xs">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i> Import Excel
            </button>
            <button @click="$dispatch('open-modal','add-category-jasa')"
                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                <i data-lucide="folder-plus" class="w-4 h-4"></i> Tambah Kategori
            </button>
        </div>
    </div>

    {{-- SUBTAB 1: DAFTAR PEKERJAAN JASA --}}
    <div x-show="jasaSubtab === 'daftar'" class="space-y-4">
        @php
            $allWorkItems = $project->workCategories->flatMap->workItems;
            $totalJasaBudget = $allWorkItems->sum('budget_jasa');
            $totalJasaTerpakai = $project->totalJasaTerpakai();
            $sisaJasaBudget = $totalJasaBudget - $totalJasaTerpakai;
            $totalDanaCairJasa = $project->totalDanaCairJasa();
        @endphp

        {{-- 4 Cards Summary Finansial Jasa --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-2xs">
                <div class="text-[11px] font-semibold text-slate-500">Total Anggaran Jasa (RAB)</div>
                <div class="text-base font-extrabold text-slate-800 mt-0.5">Rp {{ number_format($totalJasaBudget) }}</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Total Rincian Item Pekerjaan</div>
            </div>
            <div class="bg-white p-3.5 rounded-2xl border border-blue-200 bg-blue-50/30 shadow-2xs">
                <div class="text-[11px] font-semibold text-blue-700">Dana Cair Jasa (Owner)</div>
                <div class="text-base font-extrabold text-blue-800 mt-0.5">Rp {{ number_format($totalDanaCairJasa) }}</div>
                <div class="text-[10px] text-blue-600/80 mt-0.5">Termin masuk khusus jasa</div>
            </div>
            <div class="bg-white p-3.5 rounded-2xl border border-indigo-200 bg-indigo-50/30 shadow-2xs">
                <div class="text-[11px] font-semibold text-indigo-700">Total Jasa Terpakai</div>
                <div class="text-base font-extrabold text-indigo-800 mt-0.5">Rp {{ number_format($totalJasaTerpakai) }}</div>
                <div class="text-[10px] text-indigo-600/80 mt-0.5">Realisasi upah & progress fisik</div>
            </div>
            <div class="bg-white p-3.5 rounded-2xl border border-emerald-200 bg-emerald-50/30 shadow-2xs">
                <div class="text-[11px] font-semibold text-emerald-700">Sisa Anggaran Jasa (RAB)</div>
                <div class="text-base font-extrabold {{ $sisaJasaBudget >= 0 ? 'text-emerald-800' : 'text-rose-600' }} mt-0.5">Rp {{ number_format($sisaJasaBudget) }}</div>
                <div class="text-[10px] text-emerald-600/80 mt-0.5">Sisa alokasi RAB Jasa</div>
            </div>
        </div>
        @forelse($project->workCategories->sortBy('sort_order') as $category)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden"
                x-data="{ open: true }">
                {{-- Responsive Category Header Card --}}
                <div class="p-3.5 sm:px-5 sm:py-3.5 bg-slate-50/90 border-b border-slate-200 space-y-2">
                    {{-- Row 1: Category Name (Left), Status Badge & Progress Bar (Right) --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        {{-- Left Column: Category Name & Floor --}}
                        <div class="flex items-center gap-2 min-w-0 flex-1">
                            <button @click="open=!open"
                                class="text-slate-400 hover:text-slate-600 transition-colors p-1 shrink-0">
                                <i :data-lucide="open ? 'chevron-down' : 'chevron-right'" class="w-4 h-4"></i>
                            </button>
                            <div class="flex flex-wrap items-center gap-1.5 min-w-0">
                                @if ($category->kode)
                                    <span
                                        class="text-[10px] font-bold text-primary-700 bg-primary-50 border border-primary-200 px-1.5 py-0.5 rounded shrink-0">{{ $category->kode }}</span>
                                @endif
                                <h4 class="font-extrabold text-slate-900 text-xs sm:text-sm leading-snug break-words">
                                    {{ $category->name }}
                                </h4>
                                <span
                                    class="text-[10px] font-semibold text-slate-500 bg-slate-200/70 px-2 py-0.5 rounded-full shrink-0">{{ $category->floorLabel() }}</span>
                            </div>
                        </div>

                        @php
                            $catProg = $category->progressPercent();
                            $catBadge =
                                $catProg >= 100
                                    ? 'bg-emerald-100 text-emerald-800 border-emerald-200'
                                    : ($catProg > 0
                                        ? 'bg-blue-100 text-blue-800 border-blue-200'
                                        : 'bg-slate-100 text-slate-500 border-slate-200');
                            $catStatusLabel =
                                $catProg >= 100 ? '✓ Selesai' : ($catProg > 0 ? '⏳ Dalam Proses' : 'Belum Mulai');
                        @endphp

                        {{-- Right Column: Status Badge, Progress Bar & Action Buttons --}}
                        <div class="flex items-center justify-between sm:justify-end gap-2.5 shrink-0">
                            <span
                                class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $catBadge }} border shadow-2xs shrink-0">
                                {{ $catStatusLabel }}
                            </span>

                            <div class="flex items-center gap-1.5 w-28 shrink-0">
                                <div
                                    class="flex-1 bg-slate-200/80 rounded-full h-2 overflow-hidden border border-slate-200">
                                    <div class="bg-primary-600 h-full rounded-full transition-all duration-300"
                                        style="width: {{ $catProg }}%"></div>
                                </div>
                                <span
                                    class="text-[11px] font-extrabold text-primary-700 w-8 text-right shrink-0">{{ $catProg }}%</span>
                            </div>

                            {{-- Action Buttons: Edit Kategori, Hapus Kategori --}}
                            <div class="flex items-center gap-1 shrink-0 pt-0.5">
                                <button x-data
                                    @click="$dispatch('edit-category', {
                                id: {{ $category->id }},
                                kode: '{{ addslashes($category->kode ?? '') }}',
                                name: '{{ addslashes($category->name) }}',
                                floor: '{{ $category->floor }}'
                            }); $dispatch('open-modal','edit-category-jasa')"
                                    class="text-slate-500 hover:text-primary-600 p-1.5 rounded-xl hover:bg-primary-50 transition-all border border-slate-200/80 bg-white"
                                    title="Edit Kategori">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                </button>

                                <form action="{{ route('admin.projects.categories.destroy', [$project, $category]) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }} beserta semua item di dalamnya?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="text-slate-400 hover:text-red-600 p-1.5 rounded-xl hover:bg-red-50 transition-all border border-slate-200/80 bg-white"
                                        title="Hapus Kategori">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Row 2: Financial Breakdown Bar --}}
                        <div
                            class="flex flex-wrap items-center justify-between text-[11px] text-slate-500 pt-2 border-t border-slate-200/60 gap-2">
                            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                                <span>Budget Jasa: <strong class="text-slate-800 font-bold">Rp
                                        {{ number_format($category->totalBudgetJasa()) }}</strong></span>
                                <span class="text-slate-300">•</span>
                                <span>Terpakai: <strong class="text-primary-700 font-bold">Rp
                                        {{ number_format($category->totalJasaTerpakai()) }}</strong></span>
                            </div>
                            <div>
                                <span>Sisa: <strong class="text-emerald-700 font-bold">Rp
                                        {{ number_format($category->totalBudgetJasa() - $category->totalJasaTerpakai()) }}</strong></span>
                            </div>
                        </div>
                    </div>

                    <div x-show="open" x-collapse>
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs">
                                <thead>
                                    <tr
                                        class="border-b border-slate-100 bg-slate-50/50 text-slate-400 font-semibold uppercase tracking-wider text-[10px]">
                                        <th class="text-left px-4 py-2.5">Nama Pekerjaan</th>
                                        <th class="text-right px-3 py-2.5">Dana Jasa</th>
                                        <th class="text-center px-3 py-2.5 w-28">Status</th>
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
                                        <tr class="hover:bg-slate-50/70 transition-colors group {{ $rowBg }}">
                                            <!-- Kolom 1: Hanya Nama Item & Catatan -->
                                            <td class="px-4 py-3 font-medium text-slate-800 min-w-[140px]">
                                                <div>{{ $item->name }}</div>
                                                @if ($item->rab_note && $item->rab_status !== 'rab_awal')
                                                    <div class="text-[10px] text-slate-500 font-normal italic mt-0.5">💬
                                                        {{ $item->rab_note }}</div>
                                                @endif
                                            </td>

                                            <!-- Kolom 2: Budget Jasa + Status RAB (Dibuat berjejeran di sini) -->
                                            <td
                                                class="px-3 py-3 text-right font-medium text-slate-700 whitespace-nowrap">
                                                <div class="flex items-center justify-end gap-2">
                                                    <!-- Badge Status RAB disisipkan sebelum nominal -->
                                                    @if ($item->rab_status && $item->rab_status !== 'rab_awal')
                                                        <span
                                                            class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] font-extrabold border {{ $item->rabBadgeClass() }}"
                                                            @if ($item->rab_note) title="{{ $item->rab_note }}" @endif>
                                                            {{ $item->rabStatusLabel() }}
                                                        </span>
                                                    @endif

                                                    <!-- Nominal Jasa -->
                                                    <span>Rp {{ number_format($item->budget_jasa) }}</span>
                                                </div>
                                            </td>

                                            <!-- Kolom 3: Status Utama -->
                                            <td class="px-3 py-3 text-center whitespace-nowrap">
                                                <span
                                                    class="inline-flex items-center justify-center w-24 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $bc }}">
                                                    {{ $item->statusLabel() }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-3 min-w-[110px]">
                                                <div class="flex items-center gap-2">
                                                    <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                                        <div class="h-full bg-blue-500 rounded-full"
                                                            style="width:{{ $item->progress_percent }}%"></div>
                                                    </div>
                                                    <span
                                                        class="font-bold text-slate-600 shrink-0 text-[11px]">{{ $item->progress_percent }}%</span>
                                                </div>
                                            </td>
                                            <td class="px-3 py-3 text-right text-slate-600 whitespace-nowrap">Rp
                                                {{ number_format($item->jasa_terpakai) }}</td>
                                            <td
                                                class="px-3 py-3 text-right font-semibold text-emerald-600 whitespace-nowrap">
                                                Rp
                                                {{ number_format($item->sisaDana()) }}</td>
                                            <td class="px-3 py-3 text-center whitespace-nowrap">
                                                <div
                                                    class="flex items-center justify-center gap-1 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-all">
                                                    {{-- Tombol Dedicated Update Progress (%) --}}
                                                    <button x-data
                                                        @click="$dispatch('update-progress-item', {
                                                    id: {{ $item->id }},
                                                    name: '{{ addslashes($item->name) }}',
                                                    progress_percent: {{ $item->progress_percent }},
                                                    catatan: '{{ addslashes($item->catatan ?? '') }}'
                                                }); $dispatch('open-modal','update-progress-modal')"
                                                        class="text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2 py-1 rounded-lg text-[10px] font-bold transition-all flex items-center gap-1 shadow-2xs"
                                                        title="Update Progress Lapangan (%)">
                                                        <i data-lucide="percent" class="w-3 h-3 text-emerald-600"></i>
                                                        <span>Progress</span>
                                                    </button>

                                                    {{-- Tombol Edit Full Item --}}
                                                    <button x-data
                                                        @click="$dispatch('edit-workitem', {
                                                    id: {{ $item->id }},
                                                    name: '{{ addslashes($item->name) }}',
                                                    budget_jasa: {{ $item->budget_jasa }},
                                                    status: '{{ $item->status }}',
                                                    progress: {{ $item->progress_percent }},
                                                    progress_percent: {{ $item->progress_percent }},
                                                    jasa_terpakai: {{ $item->jasa_terpakai }},
                                                    detail_tahapan: '{{ addslashes($item->detail_tahapan ?? '') }}',
                                                    catatan: '{{ addslashes($item->catatan ?? '') }}',
                                                    rab_status: '{{ $item->rab_status ?? 'rab_awal' }}',
                                                    rab_note: '{{ addslashes($item->rab_note ?? '') }}'
                                                }); $dispatch('open-modal','edit-workitem-modal')"
                                                        class="text-slate-400 hover:text-primary-600 p-1.5 rounded-lg hover:bg-primary-50 transition-all"
                                                        title="Edit Full Item">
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
                                                item pekerjaan dalam kategori ini</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{-- Tombol Tambah Pekerjaan (Footer Kategori) --}}
                        <div
                            class="px-4 py-3 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between">
                            <button x-data
                                @click="$dispatch('add-workitem-category', { id: {{ $category->id }}, name: '{{ addslashes($category->name) }}' }); $dispatch('open-modal','add-workitem-modal')"
                                class="inline-flex items-center gap-1.5 text-xs font-bold text-primary-600 hover:text-primary-700 px-3 py-1.5 rounded-xl hover:bg-primary-50 transition-all border border-dashed border-primary-300 hover:border-primary-400">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Pekerjaan ke
                                {{ $category->name }}
                            </button>
                        </div>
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

    {{-- SUBTAB 2: PERHITUNGAN & SIMULASI UPAH --}}
    <div x-show="jasaSubtab === 'simulasi'" class="space-y-4">
        @php
            $activeWorkerCount = $project->activeWorkersCount();
            $fullDailyBurnRate = $project->activeWorkersDailyBurnRate();
            $realDailyBurnRate = $project->realizedAverageDailyBurnRate();
            $runwayKasRealDays = $project->payrollRunwayDaysKas('real');
            $runwayKasFullDays = $project->payrollRunwayDaysKas('full');
            $runwayBudgetRealDays = $project->payrollRunwayDaysBudgetJasa('real');
            $runwayBudgetFullDays = $project->payrollRunwayDaysBudgetJasa('full');
            $sisaKas = $project->sisaKasTangan();
            $sisaBudgetJasa = $project->sisaBudgetJasa();
        @endphp

        <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-950 text-white rounded-2xl p-4 sm:p-5 shadow-sm space-y-4 border border-slate-700/80"
            x-data="{
                mode: 'real',
                simWorkers: {{ $activeWorkerCount > 0 ? $activeWorkerCount : 2 }},
                simAvgRate: {{ $activeWorkerCount > 0 ? (int) round($fullDailyBurnRate / max(1, $activeWorkerCount)) : 150000 }},
                get simDailyBurn() { return this.simWorkers * this.simAvgRate; },
                get simKasDays() { return this.simDailyBurn > 0 ? Math.floor({{ $sisaKas }} / this.simDailyBurn) : 0; },
                get simBudgetDays() { return this.simDailyBurn > 0 ? Math.floor({{ $sisaBudgetJasa }} / this.simDailyBurn) : 0; }
            }">

            {{-- Widget Header --}}
            <div
                class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-700/70 pb-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="p-1.5 bg-indigo-500/20 text-indigo-300 rounded-lg">
                            <i data-lucide="calculator" class="w-4 h-4"></i>
                        </span>
                        <h3 class="text-xs sm:text-sm font-bold text-white">Simulasi Ketahanan Upah & Runway Tim
                            Pekerja</h3>
                    </div>
                    <p class="text-[11px] text-slate-300 mt-0.5">
                        Proyeksi sisa ketahanan uang tunai & sisa anggaran jasa untuk menggaji {{ $activeWorkerCount }}
                        pekerja aktif.
                    </p>
                </div>

                {{-- Mode Switcher --}}
                <div
                    class="flex items-center bg-slate-800/90 p-1 rounded-xl border border-slate-700/80 text-[11px] shrink-0">
                    <button type="button" @click="mode = 'real'"
                        :class="mode === 'real' ? 'bg-indigo-600 text-white font-bold shadow-xs' :
                            'text-slate-400 hover:text-white'"
                        class="px-2.5 py-1 rounded-lg transition-all flex items-center gap-1">
                        <i data-lucide="user-check" class="w-3 h-3"></i> Realistis (Histori Absen)
                    </button>
                    <button type="button" @click="mode = 'full'"
                        :class="mode === 'full' ? 'bg-indigo-600 text-white font-bold shadow-xs' :
                            'text-slate-400 hover:text-white'"
                        class="px-2.5 py-1 rounded-lg transition-all flex items-center gap-1">
                        <i data-lucide="users" class="w-3 h-3"></i> Full 100% Hadir
                    </button>
                </div>
            </div>

            {{-- Runway Cards Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">

                {{-- Card 1: Burn Rate Upah Tim --}}
                <div class="bg-slate-800/60 p-3.5 rounded-xl border border-slate-700/60 space-y-1">
                    <div class="text-[10px] text-slate-400 uppercase font-semibold flex items-center justify-between">
                        <span>Beban Upah Harian Tim</span>
                        <span
                            class="text-[9px] bg-slate-700 text-slate-300 px-1.5 py-0.5 rounded">{{ $activeWorkerCount }}
                            Pekerja</span>
                    </div>
                    <div class="text-base font-extrabold text-indigo-300">
                        <span x-show="mode === 'real'">Rp {{ number_format($realDailyBurnRate) }} <span
                                class="text-[10px] font-normal text-slate-400">/hr</span></span>
                        <span x-show="mode === 'full'">Rp {{ number_format($fullDailyBurnRate) }} <span
                                class="text-[10px] font-normal text-slate-400">/hr</span></span>
                    </div>
                    <div class="text-[10px] text-slate-400">
                        <span x-show="mode === 'real'">Rata-rata upah harian berdasarkan kehadiran aktual</span>
                        <span x-show="mode === 'full'">Proyeksi jika 100% pekerja aktif masuk setiap hari</span>
                    </div>
                </div>

                {{-- Card 2: Runway Ready Cash --}}
                <div class="bg-slate-800/60 p-3.5 rounded-xl border border-slate-700/60 space-y-1">
                    <div class="text-[10px] text-slate-400 uppercase font-semibold flex items-center justify-between">
                        <span>Ketahanan Uang Ready Cash</span>
                        <span class="text-[9px] text-emerald-400 font-bold">Kas: Rp
                            {{ number_format($sisaKas) }}</span>
                    </div>
                    <div class="text-base font-black text-emerald-400">
                        <span x-show="mode === 'real'">{{ $runwayKasRealDays }} Hari <span
                                class="text-xs font-normal text-slate-300">(±
                                {{ number_format($runwayKasRealDays / 6, 1) }} mg)</span></span>
                        <span x-show="mode === 'full'">{{ $runwayKasFullDays }} Hari <span
                                class="text-xs font-normal text-slate-300">(±
                                {{ number_format($runwayKasFullDays / 6, 1) }} mg)</span></span>
                    </div>
                    <div class="text-[10px] text-slate-400">
                        {{ $sisaKas > 0 ? 'Sisa kas tangan cukup untuk membayar upah tim aktif' : '⚠️ Uang kas tangan habis / minus' }}
                    </div>
                </div>

                {{-- Card 3: Runway Plafon Budget Jasa --}}
                <div class="bg-slate-800/60 p-3.5 rounded-xl border border-slate-700/60 space-y-1">
                    <div class="text-[10px] text-slate-400 uppercase font-semibold flex items-center justify-between">
                        <span>Ketahanan Plafon Budget Jasa</span>
                        <span class="text-[9px] text-blue-400 font-bold">Sisa: Rp
                            {{ number_format($sisaBudgetJasa) }}</span>
                    </div>
                    <div class="text-base font-black text-blue-400">
                        <span x-show="mode === 'real'">{{ $runwayBudgetRealDays }} Hari <span
                                class="text-xs font-normal text-slate-300">(±
                                {{ number_format($runwayBudgetRealDays / 6, 1) }} mg)</span></span>
                        <span x-show="mode === 'full'">{{ $runwayBudgetFullDays }} Hari <span
                                class="text-xs font-normal text-slate-300">(±
                                {{ number_format($runwayBudgetFullDays / 6, 1) }} mg)</span></span>
                    </div>
                    <div class="text-[10px] text-slate-400">
                        {{ $sisaBudgetJasa > 0 ? 'Sisa anggaran jasa cukup sebelum batas budget habis' : '⚠️ Plafon anggaran jasa sudah terpakai habis' }}
                    </div>
                </div>
            </div>

            {{-- Interactive Simulator Drawer Toggle --}}
            <div x-data="{ openSim: true }" class="pt-1">
                <button type="button" @click="openSim = !openSim"
                    class="text-[11px] font-semibold text-indigo-300 hover:text-white flex items-center gap-1.5 transition-all">
                    <i data-lucide="sliders" class="w-3.5 h-3.5"></i>
                    <span
                        x-text="openSim ? 'Sembunyikan Kalkulator Simulasi Interaktif ▲' : 'Buka Kalkulator Simulasi Interaktif (Uji Coba Variabel) ▼'"></span>
                </button>

                <div x-show="openSim" x-collapse
                    class="mt-3 bg-slate-800/90 p-4 rounded-xl border border-slate-700 space-y-3">
                    <div class="text-xs font-bold text-white flex items-center gap-1.5">
                        <i data-lucide="sparkles" class="w-4 h-4 text-amber-400"></i>
                        Kalkulator Simulasi Variabel Tim
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div>
                            <label class="block text-[11px] font-medium text-slate-300 mb-1">Jumlah Pekerja
                                Aktif:</label>
                            <input type="number" x-model.number="simWorkers" min="1" max="100"
                                class="w-full rounded-xl bg-slate-900 border border-slate-700 px-3 py-1.5 text-xs text-white font-bold focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-slate-300 mb-1">Rata-rata Upah Pekerja
                                (Rp/hari):</label>
                            <input type="number" x-model.number="simAvgRate" step="10000" min="10000"
                                class="w-full rounded-xl bg-slate-900 border border-slate-700 px-3 py-1.5 text-xs text-indigo-300 font-bold focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>
                    <div
                        class="bg-slate-900/80 p-3 rounded-xl border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                        <div>
                            <span class="text-[10px] text-slate-400 block">Proyeksi Beban Upah Tim:</span>
                            <strong class="text-indigo-300">Rp <span
                                    x-text="(simDailyBurn).toLocaleString('id-ID')"></span> / hari</strong>
                            <span class="text-[10px] text-slate-400 ml-1">(Rp <span
                                    x-text="(simDailyBurn * 6).toLocaleString('id-ID')"></span> / minggu)</span>
                        </div>
                        <div class="flex items-center gap-4 text-xs">
                            <div>
                                <span class="text-[10px] text-slate-400 block">Runway Ready Cash:</span>
                                <strong class="text-emerald-400"><span x-text="simKasDays"></span> Hari</strong>
                                <span class="text-[10px] text-slate-400">(± <span
                                        x-text="(simKasDays / 6).toFixed(1)"></span> mg)</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 block">Runway Budget Jasa:</span>
                                <strong class="text-blue-400"><span x-text="simBudgetDays"></span> Hari</strong>
                                <span class="text-[10px] text-slate-400">(± <span
                                        x-text="(simBudgetDays / 6).toFixed(1)"></span> mg)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
