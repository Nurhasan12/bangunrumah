<x-layouts.admin title="Tenaga Kerja">

    <div x-data="{ addModalOpen: false }" class="space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Master Tenaga Kerja</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola data tukang, kenek, dan yang lainnya</p>
            </div>
            <button @click="addModalOpen = true"
                class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm cursor-pointer">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah Pekerja
            </button>
        </div>

        {{-- Summary Cards --}}
        @php
            $roles = [
                [
                    'key' => 'mandor',
                    'label' => 'Mandor',
                    'bg' => 'bg-rose-500',
                    'badge' => 'text-rose-700 bg-rose-50 border-rose-200',
                ],
                [
                    'key' => 'tukang',
                    'label' => 'Tukang',
                    'bg' => 'bg-blue-500',
                    'badge' => 'text-blue-700 bg-blue-50 border-blue-200',
                ],
                [
                    'key' => 'kepala_tukang',
                    'label' => 'K. Tukang',
                    'bg' => 'bg-indigo-500',
                    'badge' => 'text-indigo-700 bg-indigo-50 border-indigo-200',
                ],
                [
                    'key' => 'kenek',
                    'label' => 'Kenek',
                    'bg' => 'bg-amber-500',
                    'badge' => 'text-amber-700 bg-amber-50 border-amber-200',
                ],
                [
                    'key' => 'finance',
                    'label' => 'Finance',
                    'bg' => 'bg-slate-500',
                    'badge' => 'text-slate-700 bg-slate-100 border-slate-200',
                ],
                [
                    'key' => 'lainnya',
                    'label' => 'Lainnya',
                    'bg' => 'bg-emerald-500',
                    'badge' => 'text-emerald-700 bg-emerald-50 border-emerald-200',
                ],
            ];
            $totalCount = max(1, $workers->count());
        @endphp

        <div class="bg-white rounded-xl border border-slate-200/80 p-3 shadow-2xs space-y-2.5">
            {{-- Header Ringkas --}}
            <div class="flex items-center justify-between text-[11px]">
                <span class="font-bold text-slate-700 uppercase tracking-wider">Distribusi Tenaga Kerja</span>
                <span class="text-slate-400 font-medium">Total: <b class="text-slate-900">{{ $workers->count() }}</b>
                    Orang</span>
            </div>

            {{-- Segmented Distribution Bar --}}
            <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden flex gap-0.5">
                @foreach ($roles as $role)
                    @php
                        $count = $workers->where('jabatan', $role['key'])->count();
                        $pct = round(($count / $totalCount) * 100);
                    @endphp
                    @if ($count > 0)
                        <div class="{{ $role['bg'] }} h-full transition-all" style="width: {{ $pct }}%"
                            title="{{ $role['label'] }}: {{ $count }}"></div>
                    @endif
                @endforeach
            </div>

            {{-- Chips Row --}}
            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                @foreach ($roles as $role)
                    @php $count = $workers->where('jabatan', $role['key'])->count(); @endphp
                    <div
                        class="inline-flex items-center gap-1.5 px-2 py-1 rounded-lg border text-[11px] font-medium {{ $role['badge'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $role['bg'] }}"></span>
                        <span>{{ $role['label'] }}</span>
                        <span class="font-bold border-l pl-1.5 border-current/20">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Workers Table & Search --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" x-data="{ search: '', filterJabatan: '' }">
            <div
                class="p-4 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row gap-3 justify-between items-center">
                <div class="relative w-full sm:w-64">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-3"></i>
                    <input type="text" x-model="search" placeholder="Cari nama atau no hp..."
                        class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                </div>
                <div class="flex gap-2 w-full sm:w-auto">
                    <select x-model="filterJabatan"
                        class="rounded-xl border border-slate-200 px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white text-slate-600">
                        <option value="">Semua Jabatan</option>
                        <option value="mandor">Mandor</option>
                        <option value="tukang">Tukang</option>
                        <option value="kepala_tukang">Kepala Tukang</option>
                        <option value="kenek">Kenek</option>
                        <option value="finance">Finance</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            @if ($workers->isEmpty())
                <div class="p-16 text-center">
                    <i data-lucide="users" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
                    <p class="text-sm font-semibold text-slate-500 mb-1">Belum ada pekerja</p>
                    <p class="text-xs text-slate-400 mb-4">Tambahkan data tukang/pekerja ke dalam sistem</p>
                    <button @click="addModalOpen = true"
                        class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                        <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah Pekerja Pertama
                    </button>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr
                                class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase tracking-wider">
                                <th class="text-left px-5 py-3">Nama Pekerja</th>
                                <th class="text-left px-4 py-3">Jabatan</th>
                                <th class="text-left px-4 py-3 hidden sm:table-cell">No. HP</th>
                                <th class="text-right px-4 py-3">Upah / Hari</th>
                                <th class="text-center px-4 py-3">Status</th>
                                <th class="text-right px-5 py-3 w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($workers as $worker)
                                <tr class="table-row-hover" x-data="{ editModalOpen: false, historyModalOpen: false }"
                                    x-show="(search === '' || '{{ strtolower($worker->name) }}'.includes(search.toLowerCase()) || '{{ strtolower($worker->phone) }}'.includes(search.toLowerCase())) && (filterJabatan === '' || filterJabatan === '{{ $worker->jabatan }}')">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-2.5">
                                            <div
                                                class="w-8 h-8 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center text-xs font-bold shrink-0">
                                                {{ strtoupper(substr($worker->name, 0, 1)) }}
                                            </div>
                                            <span class="font-semibold text-slate-800">{{ $worker->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-slate-500 font-medium">
                                        {{ $worker->jabatanLabel() }}
                                    </td>
                                    <td class="px-4 py-3.5 text-slate-500 hidden sm:table-cell">
                                        {{ $worker->phone ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-bold text-slate-700">
                                        Rp {{ number_format($worker->daily_rate) }}
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span
                                            class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $worker->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $worker->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            <button @click="historyModalOpen = true"
                                                class="text-slate-400 hover:text-blue-600 p-1.5 rounded-lg hover:bg-blue-50 transition-all"
                                                title="Riwayat Karir & Gaji">
                                                <i data-lucide="history" class="w-3.5 h-3.5"></i>
                                            </button>
                                            <button @click="editModalOpen = true"
                                                class="text-slate-400 hover:text-primary-600 p-1.5 rounded-lg hover:bg-primary-50 transition-all"
                                                title="Edit">
                                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            </button>
                                            <form action="{{ route('admin.workers.destroy', $worker) }}" method="POST"
                                                onsubmit="return confirm('Hapus pekerja {{ $worker->name }}?')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="text-slate-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all"
                                                    title="Hapus">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </form>
                                        </div>

                                        {{-- Modal Riwayat Worker --}}
                                        <div x-show="historyModalOpen" @keydown.escape.window="historyModalOpen = false"
                                            class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4 text-left"
                                            x-cloak>
                                            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden"
                                                @click.stop>
                                                <div
                                                    class="px-6 py-4 bg-slate-800 text-white flex items-center justify-between">
                                                    <div>
                                                        <h3 class="text-sm font-bold flex items-center gap-2">
                                                            <i data-lucide="award" class="w-4 h-4 text-amber-400"></i>
                                                            Riwayat Karir & Gaji: {{ $worker->name }}
                                                        </h3>
                                                        <p class="text-[11px] text-slate-300 mt-0.5">Historis kenaikan
                                                            jabatan & kenaikan upah harian.</p>
                                                    </div>
                                                    <button @click="historyModalOpen = false" type="button"
                                                        class="text-slate-400 hover:text-white p-1 rounded-lg">
                                                        <i data-lucide="x" class="w-4 h-4"></i>
                                                    </button>
                                                </div>
                                                <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
                                                    @php $histories = $worker->histories; @endphp
                                                    @if ($histories->isEmpty())
                                                        <div
                                                            class="text-center py-8 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                                                            <i data-lucide="history"
                                                                class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                                                            <p class="text-xs font-semibold text-slate-600">Belum ada
                                                                riwayat perubahan karir/gaji</p>
                                                        </div>
                                                    @else
                                                        <div
                                                            class="overflow-x-auto border border-slate-200 rounded-xl">
                                                            <table class="w-full text-xs">
                                                                <thead>
                                                                    <tr
                                                                        class="bg-slate-100/80 text-slate-600 font-bold border-b border-slate-200 uppercase text-[10px]">
                                                                        <th class="text-left px-3 py-2.5">Tanggal</th>
                                                                        <th class="text-left px-3 py-2.5">Jenis
                                                                            Perubahan</th>
                                                                        <th class="text-left px-3 py-2.5">Perubahan
                                                                            Jabatan</th>
                                                                        <th class="text-left px-3 py-2.5">Perubahan
                                                                            Upah</th>
                                                                        <th class="text-left px-3 py-2.5">Diubah Oleh
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="divide-y divide-slate-100">
                                                                    @foreach ($histories as $h)
                                                                        <tr class="hover:bg-slate-50">
                                                                            <td
                                                                                class="px-3 py-2.5 font-medium text-slate-700 whitespace-nowrap">
                                                                                {{ $h->effective_date->format('d M Y') }}
                                                                            </td>
                                                                            <td class="px-3 py-2.5 whitespace-nowrap">
                                                                                @if ($h->change_type === 'promosi')
                                                                                    <span
                                                                                        class="inline-flex items-center gap-1 bg-amber-50 text-amber-800 border border-amber-200 px-2 py-0.5 rounded text-[10px] font-bold">⭐
                                                                                        Promosi Jabatan</span>
                                                                                @elseif($h->change_type === 'kenaikan_gaji')
                                                                                    <span
                                                                                        class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-800 border border-emerald-200 px-2 py-0.5 rounded text-[10px] font-bold">📈
                                                                                        Kenaikan Upah</span>
                                                                                @else
                                                                                    <span
                                                                                        class="inline-flex items-center gap-1 bg-slate-100 text-slate-700 border border-slate-200 px-2 py-0.5 rounded text-[10px] font-bold">📝
                                                                                        Perubahan Data</span>
                                                                                @endif
                                                                            </td>
                                                                            <td
                                                                                class="px-3 py-2.5 text-slate-700 whitespace-nowrap">
                                                                                @if ($h->old_jabatan && $h->new_jabatan && $h->old_jabatan !== $h->new_jabatan)
                                                                                    <span
                                                                                        class="text-slate-400">{{ \App\Models\Worker::jabatanLabelFor($h->old_jabatan) }}</span>
                                                                                    <span
                                                                                        class="font-bold text-slate-800">➔
                                                                                        {{ \App\Models\Worker::jabatanLabelFor($h->new_jabatan) }}</span>
                                                                                @else
                                                                                    <span
                                                                                        class="text-slate-400">-</span>
                                                                                @endif
                                                                            </td>
                                                                            <td
                                                                                class="px-3 py-2.5 text-slate-700 whitespace-nowrap">
                                                                                @if ($h->old_daily_rate !== null && $h->new_daily_rate !== null && $h->old_daily_rate !== $h->new_daily_rate)
                                                                                    <span class="text-slate-400">Rp
                                                                                        {{ number_format($h->old_daily_rate) }}</span>
                                                                                    <span
                                                                                        class="font-extrabold text-emerald-600">➔
                                                                                        Rp
                                                                                        {{ number_format($h->new_daily_rate) }}</span>
                                                                                @else
                                                                                    <span
                                                                                        class="text-slate-400">-</span>
                                                                                @endif
                                                                            </td>
                                                                            <td
                                                                                class="px-3 py-2.5 text-slate-500 whitespace-nowrap">
                                                                                {{ $h->changedBy ? $h->changedBy->name : 'Admin' }}
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div
                                                    class="px-6 py-3 bg-slate-50 border-t border-slate-100 flex justify-end">
                                                    <button type="button" @click="historyModalOpen = false"
                                                        class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs rounded-xl transition-all">Tutup</button>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Modal Edit Worker --}}
                                        <div x-show="editModalOpen" @keydown.escape.window="editModalOpen = false"
                                            class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4 text-left"
                                            x-cloak>
                                            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200"
                                                @click.stop>
                                                <div
                                                    class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                                                    <h3 class="text-sm font-bold text-slate-800">Edit Data Pekerja</h3>
                                                    <button @click="editModalOpen = false" type="button"
                                                        class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100">
                                                        <i data-lucide="x" class="w-4 h-4"></i>
                                                    </button>
                                                </div>
                                                <form action="{{ route('admin.workers.update', $worker) }}"
                                                    method="POST" class="p-6 space-y-4" x-data="{ salaryType: '{{ $worker->salary_type ?? 'harian' }}' }">
                                                    @csrf @method('PUT')
                                                    <div>
                                                        <label
                                                            class="block text-xs font-semibold text-slate-600 mb-1.5">Nama
                                                            Lengkap *</label>
                                                        <input type="text" name="name"
                                                            value="{{ $worker->name }}" required
                                                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-4">
                                                        <div>
                                                            <label
                                                                class="block text-xs font-semibold text-slate-600 mb-1.5">Jabatan
                                                                *</label>
                                                            <select name="jabatan" required
                                                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                                                                <option value="mandor"
                                                                    {{ $worker->jabatan === 'mandor' ? 'selected' : '' }}>
                                                                    Mandor</option>
                                                                <option value="tukang"
                                                                    {{ $worker->jabatan === 'tukang' ? 'selected' : '' }}>
                                                                    Tukang</option>
                                                                <option value="kepala_tukang"
                                                                    {{ $worker->jabatan === 'kepala_tukang' ? 'selected' : '' }}>
                                                                    Kepala Tukang</option>
                                                                <option value="kenek"
                                                                    {{ $worker->jabatan === 'kenek' ? 'selected' : '' }}>
                                                                    Kenek</option>
                                                                <option value="finance"
                                                                    {{ $worker->jabatan === 'finance' ? 'selected' : '' }}>
                                                                    Finance</option>
                                                                <option value="lainnya"
                                                                    {{ $worker->jabatan === 'lainnya' ? 'selected' : '' }}>
                                                                    Lainnya</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label
                                                                class="block text-xs font-semibold text-slate-600 mb-1.5">
                                                                Upah/Hari (Rp)
                                                                <span x-show="salaryType === 'harian'"
                                                                    class="text-red-500">*</span>
                                                                <span x-show="salaryType !== 'harian'"
                                                                    class="text-[10px] text-slate-400 font-normal">(opsional,
                                                                    referensi lembur)</span>
                                                            </label>
                                                            <input type="number" name="daily_rate"
                                                                value="{{ $worker->daily_rate }}"
                                                                :required="salaryType === 'harian'" min="0"
                                                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                                                        </div>
                                                    </div>

                                                    {{-- Tipe Gaji --}}
                                                    <div>
                                                        <label
                                                            class="block text-xs font-semibold text-slate-600 mb-1.5">Tipe
                                                            Penggajian *</label>
                                                        <div class="flex gap-2">
                                                            <label
                                                                class="flex-1 flex items-center gap-1.5 border border-slate-200 rounded-xl px-2 py-2 cursor-pointer hover:border-primary-400 transition-all"
                                                                :class="salaryType === 'harian' ?
                                                                    'border-primary-500 bg-primary-50' : ''">
                                                                <input type="radio" name="salary_type"
                                                                    value="harian" x-model="salaryType"
                                                                    class="hidden">
                                                                <div class="w-3 h-3 rounded-full border-2 border-slate-300 shrink-0"
                                                                    :class="salaryType === 'harian' ?
                                                                        'border-primary-500 bg-primary-500' : ''">
                                                                </div>
                                                                <span
                                                                    class="text-[11px] font-semibold text-slate-700">Harian</span>
                                                            </label>
                                                            <label
                                                                class="flex-1 flex items-center gap-1.5 border border-slate-200 rounded-xl px-2 py-2 cursor-pointer hover:border-indigo-400 transition-all"
                                                                :class="salaryType === 'mingguan' ?
                                                                    'border-indigo-500 bg-indigo-50' : ''">
                                                                <input type="radio" name="salary_type"
                                                                    value="mingguan" x-model="salaryType"
                                                                    class="hidden">
                                                                <div class="w-3 h-3 rounded-full border-2 border-slate-300 shrink-0"
                                                                    :class="salaryType === 'mingguan' ?
                                                                        'border-indigo-500 bg-indigo-500' : ''">
                                                                </div>
                                                                <span
                                                                    class="text-[11px] font-semibold text-slate-700">Mingguan</span>
                                                            </label>
                                                            <label
                                                                class="flex-1 flex items-center gap-1.5 border border-slate-200 rounded-xl px-2 py-2 cursor-pointer hover:border-indigo-400 transition-all"
                                                                :class="salaryType === 'bulanan' ?
                                                                    'border-indigo-500 bg-indigo-50' : ''">
                                                                <input type="radio" name="salary_type"
                                                                    value="bulanan" x-model="salaryType"
                                                                    class="hidden">
                                                                <div class="w-3 h-3 rounded-full border-2 border-slate-300 shrink-0"
                                                                    :class="salaryType === 'bulanan' ?
                                                                        'border-indigo-500 bg-indigo-500' : ''">
                                                                </div>
                                                                <span
                                                                    class="text-[11px] font-semibold text-slate-700">Bulanan</span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                    {{-- Tarif Tetap --}}
                                                    <div x-show="salaryType !== 'harian'" x-collapse>
                                                        <label
                                                            class="block text-xs font-semibold text-slate-600 mb-1.5">
                                                            <span
                                                                x-text="salaryType === 'mingguan' ? 'Tarif Tetap/Minggu (Rp) *' : 'Tarif Tetap/Bulan (Rp) *'"></span>
                                                        </label>
                                                        <input type="number" name="fixed_salary"
                                                            value="{{ $worker->fixed_salary }}" min="0"
                                                            step="1000" :required="salaryType !== 'harian'"
                                                            class="w-full rounded-xl border border-indigo-200 bg-indigo-50/40 px-3.5 py-2.5 text-xs text-indigo-800 font-bold focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                                    </div>

                                                    <div>
                                                        <label
                                                            class="block text-xs font-semibold text-slate-600 mb-1.5">Nomor
                                                            HP</label>
                                                        <input type="text" name="phone"
                                                            value="{{ $worker->phone }}"
                                                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-xs font-semibold text-slate-600 mb-1.5">Status
                                                            Pekerja</label>
                                                        <select name="is_active"
                                                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                                                            <option value="1"
                                                                {{ $worker->is_active ? 'selected' : '' }}>Aktif
                                                            </option>
                                                            <option value="0"
                                                                {{ !$worker->is_active ? 'selected' : '' }}>Nonaktif
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="flex gap-3 pt-2">
                                                        <button type="submit"
                                                            class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-xs py-2.5 rounded-xl transition-all shadow-sm">Simpan
                                                            Perubahan</button>
                                                        <button type="button" @click="editModalOpen = false"
                                                            class="px-5 py-2.5 text-xs text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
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
            @endif
        </div>

        {{-- Modal Add Worker --}}
        <div x-show="addModalOpen" @keydown.escape.window="addModalOpen = false"
            class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4 text-left" x-cloak>
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-800">Tambah Pekerja Baru</h3>
                    <button @click="addModalOpen = false" type="button"
                        class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <form action="{{ route('admin.workers.store') }}" method="POST" class="p-6 space-y-4"
                    x-data="{ salaryType: 'harian' }">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap *</label>
                        <input type="text" name="name" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
                            placeholder="Nama pekerja">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jabatan *</label>
                            <select name="jabatan" required
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                                <option value="mandor">Mandor</option>
                                <option value="tukang">Tukang</option>
                                <option value="kepala_tukang">Kepala Tukang</option>
                                <option value="kenek">Kenek</option>
                                <option value="finance">Finance</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Upah/Hari (Rp)
                                <span x-show="salaryType === 'harian'" class="text-red-500">*</span>
                                <span x-show="salaryType !== 'harian'" class="text-slate-400 font-normal">(opsional,
                                    untuk referensi lemburan)</span>
                            </label>
                            <input type="number" name="daily_rate" :required="salaryType === 'harian'"
                                min="0"
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
                                :placeholder="salaryType === 'harian' ? '150000' : 'Opsional (untuk hitung lembur)'">
                        </div>
                    </div>

                    {{-- Tipe Gaji --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tipe Penggajian *</label>
                        <div class="flex gap-2">
                            <label
                                class="flex-1 flex items-center gap-2 border border-slate-200 rounded-xl px-3 py-2.5 cursor-pointer hover:border-primary-400 transition-all"
                                :class="salaryType === 'harian' ? 'border-primary-500 bg-primary-50' : ''">
                                <input type="radio" name="salary_type" value="harian" x-model="salaryType"
                                    class="hidden">
                                <div class="w-3.5 h-3.5 rounded-full border-2 border-slate-300 flex items-center justify-center shrink-0"
                                    :class="salaryType === 'harian' ? 'border-primary-500 bg-primary-500' : ''">
                                    <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="salaryType === 'harian'">
                                    </div>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-slate-700">Harian</div>
                                    <div class="text-[10px] text-slate-400">Dihitung dari absensi</div>
                                </div>
                            </label>
                            <label
                                class="flex-1 flex items-center gap-2 border border-slate-200 rounded-xl px-3 py-2.5 cursor-pointer hover:border-indigo-400 transition-all"
                                :class="salaryType === 'mingguan' ? 'border-indigo-500 bg-indigo-50' : ''">
                                <input type="radio" name="salary_type" value="mingguan" x-model="salaryType"
                                    class="hidden">
                                <div class="w-3.5 h-3.5 rounded-full border-2 border-slate-300 flex items-center justify-center shrink-0"
                                    :class="salaryType === 'mingguan' ? 'border-indigo-500 bg-indigo-500' : ''">
                                    <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="salaryType === 'mingguan'">
                                    </div>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-slate-700">Mingguan</div>
                                    <div class="text-[10px] text-slate-400">Tarif tetap/minggu</div>
                                </div>
                            </label>
                            <label
                                class="flex-1 flex items-center gap-2 border border-slate-200 rounded-xl px-3 py-2.5 cursor-pointer hover:border-indigo-400 transition-all"
                                :class="salaryType === 'bulanan' ? 'border-indigo-500 bg-indigo-50' : ''">
                                <input type="radio" name="salary_type" value="bulanan" x-model="salaryType"
                                    class="hidden">
                                <div class="w-3.5 h-3.5 rounded-full border-2 border-slate-300 flex items-center justify-center shrink-0"
                                    :class="salaryType === 'bulanan' ? 'border-indigo-500 bg-indigo-500' : ''">
                                    <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="salaryType === 'bulanan'">
                                    </div>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-slate-700">Bulanan</div>
                                    <div class="text-[10px] text-slate-400">Tarif tetap/bulan</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Tarif Tetap (hanya untuk mingguan/bulanan) --}}
                    <div x-show="salaryType !== 'harian'" x-collapse>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                            <span
                                x-text="salaryType === 'mingguan' ? 'Tarif Tetap/Minggu (Rp) *' : 'Tarif Tetap/Bulan (Rp) *'"></span>
                        </label>
                        <input type="number" name="fixed_salary" min="0" step="1000"
                            :required="salaryType !== 'harian'"
                            class="w-full rounded-xl border border-indigo-200 bg-indigo-50/40 px-3.5 py-2.5 text-xs text-indigo-800 font-bold focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            :placeholder="salaryType === 'mingguan' ? '700000 (per minggu)' : '2500000 (per bulan)'">
                        <p class="text-[10px] text-slate-400 mt-1">Gaji ini dibayarkan terlepas dari kehadiran pekerja
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nomor HP</label>
                        <input type="text" name="phone"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
                            placeholder="08xx-xxxx-xxxx">
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                            class="flex-1 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-xs py-2.5 rounded-xl transition-all shadow-sm">
                            Simpan Pekerja
                        </button>
                        <button type="button" @click="addModalOpen = false"
                            class="px-5 py-2.5 text-xs font-medium text-slate-500 rounded-xl hover:bg-slate-100 transition-all">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</x-layouts.admin>
