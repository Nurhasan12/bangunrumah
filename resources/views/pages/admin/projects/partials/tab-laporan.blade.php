{{-- ══════════════════════ TAB 7: LAPORAN & EXPORT ══════════════════════ --}}
<div x-show="tab==='laporan'" class="space-y-5">
    <div class="grid md:grid-cols-2 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div
                    class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                    <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-base mb-1">Export Laporan RAB & Tracking (.xlsx)</h3>
                <p class="text-xs text-slate-500">
                    Unduh seluruh data proyek mencakup Sheet <strong>Tracking Jasa</strong> dan Sheet
                    <strong>Detail Bahan</strong> terformat Excel.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex justify-between items-center">
                <span class="text-[11px] text-slate-400">Format Microsoft Excel</span>
                <a href="{{ route('admin.projects.export-excel', $project) }}"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs px-4 py-2.5 rounded-xl transition-all shadow-sm">
                    <i data-lucide="download" class="w-4 h-4"></i> Unduh File Excel
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div
                    class="w-10 h-10 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center mb-3">
                    <i data-lucide="pie-chart" class="w-5 h-5"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-base mb-1">Rekapitulasi Keuangan Proyek</h3>
                <div class="mt-3 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Total Budget Estimasi:</span>
                        <span class="font-bold text-slate-800">Rp
                            {{ number_format($project->total_budget_estimate) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Realisasi Jasa Terpakai:</span>
                        <span class="font-bold text-blue-600">Rp
                            {{ number_format($project->totalJasaTerpakai()) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Anggaran Bahan Terdaftar:</span>
                        <span class="font-bold text-amber-600">Rp
                            {{ number_format($project->totalBudgetBahan()) }}</span>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex justify-between items-center">
                <span class="text-[11px] text-slate-400">Ringkasan Otomatis</span>
                <button onclick="window.print()"
                    class="inline-flex items-center gap-2 bg-slate-700 hover:bg-slate-800 text-white font-semibold text-xs px-4 py-2.5 rounded-xl transition-all shadow-sm">
                    <i data-lucide="printer" class="w-4 h-4"></i> Cetak Halaman
                </button>
            </div>
        </div>
    </div>
</div>
