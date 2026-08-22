{{-- ══════════════════════ TAB PENCAIRAN DANA & PRIVE MANDOR ══════════════════════ --}}
<div x-show="tab==='pencairan'" x-cloak class="space-y-4 sm:space-y-6">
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
        $sisaProfitGabungan = $project->sisaProfitGabungan();
        $totalPriveOperasional = $totalPriveBahan + $totalPriveJasa;
    @endphp

    {{-- Top Cashflow Summary Cards (Compact 2-col on Mobile, 4-col on Desktop) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-4">
        {{-- Card 1: Total RAB --}}
        <div class="bg-white p-2.5 sm:p-4 rounded-xl sm:rounded-2xl border border-slate-200 shadow-2xs">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="p-1.5 sm:p-2.5 bg-blue-50 text-blue-600 rounded-lg sm:rounded-xl shrink-0">
                    <i data-lucide="calculator" class="w-3.5 h-3.5 sm:w-4.5 sm:h-4.5"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[9px] sm:text-[10px] uppercase font-bold text-slate-400 truncate">Est. Rencana RAB</div>
                    <div class="text-xs sm:text-base font-extrabold text-slate-800 tracking-tight truncate mt-0.5">
                        Rp {{ number_format($project->total_budget_estimate) }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Total Cair --}}
        <div class="bg-white p-2.5 sm:p-4 rounded-xl sm:rounded-2xl border border-slate-200 shadow-2xs">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="p-1.5 sm:p-2.5 bg-emerald-50 text-emerald-600 rounded-lg sm:rounded-xl shrink-0">
                    <i data-lucide="arrow-down-left" class="w-3.5 h-3.5 sm:w-4.5 sm:h-4.5"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[9px] sm:text-[10px] uppercase font-bold text-slate-400 truncate">Dana Cair (Owner)</div>
                    <div class="text-xs sm:text-base font-extrabold text-emerald-600 tracking-tight truncate mt-0.5">
                        Rp {{ number_format($totalCair) }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 3: Pengeluaran Real --}}
        <div class="bg-white p-2.5 sm:p-4 rounded-xl sm:rounded-2xl border border-slate-200 shadow-2xs">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="p-1.5 sm:p-2.5 bg-amber-50 text-amber-600 rounded-lg sm:rounded-xl shrink-0">
                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 sm:w-4.5 sm:h-4.5"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[9px] sm:text-[10px] uppercase font-bold text-slate-400 truncate">Pengeluaran Real</div>
                    <div class="text-xs sm:text-base font-extrabold text-amber-700 tracking-tight truncate mt-0.5">
                        Rp {{ number_format($pengeluaranReal) }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 4: Sisa Kas Tangan --}}
        <div class="bg-white p-2.5 sm:p-4 rounded-xl sm:rounded-2xl border border-slate-200 shadow-2xs">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="p-1.5 sm:p-2.5 {{ $sisaKas >= 0 ? 'bg-primary-50 text-primary-600' : 'bg-rose-50 text-rose-600' }} rounded-lg sm:rounded-xl shrink-0">
                    <i data-lucide="wallet" class="w-3.5 h-3.5 sm:w-4.5 sm:h-4.5"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[9px] sm:text-[10px] uppercase font-bold text-slate-400 truncate">Sisa Kas Tangan</div>
                    <div class="text-xs sm:text-base font-black {{ $sisaKas >= 0 ? 'text-primary-700' : 'text-rose-600' }} tracking-tight truncate mt-0.5">
                        Rp {{ number_format($sisaKas) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 1: Pencairan Dana (Termin Owner) --}}
    <div class="space-y-3 sm:space-y-4">
        <div class="flex items-center justify-between gap-3 bg-white p-3.5 sm:p-4 rounded-xl sm:rounded-2xl border border-slate-200 shadow-2xs">
            <div class="min-w-0 flex-1">
                <h3 class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-1.5 sm:gap-2 truncate">
                    <i data-lucide="wallet-cards" class="w-4 h-4 text-primary-600 shrink-0"></i>
                    <span>Pencairan Dana (Termin)</span>
                </h3>
                <p class="text-[10px] sm:text-xs text-slate-400 mt-0.5 truncate hidden sm:block">
                    Riwayat pembayaran bertahap dari Klien/Owner untuk pembiayaan proyek.
                </p>
            </div>
            <button @click="$dispatch('open-modal','add-disbursement-modal')"
                class="inline-flex items-center gap-1.5 bg-primary-600 hover:bg-primary-700 text-white text-[11px] sm:text-xs font-bold px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl transition-all shadow-2xs shrink-0">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                <span>Catat Pencairan</span>
            </button>
        </div>

        @if ($disbursements->isEmpty())
            <div class="bg-white rounded-xl sm:rounded-2xl border border-dashed border-slate-300 p-6 sm:p-10 text-center">
                <i data-lucide="banknote" class="w-7 h-7 sm:w-9 sm:h-9 text-slate-300 mx-auto mb-1.5"></i>
                <p class="text-xs sm:text-sm font-semibold text-slate-600 mb-0.5">Belum ada catatan pencairan dana termin</p>
                <p class="text-[10px] sm:text-xs text-slate-400 mb-2.5">Klik tombol untuk mencatat dana transfer/termin baru dari Owner</p>
                <button @click="$dispatch('open-modal','add-disbursement-modal')"
                    class="inline-flex items-center gap-1.5 bg-primary-600 hover:bg-primary-700 text-white text-[11px] sm:text-xs font-semibold px-3 py-1.5 rounded-lg transition-all shadow-2xs">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Catat Pencairan Pertama
                </button>
            </div>
        @else
            {{-- Desktop Table View --}}
            <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase text-[10px]">
                            <th class="text-left px-4 py-2.5">Tanggal</th>
                            <th class="text-left px-3 py-2.5">Judul Termin</th>
                            <th class="text-left px-3 py-2.5">Peruntukan</th>
                            <th class="text-right px-3 py-2.5">Nominal (Rp)</th>
                            <th class="text-left px-3 py-2.5">Catatan</th>
                            <th class="text-left px-3 py-2.5">Dicatat Oleh</th>
                            <th class="text-center px-4 py-2.5 w-16">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($disbursements as $d)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-4 py-3 font-medium text-slate-600 whitespace-nowrap">
                                    {{ $d->disbursement_date ? $d->disbursement_date->format('d M Y') : '-' }}
                                </td>
                                <td class="px-3 py-3 font-bold text-slate-800">
                                    {{ $d->title }}
                                </td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold
                                        {{ $d->target_type === 'jasa' ? 'bg-blue-100 text-blue-800' : ($d->target_type === 'bahan' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700') }}">
                                        {{ $d->targetTypeLabel() }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-right font-black text-emerald-600 whitespace-nowrap text-sm">
                                    Rp {{ number_format($d->amount) }}
                                </td>
                                <td class="px-3 py-3 text-slate-500 italic max-w-xs truncate">
                                    {{ $d->notes ?? '-' }}
                                </td>
                                <td class="px-3 py-3 text-slate-600 font-medium whitespace-nowrap">
                                    {{ $d->createdBy->name ?? 'Admin' }}
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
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

            {{-- Mobile Compact Card List --}}
            <div class="md:hidden space-y-2">
                @foreach ($disbursements as $d)
                    <div class="bg-white p-3 rounded-xl border border-slate-200/90 shadow-2xs space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <span class="text-[10px] font-semibold text-slate-400">
                                    {{ $d->disbursement_date ? $d->disbursement_date->format('d M Y') : '-' }}
                                </span>
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold
                                    {{ $d->target_type === 'jasa' ? 'bg-blue-100 text-blue-800' : ($d->target_type === 'bahan' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $d->targetTypeLabel() }}
                                </span>
                            </div>
                            <div class="flex items-center gap-1">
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
                                    class="p-1 text-slate-400 hover:text-primary-600 rounded">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                </button>
                                <form action="{{ route('admin.projects.disbursements.destroy', [$project, $d]) }}"
                                    method="POST" onsubmit="return confirm('Hapus catatan pencairan {{ addslashes($d->title) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1 text-slate-400 hover:text-red-600 rounded">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="flex items-baseline justify-between gap-2 border-t border-slate-100 pt-1.5">
                            <span class="text-xs font-bold text-slate-800 truncate">{{ $d->title }}</span>
                            <span class="text-xs font-black text-emerald-600 shrink-0">Rp {{ number_format($d->amount) }}</span>
                        </div>

                        @if ($d->notes)
                            <div class="text-[10px] text-slate-400 italic truncate bg-slate-50 px-2 py-1 rounded-md">
                                {{ $d->notes }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Section 2: Penarikan Profit Mandor (Prive Mandor) --}}
    <div class="space-y-3 sm:space-y-4 pt-3 sm:pt-4 border-t border-slate-200/80">
        <div class="flex items-center justify-between gap-3 bg-white p-3.5 sm:p-4 rounded-xl sm:rounded-2xl border border-slate-200 shadow-2xs">
            <div class="min-w-0 flex-1">
                <h3 class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-1.5 sm:gap-2 truncate">
                    <i data-lucide="coins" class="w-4 h-4 text-purple-600 shrink-0"></i>
                    <span>Penarikan Profit (Prive Mandor)</span>
                </h3>
                <p class="text-[10px] sm:text-xs text-slate-400 mt-0.5 truncate hidden sm:block">
                    Pencatatan penarikan hak profit dan prive operasional mandor.
                </p>
            </div>
            <button @click="$dispatch('open-modal','add-prive-modal')"
                class="inline-flex items-center gap-1.5 bg-purple-600 hover:bg-purple-700 text-white text-[11px] sm:text-xs font-bold px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl transition-all shadow-2xs shrink-0">
                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                <span>Catat Penarikan</span>
            </button>
        </div>

        {{-- Profit & Prive Summary Breakdown Cards (Compact 2-col on Mobile, 4-col on Desktop) --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3">
            {{-- Card 1: Total Profit Gabungan --}}
            <div class="p-2.5 sm:p-3.5 bg-indigo-50/80 rounded-xl sm:rounded-2xl border border-indigo-200/80 shadow-2xs space-y-1">
                <div class="flex items-center justify-between">
                    <span class="text-[9px] sm:text-[10px] font-bold text-indigo-900 uppercase tracking-wider truncate">Total Profit</span>
                    <span class="p-1 rounded bg-indigo-100 text-indigo-700 shrink-0"><i data-lucide="trending-up" class="w-3 h-3"></i></span>
                </div>
                <div class="text-xs sm:text-base font-black text-indigo-950 truncate">Rp {{ number_format($totalProfitGabungan) }}</div>
                <div class="text-[8px] sm:text-[10px] text-indigo-800 leading-tight pt-1 space-y-0.5 border-t border-indigo-100">
                    <div class="flex justify-between truncate"><span>Belanja:</span> <strong>Rp {{ number_format($totalProfitBelanja) }}</strong></div>
                    <div class="flex justify-between truncate"><span>Direct Kas:</span> <strong>Rp {{ number_format($totalPriveProfitKas) }}</strong></div>
                </div>
            </div>

            {{-- Card 2: Profit Sudah Ditarik --}}
            <div class="p-2.5 sm:p-3.5 bg-purple-50/80 rounded-xl sm:rounded-2xl border border-purple-200/80 shadow-2xs space-y-1">
                <div class="flex items-center justify-between">
                    <span class="text-[9px] sm:text-[10px] font-bold text-purple-900 uppercase tracking-wider truncate">Profit Ditarik</span>
                    <span class="p-1 rounded bg-purple-100 text-purple-700 shrink-0"><i data-lucide="arrow-up-right" class="w-3 h-3"></i></span>
                </div>
                <div class="text-xs sm:text-base font-black text-purple-950 truncate">Rp {{ number_format($totalPriveProfit) }}</div>
                <p class="text-[8px] sm:text-[10px] text-purple-700 pt-1 border-t border-purple-100 leading-tight truncate">
                    Diambil dari hak profit
                </p>
            </div>

            {{-- Card 3: Sisa Profit Belum Ditarik --}}
            <div class="p-2.5 sm:p-3.5 bg-emerald-50/80 rounded-xl sm:rounded-2xl border border-emerald-200/80 shadow-2xs space-y-1">
                <div class="flex items-center justify-between">
                    <span class="text-[9px] sm:text-[10px] font-bold text-emerald-900 uppercase tracking-wider truncate">Sisa Profit</span>
                    <span class="p-1 rounded bg-emerald-100 text-emerald-700 shrink-0"><i data-lucide="wallet" class="w-3 h-3"></i></span>
                </div>
                <div class="text-xs sm:text-base font-black text-emerald-900 truncate">Rp {{ number_format($sisaProfitGabungan) }}</div>
                <p class="text-[8px] sm:text-[10px] text-emerald-700 pt-1 border-t border-emerald-100 leading-tight truncate">
                    Saldo profit belum ditarik
                </p>
            </div>

            {{-- Card 4: Prive Operasional (Bahan & Jasa) --}}
            <div class="p-2.5 sm:p-3.5 bg-amber-50/80 rounded-xl sm:rounded-2xl border border-amber-200/80 shadow-2xs space-y-1">
                <div class="flex items-center justify-between">
                    <span class="text-[9px] sm:text-[10px] font-bold text-amber-900 uppercase tracking-wider truncate">Prive Operasional</span>
                    <span class="p-1 rounded bg-amber-100 text-amber-700 shrink-0"><i data-lucide="hand-coins" class="w-3 h-3"></i></span>
                </div>
                <div class="text-xs sm:text-base font-black text-amber-950 truncate">Rp {{ number_format($totalPriveOperasional) }}</div>
                <div class="text-[8px] sm:text-[10px] text-amber-800 leading-tight pt-1 space-y-0.5 border-t border-amber-100">
                    <div class="flex justify-between truncate"><span>Bahan:</span> <strong>Rp {{ number_format($totalPriveBahan) }}</strong></div>
                    <div class="flex justify-between truncate"><span>Jasa:</span> <strong>Rp {{ number_format($totalPriveJasa) }}</strong></div>
                </div>
            </div>
        </div>

        @if ($mandorWithdrawals->isEmpty())
            <div class="bg-white rounded-xl sm:rounded-2xl border border-dashed border-slate-300 p-6 sm:p-10 text-center">
                <i data-lucide="wallet" class="w-7 h-7 sm:w-9 sm:h-9 text-slate-300 mx-auto mb-1.5"></i>
                <p class="text-xs sm:text-sm font-semibold text-slate-600 mb-0.5">Belum ada penarikan profit mandor (Prive)</p>
                <p class="text-[10px] sm:text-xs text-slate-400 mb-2.5">Klik tombol di atas untuk mencatat penarikan profit proyek</p>
            </div>
        @else
            {{-- Desktop Table View --}}
            <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase text-[10px]">
                            <th class="text-left px-4 py-2.5">Tanggal</th>
                            <th class="text-left px-3 py-2.5">Sumber & Ploting</th>
                            <th class="text-right px-3 py-2.5">Nominal (Rp)</th>
                            <th class="text-left px-3 py-2.5">Catatan</th>
                            <th class="text-left px-3 py-2.5">Dicatat Oleh</th>
                            <th class="text-center px-4 py-2.5 w-16">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($mandorWithdrawals as $w)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-4 py-3 font-medium text-slate-600 whitespace-nowrap">
                                    {{ $w->date ? $w->date->format('d M Y') : '-' }}
                                </td>
                                <td class="px-3 py-3">
                                    <div class="space-y-0.5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold
                                            {{ $w->fund_source === 'jasa' ? 'bg-blue-100 text-blue-800' : ($w->fund_source === 'bahan' ? 'bg-emerald-100 text-emerald-800' : ($w->fund_source === 'profit_kas' ? 'bg-rose-100 text-rose-800 border border-rose-200' : 'bg-purple-100 text-purple-800 border border-purple-200')) }}">
                                            {{ $w->fundSourceLabel() }}
                                        </span>
                                        @if ($w->allocations->isNotEmpty())
                                            <div class="text-[9px] text-slate-400 truncate">
                                                {{ $w->allocations->count() }} item plotting
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-right font-black text-purple-700 whitespace-nowrap text-sm">
                                    Rp {{ number_format($w->amount) }}
                                </td>
                                <td class="px-3 py-3 text-slate-500 italic max-w-xs truncate">
                                    {{ $w->notes ?? '-' }}
                                </td>
                                <td class="px-3 py-3 text-slate-600 font-medium whitespace-nowrap">
                                    {{ $w->recordedBy->name ?? 'Admin' }}
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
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

            {{-- Mobile Compact Card List --}}
            <div class="md:hidden space-y-2">
                @foreach ($mandorWithdrawals as $w)
                    <div class="bg-white p-3 rounded-xl border border-slate-200/90 shadow-2xs space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <span class="text-[10px] font-semibold text-slate-400">
                                    {{ $w->date ? $w->date->format('d M Y') : '-' }}
                                </span>
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold
                                    {{ $w->fund_source === 'jasa' ? 'bg-blue-100 text-blue-800' : ($w->fund_source === 'bahan' ? 'bg-emerald-100 text-emerald-800' : ($w->fund_source === 'profit_kas' ? 'bg-rose-100 text-rose-800' : 'bg-purple-100 text-purple-800')) }}">
                                    {{ $w->fundSourceLabel() }}
                                </span>
                            </div>
                            <form action="{{ route('admin.projects.prive.destroy', [$project, $w]) }}"
                                method="POST" onsubmit="return confirm('Hapus pencatatan prive mandor sebesar Rp {{ number_format($w->amount) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1 text-slate-400 hover:text-red-600 rounded">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        </div>

                        <div class="flex items-baseline justify-between gap-2 border-t border-slate-100 pt-1.5">
                            <span class="text-xs font-semibold text-slate-700 truncate">
                                {{ $w->notes ?: ($w->fundSourceLabel() . ' Mandor') }}
                            </span>
                            <span class="text-xs font-black text-purple-700 shrink-0">Rp {{ number_format($w->amount) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
