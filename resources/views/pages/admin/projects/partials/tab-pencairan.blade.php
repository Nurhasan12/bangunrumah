{{-- ══════════════════════ TAB PENCAIRAN DANA & PRIVE MANDOR ══════════════════════ --}}
<div x-show="tab==='pencairan'" x-cloak class="space-y-6">
    @php
        $disbursements = $project->disbursements->sortByDesc('disbursement_date')->values();
        $mandorWithdrawals = $project->mandorWithdrawals->sortByDesc('date')->values();
        $totalCair = $project->totalDanaCair();
        $pengeluaranReal = $project->totalPengeluaranReal();
        $sisaKas = $project->sisaKasTangan();
        $totalPriveJasa = $project->totalMandorWithdrawalsJasa();
        $totalPriveBahan = $project->totalMandorWithdrawalsBahan();
        $totalPriveProfit = $project->totalMandorWithdrawalsProfit();
        $totalPriveProfitKas = $project->totalMandorWithdrawalsProfitKas();
        $totalProfitBelanja = $project->totalProfitBelanja();
        $totalProfitGabungan = $project->totalProfitGabungan();
        $sisaProfitBelanja = $project->sisaProfitBelanja();
    @endphp

    {{-- Top Cashflow Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-blue-50 text-blue-600 rounded-xl">
                    <i data-lucide="calculator" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="text-[10px] uppercase font-bold text-slate-400">Total Rencana RAB Proyek</div>
                    <div class="text-base font-extrabold text-slate-800 mt-0.5">Rp {{ number_format($project->total_budget_estimate) }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl">
                    <i data-lucide="arrow-down-left" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="text-[10px] uppercase font-bold text-slate-400">Total Dana Cair (Owner)</div>
                    <div class="text-base font-extrabold text-emerald-600 mt-0.5">Rp {{ number_format($totalCair) }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-amber-50 text-amber-600 rounded-xl">
                    <i data-lucide="arrow-up-right" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="text-[10px] uppercase font-bold text-slate-400">Total Pengeluaran Real</div>
                    <div class="text-base font-extrabold text-amber-700 mt-0.5">Rp {{ number_format($pengeluaranReal) }}</div>
                    <div class="text-[10px] text-slate-400 mt-0.5">Bahan + Gaji + Prive Mandor</div>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="p-2.5 {{ $sisaKas >= 0 ? 'bg-primary-50 text-primary-600' : 'bg-rose-50 text-rose-600' }} rounded-xl">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="text-[10px] uppercase font-bold text-slate-400">Sisa Kas Tangan</div>
                    <div class="text-base font-black {{ $sisaKas >= 0 ? 'text-primary-700' : 'text-rose-600' }} mt-0.5">
                        Rp {{ number_format($sisaKas) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 1: Pencairan Dana (Termin Owner) --}}
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="wallet-cards" class="w-4.5 h-4.5 text-primary-600"></i>
                    Pencairan Dana (Termin Klien / Owner)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Riwayat pembayaran bertahap dari Klien untuk pembiayaan proyek konstruksi.
                </p>
            </div>
            <button @click="$dispatch('open-modal','add-disbursement-modal')"
                class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i> Catat Pencairan Dana
            </button>
        </div>

        @if ($disbursements->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center">
                <i data-lucide="banknote" class="w-9 h-9 text-slate-300 mx-auto mb-2"></i>
                <p class="text-sm font-semibold text-slate-600 mb-0.5">Belum ada catatan pencairan dana termin</p>
                <p class="text-xs text-slate-400 mb-3">Klik tombol di bawah untuk mencatat dana transfer/termin baru dari Owner</p>
                <button @click="$dispatch('open-modal','add-disbursement-modal')"
                    class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i> Catat Pencairan Pertama
                </button>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase">
                            <th class="text-left px-5 py-3">Tanggal Cair</th>
                            <th class="text-left px-3 py-3">Judul Termin / Keterangan</th>
                            <th class="text-left px-3 py-3">Peruntukan Target</th>
                            <th class="text-right px-3 py-3">Nominal Dana Cair</th>
                            <th class="text-left px-3 py-3">Catatan / No. Ref</th>
                            <th class="text-left px-3 py-3">Dicatat Oleh</th>
                            <th class="text-center px-5 py-3 w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($disbursements as $d)
                            <tr class="table-row-hover">
                                <td class="px-5 py-3.5 font-medium text-slate-600 whitespace-nowrap">
                                    {{ $d->disbursement_date ? $d->disbursement_date->format('d M Y') : '-' }}
                                </td>
                                <td class="px-3 py-3.5 font-bold text-slate-800">
                                    {{ $d->title }}
                                </td>
                                <td class="px-3 py-3.5">
                                    <div class="space-y-0.5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold
                                            {{ $d->target_type === 'jasa' ? 'bg-blue-100 text-blue-800' : ($d->target_type === 'bahan' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700') }}">
                                            {{ $d->targetTypeLabel() }}
                                        </span>
                                        @if ($d->workCategory)
                                            <div class="text-[10px] text-slate-500 font-semibold truncate">
                                                Category: {{ $d->workCategory->name }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 py-3.5 text-right font-black text-emerald-600 whitespace-nowrap text-sm">
                                    Rp {{ number_format($d->amount) }}
                                </td>
                                <td class="px-3 py-3.5 text-slate-500 italic max-w-xs truncate">
                                    {{ $d->notes ?? '-' }}
                                </td>
                                <td class="px-3 py-3.5 text-slate-600 font-medium whitespace-nowrap">
                                    {{ $d->createdBy->name ?? 'Admin' }}
                                </td>
                                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button" x-data
                                            @click="$dispatch('edit-disbursement', {
                                                id: {{ $d->id }},
                                                title: '{{ addslashes($d->title) }}',
                                                disbursement_date: '{{ $d->disbursement_date ? $d->disbursement_date->toDateString() : '' }}',
                                                amount: {{ $d->amount }},
                                                target_type: '{{ $d->target_type }}',
                                                work_category_id: '{{ $d->work_category_id ?? '' }}',
                                                notes: '{{ addslashes($d->notes ?? '') }}'
                                            }); $dispatch('open-modal', 'edit-disbursement-modal')"
                                            class="text-slate-400 hover:text-primary-600 p-1.5 rounded-lg hover:bg-primary-50 transition-all"
                                            title="Edit Pencairan">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        </button>

                                        <form action="{{ route('admin.projects.disbursements.destroy', [$project, $d]) }}"
                                            method="POST" onsubmit="return confirm('Hapus catatan pencairan {{ addslashes($d->title) }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="text-slate-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all"
                                                title="Hapus Pencairan">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Section 2: Penarikan Profit Mandor (Prive Mandor) --}}
    <div class="space-y-4 pt-4 border-t border-slate-200/80">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div>
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="coins" class="w-4.5 h-4.5 text-purple-600"></i>
                    Penarikan Profit Mandor (Prive)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pencatatan penarikan dana keuntungan mandor dari <strong>Profit Belanja Material</strong>, <strong>Duit Jasa</strong>, atau <strong>Duit Bahan</strong>.
                </p>
            </div>
            <button @click="$dispatch('open-modal','add-prive-modal')"
                class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i> Catat Penarikan Profit (Prive)
            </button>
        </div>

        {{-- Profit Belanja Material & Direct Kas Breakdown Card --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="p-3.5 bg-purple-50/80 rounded-xl border border-purple-200">
                <span class="text-[10px] font-bold text-purple-900 uppercase block">Total Profit Belanja Material</span>
                <span class="text-base font-extrabold text-purple-950 mt-0.5 block">Rp {{ number_format($totalProfitBelanja) }}</span>
                <span class="text-[10px] text-purple-700">Sisa belum ditarik: <strong>Rp {{ number_format($sisaProfitBelanja) }}</strong></span>
            </div>
            <div class="p-3.5 bg-rose-50/80 rounded-xl border border-rose-200">
                <span class="text-[10px] font-bold text-rose-900 uppercase block">Total Profit Direct (Kas)</span>
                <span class="text-base font-extrabold text-rose-950 mt-0.5 block">Rp {{ number_format($totalPriveProfitKas) }}</span>
                <span class="text-[10px] text-rose-700">Pencatatan profit langsung ke kas</span>
            </div>
            <div class="p-3.5 bg-indigo-50/80 rounded-xl border border-indigo-200">
                <span class="text-[10px] font-bold text-indigo-900 uppercase block">Total Profit Gabungan Proyek</span>
                <span class="text-base font-black text-indigo-950 mt-0.5 block">Rp {{ number_format($totalProfitGabungan) }}</span>
                <span class="text-[10px] text-indigo-700">Profit Belanja + Profit Direct Kas</span>
            </div>
        </div>

        @if ($mandorWithdrawals->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center">
                <i data-lucide="wallet" class="w-9 h-9 text-slate-300 mx-auto mb-2"></i>
                <p class="text-sm font-semibold text-slate-600 mb-0.5">Belum ada penarikan profit mandor (Prive)</p>
                <p class="text-xs text-slate-400 mb-3">Klik tombol di atas untuk mencatat penarikan profit proyek</p>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase">
                            <th class="text-left px-5 py-3">Tanggal Penarikan</th>
                            <th class="text-left px-3 py-3">Sumber & Ploting Anggaran</th>
                            <th class="text-right px-3 py-3">Nominal Profit (Rp)</th>
                            <th class="text-left px-3 py-3">Catatan / Keperluan</th>
                            <th class="text-left px-3 py-3">Dicatat Oleh</th>
                            <th class="text-center px-5 py-3 w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($mandorWithdrawals as $w)
                            <tr class="table-row-hover">
                                <td class="px-5 py-3.5 font-medium text-slate-600 whitespace-nowrap">
                                    {{ $w->date ? $w->date->format('d M Y') : '-' }}
                                </td>
                                <td class="px-3 py-3.5">
                                    <div class="space-y-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold
                                            {{ $w->fund_source === 'jasa' ? 'bg-blue-100 text-blue-800' : ($w->fund_source === 'bahan' ? 'bg-emerald-100 text-emerald-800' : ($w->fund_source === 'profit_kas' ? 'bg-rose-100 text-rose-800 border border-rose-200' : 'bg-purple-100 text-purple-800 border border-purple-200')) }}">
                                            {{ $w->fundSourceLabel() }}
                                        </span>
                                        @if ($w->allocation_mode === 'manual')
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-600">
                                                🎯 Plotting Manual
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-semibold bg-slate-100 text-slate-500">
                                                ⚡ Auto Plot
                                            </span>
                                        @endif

                                        @if ($w->allocations->isNotEmpty())
                                            <div class="text-[10px] text-slate-500 space-y-0.5 pt-0.5">
                                                @foreach ($w->allocations->take(3) as $al)
                                                    <div class="truncate">
                                                        • {{ $al->workItem ? $al->workItem->name : ($al->material ? $al->material->name : '-') }}:
                                                        <strong class="text-slate-700">Rp {{ number_format($al->amount) }}</strong>
                                                    </div>
                                                @endforeach
                                                @if ($w->allocations->count() > 3)
                                                    <div class="text-[9px] text-slate-400 italic">+{{ $w->allocations->count() - 3 }} item lainnya</div>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 py-3.5 text-right font-black text-purple-700 whitespace-nowrap text-sm">
                                    Rp {{ number_format($w->amount) }}
                                </td>
                                <td class="px-3 py-3.5 text-slate-500 italic max-w-xs truncate">
                                    {{ $w->notes ?? '-' }}
                                </td>
                                <td class="px-3 py-3.5 text-slate-600 font-medium whitespace-nowrap">
                                    {{ $w->recordedBy->name ?? 'Admin' }}
                                </td>
                                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                    <form action="{{ route('admin.projects.prive.destroy', [$project, $w]) }}"
                                        method="POST" onsubmit="return confirm('Hapus pencatatan prive mandor sebesar Rp {{ number_format($w->amount) }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="text-slate-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all"
                                            title="Hapus Penarikan Profit">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
