{{-- ══════════════════════ TAB KASBON ══════════════════════ --}}
<div x-show="tab==='kasbon'" class="space-y-4">
    @php
        $kasbons = $project->kasbons()->with('worker')->latest('date')->get();
        $projectWorkersList = $project->projectWorkers->where('is_active', true);
    @endphp

    <div class="flex items-center justify-between">
        <div class="text-xs text-slate-500">Pencatatan pinjaman / kasbon pekerja pada proyek ini.</div>
        <button @click="$dispatch('open-modal','add-kasbon-modal')"
            class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i> Catat Kasbon
        </button>
    </div>

    @if ($kasbons->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
            <i data-lucide="wallet" class="w-9 h-9 text-slate-300 mx-auto mb-2"></i>
            <p class="text-sm font-semibold text-slate-600 mb-1">Belum ada catatan kasbon</p>
            <p class="text-xs text-slate-400 mb-4">Klik tombol di bawah untuk mencatat pinjaman kasbon baru</p>
            <button @click="$dispatch('open-modal','add-kasbon-modal')"
                class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i> Catat Kasbon Pertama
            </button>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase">
                        <th class="text-left px-5 py-3">Nama Pekerja</th>
                        <th class="text-left px-3 py-3">Tanggal</th>
                        <th class="text-left px-3 py-3">Keterangan / Alasan</th>
                        <th class="text-right px-3 py-3">Jumlah Kasbon</th>
                        <th class="text-center px-3 py-3">Status</th>
                        <th class="text-right px-5 py-3 w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($kasbons as $kb)
                        <tr class="table-row-hover">
                            <td class="px-5 py-3.5 font-semibold text-slate-700">
                                {{ $kb->worker ? $kb->worker->name : 'Pekerja' }}
                            </td>
                            <td class="px-3 py-3.5 text-slate-500">{{ $kb->date->format('d M Y') }}</td>
                            <td class="px-3 py-3.5 text-slate-500 italic">{{ $kb->reason ?? '-' }}</td>
                            <td class="px-3 py-3.5 text-right font-bold text-slate-800">Rp
                                {{ number_format($kb->amount) }}</td>
                            <td class="px-3 py-3.5 text-center">
                                <span
                                    class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $kb->status === 'lunas' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ ucfirst(str_replace('_', ' ', $kb->status)) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <form action="{{ route('admin.projects.kasbon.destroy', [$project, $kb]) }}"
                                    method="POST" onsubmit="return confirm('Hapus catatan kasbon ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="text-slate-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all"
                                        title="Hapus">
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
