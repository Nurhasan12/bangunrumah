<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Penggajian — Periode {{ $payroll->period_start->format('d M Y') }} s/d
        {{ $payroll->period_end->format('d M Y') }}</title>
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

    <div class="no-print max-w-4xl mx-auto mb-4 flex justify-between items-center">
        <a href="{{ route('admin.projects.show', [$project, 'tab' => 'payroll']) }}"
            class="text-xs font-semibold text-slate-500 hover:text-slate-700 flex items-center gap-1">
            ← Kembali ke Payroll
        </a>
        <button onclick="window.print()"
            class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs px-4 py-2 rounded-xl shadow-sm transition-all flex items-center gap-1">
            🖨️ Cetak Rekap Penggajian
        </button>
    </div>

    <div class="max-w-4xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-md p-8">
        {{-- Header --}}
        <div class="border-b border-slate-200 pb-5 mb-6 flex justify-between items-start">
            <div>
                <h1 class="text-xl font-bold text-slate-800">BangunRumah.biz.id</h1>
                <p class="text-xs font-bold text-emerald-700 uppercase tracking-wider mt-0.5">REKAP SLIP PENGGAJIAN
                    MINGGUAN</p>
                <p class="text-xs text-slate-500 mt-1">Proyek: <strong
                        class="text-slate-800">{{ $project->name }}</strong> ({{ $project->location }})</p>
            </div>
            <div class="text-right">
                <div class="text-xs font-bold text-slate-700">Periode Penggajian</div>
                <div class="text-sm font-extrabold text-emerald-700 mt-0.5">
                    {{ $payroll->period_start->toDateString() === $payroll->period_end->toDateString() ? $payroll->period_start->translatedFormat('d M Y') : $payroll->period_start->translatedFormat('d M Y') . ' — ' . $payroll->period_end->translatedFormat('d M Y') }}
                </div>
                @if ($payroll->title)
                    <div class="text-xs font-bold text-indigo-700 mt-0.5">{{ $payroll->title }}</div>
                @endif
                <div class="text-[11px] text-slate-400 mt-1">Dicetak: {{ now()->translatedFormat('d M Y H:i') }}</div>
            </div>
        </div>

        {{-- Top Comparative Summary Cards --}}
        <div class="grid grid-cols-2 gap-4 mb-6">
            {{-- Card 1: Periode Ini (Minggu Yang Dipilih) --}}
            <div class="bg-emerald-50/70 border border-emerald-200 rounded-xl p-4 space-y-2">
                <div class="flex items-center justify-between border-b border-emerald-200 pb-2">
                    <span class="font-bold text-xs text-emerald-900 uppercase">1. Periode Ini (Minggu Ini)</span>
                    <span
                        class="bg-emerald-200 text-emerald-800 text-[10px] font-extrabold px-2 py-0.5 rounded-full">SEMINGGU
                        INI</span>
                </div>
                <div class="grid grid-cols-2 gap-2 text-xs pt-1">
                    <div>
                        <span class="text-slate-500 block">Total Pekerja:</span>
                        <span class="font-bold text-slate-800 text-sm">{{ $periodStats['total_workers'] }} Orang</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Total Gaji Gross:</span>
                        <span class="font-bold text-slate-800 text-sm">Rp
                            {{ number_format($periodStats['total_gross']) }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Potongan Kasbon:</span>
                        <span class="font-bold text-red-600 text-sm">Rp
                            {{ number_format($periodStats['total_kasbon']) }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Total Net Diterima:</span>
                        <span class="font-extrabold text-emerald-700 text-sm">Rp
                            {{ number_format($periodStats['total_net']) }}</span>
                    </div>
                </div>
            </div>

            {{-- Card 2: Periode Semuanya (Kumulatif Seluruh Periode) --}}
            <div class="bg-slate-900 text-white border border-slate-800 rounded-xl p-4 space-y-2">
                <div class="flex items-center justify-between border-b border-slate-700 pb-2">
                    <span class="font-bold text-xs text-slate-300 uppercase">2. Periode Semuanya (Kumulatif
                        Proyek)</span>
                    <span
                        class="bg-slate-700 text-slate-200 text-[10px] font-extrabold px-2 py-0.5 rounded-full">{{ $grandTotalStats['total_period_count'] }}
                        Periode</span>
                </div>
                <div class="grid grid-cols-2 gap-2 text-xs pt-1">
                    <div>
                        <span class="text-slate-400 block">Total Penggajian:</span>
                        <span class="font-bold text-slate-200 text-sm">{{ $grandTotalStats['total_period_count'] }}
                            Kali</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Total Gross Proyek:</span>
                        <span class="font-bold text-slate-200 text-sm">Rp
                            {{ number_format($grandTotalStats['total_gross_sum']) }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Total Kasbon Terpotong:</span>
                        <span class="font-bold text-amber-400 text-sm">Rp
                            {{ number_format($grandTotalStats['total_kasbon_sum']) }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Total Net Terbayar:</span>
                        <span class="font-black text-emerald-400 text-sm">Rp
                            {{ number_format($grandTotalStats['total_net_sum']) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Rincian Pekerja Tabel --}}
        <div class="border border-slate-200 rounded-xl overflow-hidden mb-6">
            <table class="w-full text-xs">
                <thead>
                    <tr class="bg-slate-100 text-slate-600 font-bold uppercase border-b border-slate-200">
                        <th class="text-left px-4 py-3">Nama Pekerja</th>
                        <th class="text-center px-2 py-3">Hari Hadir</th>
                        <th class="text-right px-3 py-3">Tarif/Hari</th>
                        <th class="text-right px-3 py-3">Gaji Gross</th>
                        <th class="text-right px-3 py-3 text-red-600">Pot. Kasbon</th>
                        <th class="text-right px-4 py-3 text-emerald-700">Net Minggu Ini</th>
                        <th class="text-center px-3 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($payroll->details as $d)
                        <tr>
                            <td class="px-4 py-3 font-bold text-slate-800">
                                <div>{{ $d->worker ? $d->worker->name : 'Pekerja' }}</div>
                                <div class="text-[10px] text-slate-400 font-normal">
                                    {{ $d->worker ? $d->worker->jabatanLabel() : '' }}</div>
                            </td>
                            <td class="px-2 py-3 text-center font-semibold text-slate-700">
                                {{ number_format($d->total_hari_hadir, 1) }} hr</td>
                            <td class="px-3 py-3 text-right font-medium text-slate-600">Rp
                                {{ number_format($d->daily_rate) }}</td>
                            <td class="px-3 py-3 text-right font-semibold text-slate-800">Rp
                                {{ number_format($d->gross_amount) }}</td>
                            <td class="px-3 py-3 text-right font-bold text-red-600">
                                {{ $d->kasbon_deduction > 0 ? '(Rp ' . number_format($d->kasbon_deduction) . ')' : '-' }}
                            </td>
                            <td class="px-4 py-3 text-right font-black text-emerald-700 text-sm">Rp
                                {{ number_format($d->net_amount) }}</td>
                            <td class="px-3 py-3 text-center">
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $d->isPaid() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $d->isPaid() ? 'LUNAS' : 'DRAFT' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Signatures --}}
        <div class="grid grid-cols-2 gap-8 text-center text-xs text-slate-600 pt-6 border-t border-slate-200">
            <div>
                <p>Mengetahui / Penanggung Jawab,</p>
                <div class="h-14"></div>
                <p class="font-bold text-slate-800">({{ $project->client_name ?? 'Owner Proyek' }})</p>
            </div>
            <div>
                <p>Mandor / Admin,</p>
                <div class="h-14"></div>
                <p class="font-bold text-slate-800">({{ $payroll->generatedBy->name ?? 'BangunRumah' }})</p>
            </div>
        </div>
    </div>

</body>

</html>
