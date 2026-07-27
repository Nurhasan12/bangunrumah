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
