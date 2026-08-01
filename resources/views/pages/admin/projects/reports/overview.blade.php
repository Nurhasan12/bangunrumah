<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Overview & Keuangan (A4) — {{ $project->name }}</title>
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
                        EXECUTIVE REPORT
                    </span>
                    <p class="text-[10px] text-slate-400 mt-1 font-mono">Kode:
                        <strong>{{ $project->public_code }}</strong></p>
                    <p class="text-[10px] text-slate-400 font-mono">Tgl: <strong>{{ date('d M Y') }}</strong></p>
                </div>
            </div>
        </div>

        {{-- Document Title --}}
        <div class="text-center bg-emerald-50/70 py-3 rounded-xl border border-emerald-100">
            <h2 class="text-base font-extrabold uppercase text-emerald-950 tracking-wider">LAPORAN OVERVIEW &
                REKAPITULASI KEUANGAN PROYEK</h2>
            <p class="text-[11px] text-emerald-700 font-semibold mt-0.5">Format Standar A4 — Dokumen Resmi Laporan
                Kemajuan Proyek</p>
        </div>

        {{-- Project Metadata Box --}}
        <div class="grid grid-cols-2 gap-4 bg-white p-4 rounded-xl border border-slate-200 text-xs">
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
            <div class="space-y-1.5 border-l border-slate-100 pl-4">
                <div class="flex justify-between">
                    <span class="text-slate-400 font-medium">Status Proyek:</span>
                    <span class="font-extrabold uppercase text-emerald-700">{{ $project->statusLabel() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400 font-medium">Tgl Mulai:</span>
                    <span
                        class="font-semibold text-slate-700">{{ $project->start_date ? $project->start_date->format('d M Y') : '—' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400 font-medium">Target Selesai:</span>
                    <span
                        class="font-semibold text-slate-700">{{ $project->target_end_date ? $project->target_end_date->format('d M Y') : '—' }}</span>
                </div>
            </div>
        </div>

        {{-- Summary Cards (4 Columns) --}}
        <div class="grid grid-cols-4 gap-3 text-xs">
            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                <span class="text-[9px] font-extrabold text-slate-400 uppercase tracking-wider block">Total Budget
                    RAB</span>
                <span class="text-xs sm:text-sm font-black text-slate-900 mt-1 block">Rp
                    {{ number_format($stats['total_estimate']) }}</span>
            </div>
            <div class="bg-emerald-50/80 p-3.5 rounded-xl border border-emerald-200">
                <span class="text-[9px] font-extrabold text-emerald-700 uppercase tracking-wider block">Realisasi
                    Jasa</span>
                <span class="text-xs sm:text-sm font-black text-emerald-950 mt-1 block">Rp
                    {{ number_format($stats['jasa_terpakai']) }}</span>
            </div>
            <div class="bg-amber-50/80 p-3.5 rounded-xl border border-amber-200">
                <span class="text-[9px] font-extrabold text-amber-700 uppercase tracking-wider block">Realisasi
                    Bahan</span>
                <span class="text-xs sm:text-sm font-black text-amber-950 mt-1 block">Rp
                    {{ number_format($stats['bahan_terpakai']) }}</span>
            </div>
            <div class="bg-emerald-100/70 p-3.5 rounded-xl border border-emerald-300">
                <span class="text-[9px] font-extrabold text-emerald-800 uppercase tracking-wider block">Progres
                    Fisik</span>
                <span class="text-xs sm:text-sm font-black text-emerald-950 mt-1 block">{{ $stats['progress'] }}%
                    Selesai</span>
            </div>
        </div>

        {{-- Financial Comparison Table --}}
        <div class="space-y-2">
            <h3
                class="text-xs font-extrabold uppercase text-slate-700 tracking-wider flex items-center justify-between">
                <span>1. Alokasi Biaya & Selisih Varian Anggaran</span>
                <span class="text-[10px] text-slate-400 font-normal">Mata Uang: IDR (Rupiah)</span>
            </h3>

            <div class="overflow-x-auto rounded-xl border border-slate-300">
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-white font-bold uppercase text-[9px] tracking-wider">
                            <th class="p-2.5 border-b border-slate-700">Komponen Anggaran</th>
                            <th class="p-2.5 border-b border-slate-700 text-right">Plafon Budget (RAB)</th>
                            <th class="p-2.5 border-b border-slate-700 text-right">Realisasi Terpakai</th>
                            <th class="p-2.5 border-b border-slate-700 text-right">Sisa Alokasi</th>
                            <th class="p-2.5 border-b border-slate-700 text-center">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 font-medium">
                        <tr>
                            <td class="p-2.5 font-bold text-slate-900">Upah Pekerjaan Jasa & Tenaga Kerja</td>
                            <td class="p-2.5 text-right">Rp {{ number_format($stats['budget_jasa']) }}</td>
                            <td class="p-2.5 text-right text-emerald-700 font-semibold">Rp
                                {{ number_format($stats['jasa_terpakai']) }}</td>
                            <td
                                class="p-2.5 text-right font-bold {{ $stats['sisa_jasa'] >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                Rp {{ number_format($stats['sisa_jasa']) }}
                            </td>
                            <td class="p-2.5 text-center font-bold">
                                {{ $stats['budget_jasa'] > 0 ? round(($stats['jasa_terpakai'] / $stats['budget_jasa']) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                        <tr class="bg-slate-50/50">
                            <td class="p-2.5 font-bold text-slate-900">Belanja & Pembelian Bahan Material</td>
                            <td class="p-2.5 text-right">Rp {{ number_format($stats['budget_bahan']) }}</td>
                            <td class="p-2.5 text-right text-amber-700 font-semibold">Rp
                                {{ number_format($stats['bahan_terpakai']) }}</td>
                            <td
                                class="p-2.5 text-right font-bold {{ $stats['sisa_bahan'] >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                Rp {{ number_format($stats['sisa_bahan']) }}
                            </td>
                            <td class="p-2.5 text-center font-bold">
                                {{ $stats['budget_bahan'] > 0 ? round(($stats['bahan_terpakai'] / $stats['budget_bahan']) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="bg-emerald-50 text-emerald-950 font-black border-t-2 border-emerald-200">
                            <td class="p-2.5">TOTAL BIAYA PROYEK</td>
                            <td class="p-2.5 text-right">Rp {{ number_format($stats['total_estimate']) }}</td>
                            <td class="p-2.5 text-right text-emerald-900">Rp
                                {{ number_format($stats['total_terpakai']) }}</td>
                            <td class="p-2.5 text-right text-emerald-800">Rp {{ number_format($stats['sisa_total']) }}
                            </td>
                            <td class="p-2.5 text-center">
                                {{ $stats['total_estimate'] > 0 ? round(($stats['total_terpakai'] / $stats['total_estimate']) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Table 2: Cashflow & Hand Cash Summary --}}
        <div class="space-y-2">
            <h3 class="text-xs font-extrabold uppercase text-slate-700 tracking-wider">
                2. Status Arus Kas & Dana Termin Lapangan
            </h3>
            <div class="bg-slate-800 text-white rounded-xl p-4 grid grid-cols-3 gap-4 border border-slate-700">
                <div>
                    <span class="text-[9px] uppercase font-bold text-emerald-300 block">Dana Termin Masuk (Klien)</span>
                    <span class="text-sm font-extrabold text-emerald-400 mt-0.5 block">Rp
                        {{ number_format($stats['total_cair']) }}</span>
                </div>
                <div>
                    <span class="text-[9px] uppercase font-bold text-slate-400 block">Total Pengeluaran Fisik</span>
                    <span class="text-sm font-extrabold text-amber-300 mt-0.5 block">Rp
                        {{ number_format($stats['total_pengeluaran']) }}</span>
                </div>
                <div>
                    <span class="text-[9px] uppercase font-bold text-slate-400 block">Saldo Kas Tangan Aktif</span>
                    <span class="text-sm font-extrabold text-white mt-0.5 block">Rp
                        {{ number_format($stats['sisa_kas']) }}</span>
                </div>
            </div>
        </div>

        {{-- Official Signatures --}}
        <div class="page-break-avoid pt-8 border-t-2 border-slate-200 grid grid-cols-2 gap-8 text-center text-xs">
            <div>
                <p class="text-slate-400 font-semibold mb-16">Dibuat & Diserahkan Oleh (Mandor / Penanggung Jawab):</p>
                <div class="border-t border-slate-400 pt-1.5 font-bold text-slate-900">
                    {{ auth()->user()->name ?? 'Penanggung Jawab Proyek' }}
                </div>
                <p class="text-[10px] text-slate-400">Tim Manajemen Pelaksana</p>
            </div>
            <div>
                <p class="text-slate-400 font-semibold mb-16">Disetujui & Diterima Oleh (Pemilik / Klien):</p>
                <div class="border-t border-slate-400 pt-1.5 font-bold text-slate-900">
                    {{ $project->client_name ?: '( ______________________ )' }}
                </div>
                <p class="text-[10px] text-slate-400">Klien Pemilik Bangunan</p>
            </div>
        </div>

    </div>

</body>

</html>
