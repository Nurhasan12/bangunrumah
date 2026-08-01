<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekap Absensi Pekerja (A4) — {{ $project->name }}</title>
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

        {{-- Kop Laporan --}}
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
                        ATTENDANCE REPORT
                    </span>
                    <p class="text-[10px] text-slate-400 mt-1 font-mono">Kode:
                        <strong>{{ $project->public_code }}</strong></p>
                    <p class="text-[10px] text-slate-400 font-mono">Tgl: <strong>{{ date('d M Y') }}</strong></p>
                </div>
            </div>
        </div>

        {{-- Document Title --}}
        <div class="text-center bg-emerald-50/70 py-3 rounded-xl border border-emerald-100">
            <h2 class="text-base font-extrabold uppercase text-emerald-950 tracking-wider">LAPORAN REKAP ABSENSI &
                MANPOWER TUKANG</h2>
            <p class="text-[11px] text-emerald-700 font-semibold mt-0.5">Rekap Kehadiran Pekerja, Hari Kerja Efektif, &
                Beban Upah Gross Harian</p>
        </div>

        {{-- Project Metadata --}}
        <div class="grid grid-cols-2 gap-4 bg-white p-4 rounded-xl border border-slate-200 text-xs">
            <div>
                <span class="text-slate-400 font-medium">Nama Proyek:</span>
                <strong class="text-slate-900 ml-1">{{ $project->name }}</strong>
            </div>
            <div class="text-right">
                <span class="text-slate-400 font-medium">Pemilik / Klien:</span>
                <strong class="text-slate-800 ml-1">{{ $project->client_name ?: '—' }}</strong>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-4 gap-3 text-xs">
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-200">
                <span class="text-[9px] font-bold text-slate-400 uppercase block">Total Tim Pekerja</span>
                <span class="text-xs sm:text-sm font-black text-slate-900 mt-0.5 block">{{ $workerStats->count() }}
                    Orang</span>
            </div>
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-200">
                <span class="text-[9px] font-bold text-slate-400 uppercase block">Tgl Absensi Dicatat</span>
                <span class="text-xs sm:text-sm font-black text-slate-900 mt-0.5 block">{{ $totalDaysRecorded }}
                    Hari</span>
            </div>
            <div class="bg-emerald-50/80 p-3 rounded-xl border border-emerald-200">
                <span class="text-[9px] font-bold text-emerald-700 uppercase block">Pekerja Status Aktif</span>
                <span
                    class="text-xs sm:text-sm font-black text-emerald-950 mt-0.5 block">{{ $workerStats->where('is_active', true)->count() }}
                    Orang</span>
            </div>
            <div class="bg-emerald-100/70 p-3 rounded-xl border border-emerald-300">
                <span class="text-[9px] font-bold text-emerald-800 uppercase block">Total Upah Gross</span>
                <span class="text-xs sm:text-sm font-black text-emerald-950 mt-0.5 block">Rp
                    {{ number_format($grandGrossWage) }}</span>
            </div>
        </div>

        {{-- Worker Attendance Table --}}
        <div class="space-y-2">
            <h3 class="text-xs font-extrabold uppercase text-slate-700 tracking-wider">
                Rekapitulasi Kehadiran per Pekerja Konstruksi
            </h3>

            <div class="overflow-x-auto rounded-xl border border-slate-300">
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-white font-bold uppercase text-[9px] tracking-wider">
                            <th class="p-2.5 border-b border-slate-700 w-7 text-center">No</th>
                            <th class="p-2.5 border-b border-slate-700">Nama Pekerja & Jabatan</th>
                            <th class="p-2.5 border-b border-slate-700 text-right">Tarif Harian</th>
                            <th class="p-2.5 border-b border-slate-700 text-center">Hadir (Full)</th>
                            <th class="p-2.5 border-b border-slate-700 text-center">½ Hari</th>
                            <th class="p-2.5 border-b border-slate-700 text-center">Izin/Alpa</th>
                            <th class="p-2.5 border-b border-slate-700 text-center">Total Hari</th>
                            <th class="p-2.5 border-b border-slate-700 text-right">Gross Upah (Rp)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 font-medium">
                        @forelse ($workerStats as $idx => $st)
                            <tr class="hover:bg-slate-50">
                                <td class="p-2.5 text-center text-slate-400 font-mono">{{ $idx + 1 }}</td>
                                <td class="p-2.5">
                                    <div class="font-bold text-slate-900">{{ $st['worker']->name }}</div>
                                    <div class="text-[9px] text-slate-400 font-normal">
                                        {{ $st['worker']->jabatanLabel() }}</div>
                                </td>
                                <td class="p-2.5 text-right font-semibold text-slate-700">
                                    Rp {{ number_format($st['daily_rate']) }}
                                </td>
                                <td class="p-2.5 text-center font-bold text-emerald-700">
                                    {{ $st['hadir'] }}
                                </td>
                                <td class="p-2.5 text-center text-amber-700">
                                    {{ $st['setengah'] }}
                                </td>
                                <td class="p-2.5 text-center text-slate-400">
                                    {{ $st['izin'] + $st['alpa'] }}
                                </td>
                                <td class="p-2.5 text-center font-black text-slate-900 bg-slate-50">
                                    {{ $st['total_work_days'] }} Hari
                                </td>
                                <td class="p-2.5 text-right font-extrabold text-emerald-900">
                                    Rp {{ number_format($st['gross_wage']) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-6 text-center text-slate-400 italic">Belum ada data pekerja
                                    terdaftar di proyek ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($workerStats->isNotEmpty())
                        <tfoot>
                            <tr class="bg-emerald-50 text-emerald-950 font-black border-t-2 border-emerald-200">
                                <td colspan="7" class="p-3 text-right uppercase">TOTAL ESTIMASI BEBAN UPAH ABSENSI:
                                </td>
                                <td class="p-3 text-right text-emerald-950 font-black text-sm">Rp
                                    {{ number_format($grandGrossWage) }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

        {{-- Signatures --}}
        <div class="page-break-avoid pt-8 border-t-2 border-slate-200 grid grid-cols-2 gap-8 text-center text-xs">
            <div>
                <p class="text-slate-400 font-semibold mb-16">Mandor Lapangan / Pengawas Absensi:</p>
                <div class="border-t border-slate-400 pt-1.5 font-bold text-slate-900">( ______________________ )</div>
                <p class="text-[10px] text-slate-400">Tim Pengawas Lapangan</p>
            </div>
            <div>
                <p class="text-slate-400 font-semibold mb-16">Diperiksa Oleh Klien / Owner:</p>
                <div class="border-t border-slate-400 pt-1.5 font-bold text-slate-900">
                    {{ $project->client_name ?: '( ______________________ )' }}</div>
                <p class="text-[10px] text-slate-400">Klien Pemilik Bangunan</p>
            </div>
        </div>

    </div>

</body>

</html>
