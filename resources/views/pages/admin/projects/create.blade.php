<x-layouts.admin title="Buat Proyek Baru">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-slate-400 mb-6">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600 transition-colors">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.projects.index') }}" class="hover:text-primary-600 transition-colors">Proyek</a>
        <span>/</span>
        <span class="text-slate-600 font-medium">Buat Baru</span>
    </div>

    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-800">Informasi Proyek</h2>
                <p class="text-xs text-slate-500 mt-0.5">Isi detail proyek konstruksi baru</p>
            </div>

            <form action="{{ route('admin.projects.store') }}" method="POST" class="p-6 space-y-5">
                @csrf

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5" for="name">Nama Proyek *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition @error('name') border-red-400 @enderror"
                               placeholder="Contoh: Rumah Pak Budi - Ciledug">
                        @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5" for="client_name">Nama Klien *</label>
                        <input type="text" id="client_name" name="client_name" value="{{ old('client_name') }}"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition @error('client_name') border-red-400 @enderror"
                               placeholder="Nama pemilik/klien">
                        @error('client_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5" for="location">Lokasi Proyek *</label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition @error('location') border-red-400 @enderror"
                           placeholder="Alamat lengkap lokasi proyek">
                    @error('location') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5" for="start_date">Tanggal Mulai *</label>
                        <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5" for="target_end_date">Target Selesai</label>
                        <input type="date" id="target_end_date" name="target_end_date" value="{{ old('target_end_date') }}"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5" for="status">Status Awal</label>
                        <select id="status" name="status"
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition bg-white">
                            <option value="persiapan" {{ old('status') === 'persiapan' ? 'selected' : '' }}>Persiapan</option>
                            <option value="berjalan" {{ old('status') === 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                            <option value="selesai" {{ old('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="ditunda" {{ old('status') === 'ditunda' ? 'selected' : '' }}>Ditunda</option>
                        </select>
                    </div>
                </div>

                {{-- Anggaran: Jasa + Bahan = Total --}}
                <div x-data="{
                    budgetJasa: {{ old('budget_jasa', 0) }},
                    budgetBahan: {{ old('budget_bahan', 0) }},
                    get total() { return (parseInt(this.budgetJasa) || 0) + (parseInt(this.budgetBahan) || 0); },
                    fmt(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
                }">
                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-4">
                        <h3 class="text-xs font-bold text-slate-600 uppercase tracking-wider flex items-center gap-2">
                            <i data-lucide="wallet" class="w-3.5 h-3.5 text-primary-500"></i>
                            Estimasi Anggaran Proyek
                        </h3>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5" for="budget_jasa">
                                    Anggaran Jasa (Rp) *
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-blue-400">Rp</span>
                                    <input type="number" id="budget_jasa" name="budget_jasa"
                                           x-model.number="budgetJasa"
                                           class="w-full rounded-xl border border-slate-200 pl-8 pr-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition @error('budget_jasa') border-red-400 @enderror"
                                           placeholder="0" min="0">
                                </div>
                                <p class="text-[11px] text-slate-400 mt-1">Upah tenaga kerja & jasa</p>
                                @error('budget_jasa') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5" for="budget_bahan">
                                    Anggaran Bahan (Rp) *
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-emerald-400">Rp</span>
                                    <input type="number" id="budget_bahan" name="budget_bahan"
                                           x-model.number="budgetBahan"
                                           class="w-full rounded-xl border border-slate-200 pl-8 pr-3 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent transition @error('budget_bahan') border-red-400 @enderror"
                                           placeholder="0" min="0">
                                </div>
                                <p class="text-[11px] text-slate-400 mt-1">Material & bahan bangunan</p>
                                @error('budget_bahan') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Total otomatis --}}
                        <div class="bg-white rounded-xl border-2 border-primary-200 px-4 py-3 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-2 text-xs text-slate-500 font-semibold">
                                <i data-lucide="sigma" class="w-4 h-4 text-primary-500"></i>
                                Total Anggaran Proyek
                            </div>
                            <div class="text-right">
                                <div class="text-lg font-extrabold text-primary-700 transition-all" x-text="fmt(total)"></div>
                                <div class="text-[10px] text-slate-400">Jasa + Bahan</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5" for="description">Deskripsi / Catatan</label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition resize-none"
                              placeholder="Keterangan tambahan tentang proyek ini...">{{ old('description') }}</textarea>
                </div>

                @if ($mandors->isNotEmpty())
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-2">Assign Mandor</label>
                        <div class="space-y-2">
                            @foreach ($mandors as $mandor)
                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition-colors">
                                    <input type="checkbox" name="mandor_ids[]" value="{{ $mandor->id }}"
                                           class="rounded border-slate-300 text-primary-600 focus:ring-primary-500"
                                           {{ in_array($mandor->id, old('mandor_ids', [])) ? 'checked' : '' }}>
                                    <div>
                                        <div class="text-sm font-medium text-slate-700">{{ $mandor->name }}</div>
                                        <div class="text-xs text-slate-400">{{ $mandor->phone ?? $mandor->email }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                    <button type="submit"
                            class="bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition-all shadow-sm hover:shadow-md">
                        Simpan Proyek
                    </button>
                    <a href="{{ route('admin.projects.index') }}"
                       class="text-sm font-medium text-slate-500 hover:text-slate-700 px-4 py-2.5 rounded-xl hover:bg-slate-100 transition-all">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-layouts.admin>
