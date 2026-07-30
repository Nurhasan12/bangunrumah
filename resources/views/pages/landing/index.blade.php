<!DOCTYPE html>
<html class="scroll-smooth" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>bangunrumah.biz.id | Jasa Bangun, Renovasi & Perbaikan Rumah Profesional</title>
    <meta name="description"
        content="Jasa bangun rumah baru, renovasi total & perbaikan rumah berkualitas di Jabodetabek. Didukung tukang berpengalaman, transparansi RAB 100%, & monitoring proyek real-time." />
    <meta name="keywords"
        content="jasa bangun rumah, renovasi rumah, perbaikan rumah, tukang bangunan berpengalaman, RAB transparan, bangunrumah.biz.id" />

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" />

    {{-- Lucide Icons & Tailwind CSS --}}
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Lenis Smooth Scroll --}}
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.1.18/dist/lenis.css" />

    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: "#f0fdf4",
                            100: "#dcfce7",
                            200: "#bbf7d0",
                            500: "#22c55e",
                            600: "#16a34a",
                            700: "#15803d",
                            800: "#166534",
                            900: "#14532d",
                            950: "#052e16",
                        },
                        accent: {
                            DEFAULT: "#f59e0b",
                            hover: "#d97706",
                            light: "#fef3c7"
                        },
                        navy: {
                            800: "#0f172a",
                            900: "#020617"
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 4s ease-in-out infinite',
                        'pulse-glow': 'pulseGlow 2.5s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-10px)'
                            },
                        },
                        pulseGlow: {
                            '0%, 100%': {
                                opacity: '0.6',
                                transform: 'scale(1)'
                            },
                            '50%': {
                                opacity: '1',
                                transform: 'scale(1.05)'
                            },
                        }
                    }
                },
            },
        }
    </script>
    <style>
        [x-cloak] {
            display: none !important;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .glass-dark {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(51, 65, 85, 0.6);
        }

        .hero-gradient {
            background: radial-gradient(circle at 50% 0%, rgba(34, 197, 94, 0.12) 0%, rgba(255, 255, 255, 0) 70%);
        }

        .card-hover-effect {
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover-effect:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 30px -10px rgba(15, 23, 42, 0.08);
        }

        /* Scroll Reveal Animation Utility Classes */
        .reveal-init {
            opacity: 0;
            transform: translateY(35px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        .reveal-init.reveal-left {
            transform: translateX(-40px);
        }

        .reveal-init.reveal-right {
            transform: translateX(40px);
        }

        .reveal-init.reveal-zoom {
            transform: scale(0.92);
        }

        .reveal-active {
            opacity: 1 !important;
            transform: translateY(0) translateX(0) scale(1) !important;
        }

        .stagger-1 {
            transition-delay: 0.1s;
        }

        .stagger-2 {
            transition-delay: 0.2s;
        }

        .stagger-3 {
            transition-delay: 0.3s;
        }

        .stagger-4 {
            transition-delay: 0.4s;
        }

        .stagger-5 {
            transition-delay: 0.5s;
        }

        /* First-Access Preloader Styles */
        #preloader {
            transition: transform 0.8s cubic-bezier(0.77, 0, 0.175, 1), opacity 0.6s ease-in-out;
        }

        #preloader.preloader-hidden {
            transform: translateY(-100%);
            opacity: 0;
            pointer-events: none;
        }
    </style>
</head>

<body class="bg-slate-50 font-sans text-slate-800 antialiased selection:bg-brand-500 selection:text-white"
    x-data="{
        scrolled: false,
        mobileMenu: false,
        activeTab: 'semua',
        monitoringModal: false,
        trackingCode: ''
    }" @scroll.window="scrolled = (window.pageYOffset > 20)">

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
                    <img src="{{ asset('logo.png') }}" alt="Logo"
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

    {{-- Top Notification Bar --}}
    {{-- <div class="bg-gradient-to-r from-navy-900 via-brand-900 to-navy-900 text-white text-xs py-2 px-4 text-center border-b border-brand-800/40">
        <div class="max-w-7xl mx-auto flex items-center justify-center gap-2 font-medium">
            <span class="inline-flex items-center gap-1.5 bg-brand-500/20 text-brand-300 px-2 py-0.5 rounded-full text-[10px] font-bold border border-brand-400/30">
                <i data-lucide="sparkles" class="w-3 h-3 text-accent"></i> PROMO BIAYA DESAIN 0%
            </span>
            <span class="hidden sm:inline">Gratis Konsultasi RAB & Survei Lokasi Proyek untuk Jabodetabek!</span>
            <a href="https://wa.me/6285882835513?text=Halo%20bangunrumah.biz.id,%20saya%20ingin%20konsultasi%20gratis%20proyek%20rumah." target="_blank" class="underline font-bold hover:text-accent transition-colors ml-1">Klaim Promo →</a>
        </div>
    </div> --}}

    {{-- Sticky Glassmorphism Navbar --}}
    <nav class="w-full sticky top-0 z-40 transition-all duration-300"
        :class="scrolled ? 'glass-panel shadow-md py-3' : 'bg-white/80 backdrop-blur-md py-4 border-b border-slate-100'">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            {{-- Brand Logo --}}
            <a href="#" class="flex items-center gap-2.5 group">
                <div
                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-600 to-brand-700 flex items-center justify-center shadow-md shadow-brand-600/20 group-hover:scale-105 transition-transform overflow-hidden p-2">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full h-full object-contain">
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

                @auth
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
                @endauth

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
                @auth
                    <a href="{{ route('admin.dashboard') }}"
                        class="w-full flex items-center justify-center gap-2 bg-slate-900 text-white py-2.5 rounded-xl text-xs font-bold">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-brand-400"></i> Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="w-full flex items-center justify-center gap-2 border border-slate-200 text-slate-700 bg-slate-50 py-2.5 rounded-xl text-xs font-bold">
                        <i data-lucide="log-in" class="w-4 h-4 text-slate-500"></i> Login Admin
                    </a>
                @endauth
                <a href="https://wa.me/6285882835513?text=Halo%20bangunrumah.biz.id" target="_blank"
                    class="w-full flex items-center justify-center gap-2 bg-brand-600 text-white py-2.5 rounded-xl text-xs font-bold shadow-md">
                    <i data-lucide="message-square" class="w-4 h-4"></i> WhatsApp Konsultasi Gratis
                </a>
            </div>
        </div>
    </nav>

    <main>
        {{-- HERO SECTION --}}
        <section id="hero" class="relative pt-8 pb-16 md:pt-16 md:pb-24 overflow-hidden hero-gradient">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-12 gap-12 items-center">
                    {{-- Left Hero Text Content --}}
                    <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                        <div
                            class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-brand-50 border border-brand-200 text-brand-700 rounded-full text-xs font-bold tracking-wide shadow-2xs reveal-init stagger-1">
                            <span class="w-2 h-2 rounded-full bg-brand-500 animate-ping"></span>
                            <span>Jasa Bangun & Renovasi Terpercaya</span>
                        </div>

                        <h1
                            class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 leading-[1.15] tracking-tight reveal-init stagger-2">
                            Wujudkan Hunian Impian dengan <span
                                class="bg-gradient-to-r from-brand-600 via-brand-700 to-teal-700 bg-clip-text text-transparent">Tukang
                                Berpengalaman</span>
                        </h1>

                        <p
                            class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto lg:mx-0 leading-relaxed reveal-init stagger-3">
                            Layanan konstruksi rumah profesional di Jabodetabek. Melayani <strong
                                class="text-slate-800">Bangun Rumah Baru</strong>, <strong
                                class="text-slate-800">Renovasi Total</strong>, & <strong
                                class="text-slate-800">Perbaikan Rumah</strong> dengan transparansi RAB 100% serta
                            fitur pantau proyek online real-time.
                        </p>

                        {{-- Hero CTA Buttons --}}
                        <div
                            class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2 reveal-init stagger-4">
                            <a href="https://wa.me/6285882835513?text=Halo%20bangunrumah.biz.id,%20saya%20ingin%20konsultasi%20gratis%20proyek%20rumah."
                                target="_blank"
                                class="bg-brand-600 hover:bg-brand-700 text-white px-7 py-3.5 rounded-2xl font-bold text-sm transition-all shadow-xl shadow-brand-600/25 hover:scale-105 flex items-center gap-2">
                                <i data-lucide="message-square" class="w-5 h-5"></i>
                                <span>Konsultasi WA Gratis</span>
                            </a>
                            <a href="#layanan"
                                class="bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 px-6 py-3.5 rounded-2xl font-bold text-sm transition-all hover:scale-105 shadow-2xs flex items-center gap-2">
                                <i data-lucide="layers" class="w-4 h-4 text-brand-600"></i>
                                <span>Lihat Layanan Kami</span>
                            </a>
                        </div>

                        {{-- Trust Metrics Badge Bar --}}
                        <div
                            class="pt-6 border-t border-slate-200/80 grid grid-cols-3 gap-4 max-w-lg mx-auto lg:mx-0 reveal-init stagger-5">
                            <div>
                                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900">15+</div>
                                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mt-0.5">
                                    Tahun Pengalaman</div>
                            </div>
                            <div>
                                <div class="text-2xl sm:text-3xl font-extrabold text-brand-600">350+</div>
                                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mt-0.5">
                                    Proyek Selesai</div>
                            </div>
                            <div>
                                <div class="text-2xl sm:text-3xl font-extrabold text-amber-500">4.9/5</div>
                                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mt-0.5">
                                    Kepuasan Klien</div>
                            </div>
                        </div>
                    </div>

                    {{-- Right Hero Visual Showcase Card --}}
                    <div class="lg:col-span-5 relative reveal-init reveal-right stagger-2">
                        <div class="relative mx-auto max-w-md lg:max-w-none">
                            {{-- Decorative Background Blob --}}
                            <div
                                class="absolute -top-6 -left-6 w-72 h-72 bg-brand-200/50 rounded-full blur-3xl -z-10 animate-pulse-glow">
                            </div>
                            <div
                                class="absolute -bottom-6 -right-6 w-72 h-72 bg-amber-200/50 rounded-full blur-3xl -z-10">
                            </div>

                            {{-- Main Hero House Image Frame --}}
                            <div
                                class="relative bg-white p-3 rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80"
                                    alt="Desain Rumah Modern bangunrumah.biz.id"
                                    class="w-full h-80 sm:h-96 object-cover rounded-2xl transition-transform duration-700 hover:scale-105" />

                                {{-- Floating Realtime Monitoring Badge --}}
                                <div
                                    class="absolute top-6 left-6 glass-panel px-4 py-2.5 rounded-2xl shadow-lg border border-white/60 flex items-center gap-3 animate-float">
                                    <div
                                        class="w-9 h-9 rounded-xl bg-brand-500 text-white flex items-center justify-center font-bold">
                                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs font-extrabold text-slate-900">Garansi Struktur 10 Thn
                                        </div>
                                        <div class="text-[10px] text-slate-500 font-medium">Standardized SNI Material
                                        </div>
                                    </div>
                                </div>

                                {{-- Floating Craftsmen Badge --}}
                                <div
                                    class="absolute bottom-6 right-6 glass-panel px-4 py-2.5 rounded-2xl shadow-lg border border-white/60 flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold">
                                        <i data-lucide="users" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs font-extrabold text-slate-900">Tukang Spesialis</div>
                                        <div class="text-[10px] text-slate-500 font-medium">Ahli Sipil & Mandor Ketat
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- LAYANAN UTAMA SECTION --}}
        <section id="layanan" class="py-16 bg-white border-y border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12 reveal-init reveal-up">
                    <span
                        class="text-xs font-extrabold uppercase tracking-widest text-brand-600 bg-brand-50 border border-brand-200 px-3 py-1 rounded-full">Layanan
                        Kami</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3">Solusi Konstruksi & Renovasi
                        Menyeluruh</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2">Dikerjakan oleh tim arsitek, teknik sipil, dan
                        tukang berpengalaman tinggi untuk hasil sempurna.</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    {{-- Service Card 1: Bangun Rumah Baru --}}
                    <div
                        class="bg-slate-50 rounded-3xl p-7 border border-slate-200/80 card-hover-effect flex flex-col justify-between relative group overflow-hidden reveal-init reveal-up stagger-1">
                        <div
                            class="absolute top-0 right-0 w-32 h-32 bg-brand-100/50 rounded-full blur-2xl group-hover:bg-brand-200/60 transition-all">
                        </div>
                        <div>
                            <div
                                class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white flex items-center justify-center mb-6 shadow-md shadow-brand-500/20">
                                <i data-lucide="home" class="w-7 h-7"></i>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900 mb-2">Bangun Rumah Baru</h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-6">
                                Pembangunan hunian dari nol sesuai konsep impian Anda (Minimalis, Modern, Klasik,
                                Industrial) dengan perencanaan arsitektur presisi & IMB/PBG.
                            </p>
                            <ul
                                class="space-y-2.5 text-xs font-semibold text-slate-700 border-t border-slate-200/80 pt-5">
                                <li class="flex items-center gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-brand-600"></i> Desain Arsitek
                                    2D/3D Custom
                                </li>
                                <li class="flex items-center gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-brand-600"></i> Pengurusan
                                    Perizinan PBG/IMB
                                </li>
                                <li class="flex items-center gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-brand-600"></i> Garansi
                                    Struktur Bangunan
                                </li>
                            </ul>
                        </div>
                        <div class="pt-6">
                            <a href="https://wa.me/6285882835513?text=Halo,%20saya%20tertarik%20dengan%20layanan%20Bangun%20Rumah%20Baru"
                                target="_blank"
                                class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-700 group-hover:text-brand-800 transition-all">
                                <span>Konsultasi Bangun Rumah</span>
                                <i data-lucide="arrow-right"
                                    class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Service Card 2: Renovasi Total & Tingkat --}}
                    <div
                        class="bg-slate-50 rounded-3xl p-7 border border-slate-200/80 card-hover-effect flex flex-col justify-between relative group overflow-hidden reveal-init reveal-up stagger-2">
                        <div
                            class="absolute top-0 right-0 w-32 h-32 bg-amber-100/50 rounded-full blur-2xl group-hover:bg-amber-200/60 transition-all">
                        </div>
                        <div>
                            <div
                                class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-amber-700 text-white flex items-center justify-center mb-6 shadow-md shadow-amber-500/20">
                                <i data-lucide="layers" class="w-7 h-7"></i>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900 mb-2">Renovasi Total & Penambahan Lantai
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-6">
                                Mengubah rumah lama menjadi tampilan modern yang lebih segar, luas, & fungsional.
                                Peningkatan lantai 2/3 dengan perhitungan beban struktur aman.
                            </p>
                            <ul
                                class="space-y-2.5 text-xs font-semibold text-slate-700 border-t border-slate-200/80 pt-5">
                                <li class="flex items-center gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-amber-600"></i> Perhitungan
                                    Kekuatan Pondasi & Kolom
                                </li>
                                <li class="flex items-center gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-amber-600"></i> Fasad Modern &
                                    Penataan Ulang Tata Ruang
                                </li>
                                <li class="flex items-center gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-amber-600"></i> Pekerjaan Rapi
                                    Tanpa Merusak Bangunan Sekitar
                                </li>
                            </ul>
                        </div>
                        <div class="pt-6">
                            <a href="https://wa.me/6285882835513?text=Halo,%20saya%20tertarik%20dengan%20layanan%20Renovasi%20Rumah"
                                target="_blank"
                                class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-700 group-hover:text-amber-800 transition-all">
                                <span>Konsultasi Renovasi Rumah</span>
                                <i data-lucide="arrow-right"
                                    class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Service Card 3: Perbaikan & Repair Specialist --}}
                    <div
                        class="bg-slate-50 rounded-3xl p-7 border border-slate-200/80 card-hover-effect flex flex-col justify-between relative group overflow-hidden reveal-init reveal-up stagger-3">
                        <div
                            class="absolute top-0 right-0 w-32 h-32 bg-blue-100/50 rounded-full blur-2xl group-hover:bg-blue-200/60 transition-all">
                        </div>
                        <div>
                            <div
                                class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 text-white flex items-center justify-center mb-6 shadow-md shadow-blue-500/20">
                                <i data-lucide="wrench" class="w-7 h-7"></i>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900 mb-2">Perbaikan & Maintenance Rumah</h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-6">
                                Solusi cepat dan tuntas untuk berbagai kerusakan rumah: kebocoran atap/dak, dinding
                                retak, pengecatan ulang, perbaikan keramik, hingga instalasi.
                            </p>
                            <ul
                                class="space-y-2.5 text-xs font-semibold text-slate-700 border-t border-slate-200/80 pt-5">
                                <li class="flex items-center gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-blue-600"></i> Penanganan
                                    Bocor Atap & Water Proofing
                                </li>
                                <li class="flex items-center gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-blue-600"></i> Pengecatan
                                    Interior & Eksterior Premium
                                </li>
                                <li class="flex items-center gap-2">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-blue-600"></i> Perbaikan
                                    Instalasi Listrik & Pipa Air
                                </li>
                            </ul>
                        </div>
                        <div class="pt-6">
                            <a href="https://wa.me/6285882835513?text=Halo,%20saya%20tertarik%20dengan%20layanan%20Perbaikan%20Rumah"
                                target="_blank"
                                class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-700 group-hover:text-blue-800 transition-all">
                                <span>Konsultasi Perbaikan Rumah</span>
                                <i data-lucide="arrow-right"
                                    class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- MENGAPA MEMILIH KAMI (BENTO GRID + REAL-TIME MONITORING HIGHLIGHT) --}}
        <section id="keunggulan" class="py-16 bg-slate-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12 reveal-init reveal-up">
                    <span
                        class="text-xs font-extrabold uppercase tracking-widest text-brand-600 bg-brand-50 border border-brand-200 px-3 py-1 rounded-full">Keunggulan
                        Utama</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3">Kenapa Dipercaya Ratusan
                        Pemilik Rumah?</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2">Kami mengutamakan kejujuran, kualitas teknis, dan
                        kemudahan monitoring di setiap langkah proyek Anda.</p>
                </div>

                <div class="grid lg:grid-cols-12 gap-6">
                    {{-- Feature 1: RAB Transparan 100% --}}
                    <div
                        class="lg:col-span-6 bg-white p-8 rounded-3xl border border-slate-200/80 shadow-2xs card-hover-effect flex flex-col justify-between reveal-init reveal-left stagger-1">
                        <div class="space-y-4">
                            <div
                                class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 border border-amber-200 flex items-center justify-center">
                                <i data-lucide="file-spreadsheet" class="w-6 h-6"></i>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900">RAB Detail & Transparan 100%</h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Rincian anggaran biaya dibuat secara terbuka terpisah antara **Upah Jasa** dan **Bahan
                                Material**. Tidak ada biaya siluman atau penggelembungan harga di tengah jalan.
                            </p>
                        </div>
                        <div
                            class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                            <span>Garansi harga sesuai kontrak</span>
                            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                        </div>
                    </div>

                    {{-- Feature 2: Pantau Proyek Online Real-Time --}}
                    <div
                        class="lg:col-span-6 bg-gradient-to-br from-navy-900 via-slate-900 to-navy-800 p-8 rounded-3xl text-white shadow-xl card-hover-effect flex flex-col justify-between relative overflow-hidden reveal-init reveal-right stagger-2">
                        <div class="space-y-4 relative z-10">
                            <div
                                class="inline-flex items-center gap-2 px-3 py-1 bg-brand-500/20 text-brand-300 rounded-full text-xs font-bold border border-brand-400/30">
                                <i data-lucide="smartphone" class="w-3.5 h-3.5"></i> Fitur Eksklusif Klien
                            </div>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-white">Pantau Progress Proyek dari HP
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                                Setiap pemilik rumah memiliki kode unik portal monitoring (*misal PRJ-DIKI-001*). Anda
                                bisa melihat absensi harian tukang, foto perkembangan fisik, dan pemakaian dana secara
                                transparan tanpa harus selalu ke lokasi.
                            </p>
                        </div>
                        <div
                            class="mt-6 pt-4 border-t border-slate-800 flex items-center justify-between relative z-10">
                            <button @click="monitoringModal = true"
                                class="text-xs font-bold text-brand-400 hover:text-brand-300 flex items-center gap-1.5">
                                <span>Coba Cek Kode Proyek Demo</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Feature 3: Tukang Bersertifikasi & Pengawasan Mandor --}}
                    <div
                        class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs card-hover-effect space-y-3 reveal-init reveal-up stagger-1">
                        <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center">
                            <i data-lucide="user-check" class="w-5 h-5"></i>
                        </div>
                        <h4 class="text-base font-extrabold text-slate-900">Tukang Berpengalaman</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Tenaga ahli sipil, tukang kayu, tukang batu, & pengelas berpengalaman belasan tahun dengan
                            pengawasan mandor secara ketat.
                        </p>
                    </div>

                    {{-- Feature 4: Garansi Purna Jual & Kebocoran --}}
                    <div
                        class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs card-hover-effect space-y-3 reveal-init reveal-up stagger-2">
                        <div
                            class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i data-lucide="shield" class="w-5 h-5"></i>
                        </div>
                        <h4 class="text-base font-extrabold text-slate-900">Garansi Purna Jual</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Garansi struktur hingga 10 tahun dan garansi pemeliharaan bebas bocor & retak selama 3-6
                            bulan setelah serah terima kunci.
                        </p>
                    </div>

                    {{-- Feature 5: Material SNI Standar Tinggi --}}
                    <div
                        class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs card-hover-effect space-y-3 reveal-init reveal-up stagger-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <i data-lucide="box" class="w-5 h-5"></i>
                        </div>
                        <h4 class="text-base font-extrabold text-slate-900">Material Berkualitas SNI</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Penggunaan semen, besi beton SNI, bata ringan, hingga cat bermerek ternama untuk menjamin
                            kekuatan jangka panjang.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- PORTOFOLIO SECTION --}}
        <section id="portofolio" class="py-16 bg-white border-t border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4 reveal-init reveal-up">
                    <div>
                        <span
                            class="text-xs font-extrabold uppercase tracking-widest text-brand-600 bg-brand-50 border border-brand-200 px-3 py-1 rounded-full">Portofolio
                            Klien</span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3">Hasil Karya Konstruksi
                            Terpilih</h2>
                    </div>

                    {{-- Tab Filters --}}
                    <div class="flex flex-wrap gap-2 text-xs font-bold">
                        <button @click="activeTab = 'semua'"
                            :class="activeTab === 'semua' ? 'bg-brand-600 text-white shadow-md' :
                                'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                            class="px-4 py-2 rounded-xl transition-all">Semua Proyek</button>
                        <button @click="activeTab = 'bangun'"
                            :class="activeTab === 'bangun' ? 'bg-brand-600 text-white shadow-md' :
                                'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                            class="px-4 py-2 rounded-xl transition-all">Bangun Baru</button>
                        <button @click="activeTab = 'renovasi'"
                            :class="activeTab === 'renovasi' ? 'bg-brand-600 text-white shadow-md' :
                                'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                            class="px-4 py-2 rounded-xl transition-all">Renovasi Total</button>
                        <button @click="activeTab = 'perbaikan'"
                            :class="activeTab === 'perbaikan' ? 'bg-brand-600 text-white shadow-md' :
                                'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                            class="px-4 py-2 rounded-xl transition-all">Perbaikan & Interior</button>
                    </div>
                </div>

                {{-- Portfolio Items Grid --}}
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    {{-- Portfolio 1 --}}
                    <div x-show="activeTab === 'semua' || activeTab === 'bangun'"
                        class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-2xs card-hover-effect group reveal-init reveal-zoom stagger-1">
                        <div class="relative h-64 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80"
                                alt="Proyek Rumah Modern Diki"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                            <span
                                class="absolute top-4 left-4 bg-slate-900/80 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1 rounded-full border border-white/20">Bangun
                                Baru 2 Lantai</span>
                        </div>
                        <div class="p-6 space-y-2">
                            <div class="text-xs font-semibold text-slate-400">Ciledug, Tangerang</div>
                            <h3
                                class="text-base font-extrabold text-slate-900 group-hover:text-brand-600 transition-colors">
                                Rumah Minimalis Tropis</h3>
                            <p class="text-xs text-slate-500 leading-relaxed">Pembangunan rumah tinggal 2 lantai dari
                                nol dengan struktur beton bertulang & finishing granit luxury.</p>
                        </div>
                    </div>

                    {{-- Portfolio 2 --}}
                    <div x-show="activeTab === 'semua' || activeTab === 'renovasi'"
                        class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-2xs card-hover-effect group reveal-init reveal-zoom stagger-2">
                        <div class="relative h-64 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=800&q=80"
                                alt="Renovasi Fasad Modern"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                            <span
                                class="absolute top-4 left-4 bg-amber-600/90 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1 rounded-full border border-white/20">Renovasi
                                Fasad & Tingkat</span>
                        </div>
                        <div class="p-6 space-y-2">
                            <div class="text-xs font-semibold text-slate-400">Kebayoran Baru, Jakarta Selatan</div>
                            <h3
                                class="text-base font-extrabold text-slate-900 group-hover:text-brand-600 transition-colors">
                                Renovasi Fasad Modern Minimalis</h3>
                            <p class="text-xs text-slate-500 leading-relaxed">Peningkatan dari 1 lantai menjadi 2
                                lantai dengan penggantian penutup atap Alderon & penambahan balkon.</p>
                        </div>
                    </div>

                    {{-- Portfolio 3 --}}
                    <div x-show="activeTab === 'semua' || activeTab === 'perbaikan'"
                        class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-2xs card-hover-effect group reveal-init reveal-zoom stagger-3">
                        <div class="relative h-64 overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=800&q=80"
                                alt="Perbaikan & Pengecatan Interior"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                            <span
                                class="absolute top-4 left-4 bg-blue-600/90 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1 rounded-full border border-white/20">Perbaikan
                                & Sanitair</span>
                        </div>
                        <div class="p-6 space-y-2">
                            <div class="text-xs font-semibold text-slate-400">Bandung, Jawa Barat</div>
                            <h3
                                class="text-base font-extrabold text-slate-900 group-hover:text-brand-600 transition-colors">
                                Perbaikan Bocor & Pemasangan Sanitair</h3>
                            <p class="text-xs text-slate-500 leading-relaxed">Perbaikan masalah kebocoran dak talang,
                                waterproofing 2 lapis, serta instalasi kamar mandi mewah Toto.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- TESTIMONI KLIEN --}}
        <section class="py-16 bg-slate-50 border-t border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12 reveal-init reveal-up">
                    <span
                        class="text-xs font-extrabold uppercase tracking-widest text-brand-600 bg-brand-50 border border-brand-200 px-3 py-1 rounded-full">Testimoni
                        Klien</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3">Apa Kata Pemilik Rumah tentang
                        Kami?</h2>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div
                        class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-4 reveal-init reveal-up stagger-1">
                        <div class="flex text-amber-400 gap-1">
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed italic">"Paling puas sama transparansi RAB dan
                            fitur pantau proyeknya. Saya kerja kantoran ga sempat tiap hari nengok tukang, tapi bisa cek
                            absensi dan progress dari HP. Tukangnya sopan dan rapi!"</p>
                        <div class="flex items-center gap-3 pt-2 border-t border-slate-200">
                            <div
                                class="w-9 h-9 rounded-full bg-brand-600 text-white font-bold flex items-center justify-center text-xs">
                                PD</div>
                            <div>
                                <div class="text-xs font-bold text-slate-900">Pak Diki</div>
                                <div class="text-[10px] text-slate-400">Pemilik Proyek Renovasi Ciledug</div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-4 reveal-init reveal-up stagger-2">
                        <div class="flex text-amber-400 gap-1">
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed italic">"Awalnya trauma renovasi rumah takut
                            pembengkakan biaya. Di bangunrumah.biz.id estimasi harganya jujur dari awal dan selesai
                            tepat waktu sebelum lebaran. Recommended!"</p>
                        <div class="flex items-center gap-3 pt-2 border-t border-slate-200">
                            <div
                                class="w-9 h-9 rounded-full bg-amber-500 text-white font-bold flex items-center justify-center text-xs">
                                BU</div>
                            <div>
                                <div class="text-xs font-bold text-slate-900">Ibu Utami</div>
                                <div class="text-[10px] text-slate-400">Pemilik Proyek Bangun Baru BSD</div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 space-y-4">
                        <div class="flex text-amber-400 gap-1">
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed italic">"Atap rumah bocor parah pas musim
                            hujan. Tim perbaikan dari bangunrumah.biz.id langsung bongkar dan waterproofing ulang.
                            Sekarang udah 6 bulan aman ga ada bocor lagi."</p>
                        <div class="flex items-center gap-3 pt-2 border-t border-slate-200">
                            <div
                                class="w-9 h-9 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-xs">
                                HS</div>
                            <div>
                                <div class="text-xs font-bold text-slate-900">Pak Hendra</div>
                                <div class="text-[10px] text-slate-400">Pemilik Proyek Perbaikan Jakarta</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- FAQ SECTION (ACCORDION) --}}
        <section id="faq" class="py-16 bg-white border-t border-slate-200/80">
            <div class="max-w-4xl mx-auto px-4 sm:px-6">
                <div class="text-center max-w-xl mx-auto mb-10 reveal-init reveal-up">
                    <span
                        class="text-xs font-extrabold uppercase tracking-widest text-brand-600 bg-brand-50 border border-brand-200 px-3 py-1 rounded-full">FAQ</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3">Pertanyaan Sering Diajukan</h2>
                </div>

                <div class="space-y-4 reveal-init reveal-up stagger-1" x-data="{ activeFaq: null }">
                    <div class="bg-slate-50 rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs">
                        <button @click="activeFaq = activeFaq === 1 ? null : 1"
                            class="w-full p-5 text-left font-bold text-sm text-slate-900 flex justify-between items-center">
                            <span>Berapa biaya konsultasi & pembuatan RAB awal?</span>
                            <i :data-lucide="activeFaq === 1 ? 'chevron-up' : 'chevron-down'"
                                class="w-4 h-4 text-slate-400"></i>
                        </button>
                        <div x-show="activeFaq === 1" x-collapse
                            class="px-5 pb-5 text-xs text-slate-600 leading-relaxed border-t border-slate-200/60 pt-3">
                            Konsultasi awal, survei lokasi untuk wilayah Jabodetabek, dan pembuatan estimasi RAB pertama
                            adalah **GRATIS 100%** tanpa kewajiban apa pun.
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs">
                        <button @click="activeFaq = activeFaq === 2 ? null : 2"
                            class="w-full p-5 text-left font-bold text-sm text-slate-900 flex justify-between items-center">
                            <span>Bagaimana sistem pembayaran proyeknya?</span>
                            <i :data-lucide="activeFaq === 2 ? 'chevron-up' : 'chevron-down'"
                                class="w-4 h-4 text-slate-400"></i>
                        </button>
                        <div x-show="activeFaq === 2" x-collapse
                            class="px-5 pb-5 text-xs text-slate-600 leading-relaxed border-t border-slate-200/60 pt-3">
                            Pembayaran dilakukan bertahap sesuai pencapaian progres fisik (termin). Setiap pelunasan
                            termin diverifikasi bersama laporan fisik dari tim lapangan.
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs">
                        <button @click="activeFaq = activeFaq === 3 ? null : 3"
                            class="w-full p-5 text-left font-bold text-sm text-slate-900 flex justify-between items-center">
                            <span>Apakah ada garansi setelah pengerjaan selesai?</span>
                            <i :data-lucide="activeFaq === 3 ? 'chevron-up' : 'chevron-down'"
                                class="w-4 h-4 text-slate-400"></i>
                        </button>
                        <div x-show="activeFaq === 3" x-collapse
                            class="px-5 pb-5 text-xs text-slate-600 leading-relaxed border-t border-slate-200/60 pt-3">
                            Ya! Kami memberikan garansi struktur hingga 10 tahun untuk pembangunan rumah baru, serta
                            garansi masa pemeliharaan 3-6 bulan untuk pekerjaan renovasi & perbaikan.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- CALL TO ACTION (CTA) BANNER --}}
        <section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="bg-gradient-to-r from-brand-800 via-brand-700 to-navy-900 text-white rounded-3xl p-8 sm:p-12 text-center relative overflow-hidden shadow-xl border border-brand-700 reveal-init reveal-zoom">
                <div class="max-w-2xl mx-auto space-y-4 relative z-10">
                    <h2 class="text-2xl sm:text-4xl font-extrabold">Siap Wujudkan Rumah Impian Anda?</h2>
                    <p class="text-xs sm:text-sm text-brand-100/90 leading-relaxed">
                        Hubungi kami sekarang untuk survei lokasi & konsultasi gratis bersama arsitek serta ahli sipil
                        kami.
                    </p>
                    <div class="pt-2">
                        <a href="https://wa.me/6285882835513?text=Halo%20bangunrumah.biz.id,%20saya%20siap%20konsultasi%20proyek."
                            target="_blank"
                            class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold px-8 py-4 rounded-2xl text-sm transition-all shadow-lg hover:scale-105">
                            <i data-lucide="message-square" class="w-5 h-5"></i>
                            <span>Hubungi Tim Kami via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-navy-900 text-slate-400 text-xs border-t border-slate-800 pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-2 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <div
                            class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-brand-600 flex items-center justify-center shadow-md shadow-brand-600/20 group-hover:scale-105 transition-transform overflow-hidden p-2">
                            <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full h-full object-contain">
                        </div>
                        <span class="text-lg font-extrabold text-white">bangunrumah<span
                                class="text-brand-500">.biz.id</span></span>
                    </div>
                    <p class="text-slate-400 text-xs leading-relaxed max-w-sm">
                        Jasa spesialis kontruksi rumah tinggal, renovasi total, dan perbaikan terpercaya dengan tukang
                        berpengalaman & transparansi keuangan terjamin.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-3 uppercase tracking-wider text-[11px]">Layanan Kami</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="#layanan" class="hover:text-white transition-colors">Bangun Rumah Baru</a></li>
                        <li><a href="#layanan" class="hover:text-white transition-colors">Renovasi Total & Tingkat</a>
                        </li>
                        <li><a href="#layanan" class="hover:text-white transition-colors">Perbaikan &
                                Waterproofing</a></li>
                        <li><a href="#keunggulan" class="hover:text-white transition-colors">Transparansi RAB</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-3 uppercase tracking-wider text-[11px]">Kontak & Area</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li class="flex items-center gap-2">
                            <i data-lucide="map-pin" class="w-4 h-4 text-brand-500"></i> Jabodetabek & Bandung
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="phone" class="w-4 h-4 text-brand-500"></i> +62 858-8283-5513
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="mail" class="w-4 h-4 text-brand-500"></i> [EMAIL_ADDRESS]
                        </li>
                    </ul>
                </div>
            </div>
            <div
                class="pt-6 border-t border-slate-800 flex flex-col sm:flex-row justify-between items-center gap-3 text-slate-500 text-[11px]">
                <div>
                    © {{ date('Y') }} bangunrumah.biz.id. Hak Cipta Dilindungi.
                </div>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('admin.dashboard') }}"
                            class="hover:text-white transition-colors font-bold">Dashboard Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-white transition-colors font-bold">Login
                            Admin</a>
                    @endauth
                </div>
            </div>
        </div>
    </footer>

    {{-- FLOATING SCROLL-TO-TOP BUTTON --}}
    <button id="scrollToTopBtn"
        onclick="if(window.lenis){ window.lenis.scrollTo(0); } else { window.scrollTo({top: 0, behavior: 'smooth'}); }"
        class="fixed bottom-6 right-24 z-50 bg-slate-900/90 hover:bg-slate-900 text-white p-3.5 rounded-full shadow-xl backdrop-blur-md border border-slate-700/80 transition-all duration-300 opacity-0 pointer-events-none hover:scale-110 flex items-center justify-center">
        <i data-lucide="arrow-up" class="w-5 h-5"></i>
    </button>

    {{-- FLOATING WHATSAPP BUTTON --}}
    <a href="https://wa.me/6281234567890?text=Halo%20bangunrumah.biz.id,%20saya%20ingin%20konsultasi%20proyek."
        target="_blank"
        class="fixed bottom-6 right-6 z-50 bg-emerald-500 hover:bg-emerald-600 text-white p-4 rounded-full shadow-2xl transition-all hover:scale-110 flex items-center justify-center animate-bounce">
        <i data-lucide="message-square" class="w-6 h-6"></i>
    </a>

    {{-- CLIENT MONITORING MODAL --}}
    <div x-show="monitoringModal" x-cloak class="fixed inset-0 z-50 glass-dark flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md border border-slate-200 overflow-hidden"
            @click.stop>
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="activity" class="w-4 h-4 text-brand-600"></i>
                    Portal Pantau Proyek Klien
                </h3>
                <button @click="monitoringModal = false" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-lg">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <p class="text-xs text-slate-600 leading-relaxed">
                    Masukkan Kode Proyek khusus Anda (*misal: <strong class="text-slate-800">PRJ-DIKI-001</strong>*)
                    untuk melihat status absensi tukang & progres fisik real-time.
                </p>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Proyek *</label>
                    <input type="text" x-model="trackingCode" placeholder="Contoh: PRJ-DIKI-001"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 font-bold uppercase focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
                <div class="pt-2">
                    <button @click="if (trackingCode) { window.location.href = '/pantau/' + trackingCode; }"
                        class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs py-3 rounded-xl transition-all shadow-md flex items-center justify-center gap-2">
                        <i data-lucide="search" class="w-4 h-4"></i> Cek Progres Proyek
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Initialize Lucide Icons & Animation Scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize Lucide icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // 1. LENIS SMOOTH SCROLL INITIALIZATION
            let lenis = null;
            if (typeof Lenis !== 'undefined') {
                lenis = new Lenis({
                    duration: 1.2,
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                    smoothWheel: true,
                    touchMultiplier: 1.5,
                    infinite: false
                });
                window.lenis = lenis;

                function raf(time) {
                    lenis.raf(time);
                    requestAnimationFrame(raf);
                }
                requestAnimationFrame(raf);

                // Smooth Scroll for standard internal anchor links
                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', function(e) {
                        const targetId = this.getAttribute('href');
                        if (targetId && targetId !== '#') {
                            const targetElement = document.querySelector(targetId);
                            if (targetElement) {
                                e.preventDefault();
                                lenis.scrollTo(targetElement, {
                                    offset: -80
                                });
                            }
                        }
                    });
                });
            }

            // 2. FIRST ACCESS PRELOADER / INTRO ANIMATION LOGIC
            const preloader = document.getElementById('preloader');
            const preloaderBar = document.getElementById('preloader-bar');
            const preloaderPercent = document.getElementById('preloader-percent');
            const preloaderStatus = document.getElementById('preloader-status');

            // Check if already visited in this session
            const hasVisited = sessionStorage.getItem('visited_bangunrumah');

            const initScrollObserver = () => {
                // 3. INTERSECTION OBSERVER FOR SCROLL REVEALS
                const observerOptions = {
                    root: null,
                    rootMargin: '0px 0px -50px 0px',
                    threshold: 0.12
                };

                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('reveal-active');
                        }
                    });
                }, observerOptions);

                document.querySelectorAll('.reveal-init').forEach(el => {
                    revealObserver.observe(el);
                });
            };

            if (hasVisited && preloader) {
                // Fast path for repeat page visits in the same session
                preloader.style.display = 'none';
                initScrollObserver();
            } else if (preloader) {
                // First Access Intro animation sequence
                sessionStorage.setItem('visited_bangunrumah', 'true');
                let progress = 0;
                const statusTexts = [
                    'Menyiapkan Pondasi...',
                    'Memuat RAB Transparan...',
                    'Menghubungkan Portal Pantau...',
                    'Selamat Datang!'
                ];

                const interval = setInterval(() => {
                    progress += Math.floor(Math.random() * 12) + 6;
                    if (progress > 100) progress = 100;

                    if (preloaderBar) preloaderBar.style.width = progress + '%';
                    if (preloaderPercent) preloaderPercent.textContent = progress + '%';

                    if (progress < 30 && preloaderStatus) preloaderStatus.textContent = statusTexts[0];
                    else if (progress < 60 && preloaderStatus) preloaderStatus.textContent = statusTexts[1];
                    else if (progress < 90 && preloaderStatus) preloaderStatus.textContent = statusTexts[2];
                    else if (preloaderStatus) preloaderStatus.textContent = statusTexts[3];

                    if (progress >= 100) {
                        clearInterval(interval);
                        setTimeout(() => {
                            preloader.classList.add('preloader-hidden');
                            setTimeout(() => {
                                preloader.style.display = 'none';
                                initScrollObserver();
                            }, 800);
                        }, 300);
                    }
                }, 70);
            } else {
                initScrollObserver();
            }

            // 4. SCROLL-TO-TOP BUTTON VISIBILITY CONTROL
            const scrollToTopBtn = document.getElementById('scrollToTopBtn');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 350) {
                    if (scrollToTopBtn) {
                        scrollToTopBtn.classList.remove('opacity-0', 'pointer-events-none');
                        scrollToTopBtn.classList.add('opacity-100', 'pointer-events-auto');
                    }
                } else {
                    if (scrollToTopBtn) {
                        scrollToTopBtn.classList.add('opacity-0', 'pointer-events-none');
                        scrollToTopBtn.classList.remove('opacity-100', 'pointer-events-auto');
                    }
                }
            });
        });
    </script>
</body>

</html>
