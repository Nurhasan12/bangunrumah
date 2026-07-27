{{-- ══════════════════════ TAB TENAGA KERJA ══════════════════════ --}}
<div x-show="tab==='tenaga'" class="space-y-4">
    @php
        $assignedIds = $project->projectWorkers->pluck('worker_id')->toArray();
        $allWorkers = \App\Models\Worker::where('is_active', true)->get();
    @endphp
    <div class="flex justify-end">
        <button @click="$dispatch('open-modal','add-worker-proj')"
            class="inline-flex items-center gap-2 bg-primary-600 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm">
            <i data-lucide="user-plus" class="w-4 h-4"></i> Assign Pekerja
        </button>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-xs">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase">
                    <th class="text-left px-5 py-3">Nama Pekerja</th>
                    <th class="text-left px-3 py-3">Jabatan</th>
                    <th class="text-right px-3 py-3">Upah/Hari</th>
                    <th class="text-center px-3 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($project->projectWorkers as $pw)
                    <tr class="table-row-hover">
                        <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $pw->worker->name }}</td>
                        <td class="px-3 py-3.5 text-slate-500">{{ $pw->worker->jabatanLabel() }}</td>
                        <td class="px-3 py-3.5 text-right font-semibold text-slate-700">Rp
                            {{ number_format($pw->worker->daily_rate) }}</td>
                        <td class="px-3 py-3.5 text-center">
                            <span
                                class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $pw->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $pw->is_active ? 'Aktif' : 'Selesai' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
