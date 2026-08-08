<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Progress Monitoring — {{ $project->name }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine JS Plugins & Core -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- GSAP (GreenSock) for Physics & Spring Animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Animated Ambient Mesh Gradient Background */
        .bg-mesh {
            background-color: #f8fafc;
            background-image:
                radial-gradient(at 0% 0%, rgba(13, 148, 136, 0.12) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(59, 130, 246, 0.08) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(16, 185, 129, 0.08) 0px, transparent 50%);
            background-size: 140% 140%;
            animation: meshMove 12s ease infinite alternate;
        }

        @keyframes meshMove {
            0% {
                background-position: 0% 0%;
            }

            100% {
                background-position: 100% 100%;
            }
        }

        /* Continuous Shimmer Light Sweep on Progress Bars */
        .shimmer-bar {
            position: relative;
            overflow: hidden;
        }

        .shimmer-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.65), transparent);
            animation: shimmerSweep 2.2s infinite cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes shimmerSweep {
            0% {
                left: -100%;
            }

            100% {
                left: 200%;
            }
        }

        /* Progress Head Glow Indicator */
        .progress-glow-head {
            box-shadow: 0 0 10px 2px rgba(16, 185, 129, 0.9);
        }
    </style>
</head>

<body
    class="bg-mesh text-slate-800 min-h-screen flex flex-col justify-between antialiased font-sans pb-8 selection:bg-teal-500 selection:text-white">

    {{-- Top Header Bar --}}
    <header
        class="border-b border-slate-200/80 bg-white/80 backdrop-blur-xl sticky top-0 z-50 px-3.5 py-3 sm:px-6 sm:py-3.5 shadow-2xs">
        <div class="max-w-6xl mx-auto flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 sm:gap-3.5 min-w-0">
                <div
                    class="w-10 h-10 rounded-2xl bg-gradient-to-br from-teal-600 to-emerald-700 flex items-center justify-center shadow-md shadow-teal-600/20 hover:scale-105 active:scale-95 transition-all overflow-hidden p-2 ring-2 ring-teal-500/10">
                    <img src="{{ asset('logo.png') }}" alt="Logo bangunrumah.biz.id - Jasa Bangun & Renovasi Rumah"
                        class="w-full h-full object-contain filter drop-shadow">
                </div>
                <div class="min-w-0">
                    <h1
                        class="text-xs sm:text-sm font-bold text-slate-800 tracking-tight truncate flex items-center gap-2">
                        <span class="text-base sm:text-lg font-black text-slate-900 tracking-tight block leading-none">
                            bangunrumah<span class="text-teal-600">.biz.id</span>
                        </span>
                        <span
                            class="inline-flex items-center gap-1 text-[9px] sm:text-[10px] font-extrabold bg-teal-50 text-teal-700 border border-teal-200/80 px-2 py-0.5 rounded-full shrink-0 shadow-2xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-teal-500 animate-ping"></span>
                            {{ $project->public_code }}
                        </span>
                    </h1>
                    <p
                        class="text-[9px] sm:text-[10px] text-slate-500 font-semibold truncate flex items-center gap-1 mt-0.5">
                        <i data-lucide="activity" class="w-2.5 h-2.5 text-teal-600"></i> Monitoring Progress Online
                    </p>
                </div>
            </div>

            {{-- <a href="{{ route('public.monitoring.index') }}"
                class="group text-[11px] sm:text-xs font-bold text-slate-600 hover:text-teal-700 bg-slate-100/90 hover:bg-teal-50 px-3 py-2 rounded-xl border border-slate-200/80 hover:border-teal-200 transition-all shrink-0 flex items-center gap-1.5 active:scale-95 shadow-2xs">
                <i data-lucide="key" class="w-3.5 h-3.5 text-slate-400 group-hover:text-teal-600 transition-colors"></i>
                <span class="hidden xs:inline">Ganti</span> Kode
            </a> --}}
        </div>
    </header>

    {{-- Main Progress Dashboard --}}
    <main class="flex-1 max-w-6xl w-full mx-auto px-3.5 py-4 sm:p-6 space-y-5 sm:space-y-6">

        {{-- Project Overview Banner --}}
        <div
            class="gsap-reveal bg-white/90 backdrop-blur-md rounded-2xl sm:rounded-3xl border border-slate-200/90 p-4 sm:p-6 shadow-xl shadow-slate-200/50 space-y-4 sm:space-y-6 relative overflow-hidden">

            <div
                class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4 sm:pb-5 relative z-10">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[9px] sm:text-[10px] font-extrabold uppercase tracking-wider
                            {{ $project->status === 'berjalan' ? 'bg-blue-50 text-blue-700 border border-blue-200/80' : ($project->status === 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/80' : 'bg-amber-50 text-amber-700 border border-amber-200/80') }}">
                            <span
                                class="w-1.5 h-1.5 rounded-full {{ $project->status === 'berjalan' ? 'bg-blue-500 animate-pulse' : ($project->status === 'selesai' ? 'bg-emerald-500' : 'bg-amber-500') }}"></span>
                            ● Proyek {{ $project->statusLabel() }}
                        </span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-snug">
                        {{ $project->name }}
                    </h2>
                    <div class="text-xs text-slate-500 flex flex-wrap items-center gap-x-3 gap-y-1 pt-0.5 font-medium">
                        <span class="flex items-center gap-1">
                            <i data-lucide="user" class="w-3.5 h-3.5 text-slate-400"></i>
                            Pemilik: <strong class="text-slate-800 font-semibold">{{ $project->client_name }}</strong>
                        </span>
                        <span class="text-slate-300">•</span>
                        <span class="flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i>
                            Lokasi: <strong class="text-slate-800 font-semibold">{{ $project->location }}</strong>
                        </span>
                    </div>
                </div>

                {{-- Overall Progress Box --}}
                <div
                    class="bg-gradient-to-br from-slate-900 via-slate-800 to-teal-950 text-white rounded-2xl p-4 sm:p-5 text-center w-full sm:w-auto sm:min-w-[240px] shrink-0 shadow-lg shadow-slate-900/15 relative overflow-hidden group">
                    <div class="flex items-center sm:block justify-between gap-3 relative z-10">
                        <div class="text-left sm:text-center">
                            <div
                                class="text-[9px] sm:text-[10px] font-black uppercase tracking-widest text-teal-400 flex items-center justify-start sm:justify-center gap-1">
                                <i data-lucide="trending-up" class="w-3.5 h-3.5"></i>
                                Progress Fisik Total
                            </div>
                            <div class="text-3xl sm:text-4xl font-black text-white mt-1 tracking-tight">
                                <span class="gsap-counter" data-target="{{ $project->overallProgress() }}">0</span><span
                                    class="text-teal-400 text-xl sm:text-2xl">%</span>
                            </div>
                        </div>

                        {{-- Progress Bar --}}
                        <div
                            class="w-28 sm:w-full bg-slate-700/60 rounded-full h-3 overflow-hidden border border-slate-600/50 shrink-0 mt-2 p-0.5 relative">
                            <div class="gsap-progress-bar bg-gradient-to-r from-teal-400 to-emerald-400 h-full rounded-full relative shimmer-bar"
                                data-progress="{{ $project->overallProgress() }}" style="width: 0%">
                                <div
                                    class="absolute right-0 top-1/2 -translate-y-1/2 w-2 h-2 bg-white rounded-full progress-glow-head">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stat Cards --}}
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 sm:gap-3 text-xs text-slate-600">
                <div class="gsap-stat bg-slate-50/80 p-3 sm:p-3.5 rounded-xl sm:rounded-2xl border border-slate-200/60">
                    <span class="text-slate-400 text-[9px] sm:text-[10px] uppercase font-bold block mb-0.5">Tanggal
                        Mulai</span>
                    <span class="font-bold text-slate-800 text-xs sm:text-xs block truncate">
                        {{ $project->start_date ? $project->start_date->format('d M Y') : '-' }}
                    </span>
                </div>
                <div class="gsap-stat bg-slate-50/80 p-3 sm:p-3.5 rounded-xl sm:rounded-2xl border border-slate-200/60">
                    <span class="text-slate-400 text-[9px] sm:text-[10px] uppercase font-bold block mb-0.5">Target
                        Selesai</span>
                    <span class="font-bold text-slate-800 text-xs sm:text-xs block truncate">
                        {{ $project->target_end_date ? $project->target_end_date->format('d M Y') : '-' }}
                    </span>
                </div>
                <div
                    class="gsap-stat bg-emerald-50/60 p-3 sm:p-3.5 rounded-xl sm:rounded-2xl border border-emerald-100/80">
                    <span class="text-emerald-700 text-[9px] sm:text-[10px] uppercase font-bold block mb-0.5">Total Dana
                        Cair</span>
                    <span class="font-extrabold text-emerald-700 text-xs sm:text-sm block truncate">
                        Rp {{ number_format($project->totalDanaCair()) }}
                    </span>
                </div>
                <div class="gsap-stat bg-amber-50/60 p-3 sm:p-3.5 rounded-xl sm:rounded-2xl border border-amber-100/80">
                    <span class="text-amber-700 text-[9px] sm:text-[10px] uppercase font-bold block mb-0.5">Total
                        Pengeluaran</span>
                    <span class="font-extrabold text-amber-700 text-xs sm:text-sm block truncate">
                        Rp {{ number_format($project->totalPengeluaranNett()) }}
                    </span>
                </div>
                <div
                    class="gsap-stat bg-teal-50/60 p-3 sm:p-3.5 rounded-xl sm:rounded-2xl border border-teal-100/80 col-span-2 sm:col-span-1">
                    <span class="text-teal-700 text-[9px] sm:text-[10px] uppercase font-bold block mb-0.5">Sisa Kas
                        (Ready Cash)</span>
                    <span
                        class="font-extrabold {{ $project->sisaKasNett() >= 0 ? 'text-teal-700' : 'text-rose-600' }} text-xs sm:text-sm block truncate">
                        Rp {{ number_format($project->sisaKasNett()) }}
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

                {{-- Floor Filter Pills --}}
                <div
                    class="flex items-center gap-1 bg-white p-1 rounded-xl sm:rounded-2xl border border-slate-200 shadow-2xs text-xs overflow-x-auto no-scrollbar w-full sm:w-auto">
                    <button @click="selectedFloor = 'all'"
                        :class="selectedFloor === 'all' ? 'bg-teal-600 text-white font-bold shadow-2xs' :
                            'text-slate-600 hover:bg-slate-50'"
                        class="px-3 py-1.5 rounded-lg sm:rounded-xl transition-all whitespace-nowrap text-xs">
                        Semua
                    </button>
                    <button @click="selectedFloor = 'lantai_1'"
                        :class="selectedFloor === 'lantai_1' ? 'bg-teal-600 text-white font-bold shadow-2xs' :
                            'text-slate-600 hover:bg-slate-50'"
                        class="px-3 py-1.5 rounded-lg sm:rounded-xl transition-all whitespace-nowrap text-xs">
                        Lantai 1
                    </button>
                    <button @click="selectedFloor = 'lantai_2'"
                        :class="selectedFloor === 'lantai_2' ? 'bg-teal-600 text-white font-bold shadow-2xs' :
                            'text-slate-600 hover:bg-slate-50'"
                        class="px-3 py-1.5 rounded-lg sm:rounded-xl transition-all whitespace-nowrap text-xs">
                        Lantai 2
                    </button>
                    <button @click="selectedFloor = 'umum'"
                        :class="selectedFloor === 'umum' ? 'bg-teal-600 text-white font-bold shadow-2xs' :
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
                        x-data="{ expanded: true }"
                        class="gsap-reveal bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 overflow-hidden shadow-2xs space-y-0 hover:shadow-md transition-shadow">

                        {{-- Category Header (Collapsible Accordion) --}}
                        <div @click="expanded = !expanded"
                            class="bg-slate-50/90 hover:bg-slate-100/90 px-4 py-3 sm:px-5 sm:py-3.5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-4 cursor-pointer select-none transition-colors">

                            {{-- Left: Category Name & Floor Badge --}}
                            <div class="flex items-center gap-2 min-w-0 flex-1">
                                <i data-lucide="chevron-down"
                                    class="w-4 h-4 text-slate-400 transition-transform duration-300 shrink-0"
                                    :class="{ 'rotate-180': !expanded }"></i>
                                <span class="w-2.5 h-2.5 rounded-full bg-teal-500 shrink-0"></span>
                                <h4 class="text-xs sm:text-sm font-extrabold text-slate-800 truncate">
                                    {{ $cat->name }}
                                </h4>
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

                            {{-- Right: Status Badge & Process Bar --}}
                            <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0">
                                <span
                                    class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $catStatusBg }} border">
                                    {{ $catStatusText }}
                                </span>
                                <div class="flex items-center gap-2 w-28 sm:w-32">
                                    <div
                                        class="flex-1 bg-slate-200/80 rounded-full h-2 overflow-hidden border border-slate-200 relative">
                                        <div class="gsap-progress-bar bg-gradient-to-r from-teal-500 to-emerald-500 h-full rounded-full shimmer-bar"
                                            data-progress="{{ $catProgress }}" style="width: 0%"></div>
                                    </div>
                                    <span class="text-xs font-black text-teal-700 w-9 text-right shrink-0">
                                        <span class="gsap-counter" data-target="{{ $catProgress }}">0</span>%
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Accordion Content Body --}}
                        <div x-show="expanded" x-collapse>

                            {{-- Desktop Table View --}}
                            <div class="hidden sm:block overflow-x-auto">
                                <table class="w-full text-xs">
                                    <thead>
                                        <tr
                                            class="bg-slate-50/40 text-slate-400 font-semibold uppercase text-[10px] border-b border-slate-100">
                                            <th class="text-left px-5 py-2.5">Detail Pekerjaan</th>
                                            <th class="text-center px-3 py-2.5 w-32">Status RAB</th>
                                            <th class="text-center px-3 py-2.5 w-32">Status</th>
                                            <th class="text-right px-5 py-2.5 w-48">Persentase Progress</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @forelse ($cat->workItems as $item)
                                            <tr class="hover:bg-teal-50/30 transition-all">
                                                <!-- Kolom 1: Nama Item & Catatan RAB -->
                                                <td class="px-5 py-3 font-semibold text-slate-800">
                                                    <div>{{ $item->name }}</div>
                                                    @if ($item->rab_note && $item->rab_status !== 'rab_awal')
                                                        <div
                                                            class="text-[10px] text-slate-500 font-normal italic mt-0.5 flex items-center gap-1">
                                                            💬 {{ $item->rab_note }}
                                                        </div>
                                                    @endif
                                                </td>

                                                <!-- Kolom 2: Status RAB -->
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

                                                <!-- Kolom 4: Progress Bar & Persentase Counter -->
                                                <td class="px-5 py-3 text-right">
                                                    <div class="flex items-center justify-end gap-3">
                                                        <div
                                                            class="w-28 bg-slate-100 rounded-full h-2 overflow-hidden border border-slate-200 shrink-0 relative">
                                                            <div class="gsap-progress-bar bg-gradient-to-r from-teal-500 to-emerald-500 h-full rounded-full shimmer-bar"
                                                                data-progress="{{ min(100, $item->progress_percent) }}"
                                                                style="width: 0%">
                                                            </div>
                                                        </div>
                                                        <span
                                                            class="font-extrabold text-teal-700 text-xs w-9 text-right shrink-0">
                                                            <span class="gsap-counter"
                                                                data-target="{{ $item->progress_percent }}">0</span>%
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4"
                                                    class="px-5 py-4 text-center text-slate-400 italic">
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
                                        <div class="flex items-start justify-between gap-2">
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
                                                        {{ $item->rab_note }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="shrink-0">
                                                @if ($item->progress_percent >= 100)
                                                    <span
                                                        class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                        ✓ Selesai
                                                    </span>
                                                @elseif ($item->progress_percent > 0)
                                                    <span
                                                        class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[9px] font-bold bg-sky-100 text-sky-800 border border-sky-200">
                                                        ⏳ Dalam Proses
                                                    </span>
                                                @else
                                                    <span
                                                        class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[9px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                                        Belum Mulai
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between gap-3 pt-0.5">
                                            <div
                                                class="flex-1 bg-slate-100 rounded-full h-2 overflow-hidden border border-slate-200 relative">
                                                <div class="gsap-progress-bar bg-gradient-to-r from-teal-500 to-emerald-500 h-full rounded-full shimmer-bar"
                                                    data-progress="{{ min(100, $item->progress_percent) }}"
                                                    style="width: 0%"></div>
                                            </div>
                                            <span class="font-black text-teal-700 text-xs shrink-0 w-8 text-right">
                                                <span class="gsap-counter"
                                                    data-target="{{ $item->progress_percent }}">0</span>%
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
                    </div>
                @endforeach
            @endif
        </div>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200/70 bg-white/60 text-center py-3.5 text-[11px] text-slate-400 mt-6">
        BangunRumah © {{ date('Y') }} — Portal Monitoring Progress Online
    </footer>

    <!-- GSAP Physics Animation Engine Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.lucide) lucide.createIcons();

            gsap.registerPlugin(ScrollTrigger);

            // 1. Entrance Fade-In Slide Up Animation for Cards & Stat Boxes
            gsap.from(".gsap-reveal", {
                duration: 0.7,
                y: 24,
                opacity: 0,
                stagger: 0.12,
                ease: "power3.out"
            });

            gsap.from(".gsap-stat", {
                duration: 0.5,
                scale: 0.92,
                opacity: 0,
                stagger: 0.06,
                delay: 0.2,
                ease: "back.out(1.5)"
            });

            // 2. Physics Elastic Spring Fill Animation for ALL Progress Bars
            gsap.utils.toArray(".gsap-progress-bar").forEach(bar => {
                const targetProgress = parseFloat(bar.getAttribute("data-progress")) || 0;
                gsap.to(bar, {
                    width: targetProgress + "%",
                    duration: 1.6,
                    ease: "elastic.out(1, 0.6)",
                    scrollTrigger: {
                        trigger: bar,
                        start: "top 95%",
                    }
                });
            });

            // 3. Dynamic Number Count-Up Animation (0% -> target%)
            gsap.utils.toArray(".gsap-counter").forEach(counter => {
                const targetValue = parseFloat(counter.getAttribute("data-target")) || 0;
                gsap.to(counter, {
                    innerText: targetValue,
                    duration: 1.4,
                    snap: {
                        innerText: 1
                    },
                    ease: "power2.out",
                    scrollTrigger: {
                        trigger: counter,
                        start: "top 95%",
                    }
                });
            });
        });
    </script>
</body>

</html>
