<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pencairan Dana & Termin (A4) — {{ $project->name }}</title>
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
            class="bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs px-6 py-2.5 rounded-xl shadow-md transition-all flex items-center gap-2">
            🖨️ Cetak / Simpan sebagai PDF (A4)
        </button>
    </div>

    {{-- A4 Printable Document Container --}}
    <div
        class="a4-container max-w-[210mm] mx-auto bg-white rounded-2xl border border-slate-200 shadow-2xl p-8 sm:p-10 space-y-6">

        {{-- Kop Laporan Soft Accent --}}
        <div class="border-b-2 border-teal-600 pb-5">
            <div class="flex justify-between items-start">
                <div class="flex items-center gap-3">
                    <div
                        class="w-12 h-12 rounded-xl bg-white flex items-center justify-center shadow-sm overflow-hidden p-1 border border-slate-200 shrink-0">
                        <img src="{{ asset('logo.png') }}" alt="Logo bangunrumah.biz.id"
                            class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="text-lg font-black tracking-tight text-slate-900">bangunrumah<span
                                class="text-teal-600">.biz.id</span></h1>
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Jasa Konstruksi,
                            Renovasi & Layanan Bangunan</p>
                        <p class="text-[10px] text-slate-400 font-medium">Jabodetabek & Bandung • Telp/WA: +62
                            812-3456-7890 • Email: info@bangunrumah.biz.id</p>
                    </div>
                </div>
                <div class="text-right">
                    <span
                        class="inline-block px-3 py-1 bg-teal-50 text-teal-700 text-[10px] font-extrabold rounded-md border border-teal-200 uppercase tracking-wider">
                        DISBURSEMENT REPORT
                    </span>
                    <p class="text-[10px] text-slate-400 mt-1 font-mono">Kode:
                        <strong>{{ $project->public_code }}</strong></p>
                    <p class="text-[10px] text-slate-400 font-mono">Tgl: <strong>{{ date('d M Y') }}</strong></p>
                </div>
            </div>
        </div>

        {{-- Document Title --}}
        <div class="text-center bg-teal-50/60 py-3 rounded-xl border border-teal-100">
            <h2 class="text-base font-extrabold uppercase text-teal-950 tracking-wider">LAPORAN PENCAIRAN DANA & TERMIN
                KLIEN</h2>
            <p class="text-[11px] text-teal-700 font-semibold mt-0.5">Catatan Pembayaran Masuk dari Klien, Target
                Alokasi, & Arus Kas Lapangan</p>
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

        {{-- Soft Summary Cards --}}
        <div class="grid grid-cols-3 gap-4 text-xs">
            <div class="bg-teal-50/80 p-4 rounded-xl border border-teal-200">
                <span class="text-[10px] uppercase font-bold text-teal-700 block">Total Dana Termin Cair</span>
                <span class="text-sm sm:text-base font-black text-teal-950 mt-0.5 block">Rp
                    {{ number_format($totalCair) }}</span>
            </div>
            <div class="bg-amber-50/80 p-4 rounded-xl border border-amber-200">
                <span class="text-[10px] uppercase font-bold text-amber-700 block">Total Pengeluaran Fisik</span>
                <span class="text-sm sm:text-base font-black text-amber-950 mt-0.5 block">Rp
                    {{ number_format($totalPengeluaran) }}</span>
            </div>
            <div class="bg-slate-100 p-4 rounded-xl border border-slate-300">
                <span class="text-[10px] uppercase font-bold text-slate-600 block">Saldo Kas Tangan Aktif</span>
                <span class="text-sm sm:text-base font-black text-slate-900 mt-0.5 block">Rp
                    {{ number_format($sisaKas) }}</span>
            </div>
        </div>

        {{-- Disbursements Log Table --}}
        <div class="space-y-2">
            <h3 class="text-xs font-extrabold uppercase text-slate-700 tracking-wider">
                1. Riwayat Pencairan Dana Termin Klien
            </h3>

            <div class="overflow-x-auto rounded-xl border border-slate-300">
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-100 text-slate-800 font-bold uppercase text-[9px] border-b border-slate-300">
                            <th class="p-2.5 border-b w-7 text-center">No</th>
                            <th class="p-2.5 border-b">Tanggal Cair</th>
                            <th class="p-2.5 border-b">Keterangan / Judul</th>
                            <th class="p-2.5 border-b text-center">Target Alokasi</th>
                            <th class="p-2.5 border-b text-right">Jumlah Pencairan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 font-medium">
                        @forelse ($disbursements as $idx => $d)
                            <tr class="hover:bg-slate-50">
                                <td class="p-2.5 text-center text-slate-400 font-mono">{{ $idx + 1 }}</td>
                                <td class="p-2.5 font-bold text-slate-900 font-mono">
                                    {{ $d->disbursement_date ? $d->disbursement_date->format('d/m/Y') : '—' }}
                                </td>
                                <td class="p-2.5 font-bold text-slate-900">
                                    {{ $d->title ?: ($d->notes ?: 'Pencairan Dana Termin') }}
                                </td>
                                <td class="p-2.5 text-center">
                                    <span
                                        class="px-2 py-0.5 rounded text-[9px] font-extrabold uppercase {{ $d->target_type === 'jasa' ? 'bg-blue-100 text-blue-800' : ($d->target_type === 'bahan' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700') }}">
                                        {{ $d->targetTypeLabel() }}
                                    </span>
                                </td>
                                <td class="p-2.5 text-right font-extrabold text-teal-800">
                                    Rp {{ number_format($d->amount) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-slate-400 italic">Belum ada riwayat
                                    pencairan dana termin dari klien.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($disbursements->isNotEmpty())
                        <tfoot>
                            <tr class="bg-teal-50 text-teal-950 font-black border-t-2 border-teal-200">
                                <td colspan="4" class="p-2.5 text-right uppercase">TOTAL DANA TERMIN DITERIMA:</td>
                                <td class="p-2.5 text-right font-black text-sm">Rp {{ number_format($totalCair) }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

        {{-- Mandor Withdrawals Log if exists --}}
        @if ($withdrawals->isNotEmpty())
            <div class="page-break-avoid space-y-2">
                <h3 class="text-xs font-extrabold uppercase text-slate-700 tracking-wider">
                    2. Riwayat Penarikan Prive / Profit Mandor
                </h3>
                <div class="overflow-x-auto rounded-xl border border-slate-300">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-slate-100 text-slate-800 font-bold uppercase text-[9px] border-b border-slate-300">
                                <th class="p-2.5 border-b w-7 text-center">No</th>
                                <th class="p-2.5 border-b">Tanggal</th>
                                <th class="p-2.5 border-b">Catatan Penarikan</th>
                                <th class="p-2.5 border-b text-center">Sumber Dana</th>
                                <th class="p-2.5 border-b text-right">Jumlah Prive</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 font-medium">
                            @foreach ($withdrawals as $wIdx => $w)
                                <tr class="hover:bg-slate-50">
                                    <td class="p-2.5 text-center text-slate-400 font-mono">{{ $wIdx + 1 }}</td>
                                    <td class="p-2.5 font-bold text-slate-800 font-mono">
                                        {{ $w->date ? $w->date->format('d/m/Y') : '—' }}</td>
                                    <td class="p-2.5 text-slate-800 font-semibold">
                                        {{ $w->notes ?: 'Penarikan Profit Mandor' }}</td>
                                    <td class="p-2.5 text-center font-extrabold text-[9px] text-slate-700">
                                        <span class="px-2 py-0.5 bg-slate-100 rounded border border-slate-200">
                                            {{ $w->fundSourceLabel() }}
                                        </span>
                                    </td>
                                    <td class="p-2.5 text-right font-extrabold text-purple-900">Rp
                                        {{ number_format($w->amount) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Signatures --}}
        <div class="page-break-avoid pt-8 border-t-2 border-slate-200 grid grid-cols-2 gap-8 text-center text-xs">
            <div>
                <p class="text-slate-400 font-semibold mb-16">Penerima Dana (Mandor / Tim Pelaksana):</p>
                <div class="border-t border-slate-400 pt-1.5 font-bold text-slate-900">( ______________________ )</div>
                <p class="text-[10px] text-slate-400">Tim Pelaksana Proyek</p>
            </div>
            <div>
                <p class="text-slate-400 font-semibold mb-16">Pemberi Dana (Pemilik / Klien):</p>
                <div class="border-t border-slate-400 pt-1.5 font-bold text-slate-900">
                    {{ $project->client_name ?: '( ______________________ )' }}</div>
                <p class="text-[10px] text-slate-400">Klien Pemilik Bangunan</p>
            </div>
        </div>

    </div>

</body>

</html>
