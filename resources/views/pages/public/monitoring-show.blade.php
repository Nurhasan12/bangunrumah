<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Progress Monitoring — {{ $project->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body
    class="bg-gradient-to-br from-slate-50 via-teal-50/20 to-sky-50/30 text-slate-800 min-h-screen flex flex-col justify-between antialiased font-sans pb-6">

    {{-- Top Header Bar --}}
    <header
        class="border-b border-slate-200/80 bg-white/90 backdrop-blur-md sticky top-0 z-40 px-3.5 py-3 sm:px-6 sm:py-4 shadow-xs">
        <div class="max-w-6xl mx-auto flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <div
                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-600 to-brand-700 flex items-center justify-center shadow-md shadow-brand-600/20 group-hover:scale-105 transition-transform overflow-hidden p-2">
                    <img src="{{ asset('logo.png') }}" alt="Logo bangunrumah.biz.id - Jasa Bangun & Renovasi Rumah"
                        class="w-full h-full object-contain">
                </div>
                <div class="min-w-0">
                    <h1
                        class="text-xs sm:text-sm font-bold text-slate-800 tracking-tight truncate flex items-center gap-1.5">
                        <span
                            class="text-lg font-extrabold text-slate-900 tracking-tight block leading-none">bangunrumah<span
                                class="text-brand-600">.biz.id</span></span>
                        <span
                            class="text-[9px] sm:text-[10px] font-bold bg-teal-50 text-teal-700 border border-teal-200 px-2 py-0.5 rounded-full shrink-0">
                            {{ $project->public_code }}
                        </span>
                    </h1>
                    <p class="text-[9px] sm:text-[10px] text-slate-500 font-medium truncate">Monitoring Progress Online
                    </p>
                </div>
            </div>
            <a href="{{ route('public.monitoring.index') }}"
                class="text-[11px] sm:text-xs font-semibold text-slate-500 hover:text-teal-700 bg-slate-100 hover:bg-teal-50 px-2.5 py-1.5 rounded-xl transition-all shrink-0 flex items-center gap-1">
                <i data-lucide="key" class="w-3 h-3 text-teal-600"></i>
                <span class="hidden xs:inline">Ganti</span> Kode
            </a>
        </div>
    </header>

    {{-- Main Progress Dashboard --}}
    <main class="flex-1 max-w-6xl w-full mx-auto px-3.5 py-4 sm:p-6 space-y-4 sm:space-y-6">

        {{-- Project Overview Banner --}}
        <div
            class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 p-4 sm:p-6 shadow-xs space-y-4 sm:space-y-6">
            <div
                class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4 sm:pb-5">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span
                            class="px-2.5 py-0.5 rounded-full text-[9px] sm:text-[10px] font-bold uppercase tracking-wider
                            {{ $project->status === 'berjalan' ? 'bg-blue-50 text-blue-700 border border-blue-200' : ($project->status === 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                            ● Proyek {{ $project->statusLabel() }}
                        </span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight leading-snug">
                        {{ $project->name }}</h2>
                    <div class="text-xs text-slate-500 flex flex-wrap items-center gap-x-2 gap-y-1 pt-0.5">
                        <span>Pemilik: <strong class="text-slate-700">{{ $project->client_name }}</strong></span>
                        <span class="text-slate-300">•</span>
                        <span>Lokasi: <strong class="text-slate-700">{{ $project->location }}</strong></span>
                    </div>
                </div>

                {{-- Overall Progress Box (Optimized for Mobile) --}}
                <div
                    class="bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-200/90 rounded-2xl p-3.5 sm:p-4 text-center w-full sm:w-auto sm:min-w-[210px] shrink-0 shadow-xs">
                    <div class="flex items-center sm:block justify-between gap-3">
                        <div class="text-left sm:text-center">
                            <div
                                class="text-[9px] sm:text-[10px] font-extrabold uppercase tracking-wider text-emerald-800">
                                Progress Fisik Total</div>
                            <div class="text-2xl sm:text-3xl font-black text-emerald-700 mt-0.5">
                                {{ $project->overallProgress() }}%</div>
                        </div>
                        <div
                            class="w-24 sm:w-full bg-emerald-200/70 rounded-full h-2.5 sm:h-2 overflow-hidden border border-emerald-300/50 shrink-0">
                            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 h-full rounded-full transition-all duration-500"
                                style="width: {{ $project->overallProgress() }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stat Cards --}}
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 sm:gap-3 text-xs text-slate-600">
                <div class="bg-slate-50 p-3 sm:p-3.5 rounded-xl sm:rounded-2xl border border-slate-100">
                    <span class="text-slate-400 text-[9px] sm:text-[10px] uppercase font-bold block mb-0.5">Tanggal
                        Mulai</span>
                    <span
                        class="font-bold text-slate-800 text-xs sm:text-xs">{{ $project->start_date ? $project->start_date->format('d M Y') : '-' }}</span>
                </div>
                <div class="bg-slate-50 p-3 sm:p-3.5 rounded-xl sm:rounded-2xl border border-slate-100">
                    <span class="text-slate-400 text-[9px] sm:text-[10px] uppercase font-bold block mb-0.5">Target
                        Selesai</span>
                    <span
                        class="font-bold text-slate-800 text-xs sm:text-xs">{{ $project->target_end_date ? $project->target_end_date->format('d M Y') : '-' }}</span>
                </div>
                <div class="bg-emerald-50/60 p-3 sm:p-3.5 rounded-xl sm:rounded-2xl border border-emerald-100/80">
                    <span class="text-emerald-700 text-[9px] sm:text-[10px] uppercase font-bold block mb-0.5">Total
                        Dana Cair</span>
                    <span class="font-extrabold text-emerald-700 text-xs sm:text-sm">Rp
                        {{ number_format($project->totalDanaCair()) }}</span>
                </div>
                <div class="bg-amber-50/60 p-3 sm:p-3.5 rounded-xl sm:rounded-2xl border border-amber-100/80">
                    <span class="text-amber-700 text-[9px] sm:text-[10px] uppercase font-bold block mb-0.5">Total
                        Pengeluaran</span>
                    <span class="font-extrabold text-amber-700 text-xs sm:text-sm">Rp
                        {{ number_format($project->totalPengeluaranReal()) }}</span>
                </div>
                <div
                    class="bg-slate-50 p-3 sm:p-3.5 rounded-xl sm:rounded-2xl border border-slate-100 col-span-2 sm:col-span-1">
                    <span class="text-slate-500 text-[9px] sm:text-[10px] uppercase font-bold block mb-0.5">Sisa Kas (Ready Cash)</span>
                    <span class="font-extrabold {{ $project->sisaKasTangan() >= 0 ? 'text-teal-700' : 'text-rose-600' }} text-xs sm:text-sm">
                        Rp {{ number_format($project->sisaKasTangan()) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Work Items Monitoring Table & Mobile Cards Grouped by Category --}}
        <div class="space-y-3.5 sm:space-y-4" x-data="{ selectedFloor: 'all' }">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                <h3 class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-1.5">
                    <i data-lucide="list-checks" class="w-4 h-4 text-teal-600"></i>
                    Detail Progress Pekerjaan Konstruksi
                </h3>

                {{-- Floor Filter Pills (Horizontal Scrollable on Mobile) --}}
                <div
                    class="flex items-center gap-1 bg-white p-1 rounded-xl sm:rounded-2xl border border-slate-200 shadow-xs text-xs overflow-x-auto no-scrollbar w-full sm:w-auto">
                    <button @click="selectedFloor = 'all'"
                        :class="selectedFloor === 'all' ? 'bg-teal-600 text-white font-bold shadow-xs' :
                            'text-slate-600 hover:bg-slate-50'"
                        class="px-3 py-1.5 rounded-lg sm:rounded-xl transition-all whitespace-nowrap text-xs">
                        Semua
                    </button>
                    <button @click="selectedFloor = 'lantai_1'"
                        :class="selectedFloor === 'lantai_1' ? 'bg-teal-600 text-white font-bold shadow-xs' :
                            'text-slate-600 hover:bg-slate-50'"
                        class="px-3 py-1.5 rounded-lg sm:rounded-xl transition-all whitespace-nowrap text-xs">
                        Lantai 1
                    </button>
                    <button @click="selectedFloor = 'lantai_2'"
                        :class="selectedFloor === 'lantai_2' ? 'bg-teal-600 text-white font-bold shadow-xs' :
                            'text-slate-600 hover:bg-slate-50'"
                        class="px-3 py-1.5 rounded-lg sm:rounded-xl transition-all whitespace-nowrap text-xs">
                        Lantai 2
                    </button>
                    <button @click="selectedFloor = 'umum'"
                        :class="selectedFloor === 'umum' ? 'bg-teal-600 text-white font-bold shadow-xs' :
                            'text-slate-600 hover:bg-slate-50'"
                        class="px-3 py-1.5 rounded-lg sm:rounded-xl transition-all whitespace-nowrap text-xs">
                        Finishing / Umum
                    </button>
                </div>
            </div>

            @if ($project->workCategories->isEmpty())
                <div
                    class="bg-white rounded-2xl sm:rounded-3xl border border-dashed border-slate-300 p-8 sm:p-12 text-center">
                    <i data-lucide="clipboard" class="w-8 h-8 text-slate-400 mx-auto mb-2"></i>
                    <p class="text-xs font-semibold text-slate-500">Belum ada kategori pekerjaan yang dicatat</p>
                </div>
            @else
                @foreach ($project->workCategories as $cat)
                    <div x-show="selectedFloor === 'all' || selectedFloor === '{{ $cat->floor }}'"
                        class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 overflow-hidden shadow-xs space-y-0">
                        {{-- Category Header (Left: Name & Floor, Right: Status & Process Bar) --}}
                        <div
                            class="bg-slate-50/90 px-4 py-3 sm:px-5 sm:py-3.5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-4">
                            {{-- Left: Category Name & Floor --}}
                            <div class="flex items-center gap-2 min-w-0 flex-1">
                                <span class="w-2.5 h-2.5 rounded-full bg-teal-500 shrink-0"></span>
                                <h4 class="text-xs sm:text-sm font-extrabold text-slate-800 truncate">
                                    {{ $cat->name }}</h4>
                                <span
                                    class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-white text-slate-600 border border-slate-200 shrink-0">
                                    {{ $cat->floorLabel() }}
                                </span>
                            </div>

                            @php
                                $catProgress = $cat->progressPercent();
                                $catStatusBg =
                                    $catProgress >= 100
                                        ? 'bg-emerald-100 text-emerald-800 border-emerald-200'
                                        : ($catProgress > 0
                                            ? 'bg-sky-100 text-sky-800 border-sky-200'
                                            : 'bg-slate-100 text-slate-500 border-slate-200');
                                $catStatusText =
                                    $catProgress >= 100
                                        ? '✓ Selesai'
                                        : ($catProgress > 0
                                            ? '⏳ Dalam Proses'
                                            : 'Belum Mulai');
                            @endphp

                            {{-- Right: Status Badge & Process Bar side-by-side --}}
                            <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0">
                                <span
                                    class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $catStatusBg }} border">
                                    {{ $catStatusText }}
                                </span>
                                <div class="flex items-center gap-2 w-28 sm:w-32">
                                    <div
                                        class="flex-1 bg-slate-200/80 rounded-full h-2 overflow-hidden border border-slate-200">
                                        <div class="bg-gradient-to-r from-teal-500 to-emerald-500 h-full rounded-full transition-all duration-300"
                                            style="width: {{ $catProgress }}%"></div>
                                    </div>
                                    <span class="text-xs font-black text-teal-700 w-9 text-right shrink-0">
                                        {{ $catProgress }}%
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Desktop Table View --}}
                        <div class="hidden sm:block overflow-x-auto">
                            <table class="w-full text-xs">
                                <thead>
                                    <tr
                                        class="bg-slate-50/40 text-slate-400 font-semibold uppercase text-[10px] border-b border-slate-100">
                                        <th class="text-left px-5 py-2.5">Detail Pekerjaan</th>
                                        <th class="text-left px-5 py-2.5"></th>
                                        <th class="text-center px-3 py-2.5 w-32">Status</th>
                                        <th class="text-right px-5 py-2.5 w-48">Persentase Progress</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse ($cat->workItems as $item)
                                        <tr class="hover:bg-teal-50/30 transition-all">
                                            <!-- Kolom 1: Nama Item & Catatan -->
                                            <td class="px-5 py-3 font-semibold text-slate-800">
                                                <div>{{ $item->name }}</div>
                                                @if ($item->rab_note && $item->rab_status !== 'rab_awal')
                                                    <div class="text-[10px] text-slate-500 font-normal italic mt-0.5">
                                                        💬 {{ $item->rab_note }}
                                                    </div>
                                                @endif
                                            </td>

                                            <!-- Kolom 2: Status RAB (Kolom Baru) -->
                                            <td class="px-3 py-3 text-center whitespace-nowrap">
                                                @if ($item->rab_status && $item->rab_status !== 'rab_awal')
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] font-extrabold border {{ $item->rabBadgeClass() }}"
                                                        @if ($item->rab_note) title="{{ $item->rab_note }}" @endif>
                                                        {{ $item->rabStatusLabel() }}
                                                    </span>
                                                @else
                                                    <span class="text-slate-300 text-xs">-</span>
                                                @endif
                                            </td>

                                            <!-- Kolom 3: Status Progress (Badge Status) -->
                                            <td class="px-3 py-3 text-center whitespace-nowrap">
                                                @if ($item->progress_percent >= 100)
                                                    <span
                                                        class="inline-flex items-center justify-center w-28 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                        ✓ Selesai
                                                    </span>
                                                @elseif ($item->progress_percent > 0)
                                                    <span
                                                        class="inline-flex items-center justify-center w-28 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-100 text-sky-800 border border-sky-200">
                                                        ⏳ Dalam Proses
                                                    </span>
                                                @else
                                                    <span
                                                        class="inline-flex items-center justify-center w-28 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                                        Belum Mulai
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- Kolom 4: Progress Bar & Persentase -->
                                            <td class="px-5 py-3 text-right">
                                                <div class="flex items-center justify-end gap-3">
                                                    <div
                                                        class="w-28 bg-slate-100 rounded-full h-2 overflow-hidden border border-slate-200 shrink-0">
                                                        <div class="bg-gradient-to-r from-teal-500 to-emerald-500 h-full rounded-full transition-all duration-300"
                                                            style="width: {{ min(100, $item->progress_percent) }}%">
                                                        </div>
                                                    </div>
                                                    <span
                                                        class="font-extrabold text-teal-700 text-xs w-9 text-right shrink-0">
                                                        {{ $item->progress_percent }}%
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-5 py-4 text-center text-slate-400 italic">
                                                Belum ada sub-pekerjaan pada kategori ini
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Mobile Cards List View --}}
                        <div class="block sm:hidden divide-y divide-slate-100">
                            @forelse ($cat->workItems as $item)
                                <div class="p-3.5 space-y-2 hover:bg-teal-50/20 transition-all">
                                    <div class="flex items-center justify-between gap-2">
                                        <div>
                                            <h5 class="text-xs font-bold text-slate-800 leading-snug">
                                                {{ $item->name }}
                                            </h5>
                                            @if ($item->rab_status && $item->rab_status !== 'rab_awal')
                                                <span
                                                    class="inline-flex items-center px-1.5 py-0.5 rounded text-[8px] font-extrabold border mt-1 {{ $item->rabBadgeClass() }}">
                                                    {{ $item->rabStatusLabel() }}
                                                </span>
                                            @endif
                                            @if ($item->rab_note && $item->rab_status !== 'rab_awal')
                                                <div class="text-[9px] text-slate-500 font-normal italic mt-0.5">💬
                                                    {{ $item->rab_note }}</div>
                                            @endif
                                        </div>
                                        <div class="shrink-0">
                                            @if ($item->progress_percent >= 100)
                                                <span
                                                    class="inline-flex items-center justify-center w-24 px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    ✓ Selesai
                                                </span>
                                            @elseif ($item->progress_percent > 0)
                                                <span
                                                    class="inline-flex items-center justify-center w-24 px-2 py-0.5 rounded-full text-[9px] font-bold bg-sky-100 text-sky-800 border border-sky-200">
                                                    ⏳ Dalam Proses
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center justify-center w-24 px-2 py-0.5 rounded-full text-[9px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                                    Belum Mulai
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between gap-3 pt-0.5">
                                        <div
                                            class="flex-1 bg-slate-100 rounded-full h-2 overflow-hidden border border-slate-200">
                                            <div class="bg-gradient-to-r from-teal-500 to-emerald-500 h-full rounded-full transition-all duration-300"
                                                style="width: {{ min(100, $item->progress_percent) }}%"></div>
                                        </div>
                                        <span class="font-black text-teal-700 text-xs shrink-0 w-8 text-right">
                                            {{ $item->progress_percent }}%
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="p-4 text-center text-xs text-slate-400 italic">
                                    Belum ada sub-pekerjaan pada kategori ini
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200/70 bg-white/60 text-center py-3.5 text-[11px] text-slate-400 mt-6">
        BangunRumah © {{ date('Y') }} — Portal Monitoring Progress Online
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.lucide) lucide.createIcons();
        });
    </script>
</body>

</html>
