<x-layouts::auth :title="__('Login Admin')">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200/80 p-8 space-y-6 relative overflow-hidden">
        {{-- Card Header & Logo --}}
        <div class="text-center space-y-3">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 group">
                <div
                    class="w-14 h-14 rounded-2xl flex items-center justify-center group-hover:scale-105 transition-transform overflow-hidden p-2">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full h-full object-contain">
                </div>
            </a>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Login Panel Admin</h1>
                <p class="text-xs text-slate-500 mt-1">Masuk ke sistem manajemen proyek <strong
                        class="text-slate-700">bangunrumah.biz.id</strong></p>
            </div>
        </div>

        {{-- Session Status --}}
        @if (session('status'))
            <div
                class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold rounded-xl flex items-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        {{-- Global Validation Errors --}}
        @if ($errors->any())
            <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-xl space-y-1">
                <div class="font-bold flex items-center gap-1.5 text-rose-700">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                    <span>Gagal Masuk:</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 text-[11px] text-rose-700/90 font-medium pl-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Login Form --}}
        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            {{-- Email Input --}}
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email *</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </div>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="admin@bangunrumah.biz.id"
                        class="w-full rounded-xl border border-slate-200 pl-10 pr-3.5 py-2.5 text-xs font-medium text-slate-800 focus:ring-2 focus:ring-brand-500 focus:border-transparent focus:outline-none transition">
                </div>
            </div>

            {{-- Password Input --}}
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-bold text-slate-700">Password *</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-[11px] font-bold text-brand-600 hover:text-brand-700 transition-colors">
                            Lupa password?
                        </a>
                    @endif
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </div>
                    <input id="password" type="password" name="password" required placeholder="••••••••"
                        class="w-full rounded-xl border border-slate-200 pl-10 pr-3.5 py-2.5 text-xs font-medium text-slate-800 focus:ring-2 focus:ring-brand-500 focus:border-transparent focus:outline-none transition">
                </div>
            </div>

            {{-- Remember Me Checkbox --}}
            <div class="flex items-center">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember"
                        class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    <span class="text-xs font-semibold text-slate-600">Ingat Saya di Perangkat Ini</span>
                </label>
            </div>

            {{-- Submit Button --}}
            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-gradient-to-r from-brand-600 to-brand-700 hover:from-brand-700 hover:to-brand-800 text-white font-extrabold text-xs py-3 rounded-xl transition-all shadow-md shadow-brand-600/20 hover:shadow-lg flex items-center justify-center gap-2">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Masuk ke Dashboard Admin</span>
                </button>
            </div>
        </form>

        {{-- Back to Home --}}
        <div class="pt-4 border-t border-slate-100 text-center">
            <a href="{{ route('home') }}"
                class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-slate-800 transition-colors">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Beranda Utama</span>
            </a>
        </div>
    </div>
</x-layouts::auth>
