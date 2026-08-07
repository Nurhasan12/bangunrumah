<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Audit Profit Margin Belanja (A4) — {{ $project->name }}</title>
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
            class="bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs px-6 py-2.5 rounded-xl shadow-md transition-all flex items-center gap-2">
            🖨️ Cetak / Simpan Laporan Audit Profit (A4)
        </button>
    </div>

    {{-- A4 Printable Document Container --}}
    <div
        class="a4-container max-w-[210mm] mx-auto bg-white rounded-2xl border border-purple-200 shadow-2xl p-8 sm:p-10 space-y-6">

        {{-- Kop Laporan --}}
        <div class="border-b-2 border-purple-700 pb-5">
            <div class="flex justify-between items-start">
                <div class="flex items-center gap-3">
                    <div
                        class="w-12 h-12 rounded-xl bg-white flex items-center justify-center shadow-sm overflow-hidden p-1 border border-purple-200 shrink-0">
                        <img src="{{ asset('logo.png') }}" alt="Logo bangunrumah.biz.id"
                            class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="text-lg font-black tracking-tight text-slate-900">bangunrumah<span
                                class="text-purple-700">.biz.id</span></h1>
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-widest">Laporan Audit Internal
                            Margin Profit</p>
                        <p class="text-[10px] text-slate-400 font-medium">Jabodetabek & Bandung • Dokumen Internal
                            Rahasia Owner</p>
                    </div>
                </div>
                <div class="text-right">
                    <span
                        class="inline-block px-3 py-1 bg-purple-100 text-purple-900 text-[10px] font-extrabold rounded-md border border-purple-300 uppercase tracking-wider">
                        🔒 CONFIDENTIAL MARGIN REPORT
                    </span>
                    <p class="text-[10px] text-slate-400 mt-1 font-mono">Kode:
                        <strong>{{ $project->public_code }}</strong></p>
                    <p class="text-[10px] text-slate-400 font-mono">Tgl: <strong>{{ date('d M Y') }}</strong></p>
                </div>
            </div>
        </div>

        {{-- Document Title --}}
        <div
            class="text-center bg-gradient-to-r from-purple-900 via-indigo-900 to-slate-900 text-white py-3.5 rounded-xl shadow-xs">
            <h2 class="text-base font-black uppercase tracking-wider text-purple-200">LAPORAN PERBANDINGAN HARGA ASLI VS
                TOTAL MARGIN PROFIT BELANJA</h2>
            <p class="text-[11px] text-purple-300 font-medium mt-0.5">Analisis Komparatif Pengadaan Bahan Material & Kas
                Keuntungan Internal Owner</p>
        </div>

        {{-- Project Metadata --}}
        <div class="grid grid-cols-2 gap-4 bg-purple-50/50 p-4 rounded-xl border border-purple-200 text-xs">
            <div>
                <span class="text-slate-500 font-medium">Nama Proyek:</span>
                <strong class="text-purple-950 ml-1 font-bold">{{ $project->name }}</strong>
            </div>
            <div class="text-right">
                <span class="text-slate-500 font-medium">Pemilik / Klien:</span>
                <strong class="text-slate-800 ml-1 font-bold">{{ $project->client_name ?: '—' }}</strong>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-4 gap-3 text-xs">
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-200">
                <span class="text-[9px] font-bold text-slate-400 uppercase block">1. Harga Beli Normal (Asli)</span>
                <span class="text-xs font-black text-slate-800 mt-0.5 block">Rp {{ number_format($totalNormal) }}</span>
                <span class="text-[9px] text-slate-400">Total belanja sebelum margin</span>
            </div>
            <div class="bg-purple-50 p-3 rounded-xl border border-purple-200">
                <span class="text-[9px] font-bold text-purple-900 uppercase block">2. Profit Belanja Material</span>
                <span class="text-xs font-black text-purple-950 mt-0.5 block">Rp {{ number_format($totalProfitBelanja) }}</span>
                <span class="text-[9px] text-purple-700">Margin dari pengadaan bahan</span>
            </div>
            <div class="bg-rose-50 p-3 rounded-xl border border-rose-200">
                <span class="text-[9px] font-bold text-rose-900 uppercase block">3. Profit Direct Kas</span>
                <span class="text-xs font-black text-rose-950 mt-0.5 block">Rp {{ number_format($totalProfitKas) }}</span>
                <span class="text-[9px] text-rose-700">Prive / Profit kas langsung</span>
            </div>
            <div class="bg-indigo-900 text-white p-3 rounded-xl shadow-xs">
                <span class="text-[9px] font-bold text-indigo-200 uppercase block">4. Total Profit Gabungan</span>
                <span class="text-xs font-black text-amber-300 mt-0.5 block">Rp {{ number_format($totalProfitGabungan) }}</span>
                <span class="text-[9px] text-indigo-300">Profit Belanja + Profit Kas</span>
            </div>
        </div>

        {{-- Profit Comparison Table --}}
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-extrabold uppercase text-purple-950 tracking-wider">
                    Rincian Komparasi Harga Beli Normal vs Profit per Transaksi Belanja
                </h3>
                <span
                    class="text-[10px] text-purple-700 font-semibold bg-purple-50 px-2 py-0.5 rounded border border-purple-200">
                    Total {{ $purchases->count() }} Nota Pembelian
                </span>
            </div>

            <div class="overflow-x-auto rounded-xl border border-purple-200">
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="bg-purple-900 text-white font-bold uppercase text-[9px] tracking-wider">
                            <th class="p-2 border-b border-purple-800 w-7 text-center">No</th>
                            <th class="p-2 border-b border-purple-800">Tanggal & Item Bahan</th>
                            <th class="p-2 border-b border-purple-800 text-center">Qty</th>
                            <th class="p-2 border-b border-purple-800 text-right">Harga Normal</th>
                            <th class="p-2 border-b border-purple-800 text-right text-purple-200">Profit / Satuan</th>
                            <th class="p-2 border-b border-purple-800 text-right">Total Normal (Asli)</th>
                            <th class="p-2 border-b border-purple-800 text-right bg-purple-950 text-emerald-300">Total +
                                Profit (Ril)</th>
                            <th class="p-2 border-b border-purple-800 text-right bg-purple-800 text-amber-300">Margin
                                (Rp)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-purple-100 font-medium">
                        @forelse ($purchases as $idx => $p)
                            @php
                                $prof = $p->totalProfit();
                                $pct = $p->total_price > 0 ? round(($prof / $p->total_price) * 100, 1) : 0;
                            @endphp
                            <tr class="hover:bg-purple-50/50 text-[11px]">
                                <td class="p-2 text-center text-slate-400 font-mono">{{ $idx + 1 }}</td>
                                <td class="p-2">
                                    <div class="font-bold text-slate-900">{{ $p->item_name }}</div>
                                    <div class="text-[9px] text-slate-400">
                                        {{ $p->purchase_date ? $p->purchase_date->format('d/m/Y') : '-' }} • Toko:
                                        {{ $p->toko ?? ($p->supplier ?? '-') }}
                                    </div>
                                </td>
                                <td class="p-2 text-center font-bold text-slate-800 whitespace-nowrap">
                                    {{ number_format($p->quantity, 2) }} {{ $p->satuan ?? ($p->unit ?? '') }}
                                </td>
                                <td class="p-2 text-right font-medium text-slate-600 whitespace-nowrap">
                                    Rp {{ number_format($p->unit_price) }}
                                </td>
                                <td class="p-2 text-right font-bold text-purple-700 whitespace-nowrap bg-purple-50/40">
                                    @if ($p->profit_per_unit > 0)
                                        Rp {{ number_format($p->profit_per_unit) }}
                                    @else
                                        <span class="text-slate-400 text-[10px] font-normal">-</span>
                                    @endif
                                </td>
                                <td class="p-2 text-right font-semibold text-slate-700 whitespace-nowrap">
                                    Rp {{ number_format($p->total_price) }}
                                </td>
                                <td
                                    class="p-2 text-right font-black text-emerald-900 bg-emerald-50/70 whitespace-nowrap">
                                    Rp {{ number_format($p->grossTotal()) }}
                                </td>
                                <td
                                    class="p-2 text-right font-black text-purple-950 bg-purple-100/70 whitespace-nowrap">
                                    @if ($prof > 0)
                                        <span>+Rp {{ number_format($prof) }}</span>
                                        <span
                                            class="text-[9px] text-purple-600 font-semibold block">({{ $pct }}%)</span>
                                    @else
                                        <span class="text-slate-400 font-normal">Rp 0</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-6 text-center text-slate-400 italic">Belum ada transaksi
                                    belanja material tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($purchases->isNotEmpty())
                        <tfoot>
                            <tr class="bg-slate-100 text-slate-900 font-bold border-t border-purple-200 text-[11px]">
                                <td colspan="5" class="p-2.5 text-right uppercase">TOTAL BELANJA NORMAL (ASLI):</td>
                                <td class="p-2.5 text-right font-extrabold text-slate-900">Rp
                                    {{ number_format($totalNormal) }}</td>
                                <td colspan="2"></td>
                            </tr>
                            <tr class="bg-emerald-100 text-emerald-950 font-black border-t border-emerald-300 text-xs">
                                <td colspan="6" class="p-2.5 text-right uppercase">TOTAL REAL TAGIHAN (+PROFIT):</td>
                                <td class="p-2.5 text-right font-black text-emerald-950">Rp
                                    {{ number_format($totalWithProfit) }}</td>
                                <td></td>
                            </tr>
                            <tr class="bg-purple-900 text-white font-black border-t-2 border-purple-950 text-xs">
                                <td colspan="7" class="p-3 text-right uppercase tracking-wide">TOTAL MARGIN PROFIT
                                    BELANJA MATERIAL:</td>
                                <td class="p-3 text-right text-emerald-300 font-black text-sm">Rp
                                    {{ number_format($totalProfitBelanja) }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

        {{-- Direct Profit / Prive Profit Kas Section --}}
        @if ($profitKasWithdrawals->isNotEmpty())
            <div class="space-y-2 pt-4 border-t border-purple-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-extrabold uppercase text-rose-950 tracking-wider">
                        Rincian Profit Direct / Prive Profit Kas (Tanpa Belanja Material)
                    </h3>
                    <span class="text-[10px] text-rose-800 font-semibold bg-rose-50 px-2 py-0.5 rounded border border-rose-200">
                        Total {{ $profitKasWithdrawals->count() }} Transaksi Profit Kas
                    </span>
                </div>

                <div class="overflow-x-auto rounded-xl border border-rose-200">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-rose-900 text-white font-bold uppercase text-[9px] tracking-wider">
                                <th class="p-2 border-b border-rose-800 w-7 text-center">No</th>
                                <th class="p-2 border-b border-rose-800">Tanggal & Keterangan</th>
                                <th class="p-2 border-b border-rose-800">Alokasi Ploting Anggaran</th>
                                <th class="p-2 border-b border-rose-800 text-right">Nominal Profit Kas (Rp)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-rose-100 font-medium">
                            @foreach ($profitKasWithdrawals as $idx => $pk)
                                <tr class="hover:bg-rose-50/40 text-[11px]">
                                    <td class="p-2 text-center text-slate-400 font-mono">{{ $idx + 1 }}</td>
                                    <td class="p-2">
                                        <div class="font-bold text-slate-900">{{ $pk->notes ?: 'Prive Profit Kas Direct' }}</div>
                                        <div class="text-[9px] text-slate-400">
                                            {{ $pk->date ? $pk->date->format('d/m/Y') : '-' }} • Dicatat oleh: {{ $pk->recordedBy->name ?? 'Admin' }}
                                        </div>
                                    </td>
                                    <td class="p-2 text-slate-600">
                                        @if ($pk->allocations->isNotEmpty())
                                            <div class="space-y-0.5">
                                                @foreach ($pk->allocations as $al)
                                                    <div class="text-[10px]">
                                                        • {{ $al->workItem ? $al->workItem->name : ($al->material ? $al->material->name : '-') }}:
                                                        <strong>Rp {{ number_format($al->amount) }}</strong>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-slate-400 text-[10px]">Alokasi Otomatis (General)</span>
                                        @endif
                                    </td>
                                    <td class="p-2 text-right font-black text-rose-900 whitespace-nowrap">
                                        Rp {{ number_format($pk->amount) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-rose-950 text-white font-black border-t-2 border-rose-900 text-xs">
                                <td colspan="3" class="p-2.5 text-right uppercase tracking-wide">TOTAL PROFIT DIRECT KAS:</td>
                                <td class="p-2.5 text-right text-rose-200 font-black text-sm">Rp {{ number_format($totalProfitKas) }}</td>
                            </tr>
                            <tr class="bg-indigo-950 text-white font-black border-t-2 border-indigo-900 text-xs">
                                <td colspan="3" class="p-3 text-right uppercase tracking-wide">GRAND TOTAL AKUMULASI PROFIT PROYEK (BELANJA + KAS):</td>
                                <td class="p-3 text-right text-amber-300 font-black text-base">Rp {{ number_format($totalProfitGabungan) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @endif

        {{-- Signatures --}}
        <div class="page-break-avoid pt-8 border-t-2 border-purple-200 grid grid-cols-2 gap-8 text-center text-xs">
            <div>
                <p class="text-slate-400 font-semibold mb-16">Bagian Audit Keuangan Internal:</p>
                <div class="border-t border-slate-400 pt-1.5 font-bold text-slate-900">( ______________________ )</div>
                <p class="text-[10px] text-slate-400">Tim Keuangan & Kontrol Margin</p>
            </div>
            <div>
                <p class="text-slate-400 font-semibold mb-16">Pemilik Proyek / Internal Owner:</p>
                <div class="border-t border-slate-400 pt-1.5 font-bold text-slate-900">
                    {{ auth()->user()->name ?? 'Pemilik Proyek' }}</div>
                <p class="text-[10px] text-slate-400">Penerima Kas Profit Belanja</p>
            </div>
        </div>

    </div>

</body>

</html>
