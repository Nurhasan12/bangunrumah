<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Portal Monitoring Proyek — SiMandor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body
    class="bg-gradient-to-br from-slate-50 via-teal-50/20 to-sky-50/30 text-slate-800 min-h-screen flex flex-col justify-between antialiased font-sans">

    {{-- Top Bar --}}
    <header
        class="border-b border-slate-200/80 bg-white/90 backdrop-blur-md px-4 py-3 sm:px-6 sm:py-4 sticky top-0 z-40 shadow-xs">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div
                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-600 to-brand-700 flex items-center justify-center shadow-md shadow-brand-600/20 group-hover:scale-105 transition-transform overflow-hidden p-2">
                    <img src="{{ asset('logo.png') }}" alt="Logo bangunrumah.biz.id - Jasa Bangun & Renovasi Rumah"
                        class="w-full h-full object-contain">
                </div>
                <div>
                    <span
                        class="text-lg font-extrabold text-slate-900 tracking-tight block leading-none">bangunrumah<span
                            class="text-brand-600">.biz.id</span></span>
                    <p class="text-[9px] sm:text-[10px] text-slate-500 font-medium">Monitoring Online</p>
                </div>
            </div>
            {{-- <a href="{{ route('login') }}"
                class="text-[11px] sm:text-xs font-semibold text-teal-700 hover:text-teal-800 bg-teal-50 px-2.5 py-1.5 sm:px-3 sm:py-1.5 rounded-xl border border-teal-200/80 transition-all flex items-center gap-1">
                <span>Login Mandor</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a> --}}
        </div>
    </header>

    {{-- Center Form Container --}}
    <main class="flex-1 flex items-center justify-center p-4 sm:p-6">
        <div
            class="w-full max-w-md bg-white border border-slate-200/90 rounded-2xl sm:rounded-3xl p-6 sm:p-8 shadow-xl shadow-slate-200/50 space-y-6">
            <div class="text-center space-y-2">
                <div
                    class="w-12 h-12 sm:w-14 sm:h-14 bg-teal-50 border border-teal-100 text-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-3 sm:mb-4 shadow-sm">
                    <i data-lucide="shield-check" class="w-6 h-6 sm:w-7 sm:h-7"></i>
                </div>
                <h2 class="text-lg sm:text-xl font-bold text-slate-800 tracking-tight">Pantau Progress Proyek Anda</h2>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Masukkan Kode Akses Proyek yang Anda terima dari Mandor / Admin untuk memantau progress fisik
                    pembangunan rumah Anda.
                </p>
            </div>

            @if ($errors->has('code'))
                <div
                    class="bg-rose-50 border border-rose-200 rounded-2xl p-3.5 text-xs text-rose-600 text-center font-semibold">
                    {{ $errors->first('code') }}
                </div>
            @endif

            <form action="{{ route('public.monitoring.check') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kode Akses
                        Proyek</label>
                    <div class="relative">
                        <input type="text" name="code" required value="{{ old('code') }}"
                            placeholder="Contoh: PRJ-X7K9P2" autocomplete="off" autocorrect="off"
                            autocapitalize="characters"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3.5 text-base sm:text-sm font-bold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:bg-white uppercase tracking-wider transition-all">
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white font-bold text-xs sm:text-xs py-3.5 px-4 rounded-2xl shadow-lg shadow-teal-600/20 active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                    <span>Lihat Progress Proyek</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>

            <div class="border-t border-slate-100 pt-4 text-center">
                <p class="text-[11px] text-slate-400">
                    Belum menerima Kode Akses? Hubungi Mandor atau Penanggung Jawab Proyek Anda.
                </p>
            </div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200/60 bg-white/50 text-center py-4 text-xs text-slate-400">
        BangunRumah © {{ date('Y') }} — Sistem Monitoring Proyek Online
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.lucide) lucide.createIcons();
        });
    </script>
</body>

</html>
