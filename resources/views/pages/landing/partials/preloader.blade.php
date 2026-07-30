{{-- FIRST ACCESS PRELOADER / INTRO ANIMATION --}}
<div id="preloader"
    class="fixed inset-0 z-[100] bg-slate-950 flex flex-col items-center justify-center text-white overflow-hidden select-none">
    <!-- Ambient Glowing Background Blobs -->
    <div
        class="absolute w-[500px] h-[500px] bg-brand-600/20 rounded-full blur-[120px] animate-pulse pointer-events-none">
    </div>
    <div class="absolute w-[400px] h-[400px] bg-amber-500/15 rounded-full blur-[100px] animate-pulse pointer-events-none"
        style="animation-delay: 1s;"></div>

    <div class="relative z-10 flex flex-col items-center text-center px-4">
        <!-- Animated Logo Icon -->
        <div class="relative mb-6 group">
            <!-- Glowing Animated Background -->
            <div
                class="absolute -inset-2 rounded-3xl bg-gradient-to-r from-brand-500 to-amber-400 opacity-75 blur-md animate-pulse">
            </div>

            <!-- Logo Container -->
            <div
                class="relative w-20 h-20 rounded-2xl bg-gradient-to-br from-brand-600 to-navy-900 text-white flex items-center justify-center shadow-2xl border border-brand-400/30 overflow-hidden p-3.5">
                <img src="{{ asset('logo.png') }}" alt="Logo bangunrumah.biz.id"
                    class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-300" />
            </div>
        </div>

        <!-- Brand Title & Tagline -->
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white mb-1">
            bangunrumah<span class="text-brand-500">.biz.id</span>
        </h1>
        <p class="text-xs sm:text-sm text-slate-400 font-medium tracking-wider uppercase mb-8">
            Konstruksi & Renovasi Rumah Impian
        </p>

        <!-- Modern Progress Bar Container -->
        <div
            class="w-64 sm:w-80 h-2 bg-slate-900 rounded-full p-0.5 border border-slate-800 shadow-inner overflow-hidden mb-3">
            <div id="preloader-bar"
                class="h-full bg-gradient-to-r from-brand-500 via-emerald-400 to-amber-400 rounded-full w-0 transition-all duration-150 ease-out">
            </div>
        </div>

        <!-- Progress Percentage & Subtext -->
        <div class="flex items-center justify-between w-64 sm:w-80 text-[11px] text-slate-400 font-mono">
            <span id="preloader-status" class="text-slate-400 font-sans font-semibold">Memuat Pengalaman...</span>
            <span id="preloader-percent" class="font-extrabold text-brand-400">0%</span>
        </div>
    </div>

    <!-- Decorative Bottom Accent Bar -->
    <div
        class="absolute bottom-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest flex items-center gap-2">
        <span class="w-1.5 h-1.5 rounded-full bg-brand-500 animate-ping"></span>
        Transparansi RAB & Monitoring Online
    </div>
</div>
