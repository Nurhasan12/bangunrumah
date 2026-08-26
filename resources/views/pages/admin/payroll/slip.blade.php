<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji — {{ $detail->worker->name }}</title>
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

            .slip-card {
                shadow: none;
                border: 1px solid #cbd5e1;
            }
        }
    </style>
</head>

<body class="bg-slate-100 p-6 antialiased font-sans text-slate-800">

    <div class="no-print max-w-md mx-auto mb-4 flex justify-between items-center">
        <a href="{{ route('admin.projects.show', [$project, 'tab' => 'payroll']) }}"
            class="text-xs font-semibold text-slate-500 hover:text-slate-700 flex items-center gap-1">
            ← Kembali ke Payroll
        </a>
        <button onclick="window.print()"
            class="bg-primary-600 hover:bg-primary-700 text-white font-semibold text-xs px-4 py-2 rounded-xl shadow-sm transition-all flex items-center gap-1">
            🖨️ Cetak Slip Gaji
        </button>
    </div>

    <div class="slip-card max-w-md mx-auto bg-white rounded-2xl border border-slate-200 shadow-md p-6">
        {{-- Header --}}
        <div class="border-b border-slate-200 pb-4 mb-4 text-center">
            <h1 class="text-lg font-bold text-slate-800 tracking-tight">BangunRumah.biz.id</h1>
            <p class="text-xs text-slate-500 font-medium">SLIP GAJI PEKERJA KONSTRUKSI</p>
            <p class="text-[11px] text-slate-400 mt-1">{{ $project->name }} • {{ $project->location }}</p>
        </div>

        {{-- Worker & Period Info --}}
        <div class="bg-slate-50 rounded-xl p-3.5 mb-4 text-xs space-y-1.5 border border-slate-100">
            <div class="flex justify-between">
                <span class="text-slate-400 font-medium">Nama Pekerja</span>
                <span class="font-bold text-slate-800">{{ $detail->worker->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400 font-medium">Jabatan</span>
                <span class="font-semibold text-slate-700">{{ $detail->worker->jabatanLabel() }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400 font-medium">Periode Penggajian</span>
                <span class="font-semibold text-slate-700">
                    {{ $payroll->period_start->toDateString() === $payroll->period_end->toDateString() ? $payroll->period_start->format('d M Y') : $payroll->period_start->format('d M Y') . ' — ' . $payroll->period_end->format('d M Y') }}
                </span>
            </div>
            @if ($payroll->title)
                <div class="flex justify-between">
                    <span class="text-slate-400 font-medium">Keterangan / Keperluan</span>
                    <span class="font-bold text-primary-700">{{ $payroll->title }}</span>
                </div>
            @endif
        </div>

        {{-- SECTION 1: Detail Periode Ini (Minggu Ini) --}}
        <div class="space-y-2 text-xs mb-5">
            <div
                class="font-bold text-slate-700 uppercase tracking-wider text-[10px] pb-1 border-b border-slate-100 flex items-center justify-between">
                <span>Rincian Periode Ini (Seminggu yang Dipilih)</span>
                <span
                    class="text-emerald-600 font-semibold text-[9px] bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200">MINGGU
                    INI</span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-slate-600">Hari Hadir Efektif</span>
                <span class="font-medium text-slate-800">{{ number_format($detail->total_hari_hadir, 1) }} hari</span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-slate-600">Tarif Upah / Hari</span>
                <span class="font-medium text-slate-800">Rp {{ number_format($detail->daily_rate) }}</span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-slate-600">Gaji Kotor (Gross)</span>
                <span class="font-semibold text-slate-800">Rp {{ number_format($detail->gross_amount) }}</span>
            </div>

            @if ($detail->kasbon_deduction > 0)
                <div class="flex justify-between items-center text-red-600">
                    <span>Potongan Kasbon</span>
                    <span class="font-semibold">- Rp {{ number_format($detail->kasbon_deduction) }}</span>
                </div>
            @endif

            @if (($detail->other_deduction ?? 0) > 0)
                <div class="flex justify-between items-center text-rose-600">
                    <span>
                        Potongan Lain
                        @if ($detail->other_deduction_reason)
                            <span class="text-[10px] text-slate-400 block">{{ $detail->other_deduction_reason }}</span>
                        @endif
                    </span>
                    <span class="font-semibold">- Rp {{ number_format($detail->other_deduction) }}</span>
                </div>
            @endif

            <div
                class="flex justify-between items-center pt-2 border-t border-slate-100 font-extrabold text-sm text-emerald-700">
                <span>Gaji Net Periode Ini</span>
                <span>Rp {{ number_format($detail->net_amount) }}</span>
            </div>
        </div>

        {{-- SECTION 2: Akumulasi Seluruh Periode Proyek (Periode Semuanya) --}}
        {{-- @if (isset($cumulativeStats))
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-xs mb-5 space-y-2">
                <div
                    class="font-bold text-slate-700 uppercase tracking-wider text-[10px] pb-1 border-b border-slate-200 flex items-center justify-between">
                    <span>Akumulasi Kumulatif (Periode Semuanya)</span>
                    <span
                        class="text-primary-700 font-semibold text-[9px] bg-primary-50 px-1.5 py-0.5 rounded border border-primary-200">{{ $cumulativeStats['total_period_count'] }}
                        Periode</span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-slate-500">Total Hari Hadir (Semua Periode)</span>
                    <span
                        class="font-bold text-slate-800">{{ number_format($cumulativeStats['total_days_worked'], 1) }}
                        hari</span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-slate-500">Total Gaji Gross (Semua Periode)</span>
                    <span class="font-bold text-slate-800">Rp
                        {{ number_format($cumulativeStats['total_gross']) }}</span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-slate-500">Total Potongan Kasbon (Semua Periode)</span>
                    <span class="font-bold text-red-600">Rp
                        {{ number_format($cumulativeStats['total_kasbon']) }}</span>
                </div>

                <div
                    class="flex justify-between items-center pt-1.5 border-t border-slate-200 font-black text-slate-900">
                    <span class="text-slate-700">TOTAL NET KESELURUHAN (SEMUA PERIODE)</span>
                    <span class="text-primary-700">Rp {{ number_format($cumulativeStats['total_net']) }}</span>
                </div>
            </div>
        @endif --}}

        {{-- Total Net Main Box --}}
        <div class="bg-emerald-600 text-white rounded-xl p-3.5 text-center mb-6 shadow-sm">
            <div class="text-[10px] font-bold uppercase tracking-widest text-emerald-100">DITERIMA PERIODE INI</div>
            <div class="text-2xl font-extrabold mt-0.5">Rp {{ number_format($detail->net_amount) }}</div>
        </div>

        {{-- Signature --}}
        <div
            class="grid grid-cols-2 gap-4 text-center text-[11px] text-slate-500 pt-4 border-t border-dashed border-slate-200">
            <div>
                <p>Penerima,</p>
                <div class="h-10"></div>
                <p class="font-semibold text-slate-800">({{ $detail->worker->name }})</p>
            </div>
            <div>
                <p>Mandor / Admin,</p>
                <div class="h-10"></div>
                <p class="font-semibold text-slate-800">({{ $payroll->generatedBy->name ?? 'BangunRumah' }})</p>
            </div>
        </div>
    </div>

</body>

</html>
