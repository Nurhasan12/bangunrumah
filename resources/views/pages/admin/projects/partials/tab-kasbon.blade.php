{{-- ══════════════════════ TAB KASBON ══════════════════════ --}}
<div x-show="tab==='kasbon'" x-cloak class="space-y-5">
    @php
        $kasbons = $project->kasbons()->with(['worker', 'payments.payroll', 'allocations.workItem', 'allocations.material'])->latest('date')->get();
        $kasbonAktif = $kasbons->filter(fn($k) => $k->sisaKasbon() > 0);
        $kasbonJasa = $kasbonAktif->where('fund_source', 'jasa')->sum(fn($k) => $k->sisaKasbon());
        $kasbonBahan = $kasbonAktif->where('fund_source', 'bahan')->sum(fn($k) => $k->sisaKasbon());
        $totalKasbonAktif = $kasbonAktif->sum(fn($k) => $k->sisaKasbon());

        // Group kasbon by worker
        $groupedKasbons = $kasbons->groupBy('worker_id');
        $allWorkers = \App\Models\Worker::where('is_active', true)->get();
    @endphp

    {{-- Top Header & Summary Cards --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="wallet" class="w-4 h-4 text-amber-500"></i>
                Pencatatan & Alokasi Kasbon Pekerja
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola pinjaman pekerja disatukan per nama pekerja beserta rincian riwayat pelunasannya.
            </p>
        </div>
        <button @click="$dispatch('open-modal','add-kasbon-modal')"
            class="inline-flex items-center gap-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i> Catat Kasbon Baru
        </button>
    </div>

    @if ($kasbons->isNotEmpty())
        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-1">
                <div class="text-[10px] uppercase font-bold text-slate-400">Total Sisa Kasbon Belum Lunas</div>
                <div class="text-lg font-black text-amber-600">Rp {{ number_format($totalKasbonAktif) }}</div>
                <div class="text-[11px] text-slate-500">{{ $kasbonAktif->count() }} Pinjaman Belum Lunas</div>
            </div>

            <div class="bg-blue-50/60 p-4 rounded-2xl border border-blue-200/80 shadow-sm space-y-1">
                <div class="text-[10px] uppercase font-bold text-blue-600 flex items-center gap-1">
                    <span>🔵 Kasbon dari Duit Jasa</span>
                </div>
                <div class="text-lg font-black text-blue-700">Rp {{ number_format($kasbonJasa) }}</div>
                <div class="text-[11px] text-blue-600/80">Memotong Anggaran Jasa Pekerjaan</div>
            </div>

            <div class="bg-emerald-50/60 p-4 rounded-2xl border border-emerald-200/80 shadow-sm space-y-1">
                <div class="text-[10px] uppercase font-bold text-emerald-600 flex items-center gap-1">
                    <span>🟢 Kasbon dari Duit Bahan</span>
                </div>
                <div class="text-lg font-black text-emerald-700">Rp {{ number_format($kasbonBahan) }}</div>
                <div class="text-[11px] text-emerald-600/80">Memotong Anggaran Material/Bahan</div>
            </div>
        </div>
    @endif

    {{-- Grouped Kasbon Table (Per Pekerja) --}}
    @if ($groupedKasbons->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
            <i data-lucide="wallet" class="w-9 h-9 text-slate-300 mx-auto mb-2"></i>
            <p class="text-sm font-semibold text-slate-600 mb-1">Belum ada catatan kasbon</p>
            <p class="text-xs text-slate-400 mb-4">Klik tombol di bawah untuk mencatat pinjaman kasbon baru</p>
            <button @click="$dispatch('open-modal','add-kasbon-modal')"
                class="inline-flex items-center gap-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i> Catat Kasbon Pertama
            </button>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase">
                            <th class="text-left px-5 py-3">Nama Pekerja</th>
                            <th class="text-center px-3 py-3">Jumlah Pinjaman</th>
                            <th class="text-right px-3 py-3">Total Pinjaman Awal</th>
                            <th class="text-right px-3 py-3">Sudah Dibayar</th>
                            <th class="text-right px-3 py-3">Sisa Kasbon</th>
                            <th class="text-center px-3 py-3">Status Total</th>
                            <th class="text-right px-5 py-3 w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($groupedKasbons as $workerId => $wKasbons)
                            @php
                                $worker = $wKasbons->first()->worker;
                                $workerName = $worker ? $worker->name : 'Pekerja';
                                $totalPinjam = $wKasbons->sum('amount');
                                $totalPaid = $wKasbons->sum(fn($k) => $k->totalPaid());
                                $totalSisa = $wKasbons->sum(fn($k) => $k->sisaKasbon());
                                $allPayments = $wKasbons->flatMap->payments->sortByDesc('payment_date');

                                if ($totalSisa <= 0 && $totalPinjam > 0) {
                                    $overallStatus = 'lunas';
                                    $overallStatusLabel = 'Lunas';
                                    $statusBadgeClass = 'bg-emerald-100 text-emerald-800';
                                } elseif ($totalPaid > 0) {
                                    $overallStatus = 'dicicil';
                                    $overallStatusLabel = 'Dicicil';
                                    $statusBadgeClass = 'bg-blue-100 text-blue-800';
                                } else {
                                    $overallStatus = 'belum_lunas';
                                    $overallStatusLabel = 'Belum Lunas';
                                    $statusBadgeClass = 'bg-amber-100 text-amber-800';
                                }

                                $unpaidKasbons = $wKasbons->filter(fn($k) => $k->sisaKasbon() > 0);
                            @endphp
                            <tr class="table-row-hover" x-data="{ historyOpen: false, payOpen: false }">
                                <td class="px-5 py-3.5 font-bold text-slate-800">
                                    <div class="flex items-center gap-2">
                                        <span>{{ $workerName }}</span>
                                        <span class="text-[10px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">
                                            {{ $wKasbons->count() }} Catatan
                                        </span>
                                    </div>
                                </td>
                                <td class="px-3 py-3.5 text-center text-slate-500 font-medium">
                                    {{ $wKasbons->count() }} Pinjaman
                                </td>
                                <td class="px-3 py-3.5 text-right font-extrabold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($totalPinjam) }}
                                </td>
                                <td class="px-3 py-3.5 text-right font-bold text-emerald-600 whitespace-nowrap">
                                    Rp {{ number_format($totalPaid) }}
                                </td>
                                <td class="px-3 py-3.5 text-right font-bold {{ $totalSisa > 0 ? 'text-amber-600' : 'text-slate-400' }} whitespace-nowrap">
                                    Rp {{ number_format($totalSisa) }}
                                </td>
                                <td class="px-3 py-3.5 text-center whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $statusBadgeClass }}">
                                        {{ $overallStatusLabel }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        {{-- Tombol Riwayat & Detail --}}
                                        <button type="button" @click="historyOpen = true"
                                            class="inline-flex items-center gap-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200/80 text-[11px] font-bold px-3 py-1.5 rounded-xl transition-all shadow-sm">
                                            <i data-lucide="history" class="w-3.5 h-3.5 text-amber-600"></i>
                                            <span>Riwayat & Rincian</span>
                                        </button>

                                        {{-- Tombol Bayar Manual (jika sisa > 0) --}}
                                        @if($totalSisa > 0)
                                            <button type="button" @click="payOpen = true"
                                                class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold px-3 py-1.5 rounded-xl transition-all shadow-sm">
                                                <i data-lucide="banknote" class="w-3.5 h-3.5"></i>
                                                <span>Bayar</span>
                                            </button>
                                        @endif
                                    </div>

                                    {{-- MODAL RIWAYAT & DETAIL KASBON PEKERJA --}}
                                    <div x-show="historyOpen" x-cloak
                                        @keydown.escape.window="historyOpen = false"
                                        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4 text-left">
                                        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl border border-slate-200 overflow-hidden" @click.stop>
                                            {{-- Modal Header --}}
                                            <div class="px-6 py-4 bg-slate-800 text-white flex items-center justify-between">
                                                <div>
                                                    <h3 class="text-sm font-bold flex items-center gap-2">
                                                        <i data-lucide="user-check" class="w-4 h-4 text-amber-400"></i>
                                                        Riwayat Kasbon Pekerja: {{ $workerName }}
                                                    </h3>
                                                    <p class="text-[11px] text-slate-300 mt-0.5">
                                                        Ringkasan seluruh pinjaman kasbon & historis pelunasan/pemotongan gaji.
                                                    </p>
                                                </div>
                                                <button @click="historyOpen = false" type="button"
                                                    class="text-slate-400 hover:text-white p-1.5 rounded-xl hover:bg-slate-700 transition-all">
                                                    <i data-lucide="x" class="w-4 h-4"></i>
                                                </button>
                                            </div>

                                            <div class="p-6 space-y-6 max-h-[75vh] overflow-y-auto">
                                                {{-- Ringkasan Angka Pekerja --}}
                                                <div class="grid grid-cols-3 gap-3 bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                                                    <div class="space-y-0.5 text-center sm:text-left">
                                                        <div class="text-[10px] font-bold text-slate-400 uppercase">Total Pinjaman Awal</div>
                                                        <div class="text-sm font-extrabold text-slate-800">Rp {{ number_format($totalPinjam) }}</div>
                                                    </div>
                                                    <div class="space-y-0.5 text-center sm:text-left border-x border-slate-200 px-3">
                                                        <div class="text-[10px] font-bold text-emerald-600 uppercase">Sudah Dibayar</div>
                                                        <div class="text-sm font-extrabold text-emerald-600">Rp {{ number_format($totalPaid) }}</div>
                                                    </div>
                                                    <div class="space-y-0.5 text-center sm:text-left">
                                                        <div class="text-[10px] font-bold text-amber-600 uppercase">Sisa Kasbon</div>
                                                        <div class="text-sm font-extrabold {{ $totalSisa > 0 ? 'text-amber-600' : 'text-slate-500' }}">Rp {{ number_format($totalSisa) }}</div>
                                                    </div>
                                                </div>

                                                {{-- BAGIAN 1: Catatan Kasbon (Pinjaman) --}}
                                                <div class="space-y-2">
                                                    <h4 class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                                                        <i data-lucide="file-text" class="w-3.5 h-3.5 text-blue-600"></i>
                                                        1. Catatan Pinjaman Kasbon ({{ $wKasbons->count() }} Data)
                                                    </h4>
                                                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                                                        <table class="w-full text-xs">
                                                            <thead>
                                                                <tr class="bg-slate-100/80 text-slate-600 font-bold border-b border-slate-200 uppercase text-[10px]">
                                                                    <th class="text-left px-3 py-2">Tgl Pinjam</th>
                                                                    <th class="text-left px-3 py-2">Sumber Dana</th>
                                                                    <th class="text-left px-3 py-2">Alasan</th>
                                                                    <th class="text-right px-3 py-2">Pinjaman Awal</th>
                                                                    <th class="text-right px-3 py-2">Dibayar</th>
                                                                    <th class="text-right px-3 py-2">Sisa</th>
                                                                    <th class="text-center px-3 py-2">Status</th>
                                                                    <th class="text-right px-3 py-2 w-16">Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="divide-y divide-slate-100">
                                                                @foreach($wKasbons as $kb)
                                                                    @php
                                                                        $kbPaid = $kb->totalPaid();
                                                                        $kbSisa = $kb->sisaKasbon();
                                                                    @endphp
                                                                    <tr class="hover:bg-slate-50" x-data="{ editOpen: false }">
                                                                        <td class="px-3 py-2 font-medium text-slate-700 whitespace-nowrap">
                                                                            {{ $kb->date->format('d M Y') }}
                                                                        </td>
                                                                        <td class="px-3 py-2 whitespace-nowrap">
                                                                            @if($kb->fund_source === 'bahan')
                                                                                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">🟢 Duit Bahan</span>
                                                                            @else
                                                                                <span class="text-[10px] font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-200">🔵 Duit Jasa</span>
                                                                            @endif
                                                                        </td>
                                                                        <td class="px-3 py-2 text-slate-500 max-w-xs">
                                                                            <div class="italic truncate">{{ $kb->reason ?? '-' }}</div>
                                                                            @if($kb->allocations->isNotEmpty())
                                                                                <div class="flex flex-wrap gap-1 mt-1">
                                                                                    <span class="text-[9px] font-bold text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200">
                                                                                        {{ $kb->allocation_mode === 'manual' ? '🎯 Manual' : '⚡ Otomatis' }}
                                                                                    </span>
                                                                                    @foreach($kb->allocations as $alloc)
                                                                                        <span class="text-[9px] text-slate-600 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200" title="Ter-plot Rp {{ number_format($alloc->amount) }}">
                                                                                            {{ $alloc->workItem ? $alloc->workItem->name : ($alloc->material ? $alloc->material->name : '-') }} (Rp {{ number_format($alloc->amount) }})
                                                                                        </span>
                                                                                    @endforeach
                                                                                </div>
                                                                            @endif
                                                                        </td>
                                                                        <td class="px-3 py-2 text-right font-bold text-slate-800 whitespace-nowrap">
                                                                            Rp {{ number_format($kb->amount) }}
                                                                        </td>
                                                                        <td class="px-3 py-2 text-right font-semibold text-emerald-600 whitespace-nowrap">
                                                                            Rp {{ number_format($kbPaid) }}
                                                                        </td>
                                                                        <td class="px-3 py-2 text-right font-semibold {{ $kbSisa > 0 ? 'text-amber-600' : 'text-slate-400' }} whitespace-nowrap">
                                                                            Rp {{ number_format($kbSisa) }}
                                                                        </td>
                                                                        <td class="px-3 py-2 text-center whitespace-nowrap">
                                                                            <span class="inline-flex px-2 py-0.5 rounded-full text-[9px] font-bold {{ $kb->status === 'lunas' ? 'bg-emerald-100 text-emerald-800' : ($kb->status === 'dicicil' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                                                                {{ $kb->statusLabel() }}
                                                                            </span>
                                                                        </td>
                                                                        <td class="px-3 py-2 text-right whitespace-nowrap">
                                                                            <div class="flex items-center justify-end gap-1">
                                                                                {{-- Tombol Edit --}}
                                                                                <button type="button" @click="editOpen = true"
                                                                                    class="text-slate-400 hover:text-amber-600 p-1 rounded hover:bg-amber-50 transition-all"
                                                                                    title="Edit Pinjaman Kasbon Ini">
                                                                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                                                                </button>

                                                                                {{-- Tombol Hapus --}}
                                                                                <form action="{{ route('admin.projects.kasbon.destroy', [$project, $kb]) }}"
                                                                                    method="POST" onsubmit="return confirm('Hapus catatan kasbon tanggal {{ $kb->date->format('d/m/Y') }} sebesar Rp {{ number_format($kb->amount) }} ini? Pemotongan anggaran akan dikembalikan.')">
                                                                                    @csrf @method('DELETE')
                                                                                    <button type="submit" class="text-slate-400 hover:text-red-600 p-1 rounded hover:bg-red-50 transition-all" title="Hapus Pinjaman Ini">
                                                                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                                                    </button>
                                                                                </form>
                                                                            </div>

                                                                            {{-- MODAL EDIT KASBON --}}
                                                                            <div x-show="editOpen" x-cloak
                                                                                @keydown.escape.window="editOpen = false"
                                                                                class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4 text-left">
                                                                                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
                                                                                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                                                                                        <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                                                                                            <i data-lucide="edit-3" class="w-4 h-4 text-amber-500"></i>
                                                                                            Edit Pinjaman Kasbon
                                                                                        </h3>
                                                                                        <button @click="editOpen = false" type="button" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">
                                                                                            <i data-lucide="x" class="w-4 h-4"></i>
                                                                                        </button>
                                                                                    </div>

                                                                                    <form action="{{ route('admin.projects.kasbon.update', [$project, $kb]) }}" method="POST" class="p-6 space-y-4">
                                                                                        @csrf @method('PUT')
                                                                                        <input type="hidden" name="allocation_mode" value="{{ $kb->allocation_mode ?? 'otomatis' }}">
                                                                                        
                                                                                        <div>
                                                                                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pekerja *</label>
                                                                                            <select name="worker_id" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500 bg-white">
                                                                                                @foreach($allWorkers as $wOpt)
                                                                                                    <option value="{{ $wOpt->id }}" {{ $kb->worker_id == $wOpt->id ? 'selected' : '' }}>
                                                                                                        {{ $wOpt->name }} ({{ $wOpt->jabatanLabel() }})
                                                                                                    </option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                        </div>

                                                                                        <div>
                                                                                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Kasbon *</label>
                                                                                            <input type="date" name="date" value="{{ $kb->date->format('Y-m-d') }}" required
                                                                                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500">
                                                                                        </div>

                                                                                        <div>
                                                                                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nominal Kasbon (Rp) *</label>
                                                                                            <input type="number" name="amount" value="{{ $kb->amount }}" min="1000" required
                                                                                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500"
                                                                                                placeholder="Contoh: 500000">
                                                                                        </div>

                                                                                        <div>
                                                                                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Sumber Dana Pemotongan *</label>
                                                                                            <select name="fund_source" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500 bg-white">
                                                                                                <option value="jasa" {{ $kb->fund_source === 'jasa' ? 'selected' : '' }}>🔵 Duit Jasa (Memotong Budget Upah/Jasa)</option>
                                                                                                <option value="bahan" {{ $kb->fund_source === 'bahan' ? 'selected' : '' }}>🟢 Duit Bahan (Memotong Budget Material/Bahan)</option>
                                                                                            </select>
                                                                                        </div>

                                                                                        <div>
                                                                                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Keterangan / Alasan Kasbon</label>
                                                                                            <input type="text" name="reason" value="{{ $kb->reason }}"
                                                                                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500"
                                                                                                placeholder="Contoh: Pegangan mingguan / Berobat">
                                                                                        </div>

                                                                                        <div class="pt-2 flex justify-end gap-2">
                                                                                            <button type="button" @click="editOpen = false"
                                                                                                class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-xl transition-all">
                                                                                                Batal
                                                                                            </button>
                                                                                            <button type="submit"
                                                                                                class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                                                                                                <i data-lucide="check" class="w-3.5 h-3.5"></i> Simpan Perubahan
                                                                                            </button>
                                                                                        </div>
                                                                                    </form>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                {{-- BAGIAN 2: Riwayat Pembayaran (Gaji & Tunai) --}}
                                                <div class="space-y-2">
                                                    <h4 class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                                                        <i data-lucide="history" class="w-3.5 h-3.5 text-emerald-600"></i>
                                                        2. Riwayat Pembayaran & Pemotongan Kasbon ({{ $allPayments->count() }} Data)
                                                    </h4>
                                                    @if($allPayments->isEmpty())
                                                        <div class="text-center py-6 bg-slate-50 rounded-xl border border-dashed border-slate-200 text-xs text-slate-400">
                                                            Belum ada riwayat pemotongan gaji atau pembayaran tunai untuk {{ $workerName }}.
                                                        </div>
                                                    @else
                                                        <div class="overflow-x-auto border border-slate-200 rounded-xl">
                                                            <table class="w-full text-xs">
                                                                <thead>
                                                                    <tr class="bg-slate-100/80 text-slate-600 font-bold border-b border-slate-200 uppercase text-[10px]">
                                                                        <th class="text-left px-3 py-2">Tgl Bayar</th>
                                                                        <th class="text-left px-3 py-2">Kasbon Ref</th>
                                                                        <th class="text-left px-3 py-2">Metode / Periode Gaji</th>
                                                                        <th class="text-left px-3 py-2">Keterangan</th>
                                                                        <th class="text-right px-3 py-2">Jumlah Dibayar</th>
                                                                        <th class="text-right px-3 py-2 w-8">#</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="divide-y divide-slate-100">
                                                                    @foreach($allPayments as $payment)
                                                                        <tr class="hover:bg-slate-50">
                                                                            <td class="px-3 py-2 font-medium text-slate-700 whitespace-nowrap">
                                                                                {{ $payment->payment_date->format('d M Y') }}
                                                                            </td>
                                                                            <td class="px-3 py-2 text-slate-500 whitespace-nowrap">
                                                                                Pinjam {{ $payment->kasbon ? $payment->kasbon->date->format('d/m/Y') : '-' }} (Rp {{ number_format($payment->kasbon->amount ?? 0) }})
                                                                            </td>
                                                                            <td class="px-3 py-2 whitespace-nowrap">
                                                                                @if($payment->payroll)
                                                                                    <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 border border-blue-200 px-2 py-0.5 rounded text-[10px] font-bold">
                                                                                        <i data-lucide="file-text" class="w-3 h-3"></i>
                                                                                        Payroll: {{ $payment->payroll->period_start->format('d M') }} – {{ $payment->payroll->period_end->format('d M Y') }}
                                                                                    </span>
                                                                                @else
                                                                                    <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded text-[10px] font-bold">
                                                                                        <i data-lucide="banknote" class="w-3 h-3"></i>
                                                                                        Pembayaran Tunai / Manual
                                                                                    </span>
                                                                                @endif
                                                                            </td>
                                                                            <td class="px-3 py-2 text-slate-600 italic">{{ $payment->notes ?? '-' }}</td>
                                                                            <td class="px-3 py-2 text-right font-extrabold text-emerald-600 whitespace-nowrap">
                                                                                Rp {{ number_format($payment->amount) }}
                                                                            </td>
                                                                            <td class="px-3 py-2 text-right whitespace-nowrap">
                                                                                @if(!$payment->payroll)
                                                                                    <form action="{{ route('admin.projects.kasbon.payments.destroy', [$project, $payment->kasbon, $payment]) }}"
                                                                                        method="POST" onsubmit="return confirm('Hapus pembayaran manual ini?')">
                                                                                        @csrf @method('DELETE')
                                                                                        <button type="submit" class="text-slate-400 hover:text-red-600 p-1 rounded hover:bg-red-50" title="Hapus Pembayaran">
                                                                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                                                        </button>
                                                                                    </form>
                                                                                @else
                                                                                    <span class="text-[10px] text-slate-400" title="Dihapus otomatis jika payroll dihapus">Auto</span>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="px-6 py-3 bg-slate-50 border-t border-slate-100 flex justify-end">
                                                <button type="button" @click="historyOpen = false"
                                                    class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs rounded-xl transition-all">
                                                    Tutup
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- MODAL CATAT PEMBAYARAN MANUAL PER PEKERJA --}}
                                    @if($totalSisa > 0)
                                        <div x-show="payOpen" x-cloak
                                            @keydown.escape.window="payOpen = false"
                                            class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4 text-left">
                                            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop x-data="{ selectedKasbonId: '{{ $unpaidKasbons->first()->id ?? '' }}' }">
                                                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                                                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                                                        <i data-lucide="banknote" class="w-4 h-4 text-emerald-600"></i>
                                                        Catat Pembayaran Kasbon: {{ $workerName }}
                                                    </h3>
                                                    <button @click="payOpen = false" type="button" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">
                                                        <i data-lucide="x" class="w-4 h-4"></i>
                                                    </button>
                                                </div>

                                                @foreach($unpaidKasbons as $unpaidKb)
                                                    <form x-show="selectedKasbonId == '{{ $unpaidKb->id }}'"
                                                        action="{{ route('admin.projects.kasbon.payments.store', [$project, $unpaidKb]) }}"
                                                        method="POST" class="p-6 space-y-4">
                                                        @csrf
                                                        
                                                        @if($unpaidKasbons->count() > 1)
                                                            <div>
                                                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih Kasbon yang Dibayar *</label>
                                                                <select x-model="selectedKasbonId" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 font-semibold bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                                                    @foreach($unpaidKasbons as $kItem)
                                                                        <option value="{{ $kItem->id }}">
                                                                            Kasbon Tgl {{ $kItem->date->format('d/m/Y') }} — Sisa: Rp {{ number_format($kItem->sisaKasbon()) }} ({{ $kItem->fundSourceLabel() }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        @endif

                                                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs space-y-1">
                                                            <div class="font-bold text-amber-800">Pinjaman Tgl {{ $unpaidKb->date->format('d M Y') }} ({{ $unpaidKb->fundSourceLabel() }})</div>
                                                            <div class="flex justify-between text-amber-700">
                                                                <span>Nominal Awal: Rp {{ number_format($unpaidKb->amount) }}</span>
                                                                <span>Sisa Kasbon Ini: <strong>Rp {{ number_format($unpaidKb->sisaKasbon()) }}</strong></span>
                                                            </div>
                                                        </div>

                                                        <div>
                                                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Bayar *</label>
                                                            <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required
                                                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                                        </div>

                                                        <div>
                                                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nominal Bayar (Rp) *</label>
                                                            <input type="number" name="amount" value="{{ $unpaidKb->sisaKasbon() }}" max="{{ $unpaidKb->sisaKasbon() }}" min="1000" required
                                                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                                                placeholder="Contoh: 100000">
                                                        </div>

                                                        <div>
                                                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Keterangan / Catatan</label>
                                                            <input type="text" name="notes" value="Pembayaran Tunai / Manual"
                                                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                                                placeholder="Catatan opsional">
                                                        </div>

                                                        <div class="pt-2 flex justify-end gap-2">
                                                            <button type="button" @click="payOpen = false"
                                                                class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-xl transition-all">
                                                                Batal
                                                            </button>
                                                            <button type="submit"
                                                                class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                                                                <i data-lucide="check" class="w-3.5 h-3.5"></i> Simpan Pembayaran
                                                            </button>
                                                        </div>
                                                    </form>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
