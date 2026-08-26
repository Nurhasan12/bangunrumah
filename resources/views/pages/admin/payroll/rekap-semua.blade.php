<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Total Penggajian Proyek — {{ $project->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white;
                padding: 0;
            }
        }
    </style>
</head>

<body class="bg-slate-100 p-6 antialiased font-sans text-slate-800">

    <div class="no-print max-w-5xl mx-auto mb-4 flex justify-between items-center">
        <a href="{{ route('admin.projects.show', [$project, 'tab' => 'payroll']) }}"
            class="text-xs font-semibold text-slate-500 hover:text-slate-700 flex items-center gap-1">
            ← Kembali ke Payroll Proyek
        </a>
        <button onclick="window.print()"
            class="bg-primary-600 hover:bg-primary-700 text-white font-semibold text-xs px-4 py-2 rounded-xl shadow-sm transition-all flex items-center gap-1">
            🖨️ Cetak Rekap Akumulasi Proyek
        </button>
    </div>

    <div class="max-w-5xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-md p-8">
        {{-- Header --}}
        <div class="border-b border-slate-200 pb-5 mb-6 flex justify-between items-start">
            <div>
                <h1 class="text-xl font-bold text-slate-800">BangunRumah.biz.id</h1>
                <p class="text-xs font-bold text-primary-700 uppercase tracking-wider mt-0.5">REKAP AKUMULASI PENGGAJIAN
                    PROYEK (DARI AWAL SAMPAI HARI INI)</p>
                <p class="text-xs text-slate-500 mt-1">Proyek: <strong
                        class="text-slate-800">{{ $project->name }}</strong> ({{ $project->location }})</p>
            </div>
            <div class="text-right">
                <div class="text-xs font-bold text-slate-700">Total Periode Payroll</div>
                <div class="text-sm font-extrabold text-primary-700 mt-0.5">
                    {{ $grandTotalStats['total_period_count'] }} Periode Penggajian
                </div>
                <div class="text-[11px] text-slate-400 mt-1">Dicetak: {{ now()->translatedFormat('d M Y H:i') }}</div>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-4 gap-3 mb-6">
            <div class="bg-slate-50 border border-slate-200 p-3.5 rounded-xl text-center">
                <div class="text-[10px] uppercase font-bold text-slate-400">Total Pekerja Terlibat</div>
                <div class="text-lg font-black text-slate-800 mt-0.5">{{ $grandTotalStats['total_workers'] }} Orang
                </div>
            </div>
            <div class="bg-slate-50 border border-slate-200 p-3.5 rounded-xl text-center">
                <div class="text-[10px] uppercase font-bold text-slate-400">Total Gaji Gross</div>
                <div class="text-lg font-black text-slate-800 mt-0.5">Rp
                    {{ number_format($grandTotalStats['total_gross_sum']) }}</div>
            </div>
            <div class="bg-slate-50 border border-slate-200 p-3.5 rounded-xl text-center">
                <div class="text-[10px] uppercase font-bold text-slate-400">Total Kasbon Terpotong</div>
                <div class="text-lg font-black text-red-600 mt-0.5">Rp
                    {{ number_format($grandTotalStats['total_kasbon_sum']) }}</div>
            </div>
            <div class="bg-primary-50 border border-primary-200 p-3.5 rounded-xl text-center">
                <div class="text-[10px] uppercase font-bold text-primary-700">Total Net Diterima</div>
                <div class="text-lg font-black text-primary-800 mt-0.5">Rp
                    {{ number_format($grandTotalStats['total_net_sum']) }}</div>
            </div>
        </div>

        {{-- Table 1: Akumulasi Gaji Per Pekerja --}}
        <div class="mb-8">
            <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">1. Akumulasi Total Pendapatan Per
                Pekerja (Dari Awal Sampai Hari Ini)</h3>
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-slate-100 text-slate-600 font-bold uppercase border-b border-slate-200">
                            <th class="text-left px-4 py-3">Nama Pekerja</th>
                            <th class="text-center px-3 py-3">Jumlah Periode</th>
                            <th class="text-center px-3 py-3">Total Hari Hadir</th>
                            <th class="text-right px-3 py-3">Total Upah Gross</th>
                            <th class="text-right px-3 py-3 text-red-600">Total Pot. Kasbon</th>
                            <th class="text-right px-4 py-3 text-primary-800">Total Gaji Net Diterima</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($workerSummaries as $s)
                            <tr>
                                <td class="px-4 py-3 font-bold text-slate-800">
                                    <div>{{ $s['worker'] ? $s['worker']->name : 'Pekerja' }}</div>
                                    <div class="text-[10px] text-slate-400 font-normal">
                                        {{ $s['worker'] ? $s['worker']->jabatanLabel() : '' }}</div>
                                </td>
                                <td class="px-3 py-3 text-center font-semibold text-slate-700">{{ $s['period_count'] }}
                                    Periode</td>
                                <td class="px-3 py-3 text-center font-semibold text-slate-700">
                                    {{ number_format($s['total_days'], 1) }} hari</td>
                                <td class="px-3 py-3 text-right font-medium text-slate-700">Rp
                                    {{ number_format($s['total_gross']) }}</td>
                                <td class="px-3 py-3 text-right font-bold text-red-600">
                                    {{ $s['total_kasbon'] > 0 ? 'Rp ' . number_format($s['total_kasbon']) : '-' }}
                                </td>
                                <td class="px-4 py-3 text-right font-extrabold text-primary-800 text-sm">Rp
                                    {{ number_format($s['total_net']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-50 font-bold border-t border-slate-200 text-slate-800">
                        <tr>
                            <td colspan="2" class="px-4 py-3 text-slate-600">TOTAL KESELURUHAN PROYEK</td>
                            <td class="px-3 py-3 text-center">
                                {{ number_format($grandTotalStats['total_days_sum'], 1) }} hari</td>
                            <td class="px-3 py-3 text-right">Rp
                                {{ number_format($grandTotalStats['total_gross_sum']) }}</td>
                            <td class="px-3 py-3 text-right text-red-600">Rp
                                {{ number_format($grandTotalStats['total_kasbon_sum']) }}</td>
                            <td class="px-4 py-3 text-right text-primary-800 text-sm font-black">Rp
                                {{ number_format($grandTotalStats['total_net_sum']) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Table 2: Riwayat Per Periode Penggajian --}}
        <div class="mb-6">
            <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">2. Riwayat Per Periode Penggajian
                Proyek</h3>
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-slate-100 text-slate-600 font-bold uppercase border-b border-slate-200">
                            <th class="text-left px-4 py-2.5">Periode Penggajian</th>
                            <th class="text-center px-3 py-2.5">Jumlah Pekerja</th>
                            <th class="text-right px-3 py-2.5">Total Gross</th>
                            <th class="text-right px-3 py-2.5 text-red-600">Pot. Kasbon</th>
                            <th class="text-right px-4 py-2.5 text-primary-800">Total Net</th>
                            <th class="text-center px-3 py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($payrolls as $p)
                            <tr>
                                <td class="px-4 py-2.5 font-bold text-slate-800">
                                    @if ($p->title)
                                        <div class="text-indigo-950 font-bold flex items-center gap-1.5">
                                            <span>{{ $p->title }}</span>
                                            @if ($p->isCustom())
                                                <span class="bg-indigo-100 text-indigo-700 text-[9px] font-extrabold px-1.5 py-0.5 rounded">KHUSUS</span>
                                            @endif
                                        </div>
                                        <div class="text-[10px] text-slate-400 font-normal">
                                            {{ $p->period_start->toDateString() === $p->period_end->toDateString() ? $p->period_start->translatedFormat('d M Y') : $p->period_start->translatedFormat('d M Y') . ' — ' . $p->period_end->translatedFormat('d M Y') }}
                                        </div>
                                    @else
                                        Periode {{ $p->period_start->toDateString() === $p->period_end->toDateString() ? $p->period_start->translatedFormat('d M Y') : $p->period_start->translatedFormat('d M Y') . ' — ' . $p->period_end->translatedFormat('d M Y') }}
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 text-center text-slate-700">{{ $p->totalWorkers() }} Orang</td>
                                <td class="px-3 py-2.5 text-right text-slate-700 font-medium">Rp
                                    {{ number_format($p->totalGross()) }}</td>
                                <td class="px-3 py-2.5 text-right text-red-600 font-semibold">
                                    {{ $p->totalKasbonDeduction() > 0 ? 'Rp ' . number_format($p->totalKasbonDeduction()) : '-' }}
                                </td>
                                <td class="px-4 py-2.5 text-right font-bold text-primary-800">Rp
                                    {{ number_format($p->totalNet()) }}</td>
                                <td class="px-3 py-2.5 text-center">
                                    <span
                                        class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $p->status === 'dibayar' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ strtoupper($p->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Signatures --}}
        <div class="grid grid-cols-2 gap-8 text-center text-xs text-slate-600 pt-6 border-t border-slate-200">
            <div>
                <p>Mengetahui / Owner Proyek,</p>
                <div class="h-14"></div>
                <p class="font-bold text-slate-800">({{ $project->client_name ?? 'Owner Proyek' }})</p>
            </div>
            <div>
                <p>Mandor / Admin,</p>
                <div class="h-14"></div>
                <p class="font-bold text-slate-800">({{ auth()->user()->name ?? 'Admin BangunRumah' }})</p>
            </div>
        </div>
    </div>

</body>

</html>
