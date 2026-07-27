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

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5" for="total_budget_estimate">Estimasi Anggaran Total (Rp) *</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-400">Rp</span>
                        <input type="number" id="total_budget_estimate" name="total_budget_estimate"
                               value="{{ old('total_budget_estimate') }}"
                               class="w-full rounded-xl border border-slate-200 pl-9 pr-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition"
                               placeholder="0" min="0">
                    </div>
                    @error('total_budget_estimate') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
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
