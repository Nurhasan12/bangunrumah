<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Evaluasi Finansial & Kasflow (A4) — {{ $project->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 15mm 15mm 15mm;
        }

        @media print {
            body {
                background-color: white !important;
                color: #0f172a !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                padding: 0 !important;
            }

            .no-print {
                display: none !important;
            }

            .page-break-avoid {
                break-inside: avoid !important;
            }

            .a4-container {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
            }
        }
    </style>
</head>

<body class="bg-slate-100 p-4 sm:p-8 antialiased font-sans text-slate-800">

    {{-- Action Bar --}}
    <div class="no-print max-w-[210mm] mx-auto mb-6 flex justify-between items-center">
        <a href="{{ route('admin.projects.show', [$project, 'tab' => 'laporan']) }}"
            class="text-xs font-bold text-slate-600 hover:text-slate-900 flex items-center gap-1.5 bg-white px-4 py-2.5 rounded-xl border border-slate-200 shadow-sm transition-all">
            ← Kembali ke Tab Laporan
        </a>
        <button onclick="window.print()"
            class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-6 py-2.5 rounded-xl shadow-md transition-all flex items-center gap-2">
            🖨️ Cetak / Simpan sebagai PDF (A4)
        </button>
    </div>

    {{-- A4 Printable Document Container --}}
    <div
        class="a4-container max-w-[210mm] mx-auto bg-white rounded-2xl border border-slate-200 shadow-2xl p-8 sm:p-10 space-y-6">

        {{-- Kop Laporan Soft Green --}}
        <div class="border-b-2 border-emerald-600 pb-5">
            <div class="flex justify-between items-start">
                <div class="flex items-center gap-3">
                    <div
                        class="w-12 h-12 rounded-xl bg-white flex items-center justify-center shadow-sm overflow-hidden p-1 border border-slate-200 shrink-0">
                        <img src="{{ asset('logo.png') }}" alt="Logo bangunrumah.biz.id"
                            class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="text-lg font-black tracking-tight text-slate-900">bangunrumah<span
                                class="text-emerald-600">.biz.id</span></h1>
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Jasa Konstruksi,
                            Renovasi & Layanan Bangunan</p>
                        <p class="text-[10px] text-slate-400 font-medium">Jabodetabek & Bandung • Telp/WA: +62
                            812-3456-7890 • Email: info@bangunrumah.biz.id</p>
                    </div>
                </div>
                <div class="text-right">
                    <span
                        class="inline-block px-3 py-1 bg-emerald-50 text-emerald-700 text-[10px] font-extrabold rounded-md border border-emerald-200 uppercase tracking-wider">
                        EVALUATION REPORT
                    </span>
                    <p class="text-[10px] text-slate-400 mt-1 font-mono">Kode:
                        <strong>{{ $project->public_code }}</strong></p>
                    <p class="text-[10px] text-slate-400 font-mono">Tgl Cetak: <strong>{{ date('d M Y') }}</strong></p>
                </div>
            </div>
        </div>

        {{-- Document Title --}}
        <div class="text-center bg-emerald-50/80 py-3 rounded-xl border border-emerald-100">
            <h2 class="text-base font-extrabold uppercase text-emerald-950 tracking-wider">LAPORAN EVALUASI ANGGARAN &
                REALISASI KEUANGAN PROYEK</h2>
            <p class="text-[11px] text-emerald-700 font-semibold mt-0.5">Ringkasan Anggaran, Pencairan Dana, Realisasi
                Penggunaan & Prive Pemilik</p>
        </div>

        {{-- Project Metadata Box --}}
        <div class="grid grid-cols-2 gap-4 bg-slate-50/60 p-4 rounded-xl border border-slate-200 text-xs">
            <div class="space-y-1.5">
                <div class="flex justify-between">
                    <span class="text-slate-400 font-medium">Nama Proyek:</span>
                    <strong class="text-slate-900">{{ $project->name }}</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400 font-medium">Pemilik / Klien:</span>
                    <strong class="text-slate-800">{{ $project->client_name ?: '—' }}</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400 font-medium">Lokasi Proyek:</span>
                    <span class="font-semibold text-slate-700">{{ $project->location ?: '—' }}</span>
                </div>
            </div>
            <div class="space-y-1.5 border-l border-slate-200 pl-4">
                <div class="flex justify-between">
                    <span class="text-slate-400 font-medium">Status Proyek:</span>
                    <span class="font-bold uppercase text-emerald-700">{{ $project->statusLabel() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400 font-medium">Progress Fisik Rata-rata:</span>
                    <strong class="text-emerald-700">{{ $stats['overall_progress'] }}%</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400 font-medium">Sisa Kas Tangan Proyek:</span>
                    <strong class="{{ $stats['sisa_kas'] >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                        Rp {{ number_format($stats['sisa_kas']) }}
                    </strong>
                </div>
            </div>
        </div>

        {{-- SEKSI 1: RINGKASAN ANGGARAN VS REALISASI DANA TERPAKAI --}}
        <div class="space-y-3">
            <h3
                class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2 border-b border-slate-200 pb-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 inline-block"></span>
                1. RINGKASAN ANGGARAN (RAB) VS DANA TERPAKAI (REALISASI)
            </h3>

            <div class="overflow-x-auto border border-slate-200 rounded-xl">
                <table class="w-full text-xs">
                    <thead>
                        <tr
                            class="bg-slate-100 text-slate-700 font-bold border-b border-slate-200 uppercase text-[10px]">
                            <th class="text-left py-2.5 px-3">Komponen Alokasi</th>
                            <th class="text-right py-2.5 px-3">Anggaran Rencana (RAB)</th>
                            <th class="text-right py-2.5 px-3">Dana Terpakai (Realisasi)</th>
                            <th class="text-right py-2.5 px-3">Sisa Budget (Selisih)</th>
                            <th class="text-center py-2.5 px-3">% Terpakai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        <tr>
                            <td class="py-2.5 px-3 font-semibold text-slate-800">
                                🛠️ Biaya Jasa / Upah Pekerja
                            </td>
                            <td class="py-2.5 px-3 text-right font-semibold text-slate-800">
                                Rp {{ number_format($stats['budget_jasa']) }}
                            </td>
                            <td class="py-2.5 px-3 text-right font-bold text-amber-700">
                                Rp {{ number_format($stats['terpakai_jasa']) }}
                            </td>
                            <td
                                class="py-2.5 px-3 text-right font-bold {{ $stats['sisa_budget_jasa'] >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                Rp {{ number_format($stats['sisa_budget_jasa']) }}
                            </td>
                            <td class="py-2.5 px-3 text-center font-bold text-slate-600">
                                @php $pctJasa = $stats['budget_jasa'] > 0 ? round(($stats['terpakai_jasa'] / $stats['budget_jasa']) * 100, 1) : 0; @endphp
                                {{ $pctJasa }}%
                            </td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-3 font-semibold text-slate-800">
                                📦 Biaya Bahan Material
                            </td>
                            <td class="py-2.5 px-3 text-right font-semibold text-slate-800">
                                Rp {{ number_format($stats['budget_bahan']) }}
                            </td>
                            <td class="py-2.5 px-3 text-right font-bold text-amber-700">
                                Rp {{ number_format($stats['terpakai_bahan']) }}
                            </td>
                            <td
                                class="py-2.5 px-3 text-right font-bold {{ $stats['sisa_budget_bahan'] >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                Rp {{ number_format($stats['sisa_budget_bahan']) }}
                            </td>
                            <td class="py-2.5 px-3 text-center font-bold text-slate-600">
                                @php $pctBahan = $stats['budget_bahan'] > 0 ? round(($stats['terpakai_bahan'] / $stats['budget_bahan']) * 100, 1) : 0; @endphp
                                {{ $pctBahan }}%
                            </td>
                        </tr>
                        <tr class="bg-emerald-50/60 font-black text-slate-900 border-t-2 border-emerald-200">
                            <td class="py-3 px-3">
                                TOTAL ANGGARAN PROYEK
                            </td>
                            <td class="py-3 px-3 text-right text-slate-900">
                                Rp {{ number_format($stats['budget_total']) }}
                            </td>
                            <td class="py-3 px-3 text-right text-amber-800">
                                Rp {{ number_format($stats['total_terpakai']) }}
                            </td>
                            <td
                                class="py-3 px-3 text-right {{ $stats['sisa_budget_total'] >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                Rp {{ number_format($stats['sisa_budget_total']) }}
                            </td>
                            <td class="py-3 px-3 text-center text-emerald-800">
                                @php $pctTotal = $stats['budget_total'] > 0 ? round(($stats['total_terpakai'] / $stats['budget_total']) * 100, 1) : 0; @endphp
                                {{ $pctTotal }}%
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- SEKSI 2: RIWAYAT PENCAIRAN DANA KLIEN (TERMIN) --}}
        <div class="space-y-3 page-break-avoid">
            <div class="flex justify-between items-center border-b border-slate-200 pb-1.5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-teal-600 inline-block"></span>
                    2. RIWAYAT PENCAIRAN DANA / TERMIN DITERIMA DARI KLIEN
                </h3>
                <span
                    class="text-xs font-extrabold text-teal-700 bg-teal-50 px-2.5 py-0.5 rounded-full border border-teal-200">
                    Total Cair: Rp {{ number_format($stats['total_cair']) }}
                </span>
            </div>

            @if ($disbursements->isEmpty())
                <div
                    class="p-4 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200 text-xs text-slate-400">
                    Belum ada catatan pencairan dana yang diterima dari klien.
                </div>
            @else
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-xs">
                        <thead>
                            <tr
                                class="bg-slate-100 text-slate-700 font-bold border-b border-slate-200 uppercase text-[10px]">
                                <th class="text-center py-2 px-3 w-10">No</th>
                                <th class="text-left py-2 px-3 min-w-[100px]">Tgl Pencairan</th>
                                <th class="text-left py-2 px-3">Keterangan / Termin</th>
                                <th class="text-center py-2 px-3">Peruntukan Alokasi</th>
                                <th class="text-right py-2 px-3">Nominal (Rp)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($disbursements as $idx => $d)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-2 px-3 text-center text-slate-400 font-bold">{{ $idx + 1 }}</td>
                                    <td class="py-2 px-3 font-semibold text-slate-800">
                                        {{ \Carbon\Carbon::parse($d->disbursement_date)->format('d M Y') }}
                                    </td>
                                    <td class="py-2 px-3 text-slate-700">
                                        <div class="font-bold text-slate-900">
                                            {{ $d->description ?: 'Pencairan Dana Proyek' }}</div>
                                        @if ($d->notes)
                                            <div class="text-[10px] text-slate-400 font-normal">{{ $d->notes }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2 px-3 text-center">
                                        <span
                                            class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase rounded-md border
                                            {{ $d->target_type === 'jasa'
                                                ? 'bg-indigo-50 text-indigo-700 border-indigo-200'
                                                : ($d->target_type === 'bahan'
                                                    ? 'bg-amber-50 text-amber-700 border-amber-200'
                                                    : 'bg-slate-100 text-slate-700 border-slate-200') }}">
                                            {{ ucfirst($d->target_type) }}
                                        </span>
                                    </td>
                                    <td class="py-2 px-3 text-right font-bold text-emerald-700">
                                        Rp {{ number_format($d->amount) }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="bg-teal-50/70 font-black text-slate-900 border-t-2 border-teal-200">
                                <td colspan="4" class="py-2.5 px-3 text-right text-teal-900">
                                    TOTAL DANACAIR MASUK (KLIEN):
                                </td>
                                <td class="py-2.5 px-3 text-right text-teal-800 text-sm">
                                    Rp {{ number_format($stats['total_cair']) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- SEKSI 3: RIWAYAT PRIVE / PENARIKAN PEMILIK (MANDOR) --}}
        <div class="space-y-3 page-break-avoid">
            <div class="flex justify-between items-center border-b border-slate-200 pb-1.5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-600 inline-block"></span>
                    3. RIWAYAT PRIVE & PENARIKAN PEMILIK / MANDOR
                </h3>
                <span
                    class="text-xs font-extrabold text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-full border border-indigo-200">
                    Total Prive: Rp {{ number_format($stats['total_prive']) }}
                </span>
            </div>

            @if ($mandorWithdrawals->isEmpty())
                <div
                    class="p-4 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200 text-xs text-slate-400">
                    Belum ada riwayat penarikan prive / kas pemilik pada proyek ini.
                </div>
            @else
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                    <table class="w-full text-xs">
                        <thead>
                            <tr
                                class="bg-slate-100 text-slate-700 font-bold border-b border-slate-200 uppercase text-[10px]">
                                <th class="text-center py-2 px-3 w-10">No</th>
                                <th class="text-left py-2 px-3 min-w-[100px]">Tgl Penarikan</th>
                                <th class="text-left py-2 px-3">Ditarik Oleh / Penerima</th>
                                <th class="text-left py-2 px-3">Keperluan / Keterangan</th>
                                <th class="text-center py-2 px-3">Sumber Fund</th>
                                <th class="text-right py-2 px-3">Nominal (Rp)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($mandorWithdrawals as $idx => $w)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-2 px-3 text-center text-slate-400 font-bold">{{ $idx + 1 }}
                                    </td>
                                    <td class="py-2 px-3 font-semibold text-slate-800">
                                        {{ \Carbon\Carbon::parse($w->date)->format('d M Y') }}
                                    </td>
                                    <td class="py-2 px-3 font-bold text-slate-900">
                                        {{ $w->recordedBy ? $w->recordedBy->name : ($w->user ? $w->user->name : 'Pemilik / Mandor') }}
                                    </td>
                                    <td class="py-2 px-3 text-slate-700">
                                        {{ $w->notes ?: 'Penarikan Prive Pemilik' }}
                                    </td>
                                    <td class="py-2 px-3 text-center">
                                        <span
                                            class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase rounded-md border
                                            {{ $w->fund_source === 'jasa'
                                                ? 'bg-indigo-50 text-indigo-700 border-indigo-200'
                                                : ($w->fund_source === 'bahan'
                                                    ? 'bg-amber-50 text-amber-700 border-amber-200'
                                                    : 'bg-slate-100 text-slate-700 border-slate-200') }}">
                                            {{ ucfirst($w->fund_source) }}
                                        </span>
                                    </td>
                                    <td class="py-2 px-3 text-right font-bold text-indigo-700">
                                        Rp {{ number_format($w->amount) }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="bg-indigo-50/70 font-black text-slate-900 border-t-2 border-indigo-200">
                                <td colspan="5" class="py-2.5 px-3 text-right text-indigo-900">
                                    TOTAL PRIVE / PENARIKAN PEMILIK:
                                </td>
                                <td class="py-2.5 px-3 text-right text-indigo-800 text-sm">
                                    Rp {{ number_format($stats['total_prive']) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- SEKSI 4: RINGKASAN REKAPITULASI KAS & POSISI AKHIR --}}
        <div class="space-y-3 page-break-avoid">
            <h3
                class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2 border-b border-slate-200 pb-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-slate-800 inline-block"></span>
                4. REKAPITULASI CASHFLOW & POSISI DANA AKHIR PROYEK
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div class="bg-teal-50/60 border border-teal-200 rounded-xl p-3.5 space-y-1 text-center">
                    <span class="text-[10px] font-extrabold text-teal-800 uppercase tracking-wider block">Total Dana
                        Cair (A)</span>
                    <span class="text-base font-black text-teal-900 block">Rp
                        {{ number_format($stats['total_cair']) }}</span>
                    <span class="text-[10px] text-teal-700 font-medium">Uang masuk diterima dari klien</span>
                </div>
                <div class="bg-rose-50/60 border border-rose-200 rounded-xl p-3.5 space-y-1 text-center">
                    <span class="text-[10px] font-extrabold text-rose-800 uppercase tracking-wider block">Total
                        Pengeluaran Real (B)</span>
                    <span class="text-base font-black text-rose-900 block">Rp
                        {{ number_format($stats['total_pengeluaran']) }}</span>
                    <span class="text-[10px] text-rose-700 font-medium">Biaya bahan + upah + prive</span>
                </div>
                <div
                    class="{{ $stats['sisa_kas'] >= 0 ? 'bg-emerald-50 border-emerald-300' : 'bg-rose-100 border-rose-300' }} border rounded-xl p-3.5 space-y-1 text-center">
                    <span
                        class="text-[10px] font-extrabold {{ $stats['sisa_kas'] >= 0 ? 'text-emerald-800' : 'text-rose-800' }} uppercase tracking-wider block">Sisa
                        Kas Tangan (A - B)</span>
                    <span
                        class="text-base font-black {{ $stats['sisa_kas'] >= 0 ? 'text-emerald-900' : 'text-rose-900' }} block">
                        Rp {{ number_format($stats['sisa_kas']) }}
                    </span>
                    <span
                        class="text-[10px] {{ $stats['sisa_kas'] >= 0 ? 'text-emerald-700' : 'text-rose-700' }} font-medium">
                        {{ $stats['sisa_kas'] >= 0 ? 'Ketersediaan dana fisik di tangan' : 'Defisit dana kas fisik' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Signatures Section --}}
        <div class="pt-8 mt-6 border-t border-slate-200 grid grid-cols-3 gap-4 text-center text-xs page-break-avoid">
            <div>
                <p class="text-slate-400 font-medium mb-12">Disiapkan Oleh,</p>
                <p class="font-extrabold text-slate-800 border-b border-slate-300 pb-1 inline-block min-w-[140px]">
                    {{ auth()->user()?->name ?? 'Admin Proyek' }}
                </p>
                <p class="text-[10px] text-slate-400 mt-1">Administrator / Staff Finance</p>
            </div>
            <div>
                <p class="text-slate-400 font-medium mb-12">Disetujui Oleh,</p>
                <p class="font-extrabold text-slate-800 border-b border-slate-300 pb-1 inline-block min-w-[140px]">
                    {{ $project->client_name ?: 'Klien / Pemilik Proyek' }}
                </p>
                <p class="text-[10px] text-slate-400 mt-1">Pemilik / Klien Proyek</p>
            </div>
            <div>
                <p class="text-slate-400 font-medium mb-12">Penanggung Jawab Lapangan,</p>
                <p class="font-extrabold text-slate-800 border-b border-slate-300 pb-1 inline-block min-w-[140px]">
                    {{ $project->mandors->first()?->name ?: 'Mandor Utama' }}
                </p>
                <p class="text-[10px] text-slate-400 mt-1">Mandor / Pemilik Usaha</p>
            </div>
        </div>

    </div>

</body>

</html>
