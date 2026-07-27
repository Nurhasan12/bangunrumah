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
