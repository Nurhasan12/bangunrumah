{{-- Sticky Glassmorphism Navbar --}}
<nav class="w-full sticky top-0 z-40 transition-all duration-300"
    :class="scrolled ? 'glass-panel shadow-md py-3' : 'bg-white/80 backdrop-blur-md py-4 border-b border-slate-100'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
        {{-- Brand Logo --}}
        <a href="#" class="flex items-center gap-2.5 group">
            <div
                class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-600 to-brand-700 flex items-center justify-center shadow-md shadow-brand-600/20 group-hover:scale-105 transition-transform overflow-hidden p-2">
                <img src="{{ asset('logo.png') }}" alt="Logo bangunrumah.biz.id - Jasa Bangun & Renovasi Rumah" class="w-full h-full object-contain">
            </div>
            <div>
                <span
                    class="text-lg font-extrabold text-slate-900 tracking-tight block leading-none">bangunrumah<span
                        class="text-brand-600">.biz.id</span></span>
                <span
                    class="text-[10px] font-semibold text-slate-400 tracking-wider uppercase block mt-1">Konstruksi
                    & Renovasi</span>
            </div>
        </a>

        {{-- Desktop Navigation --}}
        <div class="hidden lg:flex items-center gap-8 text-xs font-bold uppercase tracking-wider text-slate-600">
            <a class="hover:text-brand-600 transition-colors" href="#hero">Beranda</a>
            <a class="hover:text-brand-600 transition-colors" href="#layanan">Layanan</a>
            <a class="hover:text-brand-600 transition-colors" href="#keunggulan">Mengapa Kami</a>
            <a class="hover:text-brand-600 transition-colors" href="#portofolio">Portofolio</a>
            <a class="hover:text-brand-600 transition-colors" href="#faq">FAQ</a>
        </div>

        {{-- Action Buttons (Pantau Proyek, Login Admin, & Konsultasi WA) --}}
        <div class="hidden sm:flex items-center gap-3">
            <button @click="monitoringModal = true"
                class="inline-flex items-center gap-1.5 border border-slate-200 hover:border-slate-300 text-slate-700 bg-slate-50 hover:bg-slate-100 px-3.5 py-2 rounded-xl text-xs font-bold transition-all">
                <i data-lucide="activity" class="w-3.5 h-3.5 text-brand-600"></i>
                <span>Pantau Proyek</span>
            </button>

            @if (auth()->check())
                <a href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center gap-1.5 bg-slate-900 hover:bg-slate-800 text-white px-3.5 py-2 rounded-xl text-xs font-bold transition-all shadow-sm">
                    <i data-lucide="layout-dashboard" class="w-3.5 h-3.5 text-brand-400"></i>
                    <span>Dashboard Admin</span>
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-1.5 border border-slate-200 hover:border-slate-300 text-slate-700 bg-white hover:bg-slate-50 px-3.5 py-2 rounded-xl text-xs font-bold transition-all shadow-2xs">
                    <i data-lucide="log-in" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Login Admin</span>
                </a>
            @endif

            <a href="https://wa.me/6285882835513?text=Halo%20bangunrumah.biz.id,%20saya%20ingin%20konsultasi%20pembangunan/renovasi."
                target="_blank"
                class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition-all shadow-md shadow-brand-600/20 hover:shadow-lg">
                <i data-lucide="message-square" class="w-4 h-4"></i>
                <span>Konsultasi WA</span>
            </a>
        </div>

        {{-- Mobile Menu Toggle Button --}}
        <button @click="mobileMenu = !mobileMenu"
            class="lg:hidden text-slate-600 p-2 rounded-xl hover:bg-slate-100">
            <i :data-lucide="mobileMenu ? 'x' : 'menu'" class="w-6 h-6"></i>
        </button>
    </div>

    {{-- Mobile Dropdown Menu --}}
    <div x-show="mobileMenu" x-collapse x-cloak
        class="lg:hidden bg-white border-b border-slate-200 px-4 pt-3 pb-6 space-y-3">
        <a @click="mobileMenu = false" class="block text-sm font-bold text-slate-700 hover:text-brand-600 py-1.5"
            href="#hero">Beranda</a>
        <a @click="mobileMenu = false" class="block text-sm font-bold text-slate-700 hover:text-brand-600 py-1.5"
            href="#layanan">Layanan</a>
        <a @click="mobileMenu = false" class="block text-sm font-bold text-slate-700 hover:text-brand-600 py-1.5"
            href="#keunggulan">Mengapa Kami</a>
        <a @click="mobileMenu = false" class="block text-sm font-bold text-slate-700 hover:text-brand-600 py-1.5"
            href="#portofolio">Portofolio</a>
        <a @click="mobileMenu = false" class="block text-sm font-bold text-slate-700 hover:text-brand-600 py-1.5"
            href="#faq">FAQ</a>
        <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
            <button @click="monitoringModal = true; mobileMenu = false"
                class="w-full flex items-center justify-center gap-2 border border-slate-200 text-slate-700 py-2.5 rounded-xl text-xs font-bold">
                <i data-lucide="activity" class="w-4 h-4 text-brand-600"></i> Pantau Proyek Klien
            </button>
            @if (auth()->check())
                <a href="{{ route('admin.dashboard') }}"
                    class="w-full flex items-center justify-center gap-2 bg-slate-900 text-white py-2.5 rounded-xl text-xs font-bold">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 text-brand-400"></i> Dashboard Admin
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="w-full flex items-center justify-center gap-2 border border-slate-200 text-slate-700 bg-slate-50 py-2.5 rounded-xl text-xs font-bold">
                    <i data-lucide="log-in" class="w-4 h-4 text-slate-500"></i> Login Admin
                </a>
            @endif
            <a href="https://wa.me/6285882835513?text=Halo%20bangunrumah.biz.id" target="_blank"
                class="w-full flex items-center justify-center gap-2 bg-brand-600 text-white py-2.5 rounded-xl text-xs font-bold shadow-md">
                <i data-lucide="message-square" class="w-4 h-4"></i> WhatsApp Konsultasi Gratis
            </a>
        </div>
    </div>
</nav>
