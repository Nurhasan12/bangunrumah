<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji — {{ $detail->worker->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
        }
    </style>
</head>
<body class="bg-slate-100 p-6 antialiased font-sans text-slate-800">

    <div class="no-print max-w-md mx-auto mb-4 flex justify-between items-center">
        <a href="{{ route('admin.projects.show', [$project, 'tab' => 'payroll']) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-700 flex items-center gap-1">
            ← Kembali ke Payroll
        </a>
        <button onclick="window.print()" class="bg-primary-600 hover:bg-primary-700 text-white font-semibold text-xs px-4 py-2 rounded-xl shadow-sm transition-all flex items-center gap-1">
            🖨️ Cetak Slip Gaji
        </button>
    </div>

    <div class="max-w-md mx-auto bg-white rounded-2xl border border-slate-200 shadow-md p-6">
        {{-- Header --}}
        <div class="border-b border-slate-200 pb-4 mb-4 text-center">
            <h1 class="text-lg font-bold text-slate-800 tracking-tight">SiMandor</h1>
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
                    {{ $payroll->period_start->format('d M Y') }} — {{ $payroll->period_end->format('d M Y') }}
                </span>
            </div>
        </div>

        {{-- Upah Details --}}
        <div class="space-y-2.5 text-xs mb-5">
            <div class="font-bold text-slate-700 uppercase tracking-wider text-[10px] pb-1 border-b border-slate-100">Rincian Pendapatan</div>

            <div class="flex justify-between items-center">
                <span class="text-slate-600">Hari Hadir Efektif</span>
                <span class="font-medium text-slate-800">{{ $detail->total_hari_hadir }} hari</span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-slate-600">Tarif Upah / Hari</span>
                <span class="font-medium text-slate-800">Rp {{ number_format($detail->daily_rate) }}</span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-slate-600">Total Upah Harian</span>
                <span class="font-semibold text-slate-800">Rp {{ number_format($detail->total_hari_hadir * $detail->daily_rate) }}</span>
            </div>

            @if($detail->overtime_amount > 0)
            <div class="flex justify-between items-center">
                <span class="text-slate-600">Upah Lembur</span>
                <span class="font-semibold text-slate-800">Rp {{ number_format($detail->overtime_amount) }}</span>
            </div>
            @endif

            <div class="flex justify-between items-center pt-2 border-t border-slate-100 font-bold">
                <span class="text-slate-700">Total Gross (Kotor)</span>
                <span class="text-slate-900">Rp {{ number_format($detail->gross_amount) }}</span>
            </div>

            @if($detail->kasbon_deduction > 0)
            <div class="font-bold text-slate-700 uppercase tracking-wider text-[10px] pt-3 pb-1 border-b border-slate-100">Potongan</div>
            <div class="flex justify-between items-center text-red-600">
                <span>Potongan Kasbon</span>
                <span class="font-semibold">- Rp {{ number_format($detail->kasbon_deduction) }}</span>
            </div>
            @endif
        </div>

        {{-- Total Net --}}
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-center mb-6">
            <div class="text-[10px] font-bold uppercase tracking-widest text-emerald-600">TOTAL DITERIMA (NET)</div>
            <div class="text-2xl font-extrabold text-emerald-700 mt-0.5">Rp {{ number_format($detail->net_amount) }}</div>
        </div>

        {{-- Signature --}}
        <div class="grid grid-cols-2 gap-4 text-center text-[11px] text-slate-500 pt-4 border-t border-dashed border-slate-200">
            <div>
                <p>Penerima,</p>
                <div class="h-12"></div>
                <p class="font-semibold text-slate-800">({{ $detail->worker->name }})</p>
            </div>
            <div>
                <p>Mandor / Admin,</p>
                <div class="h-12"></div>
                <p class="font-semibold text-slate-800">({{ $payroll->generatedBy->name ?? 'SiMandor' }})</p>
            </div>
        </div>
    </div>

</body>
</html>
