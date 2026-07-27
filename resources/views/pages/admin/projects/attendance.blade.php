<x-layouts.admin title="Absensi — {{ $project->name }}">

<nav class="flex items-center gap-2 text-xs text-slate-400 mb-5">
    <a href="{{ route('admin.projects.index') }}" class="hover:text-primary-600">Proyek</a>
    <i data-lucide="chevron-right" class="w-3 h-3"></i>
    <a href="{{ route('admin.projects.show', $project) }}" class="hover:text-primary-600 truncate max-w-xs">{{ $project->name }}</a>
    <i data-lucide="chevron-right" class="w-3 h-3"></i>
    <span class="text-slate-600 font-medium">Absensi</span>
</nav>

<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="text-base font-bold text-slate-800">Input Absensi Harian</h2>
        <p class="text-xs text-slate-500 mt-0.5">{{ $project->name }}</p>
    </div>
    <a href="{{ route('admin.projects.show', $project) }}"
       class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-700 px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 transition-all">
        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali
    </a>
</div>

<div class="grid lg:grid-cols-3 gap-5">

    {{-- LEFT: Input Form --}}
    <div class="lg:col-span-2 space-y-4">
        {{-- Date Picker --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <form method="GET" action="{{ route('admin.projects.absensi.index', $project) }}" class="flex items-center gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Absensi</label>
                    <input type="date" name="date" value="{{ $date }}" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
                <div class="pt-6">
                    <button type="submit" class="inline-flex items-center gap-1.5 bg-slate-700 hover:bg-slate-800 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>

        {{-- Absensi Input --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-700">
                    Absensi — {{ \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('l, d F Y') }}
                </h3>
                <span class="text-xs text-slate-400">{{ $projectWorkers->count() }} pekerja</span>
            </div>

            @if($projectWorkers->isEmpty())
            <div class="p-12 text-center text-xs text-slate-400">
                <i data-lucide="users" class="w-9 h-9 text-slate-300 mx-auto mb-3"></i>
                <p>Belum ada pekerja aktif di proyek ini.</p>
                <a href="{{ route('admin.projects.show', $project) }}" class="text-primary-600 hover:underline mt-1 inline-block">Tambah Pekerja →</a>
            </div>
            @else
            <form action="{{ route('admin.projects.absensi.store', $project) }}" method="POST">
                @csrf
                <input type="hidden" name="date" value="{{ $date }}">

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="bg-slate-50 border-b border-slate-100">
                            <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Pekerja</th>
                            <th class="text-center px-3 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="text-center px-3 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Lembur (jam)</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider hidden md:table-cell">Catatan</th>
                        </tr></thead>
                        <tbody class="divide-y divide-slate-50">
                        @foreach($projectWorkers as $pw)
                        @php
                            $att = $existing[$pw->worker_id] ?? null;
                            $statusOptions = [
                                'hadir'         => ['label'=>'Hadir', 'color'=>'emerald'],
                                'setengah_hari' => ['label'=>'½ Hari', 'color'=>'blue'],
                                'izin'          => ['label'=>'Izin', 'color'=>'amber'],
                                'sakit'         => ['label'=>'Sakit', 'color'=>'orange'],
                                'alpha'         => ['label'=>'Alpha', 'color'=>'red'],
                            ];
                        @endphp
                        <tr class="table-row-hover {{ $att?($att->status==='hadir'?'bg-emerald-50/40':($att->status==='alpha'?'bg-red-50/40':'')):'' }}">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center text-xs font-bold shrink-0">
                                        {{ strtoupper(substr($pw->worker->name,0,1)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-800 text-sm">{{ $pw->worker->name }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $pw->worker->jabatanLabel() }} • Rp {{ number_format($pw->worker->daily_rate) }}/hr</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3.5">
                                <div class="flex items-center justify-center gap-1 flex-wrap">
                                    @foreach($statusOptions as $val => $opt)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="attendances[{{ $pw->worker_id }}][status]"
                                               value="{{ $val }}"
                                               {{ $att && $att->status===$val ? 'checked' : ($val==='hadir'&&!$att?'checked':'') }}
                                               class="sr-only peer">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold border
                                                     peer-checked:bg-{{ $opt['color'] }}-500 peer-checked:text-white peer-checked:border-{{ $opt['color'] }}-500
                                                     bg-white border-slate-200 text-slate-500 hover:border-{{ $opt['color'] }}-400 hover:text-{{ $opt['color'] }}-600
                                                     transition-all select-none">
                                            {{ $opt['label'] }}
                                        </span>
                                    </label>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-3 py-3.5">
                                <input type="number" name="attendances[{{ $pw->worker_id }}][overtime_hours]"
                                       value="{{ $att?->overtime_hours ?? 0 }}"
                                       min="0" max="8" step="0.5"
                                       class="w-20 mx-auto block text-center rounded-xl border border-slate-200 px-2 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                            </td>
                            <td class="px-5 py-3.5 hidden md:table-cell">
                                <input type="text" name="attendances[{{ $pw->worker_id }}][notes]"
                                       value="{{ $att?->notes }}"
                                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                                       placeholder="Catatan...">
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-4 border-t border-slate-100 flex items-center gap-3">
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition-all shadow-sm">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Simpan Absensi
                    </button>
                    <span class="text-xs text-slate-400">Data akan tersimpan/diperbarui untuk tanggal {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</span>
                </div>
            </form>
            @endif
        </div>
    </div>

    {{-- RIGHT: Monthly Recap --}}
    <div class="space-y-4">
        {{-- Month Picker --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <h3 class="text-sm font-bold text-slate-700 mb-3">Rekap Bulanan</h3>
            <form method="GET" action="{{ route('admin.projects.absensi.index', $project) }}" class="flex gap-2">
                <input type="hidden" name="date" value="{{ $date }}">
                <input type="month" name="month" value="{{ $month }}"
                       class="flex-1 rounded-xl border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                <button type="submit" class="bg-slate-700 text-white text-xs font-semibold px-3 py-2 rounded-xl hover:bg-slate-800 transition-all">OK</button>
            </form>
            <p class="text-[11px] text-slate-400 mt-2">{{ $start->format('d M') }} — {{ $end->format('d M Y') }}</p>
        </div>

        {{-- Per Worker Summary --}}
        @if($projectWorkers->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-100 bg-slate-50">
                <h4 class="text-xs font-bold text-slate-600 uppercase tracking-wider">Ringkasan {{ $start->format('M Y') }}</h4>
            </div>
            <div class="divide-y divide-slate-50">
            @foreach($projectWorkers as $pw)
            @php $rec = $monthlySummary[$pw->worker_id] ?? ['hadir'=>0,'setengah_hari'=>0,'izin'=>0,'sakit'=>0,'alpha'=>0]; @endphp
            <div class="px-4 py-3">
                <div class="font-semibold text-slate-700 text-xs mb-2">{{ $pw->worker->name }}</div>
                <div class="grid grid-cols-5 gap-1 text-center">
                    @foreach(['hadir'=>['H','emerald'],'setengah_hari'=>['½','blue'],'izin'=>['I','amber'],'sakit'=>['S','orange'],'alpha'=>['A','red']] as $st=>[$lbl,$cl])
                    <div class="bg-{{ $cl }}-50 rounded-lg py-1.5">
                        <div class="text-base font-bold text-{{ $cl }}-700">{{ $rec[$st] ?? 0 }}</div>
                        <div class="text-[10px] text-{{ $cl }}-500 font-semibold">{{ $lbl }}</div>
                    </div>
                    @endforeach
                </div>
                @php
                    $totalEfektif = ($rec['hadir']??0) + ($rec['setengah_hari']??0)*0.5;
                    $estimasiUpah = $totalEfektif * $pw->worker->daily_rate;
                @endphp
                <div class="mt-2 flex items-center justify-between text-[11px]">
                    <span class="text-slate-500">Efektif: <strong class="text-slate-700">{{ $totalEfektif }} hari</strong></span>
                    <span class="text-slate-500">Est. Upah: <strong class="text-primary-600">Rp {{ number_format($estimasiUpah) }}</strong></span>
                </div>
            </div>
            @endforeach
            </div>
        </div>
        @endif

        {{-- Quick Nav --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
            <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Navigasi Cepat</h4>
            <div class="space-y-2">
                @php
                    $prevDay = \Carbon\Carbon::parse($date)->subDay()->toDateString();
                    $nextDay = \Carbon\Carbon::parse($date)->addDay()->toDateString();
                @endphp
                <a href="{{ route('admin.projects.absensi.index', array_merge([$project], ['date'=>$prevDay, 'month'=>$month])) }}"
                   class="flex items-center gap-2 text-xs font-medium text-slate-600 hover:text-primary-600 px-3 py-2 rounded-lg hover:bg-primary-50 transition-all">
                    <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
                    {{ \Carbon\Carbon::parse($prevDay)->format('d M Y') }}
                </a>
                <a href="{{ route('admin.projects.absensi.index', array_merge([$project], ['date'=>$nextDay, 'month'=>$month])) }}"
                   class="flex items-center gap-2 text-xs font-medium text-slate-600 hover:text-primary-600 px-3 py-2 rounded-lg hover:bg-primary-50 transition-all">
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                    {{ \Carbon\Carbon::parse($nextDay)->format('d M Y') }}
                </a>
                <a href="{{ route('admin.projects.absensi.index', array_merge([$project], ['date'=>today()->toDateString(), 'month'=>$month])) }}"
                   class="flex items-center gap-2 text-xs font-medium text-primary-600 hover:text-primary-800 px-3 py-2 rounded-lg hover:bg-primary-50 transition-all">
                    <i data-lucide="calendar-check" class="w-3.5 h-3.5"></i> Hari ini
                </a>
            </div>
        </div>
    </div>

</div>

</x-layouts.admin>
