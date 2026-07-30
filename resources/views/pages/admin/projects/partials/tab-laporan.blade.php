{{-- ══════════════════════ TAB 7: LAPORAN & EXPORT PER-TAB ══════════════════════ --}}
<div x-show="tab==='laporan'" x-cloak class="space-y-6">

    {{-- Banner Header Pusat Laporan Brand Green --}}
    <div class="bg-gradient-to-r from-emerald-900 via-emerald-800 to-slate-900 text-white rounded-3xl p-6 shadow-md border border-emerald-700/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 bg-emerald-500/20 text-emerald-300 text-[10px] font-extrabold uppercase px-3 py-1 rounded-full border border-emerald-400/30 mb-2">
                <i data-lucide="file-text" class="w-3 h-3 text-emerald-400"></i> Document & Report Hub
            </div>
            <h2 class="text-xl font-extrabold text-white tracking-tight">Pusat Laporan & Ekspor Dokumen PDF Proyek</h2>
            <p class="text-xs text-emerald-100/90 mt-1 max-w-2xl leading-relaxed">
                Unduh laporan resmi terpisah dalam format PDF profesional & bersih untuk setiap seksi proyek (Overview, Jasa, Bahan, Belanja, Pencairan, dan Absensi).
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.projects.export-excel', $project) }}"
                class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs px-4 py-2.5 rounded-xl transition-all shadow-md">
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                <span>Ekspor RAB (.xlsx)</span>
            </a>
        </div>
    </div>

    {{-- Grid 6 Card Laporan PDF Terpisah --}}
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
        
        {{-- Card 1: PDF Overview & Keuangan --}}
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between group">
            <div class="space-y-3">
                <div class="flex justify-between items-start">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="pie-chart" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[10px] font-extrabold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-100 uppercase">
                        Executive PDF
                    </span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-base">1. Laporan Overview & Keuangan</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Ringkasan eksekutif, perbandingan anggaran RAB vs realisasi terpakai, serta posisi sisa kas tangan proyek.
                    </p>
                </div>
                <div class="pt-2 border-t border-slate-100 space-y-1.5 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Total RAB Estimasi:</span>
                        <strong class="text-slate-900">Rp {{ number_format($project->total_budget_estimate) }}</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Sisa Kas Tangan:</span>
                        <strong class="text-emerald-600">Rp {{ number_format($project->sisaKasTangan()) }}</strong>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.projects.reports.overview', $project) }}" target="_blank"
                    class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-2.5 rounded-xl transition-all shadow-sm">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Cetak / Unduh PDF Overview
                </a>
            </div>
        </div>

        {{-- Card 2: PDF Tracking Jasa --}}
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between group">
            <div class="space-y-3">
                <div class="flex justify-between items-start">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="layers" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[10px] font-extrabold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-100 uppercase">
                        Work Items PDF
                    </span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-base">2. Laporan Tracking Jasa</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Daftar lengkap item pekerjaan jasa per kategori, persentase progress fisik %, dan nilai realisasi upah.
                    </p>
                </div>
                <div class="pt-2 border-t border-slate-100 space-y-1.5 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Plafon Budget Jasa:</span>
                        <strong class="text-slate-900">Rp {{ number_format($project->totalBudgetJasa()) }}</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Rata-rata Progress:</span>
                        <strong class="text-emerald-600">{{ $project->overallProgress() }}%</strong>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.projects.reports.jasa', $project) }}" target="_blank"
                    class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-2.5 rounded-xl transition-all shadow-sm">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Cetak / Unduh PDF Jasa
                </a>
            </div>
        </div>

        {{-- Card 3: PDF Detail Bahan --}}
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between group">
            <div class="space-y-3">
                <div class="flex justify-between items-start">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="box" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[10px] font-extrabold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full border border-amber-100 uppercase">
                        Material RAB PDF
                    </span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-base">3. Laporan Detail Bahan Material</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Rincian kebutuhan bahan material per kategori, spesifikasi teknis, volume rencana vs terpakai.
                    </p>
                </div>
                <div class="pt-2 border-t border-slate-100 space-y-1.5 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Anggaran RAB Bahan:</span>
                        <strong class="text-slate-900">Rp {{ number_format($project->totalBudgetBahan()) }}</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Realisasi Bahan:</span>
                        <strong class="text-amber-600">Rp {{ number_format($project->totalBahanTerpakai()) }}</strong>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.projects.reports.bahan', $project) }}" target="_blank"
                    class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-2.5 rounded-xl transition-all shadow-sm">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Cetak / Unduh PDF Bahan
                </a>
            </div>
        </div>

        {{-- Card 4: PDF Belanja Material --}}
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between group">
            <div class="space-y-3">
                <div class="flex justify-between items-start">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="shopping-bag" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[10px] font-extrabold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-100 uppercase">
                        Purchases PDF
                    </span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-base">4. Laporan Catatan Belanja</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Log transaksi pengeluaran belanja material ke toko/supplier, rincian item, & alokasi pemotongan anggaran proyek.
                    </p>
                </div>
                <div class="pt-2 border-t border-slate-100 space-y-1.5 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Total Transaksi Belanja:</span>
                        <strong class="text-slate-900">{{ $project->materialPurchases()->count() }} Nota</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Total Real Belanja (+Profit):</span>
                        <strong class="text-emerald-700 font-black">Rp {{ number_format($project->materialPurchases->sum(fn($p) => $p->grossTotal())) }}</strong>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.projects.reports.belanja', $project) }}" target="_blank"
                    class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-2.5 rounded-xl transition-all shadow-sm">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Cetak / Unduh PDF Belanja
                </a>
            </div>
        </div>

        {{-- Card 5: PDF Pencairan Dana --}}
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between group">
            <div class="space-y-3">
                <div class="flex justify-between items-start">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 border border-teal-100 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="credit-card" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[10px] font-extrabold text-teal-700 bg-teal-50 px-2.5 py-1 rounded-full border border-teal-100 uppercase">
                        Cashflow PDF
                    </span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-base">5. Laporan Pencairan Dana & Termin</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Riwayat pembayaran termin yang diterima dari klien, target peruntukan dana, & penarikan mandor.
                    </p>
                </div>
                <div class="pt-2 border-t border-slate-100 space-y-1.5 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Total Dana Cair Klien:</span>
                        <strong class="text-teal-600">Rp {{ number_format($project->totalDanaCair()) }}</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Jumlah Frekuensi Termin:</span>
                        <strong class="text-slate-900">{{ $project->disbursements()->count() }} Kali</strong>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.projects.reports.pencairan', $project) }}" target="_blank"
                    class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-2.5 rounded-xl transition-all shadow-sm">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Cetak / Unduh PDF Pencairan
                </a>
            </div>
        </div>

        {{-- Card 6: PDF Absensi & Manpower --}}
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between group">
            <div class="space-y-3">
                <div class="flex justify-between items-start">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <span class="text-[10px] font-extrabold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-100 uppercase">
                        Attendance PDF
                    </span>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-base">6. Laporan Rekap Absensi Pekerja</h3>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        Rekapitulasi kehadiran tim tukang, total hari kerja efektif, tarif harian, & estimasi upah gross.
                    </p>
                </div>
                <div class="pt-2 border-t border-slate-100 space-y-1.5 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Pekerja Terdaftar:</span>
                        <strong class="text-slate-900">{{ $project->projectWorkers()->count() }} Orang</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Tim Aktif Lapangan:</span>
                        <strong class="text-emerald-600">{{ $project->activeWorkersCount() }} Orang</strong>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.projects.reports.absensi', $project) }}" target="_blank"
                    class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-2.5 rounded-xl transition-all shadow-sm">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Cetak / Unduh PDF Absensi
                </a>
            </div>
        </div>

        {{-- Card 7: PDF Evaluasi Finansial & Kasflow --}}
        <div class="bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-900 rounded-3xl border border-emerald-700/60 p-6 shadow-md hover:shadow-xl transition-all flex flex-col justify-between group text-white">
            <div class="space-y-3">
                <div class="flex justify-between items-start">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="award" class="w-6 h-6 text-emerald-400"></i>
                    </div>
                    <span class="text-[10px] font-extrabold text-emerald-300 bg-emerald-500/20 px-2.5 py-1 rounded-full border border-emerald-400/30 uppercase">
                        Executive Evaluation
                    </span>
                </div>
                <div>
                    <h3 class="font-extrabold text-white text-base">7. Laporan Evaluasi Finansial & Kasflow</h3>
                    <p class="text-[11px] text-emerald-100/80 mt-1 leading-relaxed">
                        Laporan komprehensif evaluasi total anggaran (RAB), rincian jasa vs bahan terpakai, riwayat pencairan per tanggal, serta penarikan prive pemilik.
                    </p>
                </div>
                <div class="pt-2 border-t border-emerald-800/80 space-y-1.5 text-xs text-emerald-100/90">
                    <div class="flex justify-between">
                        <span>Total RAB Proyek:</span>
                        <strong class="text-white">Rp {{ number_format($project->total_budget_estimate) }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Total Prive Pemilik:</span>
                        <strong class="text-amber-400">Rp {{ number_format($project->totalMandorWithdrawals()) }}</strong>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-emerald-800/80">
                <a href="{{ route('admin.projects.reports.evaluasi', $project) }}" target="_blank"
                    class="w-full inline-flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-xs py-2.5 rounded-xl transition-all shadow-md">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Cetak / Unduh PDF Evaluasi
                </a>
            </div>
        </div>

        {{-- Card 8: PDF Perbandingan Harga Asli vs Margin Profit --}}
        <div class="bg-gradient-to-br from-purple-950 via-indigo-950 to-slate-900 rounded-3xl border border-purple-700/60 p-6 shadow-md hover:shadow-xl transition-all flex flex-col justify-between group text-white">
            <div class="space-y-3">
                <div class="flex justify-between items-start">
                    <div class="w-12 h-12 rounded-2xl bg-purple-500/20 text-purple-300 border border-purple-400/30 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="coins" class="w-6 h-6 text-purple-300"></i>
                    </div>
                    <span class="text-[10px] font-extrabold text-purple-300 bg-purple-500/20 px-2.5 py-1 rounded-full border border-purple-400/30 uppercase">
                        Confidential Audit
                    </span>
                </div>
                <div>
                    <h3 class="font-extrabold text-white text-base">8. Laporan Audit Perbandingan Harga Asli vs Profit</h3>
                    <p class="text-[11px] text-purple-200/80 mt-1 leading-relaxed">
                        Laporan internal komparatif perbandingan harga beli normal (asli) vs harga tagihan (+margin profit), serta total akumulasi keuntungan kas owner.
                    </p>
                </div>
                <div class="pt-2 border-t border-purple-800/80 space-y-1.5 text-xs text-purple-100/90">
                    <div class="flex justify-between">
                        <span>Harga Beli Normal:</span>
                        <strong class="text-slate-300">Rp {{ number_format($project->materialPurchases->sum('total_price')) }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Total Profit Kas Internal:</span>
                        <strong class="text-purple-300 font-extrabold">Rp {{ number_format($project->materialPurchases->sum(fn($p) => $p->totalProfit())) }}</strong>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-purple-800/80">
                <a href="{{ route('admin.projects.reports.profit-margin', $project) }}" target="_blank"
                    class="w-full inline-flex items-center justify-center gap-2 bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs py-2.5 rounded-xl transition-all shadow-md">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Cetak / Unduh PDF Audit Profit
                </a>
            </div>
        </div>

    </div>
</div>

