<x-layouts.admin title="Manajemen User">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-slate-400 mb-6">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-600 transition-colors">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-600 font-medium">Manajemen User</span>
    </nav>

    <div x-data="{ addOpen: false, editOpen: false, editUser: {} }" class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="users" class="w-5 h-5 text-emerald-600"></i>
                    Manajemen User & Hak Akses
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola akun pengguna, hak akses peran (Admin & Mandor), dan pendaftaran akun baru</p>
            </div>
            <button @click="addOpen = true"
                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs px-4 py-2.5 rounded-xl transition-all shadow-sm hover:shadow-md">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Tambah User Baru
            </button>
        </div>

        {{-- Alert Notification --}}
        @if(session('success'))
            <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold px-4 py-3 rounded-xl shadow-2xs">
                <i data-lucide="check-circle" class="w-4.5 h-4.5 shrink-0 text-emerald-600"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 text-xs font-semibold px-4 py-3 rounded-xl shadow-2xs">
                <i data-lucide="alert-circle" class="w-4.5 h-4.5 shrink-0 text-red-500"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- Stats Cards --}}
        @php
            $admins  = $users->where('role', 'admin')->count();
            $mandors = $users->where('role', 'mandor')->count();
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total User</span>
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="users" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-slate-800">{{ $users->count() }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Terdaftar dalam sistem</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Admin (Akses Penuh)</span>
                    <div class="w-7 h-7 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-slate-800">{{ $admins }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Pengelola sistem utama</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Mandor Lapangan</span>
                    <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i data-lucide="hard-hat" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-slate-800">{{ $mandors }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Input absensi & progres</div>
            </div>
        </div>

        {{-- User Table --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                    Daftar Pengguna & Hak Akses
                </h2>
                <span class="text-xs text-slate-500 font-medium">{{ $users->count() }} user terdaftar</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-semibold uppercase tracking-wider text-[10px]">
                            <th class="text-left px-5 py-3">Pengguna</th>
                            <th class="text-left px-3 py-3">Email</th>
                            <th class="text-left px-3 py-3">No. Telepon</th>
                            <th class="text-center px-3 py-3">Role / Akses</th>
                            <th class="text-center px-3 py-3">Tanggal Buat</th>
                            <th class="text-right px-5 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($users as $user)
                            <tr class="hover:bg-slate-50/60 transition-colors group">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl {{ $user->role === 'admin' ? 'bg-violet-100 text-violet-700' : 'bg-amber-100 text-amber-700' }} flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-800 text-xs">
                                                {{ $user->name }}
                                                @if($user->id === auth()->id())
                                                    <span class="ml-1 text-[10px] font-extrabold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full border border-emerald-200">Akun Anda</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3.5 text-slate-600 font-medium">{{ $user->email }}</td>
                                <td class="px-3 py-3.5 text-slate-600">{{ $user->phone ?? '—' }}</td>
                                <td class="px-3 py-3.5 text-center">
                                    @if($user->role === 'admin')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-violet-100 text-violet-700 border border-violet-200">
                                            <i data-lucide="shield-check" class="w-3 h-3"></i> Admin
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-700 border border-amber-200">
                                            <i data-lucide="hard-hat" class="w-3 h-3"></i> Mandor
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-3.5 text-center text-slate-400">
                                    {{ $user->created_at->format('d M Y') }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-1.5 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-all">
                                        {{-- Edit Button --}}
                                        <button
                                            @click="editUser = {
                                                id: {{ $user->id }},
                                                name: '{{ addslashes($user->name) }}',
                                                email: '{{ $user->email }}',
                                                phone: '{{ $user->phone ?? '' }}',
                                                role: '{{ $user->role }}'
                                            }; editOpen = true"
                                            class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-emerald-600 px-2.5 py-1.5 rounded-lg hover:bg-emerald-50 transition-all">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit
                                        </button>

                                        {{-- Delete Button (cannot delete self) --}}
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                                onsubmit="return confirm('Hapus user {{ addslashes($user->name) }}? Tindakan ini tidak dapat dibatalkan.')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 text-xs font-semibold text-slate-400 hover:text-red-600 px-2.5 py-1.5 rounded-lg hover:bg-red-50 transition-all">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ════════ MODAL TAMBAH USER ════════ --}}
        <div x-show="addOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @keydown.escape.window="addOpen = false"
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-cloak>
            <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="addOpen = false"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200 overflow-hidden">
                {{-- Modal Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-emerald-50 to-teal-50">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-emerald-600 rounded-lg flex items-center justify-center">
                            <i data-lucide="user-plus" class="w-4 h-4 text-white"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800 text-sm">Tambah User Baru</h3>
                            <p class="text-[11px] text-slate-500">Isi data pengguna dan hak akses</p>
                        </div>
                    </div>
                    <button @click="addOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                {{-- Form --}}
                <form action="{{ route('admin.users.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap *</label>
                            <input type="text" name="name" required placeholder="Nama pengguna"
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email *</label>
                            <input type="email" name="email" required placeholder="email@example.com"
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">No. Telepon</label>
                            <input type="text" name="phone" placeholder="08xxxxxxxxxx"
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Role / Hak Akses *</label>
                            <select name="role" required
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition bg-white">
                                <option value="mandor">Mandor — Akses lapangan</option>
                                <option value="admin">Admin — Akses penuh</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Password *</label>
                            <input type="password" name="password" required placeholder="Minimal 8 karakter"
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                        </div>
                    </div>
                    <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                        <button type="submit"
                            class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs py-2.5 rounded-xl transition-all shadow-sm">
                            Simpan User Baru
                        </button>
                        <button type="button" @click="addOpen = false"
                            class="px-4 py-2.5 text-xs text-slate-500 rounded-xl hover:bg-slate-100 transition-all font-medium">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ════════ MODAL EDIT USER ════════ --}}
        <div x-show="editOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @keydown.escape.window="editOpen = false"
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-cloak>
            <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="editOpen = false"></div>
            <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200 overflow-hidden">
                {{-- Modal Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-amber-50 to-orange-50">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-amber-500 rounded-lg flex items-center justify-center">
                            <i data-lucide="user-cog" class="w-4 h-4 text-white"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800 text-sm">Edit Data User</h3>
                            <p class="text-[11px] text-slate-500">Perbarui informasi & hak akses</p>
                        </div>
                    </div>
                    <button @click="editOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-all">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                {{-- Form --}}
                <form :action="`/admin/users/${editUser.id}`" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap *</label>
                            <input type="text" name="name" :value="editUser.name" required
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email *</label>
                            <input type="email" name="email" :value="editUser.email" required
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">No. Telepon</label>
                            <input type="text" name="phone" :value="editUser.phone"
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Role / Hak Akses *</label>
                            <select name="role" required x-init="$watch('editUser', v => $el.value = v.role)"
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition bg-white">
                                <option value="mandor">Mandor — Akses lapangan</option>
                                <option value="admin">Admin — Akses penuh</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Password Baru
                                <span class="font-normal text-slate-400">(kosongkan jika tidak ingin ubah)</span>
                            </label>
                            <input type="password" name="password" placeholder="Minimal 8 karakter"
                                class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition">
                        </div>
                    </div>
                    <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                        <button type="submit"
                            class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-xs py-2.5 rounded-xl transition-all shadow-sm">
                            Simpan Perubahan
                        </button>
                        <button type="button" @click="editOpen = false"
                            class="px-4 py-2.5 text-xs text-slate-500 rounded-xl hover:bg-slate-100 transition-all font-medium">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</x-layouts.admin>
