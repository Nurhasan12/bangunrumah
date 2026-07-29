<x-layouts.admin title="Pengaturan Akun">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-slate-400 mb-6">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-600 transition-colors">Dashboard</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-slate-600 font-medium">Pengaturan Akun</span>
    </nav>

    <div class="space-y-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="settings" class="w-5 h-5 text-emerald-600"></i>
                Pengaturan Akun & Profil
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola informasi profil, kata sandi, dan hak akses pengguna bangrumah.biz.id</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs p-6">
            <div class="flex items-start max-md:flex-col gap-6">
                <div class="w-full md:w-56 space-y-1">
                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('profile.*') ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs' : 'text-slate-600 hover:bg-slate-50' }}">
                        <i data-lucide="user" class="w-4 h-4"></i> Profil Saya
                    </a>
                    <a href="{{ route('security.edit') }}"
                        class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all {{ request()->routeIs('security.*') ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs' : 'text-slate-600 hover:bg-slate-50' }}">
                        <i data-lucide="lock" class="w-4 h-4"></i> Keamanan & Sandi
                    </a>
                    @if(auth()->user()?->isAdmin())
                        <a href="{{ route('admin.users.index') }}"
                            class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all text-slate-600 hover:bg-slate-50">
                            <i data-lucide="shield-check" class="w-4 h-4"></i> Kelola User Admin
                        </a>
                    @endif
                </div>

                <div class="flex-1 self-stretch border-t md:border-t-0 md:border-l border-slate-100 pt-6 md:pt-0 md:pl-6">
                    <h2 class="text-sm font-bold text-slate-800 mb-0.5">{{ $heading ?? '' }}</h2>
                    <p class="text-xs text-slate-500 mb-4">{{ $subheading ?? '' }}</p>

                    <div class="w-full max-w-lg space-y-4">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
