{{-- ══════════════════════ TAB PENGGAJIAN ══════════════════════ --}}
<div x-show="tab==='payroll'" x-cloak class="space-y-5">
    @php
        $payrolls = $project
            ->payrolls()
            ->with(['details.worker', 'generatedBy', 'details.allocations.workItem'])
            ->latest()
            ->get();

        $totalSemuaNet = $payrolls->sum(fn($p) => $p->totalNet());
        $totalSemuaLunas = $payrolls->flatMap->details->filter(fn($d) => $d->isPaid())->sum('net_amount');
        $totalSemuaPending = $payrolls->flatMap->details->filter(fn($d) => !$d->isPaid())->sum('net_amount');
    @endphp

    {{-- Header & Quick Generator --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 sm:p-5 space-y-3" x-data="{ showGenerateForm: false }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i data-lucide="banknote" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-800">
                        Pengelolaan Payroll & Slip Gaji Pekerja
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Rekap penggajian mingguan dari absensi dan pemotongan anggaran jasa.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap shrink-0">
                <button type="button" @click="showGenerateForm = !showGenerateForm"
                    class="inline-flex items-center justify-center gap-1.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-xs px-3.5 py-2 rounded-xl transition-all shadow-xs shrink-0 w-full sm:w-auto">
                    <i data-lucide="sparkles" class="w-4 h-4 text-amber-300"></i>
                    <span x-text="showGenerateForm ? 'Tutup Form Custom' : '+ Generate Periode Custom'"></span>
                </button>

                @if ($payrolls->isNotEmpty())
                    <a href="{{ route('admin.projects.payroll.rekap-semua', $project) }}" target="_blank"
                        class="inline-flex items-center justify-center gap-1.5 bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs px-3.5 py-2 rounded-xl transition-all shadow-xs shrink-0 w-full sm:w-auto">
                        <i data-lucide="printer" class="w-4 h-4 text-emerald-400"></i> Cetak Rekap Semua
                    </a>
                @endif
            </div>
        </div>

        {{-- Collapsible Form Generate Payroll (Tersembunyi by default) --}}
        <div x-show="showGenerateForm" x-collapse class="pt-3 border-t border-slate-100">
            <form action="{{ route('admin.projects.payroll.generate', $project) }}" method="POST"
                class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end bg-slate-50/80 p-3.5 rounded-xl border border-slate-200/70">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Tanggal Mulai *</label>
                    <input type="date" name="period_start" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs text-slate-800 focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 bg-white shadow-2xs">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-1">Tanggal Selesai *</label>
                    <input type="date" name="period_end" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-1.5 text-xs text-slate-800 focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 bg-white shadow-2xs">
                </div>
                <button type="submit"
                    class="bg-primary-600 hover:bg-primary-700 text-white font-medium text-xs px-4 py-2 rounded-xl transition-all shadow-xs flex items-center justify-center gap-1.5 h-[35px]">
                    <i data-lucide="zap" class="w-3.5 h-3.5"></i> Generate Otomatis
                </button>

                {{-- Potongan Gaji Opsional per Pekerja --}}
                @php
                    $activeWorkers = $project->projectWorkers()->with('worker')->where('is_active', true)->get();
                @endphp
                @if ($activeWorkers->isNotEmpty())
                    <div class="col-span-1 sm:col-span-3 mt-1" x-data="{ showExtraDeductions: false }">
                        <button type="button" @click="showExtraDeductions = !showExtraDeductions"
                            class="inline-flex items-center gap-1.5 text-[11px] font-medium text-rose-600 hover:text-rose-700 border border-rose-200 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-xl transition-all">
                            <i data-lucide="scissors" class="w-3.5 h-3.5"></i>
                            <span
                                x-text="showExtraDeductions ? 'Sembunyikan Potongan Gaji' : '+ Potongan Gaji Opsional'"></span>
                        </button>

                        <div x-show="showExtraDeductions" x-collapse
                            class="mt-3 bg-rose-50/50 border border-rose-200/60 rounded-xl p-3.5 space-y-2">
                            <div
                                class="text-[10px] font-bold text-rose-700 uppercase tracking-wider mb-2 flex items-center gap-1">
                                <i data-lucide="scissors" class="w-3 h-3"></i>
                                Potongan Gaji Tambahan (Opsional) — Selain Kasbon
                            </div>
                            @foreach ($activeWorkers as $pw)
                                @if ($pw->worker)
                                    <div
                                        class="grid grid-cols-1 sm:grid-cols-[auto_1fr_1fr] gap-2 items-center bg-white rounded-xl px-3 py-2.5 border border-rose-100">
                                        <div class="text-xs font-bold text-slate-800 min-w-[120px]">
                                            {{ $pw->worker->name }}
                                            <span
                                                class="text-[10px] font-normal text-slate-400 block">{{ $pw->worker->jabatanLabel() }}</span>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] text-slate-500 mb-1">Nominal Potongan
                                                (Rp)</label>
                                            <input type="number" name="other_deduction[{{ $pw->worker->id }}]"
                                                min="0" step="1000" placeholder="0 = tidak ada potongan"
                                                class="w-full rounded-xl border border-rose-200 bg-rose-50/30 px-2 py-1.5 text-xs font-bold text-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500/20">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] text-slate-500 mb-1">Alasan Potongan</label>
                                            <input type="text" name="other_deduction_reason[{{ $pw->worker->id }}]"
                                                placeholder="Cth: kerusakan alat, keterlambatan..."
                                                class="w-full rounded-xl border border-rose-200 bg-white px-2 py-1.5 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-rose-500/20">
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Ringkasan Angka (Calm Metric Cards) --}}
    @if ($payrolls->isNotEmpty())
        @php
            $totalSemuaGross = $payrolls->flatMap->details->sum('gross_amount');
            $totalSemuaKasbon = $payrolls->flatMap->details->sum('kasbon_deduction');
            $totalSemuaLunasNet = $payrolls->flatMap->details->filter(fn($d) => $d->isPaid())->sum('net_amount');
            $totalSemuaLunasGross = $payrolls->flatMap->details->filter(fn($d) => $d->isPaid())->sum('gross_amount');
            $totalSemuaPendingNet = $payrolls->flatMap->details->filter(fn($d) => !$d->isPaid())->sum('net_amount');
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="bg-white p-3.5 rounded-2xl border border-slate-200/80 shadow-xs space-y-0.5">
                <div class="text-xs font-medium text-slate-400">Total Nilai Gaji All Periode</div>
                <div class="text-lg font-bold text-slate-800">Rp {{ number_format($totalSemuaGross) }}</div>
                <div class="text-[11px] text-slate-500">Gross: Rp {{ number_format($totalSemuaGross) }} • Pot. Kasbon:
                    Rp {{ number_format($totalSemuaKasbon) }}</div>
            </div>

            <div class="bg-emerald-50/40 p-3.5 rounded-2xl border border-emerald-200/60 shadow-xs space-y-0.5">
                <div class="text-xs font-medium text-emerald-700 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Total Realisasi Kas Dibayar (Net)
                </div>
                <div class="text-lg font-bold text-emerald-800">Rp {{ number_format($totalSemuaLunasNet) }}</div>
                <div class="text-[11px] text-emerald-700/80">Kas Keluar Sisa Net • Alokasi RAB Jasa: Rp
                    {{ number_format($totalSemuaLunasGross) }}</div>
            </div>

            <div class="bg-amber-50/40 p-3.5 rounded-2xl border border-amber-200/60 shadow-xs space-y-0.5">
                <div class="text-xs font-medium text-amber-700 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Upah Belum Dibayar (Pending Net)
                </div>
                <div class="text-lg font-bold text-amber-800">Rp {{ number_format($totalSemuaPendingNet) }}</div>
                <div class="text-[11px] text-amber-700/80">Menunggu Pelunasan Gaji Net</div>
            </div>
        </div>
    @endif

    {{-- Empty State --}}
    @if ($payrolls->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-200 p-10 text-center">
            <i data-lucide="banknote" class="w-9 h-9 text-slate-300 mx-auto mb-2"></i>
            <p class="text-xs sm:text-sm font-semibold text-slate-600">Belum ada rekap penggajian</p>
            <p class="text-xs text-slate-400 mt-0.5">Gunakan form di atas untuk membuat payroll mingguan</p>
        </div>
    @endif

    {{-- Payroll List --}}
    @foreach ($payrolls as $payroll)
        @php
            $totalWorkers = $payroll->totalWorkers();
            $totalLunas = $payroll->totalLunas();
            $totalBelumLunas = $payroll->totalBelumLunas();
            $isAllPaid = $totalWorkers > 0 && $totalLunas === $totalWorkers;
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden transition-all"
            x-data="{ open: false }">

            {{-- Header Periode Card --}}
            <div
                class="flex flex-col sm:flex-row sm:items-center justify-between px-4 py-3 bg-slate-50/60 border-b border-slate-100 gap-3">
                <div class="flex items-center gap-2.5">
                    <button @click="open = !open" type="button"
                        class="w-6 h-6 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:text-slate-800 transition-colors shrink-0 shadow-2xs">
                        <i :data-lucide="open ? 'chevron-down' : 'chevron-right'" class="w-3.5 h-3.5"></i>
                    </button>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-bold text-slate-800 text-xs sm:text-sm flex items-center gap-1.5">
                                <i data-lucide="calendar" class="w-3.5 h-3.5 text-primary-500"></i>
                                Periode {{ $payroll->period_start->translatedFormat('d M Y') }} —
                                {{ $payroll->period_end->translatedFormat('d M Y') }}
                            </span>

                            @if ($isAllPaid)
                                <span
                                    class="inline-flex items-center gap-1 bg-emerald-100/70 text-emerald-800 font-semibold px-2 py-0.5 rounded-full text-[10px]">
                                    <i data-lucide="check-circle-2" class="w-3 h-3 text-emerald-600"></i> SEMUA LUNAS
                                </span>
                            @elseif ($totalLunas > 0)
                                <span
                                    class="inline-flex items-center gap-1 bg-amber-100/70 text-amber-800 font-semibold px-2 py-0.5 rounded-full text-[10px]">
                                    <i data-lucide="clock" class="w-3 h-3 text-amber-600"></i> SEBAGIAN DIBAYAR
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-1 bg-slate-200/60 text-slate-700 font-semibold px-2 py-0.5 rounded-full text-[10px]">
                                    DRAFT
                                </span>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center gap-2 mt-1 text-xs text-slate-500">
                            <span>Total: <strong class="text-slate-700">{{ $totalWorkers }} Pekerja</strong></span>
                            <span class="text-slate-300">•</span>
                            <span class="text-emerald-700 font-medium">✓ {{ $totalLunas }} Lunas</span>
                            @if ($totalBelumLunas > 0)
                                <span class="text-slate-300">•</span>
                                <span class="text-amber-700 font-medium">⏳ {{ $totalBelumLunas }} Belum</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div
                    class="flex flex-wrap sm:flex-nowrap items-center justify-between sm:justify-end gap-2 shrink-0 border-t sm:border-t-0 pt-2 sm:pt-0 border-slate-100">
                    <div class="flex items-center gap-1.5 text-[11px] font-semibold">
                        <span class="bg-slate-100 text-slate-700 px-2 py-0.5 rounded-lg border border-slate-200" title="Total Gaji Gross">
                            Gross: Rp {{ number_format($payroll->totalGross()) }}
                        </span>
                        @php $pKasbon = $payroll->details->sum('kasbon_deduction'); @endphp
                        @if($pKasbon > 0)
                            <span class="bg-amber-50 text-amber-700 px-2 py-0.5 rounded-lg border border-amber-200/60" title="Total Potongan Kasbon">
                                Kasbon: Rp {{ number_format($pKasbon) }}
                            </span>
                        @endif
                        <span class="bg-emerald-50 text-emerald-800 px-2 py-0.5 rounded-lg border border-emerald-200/60" title="Total Gaji Net Dibayar">
                            Net: Rp {{ number_format($payroll->totalNet()) }}
                        </span>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button"
                            @click="$dispatch('open-add-extra-payroll-modal', {
                                payrollId: {{ $payroll->id }},
                                periodText: '{{ addslashes($payroll->period_start->translatedFormat('d M Y')) }} — {{ addslashes($payroll->period_end->translatedFormat('d M Y')) }}'
                            })"
                            class="inline-flex items-center gap-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold text-xs px-2.5 py-1 rounded-xl transition-all border border-indigo-200 shadow-2xs"
                            title="Tambah Pembayaran Non-Karyawan / Pekerja Extra ke Periode Ini">
                            <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                            <span class="hidden sm:inline">+ Tambah Jasa Extra</span>
                        </button>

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
                                class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-xs px-2.5 py-1 rounded-xl transition-all shadow-2xs"
                                title="Bayarkan semua pekerja">
                                <i data-lucide="check-check" class="w-3.5 h-3.5"></i> <span
                                    class="hidden sm:inline">Bayarkan Semua</span>
                            </button>
                        @endif

                        <a href="{{ route('admin.projects.payroll.rekap-slip', [$project, $payroll]) }}"
                            target="_blank"
                            class="inline-flex items-center gap-1 bg-white hover:bg-slate-50 text-slate-700 font-medium text-xs px-2.5 py-1 rounded-xl transition-all border border-slate-200 shadow-2xs"
                            title="Cetak Slip Periode">
                            <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-500"></i> <span
                                class="hidden sm:inline">Slip Periode</span>
                        </a>

                        <form action="{{ route('admin.projects.payroll.destroy', [$project, $payroll]) }}"
                            method="POST"
                            onsubmit="return confirm('Hapus payroll periode ini? Kasbon terpotong akan dikembalikan ke status belum lunas.')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="text-slate-400 hover:text-red-600 p-1 rounded-lg hover:bg-red-50 transition-all"
                                title="Hapus Payroll">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Table & Mobile Cards --}}
            <div x-show="open" x-collapse>
                {{-- Desktop Table --}}
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead>
                            <tr
                                class="bg-slate-50/70 text-slate-400 font-bold uppercase tracking-wider text-[10px] border-b border-slate-100">
                                <th class="py-2.5 px-4">Nama Pekerja</th>
                                <th class="py-2.5 px-3 text-center">Hari Hadir</th>
                                <th class="py-2.5 px-3 text-right">Upah/Hari</th>
                                <th class="py-2.5 px-3 text-right">Gaji Gross</th>
                                <th class="py-2.5 px-3 text-right text-red-500">Pot. Kasbon</th>
                                <th class="py-2.5 px-3 text-right text-rose-600">Pot. Lain</th>
                                <th class="py-2.5 px-3 text-right text-emerald-700">Net Diterima</th>
                                <th class="py-2.5 px-3 text-center">Status</th>
                                <th class="py-2.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($payroll->details as $det)
                                @php $isPaid = $det->isPaid(); @endphp
                                <tr
                                    class="hover:bg-slate-50/50 transition-colors {{ $isPaid ? 'bg-emerald-50/15' : '' }}">
                                    <td class="py-2.5 px-4 font-semibold text-slate-800">
                                        <div class="flex items-center gap-2.5">
                                            <div
                                                class="w-7 h-7 rounded-full bg-slate-100 text-slate-600 font-bold text-[10px] flex items-center justify-center shrink-0 border border-slate-200">
                                                {{ strtoupper(substr($det->worker ? $det->worker->name : 'P', 0, 2)) }}
                                            </div>
                                            <div>
                                                <div class="text-slate-900 font-bold leading-snug">
                                                    {{ $det->worker ? $det->worker->name : 'Pekerja' }}</div>
                                                <div
                                                    class="text-[10px] text-slate-400 font-normal flex items-center gap-1">
                                                    {{ $det->worker ? $det->worker->jabatanLabel() : '' }}
                                                    @php
                                                        $sType =
                                                            $det->salary_type ??
                                                            ($det->worker?->salary_type ?? 'harian');
                                                    @endphp
                                                    @if ($sType !== 'harian')
                                                        <span
                                                            class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[9px] font-bold bg-indigo-100 text-indigo-700 border border-indigo-200">
                                                            {{ $sType === 'mingguan' ? 'Mingguan' : 'Bulanan' }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-2.5 px-3 text-center font-medium text-slate-700">
                                        @if (($det->salary_type ?? 'harian') === 'harian')
                                            {{ number_format($det->total_hari_hadir, 1) }} hr
                                        @else
                                            <span class="text-indigo-500 font-bold text-[11px]">Tetap</span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3 text-right text-slate-600">
                                        Rp {{ number_format($det->daily_rate) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-medium text-slate-800">
                                        Rp {{ number_format($det->gross_amount) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-semibold text-red-500">
                                        {{ $det->kasbon_deduction > 0 ? '(Rp ' . number_format($det->kasbon_deduction) . ')' : '-' }}
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-semibold text-rose-600">
                                        @if (($det->other_deduction ?? 0) > 0)
                                            <span title="{{ $det->other_deduction_reason ?? '-' }}">
                                                (Rp {{ number_format($det->other_deduction) }})
                                            </span>
                                            @if ($det->other_deduction_reason)
                                                <div class="text-[9px] text-rose-400 font-normal truncate max-w-[80px]"
                                                    title="{{ $det->other_deduction_reason }}">
                                                    {{ $det->other_deduction_reason }}</div>
                                            @endif
                                        @else
                                            <span class="text-slate-300">-</span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-black text-emerald-700 text-xs">
                                        Rp {{ number_format($det->net_amount) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-center">
                                        @if ($isPaid)
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100/80 text-emerald-800 border border-emerald-200/60">
                                                <i data-lucide="check" class="w-3 h-3"></i> Lunas
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100/80 text-amber-800 border border-amber-200/60">
                                                <i data-lucide="clock" class="w-3 h-3"></i> Belum Dibayar
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-4 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-1.5" x-data="{ showPlot: false }">
                                            <button type="button"
                                                @click="$dispatch('open-edit-detail-modal', {
                                                    detailId: {{ $det->id }},
                                                    payrollId: {{ $payroll->id }},
                                                    workerName: '{{ addslashes($det->worker ? $det->worker->name : 'Pekerja') }}',
                                                    grossAmount: {{ $det->gross_amount }},
                                                    kasbonDeduction: {{ $det->kasbon_deduction }},
                                                    otherDeduction: {{ $det->other_deduction ?? 0 }},
                                                    otherReason: '{{ addslashes($det->other_deduction_reason ?? '') }}'
                                                })"
                                                class="text-slate-400 hover:text-primary-600 p-1 rounded-lg hover:bg-slate-100 transition-all"
                                                title="Edit Total Gaji Pekerja Ini">
                                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                            </button>
                                            @if (!$isPaid)
                                                <button type="button"
                                                    @click="$dispatch('open-pay-modal', {
                                                        detailId: {{ $det->id }},
                                                        payrollId: {{ $payroll->id }},
                                                        workerName: '{{ addslashes($det->worker ? $det->worker->name : 'Pekerja') }}',
                                                        netPay: {{ $det->net_amount }}
                                                    })"
                                                    class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-[11px] px-2.5 py-1 rounded-xl transition-all shadow-2xs"
                                                    title="Bayarkan gaji">
                                                    <i data-lucide="wallet" class="w-3.5 h-3.5"></i> Bayarkan
                                                </button>
                                            @else
                                                <div class="flex items-center gap-1 relative">
                                                    <form
                                                        action="{{ route('admin.projects.payroll.detail-status', [$project, $payroll, $det]) }}"
                                                        method="POST">
                                                        @csrf @method('PUT')
                                                        <input type="hidden" name="status" value="belum_dibayar">
                                                        <button type="submit"
                                                            class="text-slate-400 hover:text-amber-700 text-[10px] font-medium underline px-1 hover:bg-amber-50 rounded"
                                                            title="Batal Bayar">
                                                            Batal Bayar
                                                        </button>
                                                    </form>

                                                    @if ($det->allocations->isNotEmpty())
                                                        <button @click="showPlot = !showPlot" type="button"
                                                            class="text-[10px] font-medium text-slate-500 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 px-1.5 py-0.5 rounded-lg transition-colors flex items-center gap-0.5">
                                                            <i data-lucide="pie-chart"
                                                                class="w-2.5 h-2.5 text-primary-500"></i> Plot
                                                        </button>

                                                        {{-- Popover Modal Detail Plot --}}
                                                        <div x-show="showPlot" @click.outside="showPlot = false"
                                                            x-transition
                                                            class="absolute right-0 top-full mt-1 bg-white border border-slate-200 p-2.5 rounded-xl shadow-lg z-20 text-[10px] min-w-[170px] text-left">
                                                            <div
                                                                class="font-bold text-slate-400 text-[9px] uppercase tracking-wider mb-1 flex items-center gap-1">
                                                                <i data-lucide="pie-chart"
                                                                    class="w-2.5 h-2.5 text-primary-500"></i> Plot
                                                                Jasa:
                                                            </div>
                                                            @foreach ($det->allocations as $alloc)
                                                                <div class="truncate text-slate-600 py-0.5">•
                                                                    {{ $alloc->workItem ? $alloc->workItem->name : 'Pekerjaan' }}:
                                                                    <strong class="text-slate-900">Rp
                                                                        {{ number_format($alloc->amount) }}</strong>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif

                                            <a href="{{ route('admin.projects.payroll.slip', [$project, $payroll, $det]) }}"
                                                target="_blank"
                                                class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-700 hover:text-primary-700 bg-white hover:bg-slate-50 px-2 py-1 rounded-xl transition-all border border-slate-200 shadow-2xs"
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

                {{-- Mobile View Card --}}
                <div class="block sm:hidden divide-y divide-slate-100">
                    @foreach ($payroll->details as $det)
                        @php $isPaid = $det->isPaid(); @endphp
                        <div class="p-3 text-xs space-y-2.5 {{ $isPaid ? 'bg-emerald-50/10' : '' }}"
                            x-data="{ showPlotMobile: false }">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-7 h-7 rounded-full bg-slate-100 text-slate-600 font-bold text-[10px] flex items-center justify-center shrink-0 border border-slate-200">
                                        {{ strtoupper(substr($det->worker ? $det->worker->name : 'P', 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900 leading-tight">
                                            {{ $det->worker ? $det->worker->name : 'Pekerja' }}</div>
                                        <div class="text-[10px] text-slate-400">
                                            {{ $det->worker ? $det->worker->jabatanLabel() : '' }}
                                        </div>
                                    </div>
                                </div>
                                @if ($isPaid)
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100/80 text-emerald-800 border border-emerald-200/60">
                                        <i data-lucide="check" class="w-3 h-3"></i> Lunas
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100/80 text-amber-800 border border-amber-200/60">
                                        <i data-lucide="clock" class="w-3 h-3"></i> Pending
                                    </span>
                                @endif
                            </div>

                            <div class="grid grid-cols-2 gap-2 bg-slate-50/80 p-2.5 rounded-xl text-xs">
                                <div><span class="text-slate-400">Hadir:</span> <strong
                                        class="text-slate-700">{{ number_format($det->total_hari_hadir, 1) }}
                                        hr</strong></div>
                                <div><span class="text-slate-400">Rate:</span> <strong class="text-slate-700">Rp
                                        {{ number_format($det->daily_rate) }}</strong></div>
                                <div><span class="text-slate-400">Gross:</span> <strong class="text-slate-700">Rp
                                        {{ number_format($det->gross_amount) }}</strong></div>
                                <div><span class="text-slate-400">Kasbon:</span> <strong
                                        class="text-red-500">{{ $det->kasbon_deduction > 0 ? '(Rp ' . number_format($det->kasbon_deduction) . ')' : '-' }}</strong>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <div>
                                    <span class="text-[10px] text-slate-400 block">Net Diterima:</span>
                                    <span class="font-bold text-emerald-700 text-sm">Rp
                                        {{ number_format($det->net_amount) }}</span>
                                </div>

                                <div class="flex items-center gap-1.5">
                                    @if ($isPaid && $det->allocations->isNotEmpty())
                                        <button @click="showPlotMobile = !showPlotMobile" type="button"
                                            class="text-[10px] font-medium text-slate-600 bg-slate-100 border border-slate-200 px-2 py-1 rounded-lg transition-colors">
                                            Plot
                                        </button>
                                    @endif

                                    @if (!$isPaid)
                                        <button type="button"
                                            @click="$dispatch('open-pay-modal', {
                                                detailId: {{ $det->id }},
                                                payrollId: {{ $payroll->id }},
                                                workerName: '{{ addslashes($det->worker ? $det->worker->name : 'Pekerja') }}',
                                                netPay: {{ $det->net_amount }}
                                            })"
                                            class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-xs px-2.5 py-1.5 rounded-xl transition-all shadow-2xs">
                                            <i data-lucide="wallet" class="w-3.5 h-3.5"></i> Bayar
                                        </button>
                                    @else
                                        <form
                                            action="{{ route('admin.projects.payroll.detail-status', [$project, $payroll, $det]) }}"
                                            method="POST" class="inline">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="belum_dibayar">
                                            <button type="submit"
                                                class="text-amber-700 hover:underline text-xs font-medium px-1 py-1">
                                                Batal
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('admin.projects.payroll.slip', [$project, $payroll, $det]) }}"
                                        target="_blank"
                                        class="inline-flex items-center gap-1 text-xs font-medium text-slate-700 bg-white px-2.5 py-1.5 rounded-xl transition-all border border-slate-200 shadow-2xs">
                                        🖨️ Slip
                                    </a>
                                </div>
                            </div>

                            {{-- Toggle Plot untuk Mobile --}}
                            @if ($isPaid && $det->allocations->isNotEmpty())
                                <div x-show="showPlotMobile" x-collapse
                                    class="text-[10px] text-slate-600 bg-white p-2 rounded-xl border border-slate-200/80 mt-1">
                                    <div class="font-semibold text-slate-400 uppercase text-[9px] mb-0.5">Plot
                                        Pekerjaan:</div>
                                    @foreach ($det->allocations as $alloc)
                                        <div class="truncate">•
                                            {{ $alloc->workItem ? $alloc->workItem->name : 'Pekerjaan' }}: <strong
                                                class="text-slate-800">Rp {{ number_format($alloc->amount) }}</strong>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
</div>
