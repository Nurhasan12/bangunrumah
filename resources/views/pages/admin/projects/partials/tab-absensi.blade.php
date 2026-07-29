{{-- ══════════════════════ TAB ABSENSI MINGGUAN (7 HARI: MINGGU -> SABTU) ══════════════════════ --}}
<div x-show="tab==='absensi'" class="space-y-5">
    @php
        $assignedWorkers = $project->projectWorkers->where('is_active', true);
        $initialAtts = [];
        $initialKasbonDeductions = [];
        foreach ($weeklyGridData as $wId => $grid) {
            $initialAtts[$wId] = $grid['days_status'];
            $initialKasbonDeductions[$wId] = $grid['default_deduction'];
        }
    @endphp

    {{-- Week Navigation Header --}}
    <div
        class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="calendar-range" class="w-4.5 h-4.5 text-primary-600"></i>
                Absensi 7 Hari (Minggu s/d Sabtu)
            </h3>
            <p class="text-xs text-slate-500 mt-0.5 flex flex-wrap items-center gap-1.5">
                <span>Periode: <strong class="text-slate-700">{{ $weekStart->translatedFormat('d M') }} —
                        {{ $weekEnd->translatedFormat('d M Y') }}</strong></span>
                <span
                    class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 border border-amber-200/60 px-2 py-0.5 rounded-full text-[10px] font-medium">
                    <i data-lucide="calendar-check" class="w-3 h-3"></i>
                    Mulai proyek: {{ $project->start_date->format('d M Y') }}
                </span>
            </p>
        </div>

        <div class="flex items-center gap-1.5 sm:gap-2">
            {{-- Tombol Minggu Lalu --}}
            @if ($isAtMinWeek)
                <span
                    class="inline-flex items-center gap-1 text-xs font-medium text-slate-300 bg-slate-50 border border-slate-200 px-2.5 sm:px-3 py-1.5 rounded-xl cursor-not-allowed select-none"
                    title="Absensi dimulai sejak tanggal proyek: {{ $project->start_date->format('d M Y') }}">
                    ← <span class="hidden sm:inline">Minggu</span> Lalu
                </span>
            @else
                <a href="{{ route('admin.projects.show', [$project, 'tab' => 'absensi', 'week_start' => $prevWeekStart->toDateString()]) }}"
                    class="inline-flex items-center gap-1 text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 px-2.5 sm:px-3 py-1.5 rounded-xl transition-all">
                    ← <span class="hidden sm:inline">Minggu</span> Lalu
                </a>
            @endif
            <a href="{{ route('admin.projects.show', [$project, 'tab' => 'absensi', 'week_start' => today()->startOfWeek(\Carbon\Carbon::SUNDAY)->toDateString()]) }}"
                class="inline-flex items-center gap-1 text-xs font-semibold text-primary-700 bg-primary-50 hover:bg-primary-100/80 border border-primary-200/60 px-2.5 sm:px-3 py-1.5 rounded-xl transition-all">
                Minggu Ini
            </a>
            <a href="{{ route('admin.projects.show', [$project, 'tab' => 'absensi', 'week_start' => $nextWeekStart->toDateString()]) }}"
                class="inline-flex items-center gap-1 text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200/80 px-2.5 sm:px-3 py-1.5 rounded-xl transition-all">
                <span class="hidden sm:inline">Minggu</span> Depan →
            </a>
        </div>
    </div>

    {{-- Payroll Runway Compact Info Bar --}}
    @php
        $activeWorkerCount = $assignedWorkers->count();
        $realBurn = $project->realizedAverageDailyBurnRate();
        $runwayKasDays = $project->payrollRunwayDaysKas('real');
        $runwayBudgetDays = $project->payrollRunwayDaysBudgetJasa('real');
    @endphp

    @if ($activeWorkerCount > 0)
        <div class="bg-slate-900 text-slate-100 rounded-2xl p-3.5 px-4 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-2 border border-slate-800 shadow-xs">
            <div class="flex items-center gap-2">
                <i data-lucide="calculator" class="w-4 h-4 text-indigo-400 shrink-0"></i>
                <div>
                    <span class="font-bold text-white">Simulasi Ketahanan Upah (Payroll Runway):</span>
                    <span class="text-[11px] text-slate-300">
                        Beban Upah: <strong>Rp {{ number_format($realBurn) }}/hr</strong> ({{ $activeWorkerCount }} Pekerja Aktif)
                    </span>
                </div>
            </div>
            <div class="flex items-center gap-3 text-[11px] shrink-0 font-medium">
                <span class="bg-slate-800 px-2.5 py-1 rounded-lg border border-slate-700">
                    💵 Ready Cash: <strong class="text-emerald-400">{{ $runwayKasDays }} Hari</strong> (±{{ number_format($runwayKasDays / 6, 1) }} mg)
                </span>
                <span class="bg-slate-800 px-2.5 py-1 rounded-lg border border-slate-700">
                    🎯 Plafon Jasa: <strong class="text-blue-400">{{ $runwayBudgetDays }} Hari</strong> (±{{ number_format($runwayBudgetDays / 6, 1) }} mg)
                </span>
            </div>
        </div>
    @endif

    @if ($assignedWorkers->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-200 p-10 text-center">
            <i data-lucide="users" class="w-9 h-9 text-slate-300 mx-auto mb-2"></i>
            <p class="text-sm font-semibold text-slate-600 mb-0.5">Belum ada pekerja di-assign ke proyek ini</p>
            <p class="text-xs text-slate-400">Tugaskan pekerja di tab <strong>Tenaga Kerja</strong> terlebih dahulu</p>
        </div>
    @else
        <form action="{{ route('admin.projects.absensi.store-weekly', $project) }}" method="POST"
            x-data="{
                atts: @js($initialAtts),
                deductions: @js($initialKasbonDeductions)
            }">
            @csrf
            <input type="hidden" name="week_start" value="{{ $weekStart->toDateString() }}">

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">

                {{-- DESKTOP VIEW TABLE --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-xs border-collapse">
                        <thead>
                            <tr
                                class="border-b border-slate-100 bg-slate-50/70 text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                                <th class="text-left px-4 py-3 min-w-[160px]">Nama Pekerja</th>
                                @foreach ($weekDays as $dayObj)
                                    <th
                                        class="text-center px-1.5 py-3 min-w-[90px] border-l border-slate-100 {{ $dayObj->isToday() ? 'bg-primary-50/70 text-primary-800 font-extrabold' : '' }}">
                                        <div>{{ $dayObj->translatedFormat('D') }}</div>
                                        <div class="text-[10px] font-normal text-slate-400">
                                            {{ $dayObj->format('d/m') }}</div>
                                    </th>
                                @endforeach
                                <th class="text-center px-3 py-3 border-l border-slate-200/80 min-w-[70px]">Total Hari
                                </th>
                                <th class="text-right px-3 py-3 min-w-[100px]">Estimasi Upah</th>
                                <th class="text-right px-3 py-3 min-w-[120px]">Pot. Kasbon</th>
                                <th class="text-right px-4 py-3 min-w-[110px]">Net Diterima</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($weeklyGridData as $wId => $grid)
                                @php $w = $grid['worker']; @endphp
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    {{-- Worker Info --}}
                                    <td class="px-4 py-3 font-semibold text-slate-800">
                                        <div class="text-xs font-bold text-slate-900">{{ $w->name }}</div>
                                        <div class="text-[10px] text-slate-400 font-normal">
                                            {{ $w->jabatanLabel() }} • Rp {{ number_format($w->daily_rate) }}/hr
                                        </div>
                                    </td>

                                    {{-- 7 Day Dropdowns --}}
                                    @foreach ($weekDays as $dayObj)
                                        @php
                                            $dStr = $dayObj->toDateString();
                                        @endphp
                                        <td
                                            class="px-1 py-2 text-center border-l border-slate-100 {{ $dayObj->isToday() ? 'bg-primary-50/15' : '' }}">
                                            <select
                                                name="weekly_attendances[{{ $w->id }}][{{ $dStr }}]"
                                                x-model="atts['{{ $w->id }}']['{{ $dStr }}']"
                                                class="w-full rounded-xl border text-[11px] py-1 px-1 focus:outline-none focus:ring-2 focus:ring-primary-500/20 cursor-pointer text-center transition-colors shadow-2xs"
                                                :class="{
                                                    'bg-slate-50/80 text-slate-400 border-slate-200 font-normal': !atts['{{ $w->id }}']['{{ $dStr }}'],
                                                    'bg-emerald-50 text-emerald-700 border-emerald-300/80 font-semibold': atts['{{ $w->id }}']['{{ $dStr }}'] === 'hadir',
                                                    'bg-amber-50 text-amber-700 border-amber-300/80 font-semibold': atts['{{ $w->id }}']['{{ $dStr }}'] === 'setengah_hari',
                                                    'bg-rose-50 text-rose-700 border-rose-300/80 font-semibold': atts['{{ $w->id }}']['{{ $dStr }}'] === 'tidak_hadir'
                                                }">
                                                <option value=""> - </option>
                                                <option value="hadir">Hadir</option>
                                                <option value="setengah_hari">½ Hari</option>
                                                <option value="tidak_hadir">Tdk Hadir</option>
                                            </select>
                                        </td>
                                    @endforeach

                                    {{-- Total Days --}}
                                    <td
                                        class="px-3 py-3 text-center border-l border-slate-200/80 font-bold text-slate-800">
                                        {{ $grid['total_days'] > 0 ? number_format($grid['total_days'], 1) . ' hr' : '-' }}
                                    </td>

                                    {{-- Gross Pay --}}
                                    <td class="px-3 py-3 text-right font-medium text-slate-700">
                                        {{ $grid['gross_pay'] > 0 ? 'Rp ' . number_format($grid['gross_pay']) : '-' }}
                                    </td>

                                    {{-- Editable Kasbon Deduction --}}
                                    <td class="px-3 py-3 text-right">
                                        @if ($grid['kasbon_total'] > 0)
                                            <div class="space-y-0.5">
                                                <div class="text-[10px] text-amber-600 font-medium">Kasbon: Rp
                                                    {{ number_format($grid['kasbon_total']) }}</div>
                                                <input type="number" name="kasbon_deduction[{{ $w->id }}]"
                                                    x-model="deductions['{{ $w->id }}']"
                                                    min="0" max="{{ $grid['kasbon_total'] }}"
                                                    class="w-24 text-right rounded-xl border border-amber-300/80 bg-amber-50/50 px-2 py-1 text-xs font-bold text-red-600 focus:outline-none focus:ring-2 focus:ring-amber-500/20"
                                                    placeholder="Potong">
                                            </div>
                                        @else
                                            <span class="text-slate-300">-</span>
                                        @endif
                                    </td>

                                    {{-- Net Pay --}}
                                    <td class="px-4 py-3 text-right font-bold text-emerald-700 text-xs sm:text-sm">
                                        {{ $grid['net_pay'] > 0 ? 'Rp ' . number_format($grid['net_pay']) : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        {{-- Clean Summary Footer --}}
                        <tfoot>
                            <tr class="bg-slate-50/80 border-t-2 border-slate-200/80 font-bold text-slate-800 text-xs">
                                <td class="px-4 py-3">Total Tim ({{ $weeklyGridData->count() }} Pekerja)</td>
                                <td colspan="7"
                                    class="border-l border-slate-200/80 px-3 py-3 text-center text-[11px] text-slate-400 font-normal">
                                    Absensi 7 Hari (Default Kosong jika belum diabsen)
                                </td>
                                <td class="px-3 py-3 text-center border-l border-slate-200/80 text-primary-700">
                                    {{ number_format($weeklyGridData->sum('total_days'), 1) }} hr
                                </td>
                                <td class="px-3 py-3 text-right text-slate-800">
                                    Rp {{ number_format($weeklyGridData->sum('gross_pay')) }}
                                </td>
                                <td class="px-3 py-3 text-right text-red-600">
                                    (Rp {{ number_format($weeklyGridData->sum('default_deduction')) }})
                                </td>
                                <td class="px-4 py-3 text-right text-emerald-700 text-xs sm:text-sm font-extrabold">
                                    Rp {{ number_format($weeklyGridData->sum('net_pay')) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- MOBILE VIEW CARDS (Responsif untuk layar HP) --}}
                <div class="block md:hidden divide-y divide-slate-100">
                    @foreach ($weeklyGridData as $wId => $grid)
                        @php $w = $grid['worker']; @endphp
                        <div class="p-3.5 space-y-3">
                            {{-- Worker Card Header --}}
                            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2">
                                <div>
                                    <div class="text-xs font-bold text-slate-900">{{ $w->name }}</div>
                                    <div class="text-[10px] text-slate-400">
                                        {{ $w->jabatanLabel() }} • Rp {{ number_format($w->daily_rate) }}/hr
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] text-slate-400 block">Estimasi Net:</span>
                                    <span class="font-bold text-emerald-700 text-xs">
                                        {{ $grid['net_pay'] > 0 ? 'Rp ' . number_format($grid['net_pay']) : '-' }}
                                    </span>
                                </div>
                            </div>

                            {{-- 7 Days Grid Inputs --}}
                            <div>
                                <label
                                    class="text-[10px] font-medium text-slate-400 uppercase tracking-wider block mb-1.5">Presensi
                                    7 Hari:</label>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach ($weekDays as $dayObj)
                                        @php
                                            $dStr = $dayObj->toDateString();
                                        @endphp
                                        <div
                                            class="flex items-center justify-between bg-slate-50/60 p-1.5 rounded-xl border border-slate-200/60">
                                            <div
                                                class="text-[10px] {{ $dayObj->isToday() ? 'font-bold text-primary-700' : 'text-slate-600' }}">
                                                {{ $dayObj->translatedFormat('D') }} <span
                                                    class="text-[9px] text-slate-400">({{ $dayObj->format('d/m') }})</span>
                                            </div>
                                            <select
                                                name="weekly_attendances[{{ $w->id }}][{{ $dStr }}]"
                                                x-model="atts['{{ $w->id }}']['{{ $dStr }}']"
                                                class="rounded-lg border text-[10px] py-1 px-1 focus:outline-none focus:ring-2 focus:ring-primary-500/20 cursor-pointer text-center transition-colors"
                                                :class="{
                                                    'bg-slate-50 text-slate-400 border-slate-200 font-normal': !atts['{{ $w->id }}']['{{ $dStr }}'],
                                                    'bg-emerald-50 text-emerald-700 border-emerald-300/80 font-semibold': atts['{{ $w->id }}']['{{ $dStr }}'] === 'hadir',
                                                    'bg-amber-50 text-amber-700 border-amber-300/80 font-semibold': atts['{{ $w->id }}']['{{ $dStr }}'] === 'setengah_hari',
                                                    'bg-rose-50 text-rose-700 border-rose-300/80 font-semibold': atts['{{ $w->id }}']['{{ $dStr }}'] === 'tidak_hadir'
                                                }">
                                                <option value="">-</option>
                                                <option value="hadir">Hadir</option>
                                                <option value="setengah_hari">½ Hr</option>
                                                <option value="tidak_hadir">Absen</option>
                                            </select>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Mobile Summary & Kasbon Input --}}
                            <div class="grid grid-cols-2 gap-2 bg-slate-50/70 p-2.5 rounded-xl text-xs">
                                <div>
                                    <span class="text-[10px] text-slate-400 block">Total Hari:</span>
                                    <strong
                                        class="text-slate-800">{{ $grid['total_days'] > 0 ? number_format($grid['total_days'], 1) . ' hr' : '-' }}</strong>
                                </div>
                                <div>
                                    <span class="text-[10px] text-slate-400 block">Upah Gross:</span>
                                    <strong
                                        class="text-slate-800">{{ $grid['gross_pay'] > 0 ? 'Rp ' . number_format($grid['gross_pay']) : '-' }}</strong>
                                </div>
                                <div class="col-span-2 border-t border-slate-200/60 pt-2 mt-1">
                                    @if ($grid['kasbon_total'] > 0)
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="text-[10px] text-amber-700 font-medium">
                                                Kasbon: Rp {{ number_format($grid['kasbon_total']) }}
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <span class="text-[10px] text-slate-400">Potong:</span>
                                                <input type="number" name="kasbon_deduction[{{ $w->id }}]"
                                                    x-model="deductions['{{ $w->id }}']"
                                                    min="0" max="{{ $grid['kasbon_total'] }}"
                                                    class="w-24 text-right rounded-lg border border-amber-300 bg-amber-50/60 px-2 py-0.5 text-xs font-bold text-red-600 focus:outline-none"
                                                    placeholder="Potong">
                                            </div>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-between text-[10px] text-slate-400">
                                            <span>Potongan Kasbon:</span>
                                            <span>-</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Form Actions Bar --}}
                <div
                    class="p-3.5 sm:p-4 bg-slate-50/80 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-xs text-slate-500 flex items-center gap-1.5">
                        <i data-lucide="info" class="w-4 h-4 text-primary-500 shrink-0"></i>
                        <span>Hari yang belum diabsen otomatis bertanda <strong>"— Kosong —"</strong> (0 hari).</span>
                    </div>

                    <button type="submit"
                        class="bg-primary-600 hover:bg-primary-700 text-white text-xs font-medium px-4 py-2 rounded-xl transition-all shadow-xs flex items-center justify-center gap-2 w-full sm:w-auto">
                        <i data-lucide="save" class="w-4 h-4"></i> Simpan Absensi 7 Hari
                    </button>
                </div>
            </div>
        </form>

        {{-- Instant Sabtuan Payroll Generation Widget / Notice --}}
        @if (isset($existingPayroll) && $existingPayroll)
            <div
                class="bg-slate-800 text-white rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h4 class="font-bold text-xs sm:text-sm flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4.5 h-4.5 text-emerald-400"></i>
                        Periode Minggu Ini ({{ $weekStart->format('d M') }} — {{ $weekEnd->format('d M Y') }}) Sudah
                        Di-Payroll
                    </h4>
                    <p class="text-xs text-slate-300 mt-1 flex flex-wrap items-center gap-2">
                        <span>Status: <strong
                                class="uppercase text-amber-300 bg-white/10 px-2 py-0.5 rounded text-[10px]">{{ ucfirst($existingPayroll->status) }}</strong></span>
                        <span>• Total {{ $existingPayroll->totalWorkers() }} Pekerja</span>
                        <span
                            class="bg-emerald-500/20 text-emerald-300 px-2 py-0.5 rounded-full font-medium text-[10px]">✓
                            {{ $existingPayroll->totalLunas() }} Lunas</span>
                        <span class="bg-amber-500/20 text-amber-300 px-2 py-0.5 rounded-full font-medium text-[10px]">⏳
                            {{ $existingPayroll->totalBelumLunas() }} Belum</span>
                    </p>
                    <p class="text-[11px] text-slate-400 mt-1">
                        * Anda masih dapat mengubah & menyimpan absensi jika ada perbaikan data.
                    </p>
                </div>
                <button type="button" @click="tab='payroll'"
                    class="bg-white hover:bg-slate-100 text-slate-800 font-medium text-xs px-4 py-2 rounded-xl transition-all shadow-xs flex items-center justify-center gap-2 shrink-0 w-full sm:w-auto">
                    <i data-lucide="banknote" class="w-4 h-4 text-primary-600"></i> Kelola Penggajian →
                </button>
            </div>
        @else
            <div
                class="bg-emerald-700 text-white rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h4 class="font-bold text-xs sm:text-sm flex items-center gap-2">
                        <i data-lucide="calculator" class="w-4.5 h-4.5"></i>
                        Cetak Penggajian Sabtuan (Periode {{ $weekStart->format('d M') }} —
                        {{ $weekEnd->format('d M Y') }})
                    </h4>
                    <p class="text-xs text-emerald-100 mt-1">
                        Sistem akan mengompilasi total upah 7 hari dan otomatis memotong kasbon. Status awal payroll
                        adalah <strong>Draft</strong>.
                    </p>
                </div>
                <form action="{{ route('admin.projects.payroll.generate', $project) }}" method="POST"
                    class="shrink-0 w-full sm:w-auto">
                    @csrf
                    <input type="hidden" name="period_start" value="{{ $weekStart->toDateString() }}">
                    <input type="hidden" name="period_end" value="{{ $weekEnd->toDateString() }}">
                    <button type="submit"
                        class="bg-white hover:bg-emerald-50 text-emerald-800 font-semibold text-xs px-4 py-2 rounded-xl transition-all shadow-xs flex items-center justify-center gap-2 w-full sm:w-auto">
                        <i data-lucide="banknote" class="w-4 h-4 text-emerald-600"></i> Generate Payroll Sabtuan Ini
                    </button>
                </form>
            </div>
        @endif
    @endif
</div>
