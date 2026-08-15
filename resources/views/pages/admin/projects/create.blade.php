<x-layouts.admin title="Buat Proyek Baru">

    <div class="w-full pb-20 lg:pb-0">

        {{-- Form Container --}}
        <form id="project-form" action="{{ route('admin.projects.store') }}" method="POST" x-data="{
            budgetJasa: {{ old('budget_jasa', 0) }},
            budgetBahan: {{ old('budget_bahan', 0) }},
            get total() { return (parseInt(this.budgetJasa) || 0) + (parseInt(this.budgetBahan) || 0); },
            fmt(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
        }">
            @csrf

            {{-- Compact Top Bar --}}
            <div class="flex items-center justify-between gap-3 pb-3 mb-4 border-b border-slate-200/80">
                <div class="min-w-0">
                    <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-400 mb-0.5">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-700">Dashboard</a>
                        <span>/</span>
                        <a href="{{ route('admin.projects.index') }}" class="hover:text-slate-700">Proyek</a>
                        <span>/</span>
                        <span class="text-slate-700">Buat Baru</span>
                    </nav>
                    <h1 class="text-base sm:text-lg font-bold tracking-tight text-slate-900 truncate">Tambah Proyek Baru
                    </h1>
                </div>

                {{-- Desktop Top Actions (Hidden on Mobile) --}}
                <div class="hidden sm:flex items-center gap-2">
                    <a href="{{ route('admin.projects.index') }}"
                        class="px-3.5 py-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white hover:bg-slate-50 border border-slate-200 rounded-lg transition-colors shadow-2xs">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-4 py-1.5 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-lg transition shadow-2xs flex items-center gap-1.5">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        Simpan
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-6 items-start">

                {{-- Left Area: Form Input Fields (8 Cols) --}}
                <div class="lg:col-span-8 space-y-4">

                    {{-- Section: Informasi Pokok --}}
                    <div class="bg-white rounded-xl border border-slate-200/80 p-4 sm:p-5 space-y-3.5 shadow-2xs">
                        <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
                            <span class="text-xs font-bold text-slate-900 uppercase tracking-wider">Informasi
                                Pokok</span>
                            <span
                                class="text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">Form
                                Aktif</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" for="name">
                                    Nama Proyek <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50/40 px-3 py-2 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 transition @error('name') border-rose-300 @enderror"
                                    placeholder="Contoh: Renovasi Rumah Tinggal 2 Lantai">
                                @error('name')
                                    <p class="text-[11px] text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" for="client_name">
                                    Nama Klien / Pemilik <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" id="client_name" name="client_name"
                                    value="{{ old('client_name') }}" required
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50/40 px-3 py-2 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 transition @error('client_name') border-rose-300 @enderror"
                                    placeholder="Contoh: Bpk. Bambang Wijaya">
                                @error('client_name')
                                    <p class="text-[11px] text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1" for="location">
                                Alamat Lokasi Lapangan <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="location" name="location" value="{{ old('location') }}" required
                                class="w-full rounded-lg border border-slate-200 bg-slate-50/40 px-3 py-2 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 transition @error('location') border-rose-300 @enderror"
                                placeholder="Contoh: Jl. Anggrek No. 12, Kel. Sukamaju, Kec. Ciledug">
                            @error('location')
                                <p class="text-[11px] text-rose-500 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1" for="description">Scope of
                                Work / Catatan Teknis</label>
                            <textarea id="description" name="description" rows="2.5"
                                class="w-full rounded-lg border border-slate-200 bg-slate-50/40 px-3 py-2 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 transition resize-y"
                                placeholder="Tambahkan detail spesifikasi, batas tanggung jawab kerja, atau catatan struktur penting...">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    {{-- Section: Estimasi Anggaran (RAB) --}}
                    <div class="bg-white rounded-xl border border-slate-200/80 p-4 sm:p-5 space-y-3 shadow-2xs">
                        <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
                            <span class="text-xs font-bold text-slate-900 uppercase tracking-wider">Rencana Anggaran
                                Biaya (RAB)</span>
                            <span class="text-[11px] text-slate-400">Jasa vs Material</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="p-3 rounded-lg border border-slate-200/80 bg-slate-50/30 space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <label class="block text-[11px] font-semibold text-slate-700" for="budget_jasa">
                                        Anggaran Jasa / Upah <span class="text-rose-500">*</span>
                                    </label>
                                    <span
                                        class="text-[10px] font-bold text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100 uppercase tracking-wider">Tenaga
                                        Kerja</span>
                                </div>
                                <div class="relative">
                                    <span
                                        class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">Rp</span>
                                    <input type="number" id="budget_jasa" name="budget_jasa"
                                        x-model.number="budgetJasa"
                                        class="w-full rounded-md border border-slate-200 bg-white pl-8 pr-2.5 py-1.5 text-xs sm:text-sm font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 transition @error('budget_jasa') border-rose-300 @enderror"
                                        placeholder="0" min="0">
                                </div>
                                @error('budget_jasa')
                                    <p class="text-[11px] text-rose-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="p-3 rounded-lg border border-slate-200/80 bg-slate-50/30 space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <label class="block text-[11px] font-semibold text-slate-700" for="budget_bahan">
                                        Anggaran Material / Alat <span class="text-rose-500">*</span>
                                    </label>
                                    <span
                                        class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-100 uppercase tracking-wider">Logistik</span>
                                </div>
                                <div class="relative">
                                    <span
                                        class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">Rp</span>
                                    <input type="number" id="budget_bahan" name="budget_bahan"
                                        x-model.number="budgetBahan"
                                        class="w-full rounded-md border border-slate-200 bg-white pl-8 pr-2.5 py-1.5 text-xs sm:text-sm font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 transition @error('budget_bahan') border-rose-300 @enderror"
                                        placeholder="0" min="0">
                                </div>
                                @error('budget_bahan')
                                    <p class="text-[11px] text-rose-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Right Area: Sidebar Control & Sticky Panel (4 Cols) --}}
                <div class="lg:col-span-4 space-y-4 lg:sticky lg:top-4">

                    {{-- Live Total Card (Desktop Only - Mobile menggunakan sticky bar di bawah) --}}
                    <div
                        class="hidden lg:block relative overflow-hidden bg-slate-950 text-white rounded-xl p-4 shadow-sm border border-slate-800 space-y-3">
                        <div
                            class="absolute -right-6 -bottom-6 w-24 h-24 bg-primary-500/10 rounded-full blur-2xl pointer-events-none">
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Nilai
                                Kontrak</span>
                            <i data-lucide="wallet" class="w-4 h-4 text-slate-400"></i>
                        </div>
                        <div class="text-xl font-black tracking-tight text-white" x-text="fmt(total)"></div>
                        <div class="grid grid-cols-2 gap-2 pt-2.5 border-t border-slate-800 text-[11px]">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Alokasi Jasa</span>
                                <span class="font-bold text-slate-200" x-text="fmt(budgetJasa || 0)"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Alokasi Bahan</span>
                                <span class="font-bold text-slate-200" x-text="fmt(budgetBahan || 0)"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Status & Jadwal --}}
                    <div class="bg-white rounded-xl border border-slate-200/80 p-4 space-y-3 shadow-2xs">
                        <span
                            class="text-xs font-bold text-slate-900 uppercase tracking-wider block pb-2 border-b border-slate-100">Status
                            & Jadwal</span>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1" for="status">Status
                                Awal</label>
                            <div class="relative">
                                <select id="status" name="status"
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50/40 px-3 py-2 text-xs sm:text-sm font-medium text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 transition appearance-none cursor-pointer">
                                    <option value="persiapan" {{ old('status') === 'persiapan' ? 'selected' : '' }}>
                                        Persiapan</option>
                                    <option value="berjalan" {{ old('status') === 'berjalan' ? 'selected' : '' }}>
                                        Berjalan</option>
                                    <option value="selesai" {{ old('status') === 'selesai' ? 'selected' : '' }}>
                                        Selesai</option>
                                    <option value="ditunda" {{ old('status') === 'ditunda' ? 'selected' : '' }}>
                                        Ditunda</option>
                                </select>
                                <i data-lucide="chevron-down"
                                    class="w-4 h-4 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 lg:grid-cols-1 gap-2.5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" for="start_date">
                                    Mulai <span class="text-rose-500">*</span>
                                </label>
                                <input type="date" id="start_date" name="start_date"
                                    value="{{ old('start_date') }}" required
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50/40 px-2.5 py-1.5 text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 transition">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1"
                                    for="target_end_date">Target Selesai</label>
                                <input type="date" id="target_end_date" name="target_end_date"
                                    value="{{ old('target_end_date') }}"
                                    class="w-full rounded-lg border border-slate-200 bg-slate-50/40 px-2.5 py-1.5 text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-slate-900/10 focus:border-slate-900 transition">
                            </div>
                        </div>
                    </div>

                    {{-- Mandor Assignment Card --}}
                    @if ($mandors->isNotEmpty())
                        <div class="bg-white rounded-xl border border-slate-200/80 p-4 space-y-2.5 shadow-2xs">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                                <span class="text-xs font-bold text-slate-900 uppercase tracking-wider">Mandor</span>
                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">
                                    {{ count($mandors) }} PIC
                                </span>
                            </div>

                            <div
                                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-1.5 max-h-48 overflow-y-auto pr-0.5">
                                @foreach ($mandors as $mandor)
                                    <label
                                        class="flex items-center gap-2.5 p-2 rounded-lg border border-slate-200/70 bg-slate-50/30 hover:border-slate-300 has-[:checked]:border-slate-900 has-[:checked]:bg-slate-900/5 transition cursor-pointer">
                                        <input type="checkbox" name="mandor_ids[]" value="{{ $mandor->id }}"
                                            class="w-3.5 h-3.5 rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                                            {{ in_array($mandor->id, old('mandor_ids', [])) ? 'checked' : '' }}>
                                        <div class="min-w-0 flex-1">
                                            <div class="text-xs font-semibold text-slate-800 truncate leading-tight">
                                                {{ $mandor->name }}</div>
                                            <div class="text-[10px] text-slate-400 truncate leading-tight">
                                                {{ $mandor->phone ?? $mandor->email }}</div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

            </div>

            {{-- Floating Mobile Action & Total Bar --}}
            <div
                class="fixed sm:hidden bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 px-4 py-2.5 shadow-lg flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total
                        Proyek</span>
                    <div class="text-sm font-extrabold text-slate-900 truncate" x-text="fmt(total)"></div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('admin.projects.index') }}"
                        class="px-3 py-2 text-xs font-semibold text-slate-600 bg-slate-100 rounded-lg">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-slate-900 rounded-lg shadow-sm">
                        Simpan
                    </button>
                </div>
            </div>

        </form>

    </div>

</x-layouts.admin>
