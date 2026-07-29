<x-layouts.admin title="Pengaturan Akun Saya">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-slate-400 mb-6">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-600 transition-colors">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-600 font-medium">Pengaturan Akun Saya</span>
    </nav>

    <div class="space-y-6 max-w-4xl">
        {{-- Header --}}
        <div>
            <h1 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="user-cog" class="w-5 h-5 text-emerald-600"></i>
                Pengaturan Akun Saya
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola informasi profil pribadi dan perbarui kata sandi akun Anda</p>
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

        {{-- Form Profile --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 bg-gradient-to-r from-emerald-50 to-teal-50/40 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shadow-xs">
                        <i data-lucide="user" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-800">Informasi Profil</h2>
                        <p class="text-[11px] text-slate-500">Perbarui informasi diri dan kontak utama Anda</p>
                    </div>
                </div>
                <span class="text-[10px] font-extrabold bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full uppercase tracking-wider border border-emerald-200">
                    {{ strtoupper(auth()->user()->role) }}
                </span>
            </div>

            <form action="{{ route('admin.users.update-self') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email *</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">No. Telepon (Opsional)</label>
                    <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="08xxxxxxxxxx"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                        <i data-lucide="check" class="w-4 h-4"></i> Simpan Profil Saya
                    </button>
                </div>
            </form>
        </div>

        {{-- Form Password Security --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 bg-gradient-to-r from-amber-50 to-orange-50/40 flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-xs shadow-xs">
                    <i data-lucide="key-round" class="w-4.5 h-4.5"></i>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-800">Keamanan & Ganti Password</h2>
                    <p class="text-[11px] text-slate-500">Perbarui kata sandi akun untuk menjaga keamanan</p>
                </div>
            </div>

            <form action="{{ route('admin.users.update-self') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Password Baru *</label>
                        <input type="password" name="password" required placeholder="Minimal 8 karakter"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Password Baru *</label>
                        <input type="password" name="password_confirmation" required placeholder="Ketik ulang password baru"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                        class="bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                        <i data-lucide="shield-check" class="w-4 h-4"></i> Perbarui Password
                    </button>
                </div>
            </form>
        </div>

    </div>

</x-layouts.admin>
