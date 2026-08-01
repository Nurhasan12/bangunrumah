<!DOCTYPE html>
<html class="h-full" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ $settings['maintenance_title'] ?? 'Dalam Pemeliharaan' }} — bangunrumah.biz.id</title>
    <meta name="robots" content="noindex, nofollow" />

    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}" />

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet" />

    {{-- Lucide Icons & Tailwind CSS --}}
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: "#f0fdf4",
                            100: "#dcfce7",
                            500: "#22c55e",
                            600: "#16a34a",
                            700: "#15803d",
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>

<body
    class="h-full bg-slate-950 text-slate-100 font-sans antialiased selection:bg-amber-500 selection:text-slate-950 flex flex-col justify-between relative overflow-x-hidden">

    {{-- Glow Background Accents --}}
    <div
        class="fixed top-0 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-amber-500/10 rounded-full blur-[140px] pointer-events-none">
    </div>
    <div
        class="fixed bottom-0 right-0 w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-[160px] pointer-events-none">
    </div>

    {{-- Header / Brand --}}
    <header class="w-full max-w-6xl mx-auto px-6 py-6 flex items-center justify-between relative z-10">
        <div class="flex items-center gap-3">
            <div
                class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-600 to-brand-700 flex items-center justify-center shadow-md shadow-brand-600/20 group-hover:scale-105 transition-transform overflow-hidden p-2">
                <img src="{{ asset('logo.png') }}" alt="Logo bangunrumah.biz.id - Jasa Bangun & Renovasi Rumah"
                    class="w-full h-full object-contain">
            </div>
            <div>
                <span class="text-base font-black tracking-tight text-white block">bangunrumah<span
                        class="text-brand-600">.biz.id</span></span>
                <span class="text-[10px] text-slate-400 font-medium">Spesialis Bangun & Renovasi Rumah</span>
            </div>
        </div>

        <a href="{{ route('public.monitoring.index') }}"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 hover:border-slate-700 text-xs font-bold text-slate-300 hover:text-white transition-all">
            <i data-lucide="activity" class="w-4 h-4 text-emerald-400"></i>
            <span>Pantau Proyek Saya</span>
        </a>
    </header>

    {{-- Main Content --}}
    <main
        class="w-full max-w-3xl mx-auto px-6 py-12 text-center relative z-10 flex-1 flex flex-col items-center justify-center">

        {{-- Status Badge --}}
        <div
            class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-black tracking-wide uppercase mb-8 shadow-inner">
            <span class="relative flex h-2 w-2">
                <span
                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
            </span>
            <i data-lucide="wrench" class="w-4 h-4"></i>
            <span>Sedang Dalam Pemeliharaan / Pengembangan</span>
        </div>

        {{-- Icon Hero Illustration --}}
        <div class="relative mb-8">
            <div
                class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-slate-900/90 border border-slate-800 flex items-center justify-center shadow-2xl shadow-amber-500/10 relative z-10">
                <i data-lucide="hammer" class="w-12 h-12 text-amber-400 animate-bounce"></i>
            </div>
            <div
                class="absolute -top-3 -right-3 w-10 h-10 rounded-2xl bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center text-emerald-400">
                <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
        </div>

        {{-- Main Title & Description --}}
        <h1 class="text-2xl sm:text-4xl font-black text-white tracking-tight leading-tight mb-4">
            {{ $settings['maintenance_title'] ?? 'Website Sedang Dalam Pemeliharaan / Pengembangan' }}
        </h1>

        <p class="text-sm sm:text-base text-slate-400 font-medium max-w-2xl leading-relaxed mb-8">
            {{ $settings['maintenance_subtitle'] ?? 'Kami sedang melakukan peningkatan sistem untuk memberikan pelayanan jasa bangun & renovasi rumah yang lebih baik. Silakan hubungi kami via WhatsApp jika ada pertanyaan atau konsultasi mendesak.' }}
        </p>

        {{-- Call To Actions --}}
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full justify-center">
            @php
                $waNum = preg_replace('/[^0-9]/', '', $settings['whatsapp_number'] ?? '6285882835513');
                $waMsg = rawurlencode(
                    'Halo bangunrumah.biz.id, saya ingin bertanya/konsultasi proyek rumah saat mode maintenance.',
                );
            @endphp
            <a href="https://wa.me/{{ $waNum }}?text={{ $waMsg }}" target="_blank"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs shadow-lg shadow-emerald-600/30 transition-all hover:scale-[1.02]">
                <i data-lucide="message-circle" class="w-4 h-4"></i>
                <span>Hubungi via WhatsApp (Respon Cepat)</span>
            </a>

            <a href="{{ route('public.monitoring.index') }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl bg-slate-900 hover:bg-slate-800 border border-slate-800 text-slate-200 font-bold text-xs transition-all">
                <i data-lucide="search" class="w-4 h-4 text-emerald-400"></i>
                <span>Cek Proyek Berjalan</span>
            </a>
        </div>
    </main>

    {{-- Footer --}}
    <footer
        class="w-full max-w-6xl mx-auto px-6 py-6 border-t border-slate-900 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500 font-medium relative z-10">
        <div>
            &copy; {{ date('Y') }} bangunrumah.biz.id — All rights reserved.
        </div>
        {{-- <div class="flex items-center gap-4">
            <a href="{{ route('login') }}" class="hover:text-slate-300 transition-colors flex items-center gap-1.5">
                <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                <span>Akses Admin</span>
            </a>
        </div> --}}
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
