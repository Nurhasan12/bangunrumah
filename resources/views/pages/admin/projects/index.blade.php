<x-layouts.admin title="Daftar Proyek">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-lg font-bold text-slate-800">
                {{ auth()->user()->isMandor() ? 'Proyek Saya' : 'Semua Proyek' }}
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">{{ $projects->count() }} proyek terdaftar</p>
        </div>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.projects.create') }}"
           class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm">
            <i data-lucide="folder-plus" class="w-4 h-4"></i> Buat Proyek Baru
        </a>
        @endif
    </div>

    @if ($projects->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-16 text-center">
            <i data-lucide="building-2" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
            @if(auth()->user()->isMandor())
                <h3 class="text-sm font-semibold text-slate-600 mb-1">Belum ada proyek yang di-assign</h3>
                <p class="text-xs text-slate-400">Hubungi admin untuk di-assign ke proyek</p>
            @else
                <h3 class="text-sm font-semibold text-slate-600 mb-1">Belum ada proyek</h3>
                <p class="text-xs text-slate-400 mb-4">Buat proyek baru untuk mulai mengelola RAB, bahan, dan penggajian</p>
                <a href="{{ route('admin.projects.create') }}"
                   class="inline-flex items-center gap-2 bg-primary-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl hover:bg-primary-700 transition-all">
                    <i data-lucide="plus" class="w-4 h-4"></i> Buat Proyek
                </a>
            @endif
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" x-data="{ search: '', filterStatus: '' }">
            {{-- Search & Filter --}}
            <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row gap-3 justify-between items-center">
                <div class="relative w-full sm:w-64">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-3"></i>
                    <input type="text" x-model="search" placeholder="Cari nama proyek / klien..."
                           class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                </div>
                <div class="flex gap-2 w-full sm:w-auto">
                    <select x-model="filterStatus" class="rounded-xl border border-slate-200 px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white text-slate-600">
                        <option value="">Semua Status</option>
                        <option value="persiapan">Persiapan</option>
                        <option value="berjalan">Berjalan</option>
                        <option value="selesai">Selesai</option>
                        <option value="ditunda">Ditunda</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase tracking-wider">
                            <th class="text-left px-5 py-3.5">Proyek & Klien</th>
                            <th class="text-left px-4 py-3.5 hidden md:table-cell">Lokasi</th>
                            <th class="text-center px-4 py-3.5">Status</th>
                            <th class="text-left px-4 py-3.5 hidden lg:table-cell">Progress</th>
                            <th class="text-right px-4 py-3.5 hidden lg:table-cell">Estimasi Anggaran</th>
                            <th class="text-right px-5 py-3.5 w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($projects as $project)
                            @php
                                $progress = $project->overallProgress();
                                $statusColors = [
                                    'persiapan' => 'bg-amber-100 text-amber-700',
                                    'berjalan'  => 'bg-blue-100 text-blue-700',
                                    'selesai'   => 'bg-emerald-100 text-emerald-700',
                                    'ditunda'   => 'bg-red-100 text-red-700',
                                ];
                            @endphp
                            <tr class="table-row-hover"
                                x-show="(search === '' || '{{ strtolower($project->name) }}'.includes(search.toLowerCase()) || '{{ strtolower($project->client_name) }}'.includes(search.toLowerCase())) && (filterStatus === '' || filterStatus === '{{ $project->status }}')">
                                <td class="px-5 py-4">
                                    <a href="{{ route('admin.projects.show', $project) }}" class="font-bold text-slate-800 hover:text-primary-600 transition-colors">
                                        {{ $project->name }}
                                    </a>
                                    <div class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-1">
                                        <i data-lucide="user" class="w-3 h-3 text-slate-400"></i> {{ $project->client_name }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-slate-500 hidden md:table-cell">
                                    <div class="flex items-center gap-1">
                                        <i data-lucide="map-pin" class="w-3 h-3 text-slate-400"></i> {{ $project->location }}
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $statusColors[$project->status] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ $project->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 hidden lg:table-cell">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden w-20">
                                            <div class="h-full bg-primary-500 rounded-full" style="width: {{ $progress }}%"></div>
                                        </div>
                                        <span class="font-bold text-slate-600 w-8 text-right">{{ $progress }}%</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-right font-bold text-slate-700 hidden lg:table-cell">
                                    Rp {{ number_format($project->total_budget_estimate) }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.projects.show', $project) }}"
                                           class="inline-flex items-center gap-1 text-[11px] font-semibold text-primary-600 hover:text-primary-800 bg-primary-50 px-2.5 py-1 rounded-lg transition-all" title="Buka Detail">
                                            <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Detail
                                        </a>
                                        <a href="{{ route('admin.projects.edit', $project) }}"
                                           class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100 transition-all" title="Edit">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                        </a>
                                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST"
                                              onsubmit="return confirm('Hapus proyek {{ $project->name }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-slate-400 hover:text-red-600 p-1 rounded-lg hover:bg-red-50 transition-all" title="Hapus">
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
        </div>
    @endif

</x-layouts.admin>
