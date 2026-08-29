{{-- ══════════════════════ TAB TENAGA KERJA ══════════════════════ --}}
<div x-show="tab==='tenaga'" x-cloak class="space-y-5">
    @php
        $projectWorkers = $project->projectWorkers;
        $activeWorkersCount = $projectWorkers->where('is_active', true)->count();
        $inactiveWorkersCount = $projectWorkers->where('is_active', false)->count();
    @endphp

    {{-- Header Card --}}
    <div
        class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="users" class="w-4 h-4 text-primary-600"></i>
                Kelola Tenaga Kerja Proyek
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Atur pekerja aktif, ubah upah/jabatan (tercatat riwayatnya), atau nonaktifkan (libur/un-assign) pekerja
                agar tidak masuk ke Absensi & Payroll.
            </p>
        </div>
        <button @click="$dispatch('open-modal','add-worker-proj')"
            class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm shrink-0">
            <i data-lucide="user-plus" class="w-4 h-4"></i> Assign Pekerja Baru
        </button>
    </div>

    {{-- Summary Info Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-2 gap-4 max-w-md">
        <div class="bg-emerald-50/60 p-4 rounded-2xl border border-emerald-200/80 shadow-sm space-y-1">
            <div class="text-[10px] uppercase font-bold text-emerald-600">Pekerja Aktif di Proyek</div>
            <div class="text-lg font-black text-emerald-700">{{ $activeWorkersCount }} Orang</div>
            <div class="text-[11px] text-emerald-600/80">Masuk di Absensi & Payroll</div>
        </div>
        <div class="bg-amber-50/60 p-4 rounded-2xl border border-amber-200/80 shadow-sm space-y-1">
            <div class="text-[10px] uppercase font-bold text-amber-600">Pekerja Non-Aktif / Libur</div>
            <div class="text-lg font-black text-amber-700">{{ $inactiveWorkersCount }} Orang</div>
            <div class="text-[11px] text-amber-600/80">Tidak Masuk Absensi & Payroll</div>
        </div>
    </div>

    {{-- Worker Table --}}
    @if ($projectWorkers->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
            <i data-lucide="users" class="w-9 h-9 text-slate-300 mx-auto mb-2"></i>
            <p class="text-sm font-semibold text-slate-600 mb-1">Belum ada pekerja terdaftar di proyek ini</p>
            <p class="text-xs text-slate-400 mb-4">Klik tombol di bawah untuk menambah atau meng-assign pekerja</p>
            <button @click="$dispatch('open-modal','add-worker-proj')"
                class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Assign Pekerja Pertama
            </button>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase">
                            <th class="text-left px-5 py-3">Nama Pekerja</th>
                            <th class="text-left px-3 py-3">Jabatan</th>
                            <th class="text-right px-3 py-3">Upah / Hari</th>
                            <th class="text-left px-3 py-3">No. Telp / WA</th>
                            <th class="text-center px-3 py-3">Status di Proyek</th>
                            <th class="text-right px-5 py-3 w-64">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($projectWorkers as $pw)
                            @php
                                $w = $pw->worker;
                            @endphp
                            <tr class="table-row-hover" x-data="{ editWorkerOpen: false, historyWorkerOpen: false }">
                                <td class="px-5 py-3.5 font-bold text-slate-800">
                                    {{ $w->name }}
                                </td>
                                <td class="px-3 py-3.5 text-slate-600">
                                    <span
                                        class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $w->jabatanLabel() }}
                                    </span>
                                </td>
                                <td class="px-3 py-3.5 text-right font-extrabold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($w->daily_rate) }}
                                </td>
                                <td class="px-3 py-3.5 text-slate-500 whitespace-nowrap">
                                    {{ $w->phone ?? '-' }}
                                </td>
                                <td class="px-3 py-3.5 text-center whitespace-nowrap">
                                    @if ($pw->is_active)
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Non-Aktif /
                                            Libur
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        {{-- Tombol Riwayat Karir Pekerja --}}
                                        <button type="button" @click="historyWorkerOpen = true"
                                            class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-bold px-2.5 py-1.5 rounded-lg transition-all"
                                            title="Lihat Riwayat Karir & Gaji Pekerja">
                                            <i data-lucide="history" class="w-3.5 h-3.5 text-blue-600"></i>
                                            <span>Riwayat</span>
                                            @if ($w->histories->count() > 0)
                                                <span
                                                    class="ml-0.5 bg-blue-200 text-blue-900 rounded-full px-1.5 py-0.2 text-[9px] font-bold">{{ $w->histories->count() }}</span>
                                            @endif
                                        </button>

                                        {{-- Tombol Edit Data Pekerja --}}
                                        <button type="button" @click="editWorkerOpen = true"
                                            class="inline-flex items-center gap-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold px-2.5 py-1.5 rounded-lg transition-all"
                                            title="Edit Data Pekerja (Jabatan / Upah)">
                                            <i data-lucide="edit-3" class="w-3.5 h-3.5 text-slate-600"></i>
                                            <span>Edit</span>
                                        </button>

                                        {{-- Tombol Toggle Status (Un-assign / Re-assign) --}}
                                        @if ($pw->is_active)
                                            <form
                                                action="{{ route('admin.projects.workers.remove', [$project, $w->id]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Nonaktifkan {{ $w->name }} dari proyek ini? Pekerja non-aktif tidak akan muncul di Absensi & Payroll.')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-[11px] font-bold px-2.5 py-1.5 rounded-lg transition-all"
                                                    title="Nonaktifkan Pekerja (Libur/Un-assign)">
                                                    <i data-lucide="user-x" class="w-3.5 h-3.5 text-amber-600"></i>
                                                    <span>Nonaktifkan</span>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.projects.workers.add', $project) }}"
                                                method="POST">
                                                @csrf
                                                <input type="hidden" name="worker_id" value="{{ $w->id }}">
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-bold px-2.5 py-1.5 rounded-lg transition-all"
                                                    title="Aktifkan Kembali Pekerja ke Proyek">
                                                    <i data-lucide="user-check"
                                                        class="w-3.5 h-3.5 text-emerald-600"></i>
                                                    <span>Aktifkan</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    {{-- MODAL RIWAYAT KARIR & GAJI PEKERJA --}}
                                    <div x-show="historyWorkerOpen" x-cloak
                                        @keydown.escape.window="historyWorkerOpen = false"
                                        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4 text-left">
                                        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-slate-200 overflow-hidden"
                                            @click.stop>
                                            <div
                                                class="px-6 py-4 bg-slate-800 text-white flex items-center justify-between">
                                                <div>
                                                    <h3 class="text-sm font-bold flex items-center gap-2">
                                                        <i data-lucide="award" class="w-4 h-4 text-amber-400"></i>
                                                        Riwayat Karir & Gaji: {{ $w->name }}
                                                    </h3>
                                                    <p class="text-[11px] text-slate-300 mt-0.5">
                                                        Historis kenaikan jabatan (misal: kenek ➔ Tukang) & kenaikan
                                                        upah harian.
                                                    </p>
                                                </div>
                                                <button @click="historyWorkerOpen = false" type="button"
                                                    class="text-slate-400 hover:text-white p-1 rounded-lg">
                                                    <i data-lucide="x" class="w-4 h-4"></i>
                                                </button>
                                            </div>

                                            <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
                                                @php $histories = $w->histories; @endphp
                                                @if ($histories->isEmpty())
                                                    <div
                                                        class="text-center py-8 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                                                        <i data-lucide="history"
                                                            class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                                                        <p class="text-xs font-semibold text-slate-600">Belum ada
                                                            riwayat perubahan karir/gaji</p>
                                                        <p class="text-[11px] text-slate-400 mt-0.5">Setiap kali
                                                            jabatan atau upah harian di-edit, riwayat perubahannya
                                                            otomatis dicatat di sini.</p>
                                                    </div>
                                                @else
                                                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                                                        <table class="w-full text-xs">
                                                            <thead>
                                                                <tr
                                                                    class="bg-slate-100/80 text-slate-600 font-bold border-b border-slate-200 uppercase text-[10px]">
                                                                    <th class="text-left px-3 py-2.5">Tanggal</th>
                                                                    <th class="text-left px-3 py-2.5">Jenis Perubahan
                                                                    </th>
                                                                    <th class="text-left px-3 py-2.5">Perubahan Jabatan
                                                                    </th>
                                                                    <th class="text-left px-3 py-2.5">Perubahan Upah
                                                                    </th>
                                                                    <th class="text-left px-3 py-2.5">Diubah Oleh</th>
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
                                                                                    class="inline-flex items-center gap-1 bg-amber-50 text-amber-800 border border-amber-200 px-2 py-0.5 rounded text-[10px] font-bold">
                                                                                    ⭐ Promosi Jabatan
                                                                                </span>
                                                                            @elseif($h->change_type === 'kenaikan_gaji')
                                                                                <span
                                                                                    class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-800 border border-emerald-200 px-2 py-0.5 rounded text-[10px] font-bold">
                                                                                    📈 Kenaikan Upah
                                                                                </span>
                                                                            @else
                                                                                <span
                                                                                    class="inline-flex items-center gap-1 bg-slate-100 text-slate-700 border border-slate-200 px-2 py-0.5 rounded text-[10px] font-bold">
                                                                                    📝 Perubahan Data
                                                                                </span>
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
                                                                                <span class="text-slate-400">-</span>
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
                                                                                <span class="text-slate-400">-</span>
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
                                                <button type="button" @click="historyWorkerOpen = false"
                                                    class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs rounded-xl transition-all">
                                                    Tutup
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- MODAL EDIT DATA PEKERJA --}}
                                    <div x-show="editWorkerOpen" x-cloak
                                        @keydown.escape.window="editWorkerOpen = false"
                                        class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4 text-left">
                                        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200"
                                            @click.stop>
                                            <div
                                                class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                                                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                                                    <i data-lucide="edit-3" class="w-4 h-4 text-primary-600"></i>
                                                    Edit Data Pekerja: {{ $w->name }}
                                                </h3>
                                                <button @click="editWorkerOpen = false" type="button"
                                                    class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">
                                                    <i data-lucide="x" class="w-4 h-4"></i>
                                                </button>
                                            </div>

                                            <form action="{{ route('admin.workers.update', $w) }}" method="POST"
                                                class="p-6 space-y-4">
                                                @csrf @method('PUT')

                                                <div>
                                                    <label
                                                        class="block text-xs font-semibold text-slate-600 mb-1.5">Nama
                                                        Lengkap Pekerja *</label>
                                                    <input type="text" name="name" value="{{ $w->name }}"
                                                        required
                                                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 font-bold"
                                                        placeholder="Nama pekerja">
                                                </div>

                                                <div>
                                                    <label
                                                        class="block text-xs font-semibold text-slate-600 mb-1.5">Jabatan
                                                        Pekerja *</label>
                                                    <select name="jabatan" required
                                                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                                                        <option value="mandor"
                                                            {{ $w->jabatan === 'mandor' ? 'selected' : '' }}>Mandor
                                                        </option>
                                                        <option value="tukang"
                                                            {{ $w->jabatan === 'tukang' ? 'selected' : '' }}>Tukang
                                                        </option>
                                                        <option value="kepala_tukang"
                                                            {{ $w->jabatan === 'kepala_tukang' ? 'selected' : '' }}>
                                                            Kepala Tukang</option>
                                                        <option value="kenek"
                                                            {{ $w->jabatan === 'kenek' ? 'selected' : '' }}>Kenek
                                                        </option>
                                                        <option value="finance"
                                                            {{ $w->jabatan === 'finance' ? 'selected' : '' }}>Finance
                                                        </option>
                                                        <option value="lainnya"
                                                            {{ $w->jabatan === 'lainnya' ? 'selected' : '' }}>Lainnya
                                                        </option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label
                                                        class="block text-xs font-semibold text-slate-600 mb-1.5">Jenis
                                                        Gajian *</label>
                                                    <select name="salary_type" required
                                                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                                                        <option value="harian"
                                                            {{ $w->salary_type === 'harian' ? 'selected' : '' }}>Harian
                                                        </option>
                                                        <option value="mingguan"
                                                            {{ $w->salary_type === 'mingguan' ? 'selected' : '' }}>
                                                            Mingguan
                                                        </option>
                                                        <option value="bulanan"
                                                            {{ $w->salary_type === 'bulanan' ? 'selected' : '' }}>
                                                            Bulanan</option>

                                                    </select>
                                                </div>

                                                <div>
                                                    <label
                                                        class="block text-xs font-semibold text-slate-600 mb-1.5">Upah
                                                        per Hari (Rp) *</label>
                                                    <input type="number" name="daily_rate"
                                                        value="{{ $w->daily_rate }}" min="0" required
                                                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
                                                        placeholder="Contoh: 150000">
                                                </div>

                                                <div>
                                                    <label
                                                        class="block text-xs font-semibold text-slate-600 mb-1.5">No.
                                                        Telepon / WhatsApp</label>
                                                    <input type="text" name="phone" value="{{ $w->phone }}"
                                                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500"
                                                        placeholder="0812xxxx">
                                                </div>

                                                <div class="pt-2 flex justify-end gap-2">
                                                    <button type="button" @click="editWorkerOpen = false"
                                                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-xl transition-all">
                                                        Batal
                                                    </button>
                                                    <button type="submit"
                                                        class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                                                        <i data-lucide="check" class="w-3.5 h-3.5"></i> Simpan
                                                        Perubahan
                                                    </button>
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
        </div>
    @endif
</div>
