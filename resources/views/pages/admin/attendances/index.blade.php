<x-layouts.admin title="Absensi Proyek">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-lg font-bold text-slate-800">Absensi Harian & Cut-Off Sabtuan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Input kehadiran harian pekerja per proyek dan pantau rekap mingguan sabtuan</p>
        </div>

        @if($project)
        <div class="flex gap-2">
            <a href="{{ route('admin.projects.show', [$project, 'tab' => 'payroll']) }}"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                <i data-lucide="banknote" class="w-4 h-4"></i> Generate Payroll Sabtuan
            </a>
        </div>
        @endif
    </div>

    {{-- Filter Bar: Select Project & Select Date --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm mb-6">
        <form action="{{ route('admin.attendances.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[220px]">
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih Proyek *</label>
                <select name="project_id" onchange="this.form.submit()"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" {{ $selectedProjectId == $p->id ? 'selected' : '' }}>
                            {{ $p->name }} ({{ $p->location }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Absen *</label>
                <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"
                       class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>

            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all">
                Tampilkan
            </button>
        </form>
    </div>

    @if(!$project)
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-14 text-center">
            <i data-lucide="building-2" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
            <p class="text-sm font-semibold text-slate-600 mb-1">Belum Ada Proyek Dipilih</p>
            <p class="text-xs text-slate-400">Pilih proyek di atas untuk mencatat absensi harian</p>
        </div>
    @else

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Column 1 & 2: Daily Attendance Form --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm">
                            Absensi Harian — {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Proyek: {{ $project->name }}</p>
                    </div>
                    <span class="text-xs font-semibold text-primary-700 bg-primary-50 border border-primary-200 px-2.5 py-1 rounded-full">
                        {{ $projectWorkers->count() }} Pekerja Terdaftar
                    </span>
                </div>

                @if($projectWorkers->isEmpty())
                    <div class="p-12 text-center text-xs text-slate-400">
                        <i data-lucide="users" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                        <p class="font-semibold text-slate-500 mb-1">Belum ada pekerja di-assign ke proyek ini</p>
                        <p>Buka halaman proyek > Tab Tenaga Kerja untuk menugaskan pekerja</p>
                    </div>
                @else
                    <form action="{{ route('admin.projects.absensi.store', $project) }}" method="POST">
                        @csrf
                        <input type="hidden" name="date" value="{{ $date }}">

                        <div class="divide-y divide-slate-100">
                            @foreach($projectWorkers as $pw)
                                @php
                                    $w = $pw->worker;
                                    $att = $existing->get($w->id);
                                    $currentStatus = $att->status ?? 'hadir';
                                    $currentOT = $att->overtime_hours ?? 0;
                                @endphp
                                <div class="p-4 hover:bg-slate-50/50 transition-colors">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center text-xs font-bold shrink-0">
                                                {{ strtoupper(substr($w->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-800 text-xs">{{ $w->name }}</div>
                                                <div class="text-[11px] text-slate-400">{{ $w->jabatanLabel() }} • Rp {{ number_format($w->daily_rate) }}/hari</div>
                                            </div>
                                        </div>

                                        {{-- Overtime hours --}}
                                        <div class="flex items-center gap-2">
                                            <span class="text-[11px] font-semibold text-slate-500">Lembur:</span>
                                            <input type="number" name="attendances[{{ $w->id }}][overtime_hours]"
                                                   value="{{ $currentOT }}" min="0" max="12" step="0.5"
                                                   class="w-16 rounded-xl border border-slate-200 px-2 py-1 text-xs text-center font-bold focus:outline-none focus:ring-2 focus:ring-primary-500">
                                            <span class="text-[11px] text-slate-400">jam</span>
                                        </div>
                                    </div>

                                    {{-- Status Radio Pills --}}
                                    <div class="grid grid-cols-5 gap-2">
                                        @php
                                            $statuses = [
                                                'hadir'         => ['label' => 'Hadir (1.0)', 'color' => 'peer-checked:bg-emerald-600 peer-checked:text-white'],
                                                'setengah_hari' => ['label' => '½ Hari (0.5)', 'color' => 'peer-checked:bg-amber-500 peer-checked:text-white'],
                                                'izin'          => ['label' => 'Izin', 'color' => 'peer-checked:bg-blue-600 peer-checked:text-white'],
                                                'sakit'         => ['label' => 'Sakit', 'color' => 'peer-checked:bg-violet-600 peer-checked:text-white'],
                                                'alpha'         => ['label' => 'Alpha', 'color' => 'peer-checked:bg-red-600 peer-checked:text-white'],
                                            ];
                                        @endphp

                                        @foreach($statuses as $stKey => $stMeta)
                                            <label class="cursor-pointer">
                                                <input type="radio" name="attendances[{{ $w->id }}][status]" value="{{ $stKey }}"
                                                       {{ $currentStatus === $stKey ? 'checked' : '' }} class="peer sr-only">
                                                <div class="text-center py-2 px-1 rounded-xl border border-slate-200 text-[11px] font-semibold text-slate-600 transition-all hover:bg-slate-100 {{ $stMeta['color'] }}">
                                                    {{ $stMeta['label'] }}
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="p-4 bg-slate-50 border-t border-slate-200 flex justify-end">
                            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition-all shadow-sm flex items-center gap-2">
                                <i data-lucide="check" class="w-4 h-4"></i> Simpan Absensi Hari Ini
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        {{-- Column 3: Weekly Cut-Off (Sabtuan) Summary --}}
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                            <i data-lucide="calendar" class="w-4 h-4 text-emerald-600"></i>
                            Rekap Mingguan (Sabtuan)
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">
                            Periode: {{ $weekStart->format('d M') }} – {{ $weekEnd->format('d M Y') }}
                        </p>
                    </div>
                </div>

                <div class="space-y-3">
                    @foreach($weeklySummary as $wId => $sum)
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-xs">
                            <div class="flex justify-between font-bold text-slate-800 mb-1">
                                <span>{{ $sum['worker']->name }}</span>
                                <span class="text-primary-600">{{ $sum['total_days'] }} Hari</span>
                            </div>
                            <div class="flex justify-between text-slate-500 text-[11px]">
                                <span>Estimasi Gross:</span>
                                <span>Rp {{ number_format($sum['gross_pay']) }}</span>
                            </div>
                            @if($sum['kasbon'] > 0)
                            <div class="flex justify-between text-red-500 text-[11px] font-medium">
                                <span>Potongan Kasbon:</span>
                                <span>(Rp {{ number_format($sum['kasbon']) }})</span>
                            </div>
                            @endif
                            <div class="flex justify-between text-emerald-700 font-bold border-t border-slate-200/60 pt-1 mt-1">
                                <span>Estimasi Net:</span>
                                <span>Rp {{ number_format($sum['net_pay']) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100">
                    <form action="{{ route('admin.projects.payroll.generate', $project) }}" method="POST">
                        @csrf
                        <input type="hidden" name="period_start" value="{{ $weekStart->toDateString() }}">
                        <input type="hidden" name="period_end" value="{{ $weekEnd->toDateString() }}">
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                            <i data-lucide="calculator" class="w-4 h-4"></i> Generate Payroll Sabtuan Ini
                        </button>
                    </form>
                    <p class="text-[10px] text-slate-400 mt-2 text-center">
                        Sistem akan otomatis menghitung upah hadir + lembur dan memotong kasbon aktif secara otomatis.
                    </p>
                </div>
            </div>
        </div>

    </div>

    @endif

</x-layouts.admin>
