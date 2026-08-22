<x-layouts.admin title="Arus Kas & Manajemen Keuangan">
<div class="space-y-4 sm:space-y-6" x-data="{
    period: '{{ $period }}',
    showCustomDate: '{{ $period }}' === 'custom',
    statusTab: '{{ $statusTab }}'
}">

    {{-- Page Header & Breadcrumb --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-2xs">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-medium mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600 transition-colors">Admin</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Arus Kas & Keuangan</span>
            </div>
            <h1 class="text-base sm:text-xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i data-lucide="wallet-cards" class="w-5 h-5 text-primary-600"></i>
                Manajemen Arus Kas Proyek
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Monitoring komprehensif arus kas operasional, laba rugi proyek berjalan vs selesai, dan buku kas terpadu.
            </p>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-auto shrink-0">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-primary-50 text-primary-700 border border-primary-100">
                <span class="w-2 h-2 rounded-full bg-primary-500 animate-pulse"></span>
                <span>
                    @if ($period === 'all_time')
                        Semua Waktu
                    @else
                        {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                    @endif
                </span>
            </span>
        </div>
    </div>

    {{-- Status Tab Selector Bar (Berjalan vs Selesai vs Semua) --}}
    <div class="flex items-center gap-2 border-b border-slate-200/80 pb-1 overflow-x-auto">
        <a href="{{ route('admin.cashflow.index', array_merge(request()->query(), ['status_tab' => 'berjalan', 'project_id' => 'all', 'page' => 1])) }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all shrink-0 {{ $statusTab === 'berjalan' ? 'bg-primary-600 text-white shadow-sm shadow-primary-500/20' : 'bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50' }}">
            <span>🚀 Proyek Berjalan</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $statusTab === 'berjalan' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                {{ $countBerjalan }}
            </span>
        </a>

        <a href="{{ route('admin.cashflow.index', array_merge(request()->query(), ['status_tab' => 'selesai', 'project_id' => 'all', 'page' => 1])) }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all shrink-0 {{ $statusTab === 'selesai' ? 'bg-emerald-600 text-white shadow-sm shadow-emerald-500/20' : 'bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50' }}">
            <span>🏁 Proyek Selesai (Tutup Buku)</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $statusTab === 'selesai' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                {{ $countSelesai }}
            </span>
        </a>

        <a href="{{ route('admin.cashflow.index', array_merge(request()->query(), ['status_tab' => 'all', 'project_id' => 'all', 'page' => 1])) }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-all shrink-0 {{ $statusTab === 'all' ? 'bg-slate-900 text-white shadow-sm shadow-slate-900/20' : 'bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50' }}">
            <span>🌐 Konsolidasi Semua</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $statusTab === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                {{ $countAll }}
            </span>
        </a>
    </div>

    {{-- Filter Toolbar --}}
    <form method="GET" action="{{ route('admin.cashflow.index') }}" class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/80 shadow-2xs space-y-3">
        <input type="hidden" name="status_tab" value="{{ $statusTab }}">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3">
            {{-- Filter 1: Pilih Proyek --}}
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">
                    Proyek ({{ $statusTab === 'berjalan' ? 'Aktif' : ($statusTab === 'selesai' ? 'Selesai' : 'Semua') }})
                </label>
                <div class="relative">
                    <select name="project_id" onchange="this.form.submit()"
                        class="w-full pl-3 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all appearance-none">
                        <option value="all" {{ $selectedProjectId === 'all' ? 'selected' : '' }}>
                            🌐 {{ $statusTab === 'berjalan' ? 'Semua Proyek Berjalan' : ($statusTab === 'selesai' ? 'Semua Proyek Selesai' : 'Semua Proyek') }}
                        </option>
                        @foreach ($projects as $p)
                            <option value="{{ $p->id }}" {{ (string)$selectedProjectId === (string)$p->id ? 'selected' : '' }}>
                                🏗️ {{ $p->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-2.5 pointer-events-none text-slate-400">
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
            </div>

            {{-- Filter 2: Periode Waktu --}}
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Periode Waktu</label>
                <div class="relative">
                    <select name="period" x-model="period" @change="showCustomDate = (period === 'custom'); if(period !== 'custom') $nextTick(() => $el.form.submit())"
                        class="w-full pl-3 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all appearance-none">
                        <option value="all_time">Semua Waktu (Sepanjang Proyek)</option>
                        <option value="this_month">Bulan Ini ({{ date('M Y') }})</option>
                        <option value="last_30_days">30 Hari Terakhir</option>
                        <option value="last_7_days">7 Hari Terakhir</option>
                        <option value="today">Hari Ini</option>
                        <option value="this_year">Tahun Ini ({{ date('Y') }})</option>
                        <option value="custom">📅 Pilih Rentang Tanggal</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-2.5 pointer-events-none text-slate-400">
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
            </div>

            {{-- Filter 3: Tipe Transaksi --}}
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Jenis Transaksi</label>
                <div class="relative">
                    <select name="type" onchange="this.form.submit()"
                        class="w-full pl-3 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all appearance-none">
                        <option value="all" {{ $typeFilter === 'all' ? 'selected' : '' }}>Semua Jenis Transaksi</option>
                        <option value="income" {{ $typeFilter === 'income' ? 'selected' : '' }}>📥 Pemasukan (Termin Owner)</option>
                        <option value="material" {{ $typeFilter === 'material' ? 'selected' : '' }}>📦 Belanja Material</option>
                        <option value="payroll" {{ $typeFilter === 'payroll' ? 'selected' : '' }}>🛠️ Gaji Pekerja (Payroll)</option>
                        <option value="kasbon" {{ $typeFilter === 'kasbon' ? 'selected' : '' }}>💵 Kasbon Pekerja</option>
                        <option value="prive" {{ $typeFilter === 'prive' ? 'selected' : '' }}>👑 Penarikan Prive & Profit</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-2.5 pointer-events-none text-slate-400">
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
            </div>

            {{-- Filter 4: Pencarian Catatan / Keterangan --}}
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Cari Keterangan</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari item, toko, penerima..."
                        class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all">
                    <div class="absolute inset-y-0 left-0 flex items-center px-2.5 pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Custom Date Picker Panel (Tampil saat pilih custom) --}}
        <div x-show="showCustomDate" x-cloak class="pt-2 border-t border-slate-100 flex flex-wrap items-center gap-2.5">
            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-500 font-medium">Dari:</span>
                <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}"
                    class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 font-semibold focus:ring-2 focus:ring-primary-500">
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-500 font-medium">Sampai:</span>
                <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}"
                    class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 font-semibold focus:ring-2 focus:ring-primary-500">
            </div>
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-xs font-bold px-4 py-1.5 rounded-lg transition-all shadow-2xs">
                Terapkan Tanggal
            </button>
        </div>
    </form>

    {{-- Top 4 Executive Financial Metric Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
        {{-- Card 1: Total Pemasukan (Inflow) --}}
        <div class="bg-white p-3 sm:p-4 rounded-xl sm:rounded-2xl border border-slate-200 shadow-2xs space-y-1">
            <div class="flex items-center justify-between">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Total Pemasukan (Termin)</span>
                <div class="p-1.5 sm:p-2 bg-emerald-50 text-emerald-600 rounded-lg sm:rounded-xl shrink-0">
                    <i data-lucide="arrow-down-left" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
                </div>
            </div>
            <div class="text-xs sm:text-lg font-black text-emerald-600 tracking-tight truncate">
                Rp {{ number_format($totalIncome) }}
            </div>
            <p class="text-[9px] sm:text-[10px] text-slate-400 truncate">
                Dana termin cair dari Klien / Owner
            </p>
        </div>

        {{-- Card 2: Total Pengeluaran Semua (+ Profit) --}}
        <div class="bg-white p-3 sm:p-4 rounded-xl sm:rounded-2xl border border-slate-200 shadow-2xs space-y-1">
            <div class="flex items-center justify-between">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Total Pengeluaran (Semua)</span>
                <div class="p-1.5 sm:p-2 bg-rose-50 text-rose-600 rounded-lg sm:rounded-xl shrink-0">
                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
                </div>
            </div>
            <div class="text-xs sm:text-lg font-black text-rose-600 tracking-tight truncate">
                Rp {{ number_format($totalSemuaPengeluaran) }}
            </div>
            <div class="text-[8px] sm:text-[9px] text-slate-500 flex flex-wrap gap-x-2 pt-0.5 truncate">
                <span>Fisik: <b>Rp {{ number_format($totalExpenseReal) }}</b></span>
                <span>Profit: <b>Rp {{ number_format($totalProfitGabungan) }}</b></span>
            </div>
        </div>

        {{-- Card 3: Arus Kas Bersih (Sisa Kas) --}}
        <div class="bg-white p-3 sm:p-4 rounded-xl sm:rounded-2xl border border-slate-200 shadow-2xs space-y-1">
            <div class="flex items-center justify-between">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Sisa Kas Tangan (Real)</span>
                <div class="p-1.5 sm:p-2 {{ $sisaKasTangan >= 0 ? 'bg-primary-50 text-primary-600' : 'bg-rose-50 text-rose-600' }} rounded-lg sm:rounded-xl shrink-0">
                    <i data-lucide="wallet" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
                </div>
            </div>
            <div class="text-xs sm:text-lg font-black {{ $sisaKasTangan >= 0 ? 'text-primary-700' : 'text-rose-600' }} tracking-tight truncate">
                Rp {{ number_format($sisaKasTangan) }}
            </div>
            <div class="text-[8px] sm:text-[9px] text-slate-500 pt-0.5 truncate">
                Sisa Nett: <b>Rp {{ number_format($netCashflow) }}</b>
            </div>
        </div>

        {{-- Card 4: Akumulasi Profit --}}
        <div class="bg-white p-3 sm:p-4 rounded-xl sm:rounded-2xl border border-slate-200 shadow-2xs space-y-1">
            <div class="flex items-center justify-between">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Total Profit Proyek</span>
                <div class="p-1.5 sm:p-2 bg-indigo-50 text-indigo-600 rounded-lg sm:rounded-xl shrink-0">
                    <i data-lucide="trending-up" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
                </div>
            </div>
            <div class="text-xs sm:text-lg font-black text-indigo-900 tracking-tight truncate">
                Rp {{ number_format($totalProfitGabungan) }}
            </div>
            <div class="text-[8px] sm:text-[9px] text-indigo-800 flex flex-wrap gap-x-2 pt-0.5 truncate">
                <span>Belanja: <b>{{ number_format($totalProfitBelanja) }}</b></span>
                <span>Kas: <b>{{ number_format($totalPriveProfitKas) }}</b></span>
            </div>
        </div>
    </div>

    {{-- Special Report Table for Completed Projects (Tab Selesai) --}}
    @if ($statusTab === 'selesai')
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-2xs space-y-3">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-2">
                        <i data-lucide="award" class="w-4 h-4 text-emerald-600"></i>
                        <span>Rekapitulasi Laba / Rugi Proyek Selesai</span>
                    </h3>
                    <p class="text-[10px] sm:text-xs text-slate-400 mt-0.5">
                        Daftar seluruh proyek yang telah tutup buku dan selesai pengerjaannya
                    </p>
                </div>
            </div>

            @if ($completedProjectsReport->isEmpty())
                <div class="p-6 text-center text-slate-400 text-xs">
                    Belum ada proyek yang berstatus selesai.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-bold uppercase text-[10px]">
                                <th class="text-left px-4 py-2.5">Proyek & Klien</th>
                                <th class="text-right px-3 py-2.5">RAB Kontrak</th>
                                <th class="text-right px-3 py-2.5">Dana Cair</th>
                                <th class="text-right px-3 py-2.5">Realisasi Biaya</th>
                                <th class="text-right px-3 py-2.5">Final Profit</th>
                                <th class="text-center px-3 py-2.5">Margin (%)</th>
                                <th class="text-center px-4 py-2.5">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @foreach ($completedProjectsReport as $cp)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-slate-800">{{ $cp->name }}</div>
                                        <div class="text-[10px] text-slate-400">Klien: {{ $cp->client_name ?: '-' }}</div>
                                    </td>
                                    <td class="px-3 py-3 text-right font-semibold text-slate-700 whitespace-nowrap">
                                        Rp {{ number_format($cp->rab) }}
                                    </td>
                                    <td class="px-3 py-3 text-right font-semibold text-emerald-600 whitespace-nowrap">
                                        Rp {{ number_format($cp->dana_cair) }}
                                    </td>
                                    <td class="px-3 py-3 text-right font-semibold text-rose-600 whitespace-nowrap">
                                        Rp {{ number_format($cp->real_biaya) }}
                                    </td>
                                    <td class="px-3 py-3 text-right font-black text-indigo-900 whitespace-nowrap">
                                        Rp {{ number_format($cp->total_profit) }}
                                    </td>
                                    <td class="px-3 py-3 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            {{ $cp->margin_pct }}%
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center whitespace-nowrap">
                                        <a href="{{ route('admin.projects.show', $cp->id) }}" class="text-primary-600 hover:text-primary-800 font-bold text-xs">
                                            Detail Proyek →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif

    {{-- Interactive Daily/Weekly/Monthly Cashflow Chart Section --}}
    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200 shadow-2xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3.5">
            <div>
                <h3 class="text-xs sm:text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="line-chart" class="w-4 h-4 text-primary-600"></i>
                    <span>Grafik Arus Kas (Pemasukan vs Pengeluaran)</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600">
                        {{ $chartData['grouping'] === 'monthly' ? '📅 Agregasi Bulanan' : ($chartData['grouping'] === 'weekly' ? '📅 Agregasi Mingguan' : '📅 Agregasi Harian') }}
                    </span>
                </h3>
                <p class="text-[11px] text-slate-400 mt-0.5">
                    Perbandingan tren uang masuk dan uang keluar pada rentang waktu terpilih
                </p>
            </div>

            <div class="flex items-center gap-3 text-[10px] sm:text-xs font-semibold">
                <span class="flex items-center gap-1.5 text-emerald-700">
                    <span class="w-2.5 h-2.5 rounded bg-emerald-500"></span>
                    <span>Pemasukan</span>
                </span>
                <span class="flex items-center gap-1.5 text-rose-700">
                    <span class="w-2.5 h-2.5 rounded bg-rose-500"></span>
                    <span>Pengeluaran</span>
                </span>
            </div>
        </div>

        {{-- Canvas Container --}}
        <div class="relative h-64 sm:h-80 w-full">
            <canvas id="cashflowDailyChart"></canvas>
        </div>
    </div>

    {{-- Unified Ledger / Transaction Feed Section --}}
    <div class="space-y-3">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="history" class="w-4 h-4 text-slate-600"></i>
                    <span>Buku Kas & Riwayat Transaksi Terpadu</span>
                </h2>
                <p class="text-[10px] sm:text-xs text-slate-400 mt-0.5">
                    Menampilkan total <strong>{{ $paginatedLedger->total() }}</strong> catatan transaksi pergerakan uang
                </p>
            </div>
        </div>

        @if ($paginatedLedger->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 sm:p-12 text-center">
                <i data-lucide="receipt" class="w-8 h-8 sm:w-10 sm:h-10 text-slate-300 mx-auto mb-2"></i>
                <h3 class="font-bold text-slate-700 text-xs sm:text-sm">Tidak Ada Transaksi</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">
                    Tidak ditemukan transaksi pada filter yang dipilih.
                </p>
            </div>
        @else
            {{-- Desktop Table View --}}
            <div class="hidden md:block bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/80 text-slate-400 font-bold uppercase text-[10px]">
                            <th class="text-left px-4 py-3">Tanggal</th>
                            <th class="text-left px-3 py-3">Proyek</th>
                            <th class="text-left px-3 py-3">Kategori / Pos</th>
                            <th class="text-left px-3 py-3">Uraian / Keterangan</th>
                            <th class="text-left px-3 py-3">Dicatat Oleh</th>
                            <th class="text-right px-4 py-3">Nominal (Rp)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach ($paginatedLedger as $item)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-4 py-3 text-slate-500 whitespace-nowrap">
                                    {{ $item->date->format('d M Y') }}
                                </td>
                                <td class="px-3 py-3 font-semibold text-slate-800 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1">
                                        <span>🏗️</span>
                                        <span class="truncate max-w-[140px]" title="{{ $item->project_name }}">{{ $item->project_name }}</span>
                                    </span>
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ $item->badge_color }}">
                                        {{ $item->type_label }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-slate-700">
                                    <div class="font-bold text-slate-800">{{ $item->title }}</div>
                                    @if ($item->description)
                                        <div class="text-[10px] text-slate-400 italic truncate max-w-sm">{{ $item->description }}</div>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-slate-500 whitespace-nowrap text-[11px]">
                                    {{ $item->recorded_by }}
                                </td>
                                <td class="px-4 py-3 text-right font-black whitespace-nowrap text-xs sm:text-sm {{ $item->is_income ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $item->is_income ? '+' : '-' }}Rp {{ number_format($item->amount) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Compact Card List --}}
            <div class="md:hidden space-y-2">
                @foreach ($paginatedLedger as $item)
                    <div class="bg-white p-3 rounded-xl border border-slate-200/90 shadow-2xs space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="text-[10px] font-semibold text-slate-400">
                                    {{ $item->date->format('d M Y') }}
                                </span>
                                <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[9px] font-bold {{ $item->badge_color }}">
                                    {{ $item->type_label }}
                                </span>
                            </div>
                            <span class="text-[10px] font-semibold text-slate-500 truncate max-w-[120px]">
                                🏗️ {{ $item->project_name }}
                            </span>
                        </div>

                        <div class="flex items-baseline justify-between gap-2 border-t border-slate-100 pt-1.5">
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-bold text-slate-800 truncate">{{ $item->title }}</div>
                                @if ($item->description)
                                    <div class="text-[10px] text-slate-400 italic truncate">{{ $item->description }}</div>
                                @endif
                            </div>
                            <div class="text-xs font-black shrink-0 {{ $item->is_income ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $item->is_income ? '+' : '-' }}Rp {{ number_format($item->amount) }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination Links --}}
            <div class="pt-2">
                {{ $paginatedLedger->links() }}
            </div>
        @endif
    </div>

    {{-- Chart.js Initialization Script --}}
    <script>
        (function() {
            function renderCashflowChart() {
                const ctx = document.getElementById('cashflowDailyChart');
                if (!ctx) return;
                if (typeof Chart === 'undefined') {
                    setTimeout(renderCashflowChart, 100);
                    return;
                }

                const chartData = @json($chartData);
                if (!chartData || !chartData.labels || chartData.labels.length === 0) return;

                if (window._cashflowChartInstance) {
                    window._cashflowChartInstance.destroy();
                }

                window._cashflowChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: chartData.labels,
                        datasets: [
                            {
                                label: 'Pemasukan (Termin)',
                                data: chartData.incomeData,
                                backgroundColor: 'rgba(16, 185, 129, 0.85)',
                                borderColor: 'rgb(16, 185, 129)',
                                borderWidth: 1,
                                borderRadius: 4,
                                barPercentage: 0.6,
                            },
                            {
                                label: 'Pengeluaran (Fisik & Prive)',
                                data: chartData.expenseData,
                                backgroundColor: 'rgba(244, 63, 94, 0.85)',
                                borderColor: 'rgb(244, 63, 94)',
                                borderWidth: 1,
                                borderRadius: 4,
                                barPercentage: 0.6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(15, 23, 42, 0.95)',
                                titleFont: { size: 12, weight: 'bold' },
                                bodyFont: { size: 11 },
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    label: function (context) {
                                        let label = context.dataset.label || '';
                                        if (label) {
                                            label += ': ';
                                        }
                                        if (context.parsed.y !== null) {
                                            label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                                        }
                                        return label;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: { size: 10 },
                                    color: '#64748b',
                                    maxRotation: 45,
                                    minRotation: 0,
                                    autoSkip: true,
                                    maxTicksLimit: 18
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(226, 232, 240, 0.6)',
                                    borderDash: [3, 3]
                                },
                                ticks: {
                                    font: { size: 10 },
                                    color: '#64748b',
                                    callback: function (value) {
                                        if (value >= 1000000000) return (value / 1000000000).toFixed(1) + 'M';
                                        if (value >= 1000000) return (value / 1000000).toFixed(0) + 'jt';
                                        if (value >= 1000) return (value / 1000).toFixed(0) + 'rb';
                                        return value;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', renderCashflowChart);
            } else {
                renderCashflowChart();
            }
        })();
    </script>
</x-layouts.admin>
