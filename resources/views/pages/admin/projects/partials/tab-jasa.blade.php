{{-- ══════════════════════ TAB TRACKING JASA ══════════════════════ --}}
<div x-show="tab==='jasa'" class="space-y-4">
    <div class="flex items-center justify-between">
        <div class="text-xs text-slate-500">Tracking progress tenaga kerja / jasa per kategori pekerjaan.</div>
        <div class="flex gap-2">
            <button @click="$dispatch('open-modal','import-excel-modal')"
                class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold px-3 py-2 rounded-xl hover:bg-emerald-100 transition-all">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i> Import Excel
            </button>
            <button @click="$dispatch('open-modal','add-category-jasa')"
                class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                <i data-lucide="folder-plus" class="w-4 h-4"></i> Tambah Kategori
            </button>
        </div>
    </div>

    @forelse($project->workCategories->sortBy('sort_order') as $category)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden"
            x-data="{ open: true }">
            {{-- Category Header --}}
            <div class="flex items-center gap-2 px-5 py-3.5 bg-slate-50 border-b border-slate-200">
                <button @click="open=!open" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i :data-lucide="open ? 'chevron-down' : 'chevron-right'" class="w-4 h-4"></i>
                </button>
                <div class="flex-1 flex items-center gap-2 min-w-0">
                    @if ($category->kode)
                        <span
                            class="text-[10px] font-bold text-primary-600 bg-primary-50 border border-primary-200 px-1.5 py-0.5 rounded shrink-0">{{ $category->kode }}</span>
                    @endif
                    <span class="font-bold text-slate-700 text-sm truncate">{{ $category->name }}</span>
                    <span
                        class="text-[10px] font-semibold text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded-full shrink-0">{{ $category->floorLabel() }}</span>
                </div>
                <div class="flex items-center gap-3 text-xs text-slate-500 shrink-0">
                    <span>Budget: <strong class="text-slate-700">Rp
                            {{ number_format($category->totalBudgetJasa()) }}</strong></span>
                    <span>Terpakai: <strong class="text-primary-600">Rp
                            {{ number_format($category->totalJasaTerpakai()) }}</strong></span>
                </div>
                {{-- Tombol Edit & Hapus Kategori --}}
                <div class="flex items-center gap-1 shrink-0 ml-2">
                    <button x-data
                        @click="$dispatch('edit-category', {
                            id: {{ $category->id }},
                            kode: '{{ addslashes($category->kode ?? '') }}',
                            name: '{{ addslashes($category->name) }}',
                            floor: '{{ $category->floor }}'
                        }); $dispatch('open-modal','edit-category-jasa')"
                        class="text-slate-400 hover:text-primary-600 p-1.5 rounded-lg hover:bg-primary-50 transition-all"
                        title="Edit Kategori">
                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                    </button>
                    <form action="{{ route('admin.projects.categories.destroy', [$project, $category]) }}"
                        method="POST"
                        onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }} beserta semua item di dalamnya?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="text-slate-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all"
                            title="Hapus Kategori">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div x-show="open" x-collapse>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr
                                class="border-b border-slate-100 text-slate-400 font-semibold uppercase tracking-wider">
                                <th class="text-left px-5 py-2.5">Nama Pekerjaan</th>
                                <th class="text-right px-3 py-2.5">Dana Jasa</th>
                                <th class="text-center px-3 py-2.5">Status</th>
                                <th class="text-center px-3 py-2.5 w-36">Progress</th>
                                <th class="text-right px-3 py-2.5">Terpakai</th>
                                <th class="text-right px-3 py-2.5">Sisa</th>
                                <th class="text-center px-3 py-2.5 w-16">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($category->workItems->sortBy('sort_order') as $item)
                                @php
                                    $rowBg = $item->status === 'selesai' ? 'bg-emerald-50/40' : '';
                                    $badgeMap = [
                                        'belum_mulai' => 'bg-slate-100 text-slate-500',
                                        'proses' => 'bg-blue-100 text-blue-600',
                                        'selesai' => 'bg-emerald-100 text-emerald-600',
                                    ];
                                    $bc = $badgeMap[$item->status] ?? 'bg-slate-100 text-slate-500';
                                @endphp
                                <tr class="table-row-hover group {{ $rowBg }}">
                                    <td class="px-5 py-3 font-medium text-slate-700">{{ $item->name }}</td>
                                    <td class="px-3 py-3 text-right font-medium text-slate-700">Rp
                                        {{ number_format($item->budget_jasa) }}</td>
                                    <td class="px-3 py-3 text-center">
                                        <span
                                            class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $bc }}">{{ $item->statusLabel() }}</span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="h-full bg-blue-400 rounded-full"
                                                    style="width:{{ $item->progress_percent }}%"></div>
                                            </div>
                                            <span
                                                class="font-bold text-slate-600 shrink-0">{{ $item->progress_percent }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-right text-slate-600">Rp
                                        {{ number_format($item->jasa_terpakai) }}</td>
                                    <td class="px-3 py-3 text-right font-semibold text-emerald-600">Rp
                                        {{ number_format($item->sisaDana()) }}</td>
                                    <td class="px-3 py-3 text-center">
                                        <div
                                            class="flex items-center justify-center gap-1 opacity-0 group-hover:opacity-100 transition-all">
                                            {{-- Tombol Edit Item --}}
                                            <button x-data
                                                @click="$dispatch('edit-workitem', {
                                                    id: {{ $item->id }},
                                                    name: '{{ addslashes($item->name) }}',
                                                    budget_jasa: {{ $item->budget_jasa }},
                                                    status: '{{ $item->status }}',
                                                    progress_percent: {{ $item->progress_percent }},
                                                    jasa_terpakai: {{ $item->jasa_terpakai }},
                                                    detail_tahapan: '{{ addslashes($item->detail_tahapan ?? '') }}',
                                                    catatan: '{{ addslashes($item->catatan ?? '') }}'
                                                }); $dispatch('open-modal','edit-workitem-modal')"
                                                class="text-slate-400 hover:text-primary-600 p-1.5 rounded-lg hover:bg-primary-50 transition-all"
                                                title="Edit">
                                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            </button>
                                            {{-- Tombol Hapus Item --}}
                                            <form
                                                action="{{ route('admin.projects.work-items.destroy', [$project, $item]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Hapus item {{ addslashes($item->name) }}?')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="text-slate-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all"
                                                    title="Hapus">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7"
                                        class="px-5 py-5 text-center text-slate-400 italic text-xs">Belum ada
                                        item pekerjaan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Tombol Tambah Pekerjaan --}}
                <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50">
                    <button x-data
                        @click="$dispatch('add-workitem-category', { id: {{ $category->id }}, name: '{{ addslashes($category->name) }}' }); $dispatch('open-modal','add-workitem-modal')"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary-600 hover:text-primary-700 px-3 py-1.5 rounded-lg hover:bg-primary-50 transition-all border border-dashed border-primary-300 hover:border-primary-400">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Pekerjaan
                    </button>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-14 text-center">
            <i data-lucide="clipboard-list" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
            <p class="text-sm font-semibold text-slate-500 mb-1">Belum ada kategori pekerjaan</p>
            <p class="text-xs text-slate-400">Klik "Tambah Kategori" untuk mulai</p>
        </div>
    @endforelse
</div>
