<x-layouts.admin title="Edit Proyek">

    <div class="flex items-center gap-2 text-xs text-slate-400 mb-6">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600 transition-colors">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.projects.index') }}" class="hover:text-primary-600 transition-colors">Proyek</a>
        <span>/</span>
        <a href="{{ route('admin.projects.show', $project) }}" class="hover:text-primary-600 transition-colors truncate">{{ $project->name }}</a>
        <span>/</span>
        <span class="text-slate-600 font-medium">Edit</span>
    </div>

    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-800">Edit Proyek</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi proyek</p>
            </div>

            <form action="{{ route('admin.projects.update', $project) }}" method="POST" class="p-6 space-y-5">
                @csrf @method('PUT')

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Proyek *</label>
                        <input type="text" name="name" value="{{ old('name', $project->name) }}" required
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Klien *</label>
                        <input type="text" name="client_name" value="{{ old('client_name', $project->client_name) }}" required
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Lokasi *</label>
                    <input type="text" name="location" value="{{ old('location', $project->location) }}" required
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                </div>

                <div class="grid sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Mulai *</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $project->start_date->format('Y-m-d')) }}" required
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Target Selesai</label>
                        <input type="date" name="target_end_date" value="{{ old('target_end_date', $project->target_end_date?->format('Y-m-d')) }}"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status</label>
                        <select name="status"
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition bg-white">
                            @foreach (['persiapan' => 'Persiapan', 'berjalan' => 'Berjalan', 'selesai' => 'Selesai', 'ditunda' => 'Ditunda'] as $val => $label)
                                <option value="{{ $val }}" {{ $project->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Estimasi Anggaran Total (Rp) *</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-400">Rp</span>
                        <input type="number" name="total_budget_estimate" value="{{ old('total_budget_estimate', $project->total_budget_estimate) }}"
                               required min="0"
                               class="w-full rounded-xl border border-slate-200 pl-9 pr-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="3"
                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition resize-none">{{ old('description', $project->description) }}</textarea>
                </div>

                @if ($mandors->isNotEmpty())
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-2">Assign Mandor</label>
                        <div class="space-y-2">
                            @foreach ($mandors as $mandor)
                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer transition-colors">
                                    <input type="checkbox" name="mandor_ids[]" value="{{ $mandor->id }}"
                                           class="rounded border-slate-300 text-primary-600 focus:ring-primary-500"
                                           {{ in_array($mandor->id, $selectedMandors) ? 'checked' : '' }}>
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
                            class="bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm px-6 py-2.5 rounded-xl transition-all shadow-sm">
                        Perbarui Proyek
                    </button>
                    <a href="{{ route('admin.projects.show', $project) }}"
                       class="text-sm font-medium text-slate-500 hover:text-slate-700 px-4 py-2.5 rounded-xl hover:bg-slate-100 transition-all">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-layouts.admin>
