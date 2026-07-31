{{-- CALL TO ACTION BANNER SECTION --}}
<section class="py-16 bg-gradient-to-r from-brand-700 via-brand-800 to-slate-900 text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 space-y-6 reveal-init reveal-up">
        <h2 class="text-2xl sm:text-4xl font-extrabold max-w-2xl mx-auto leading-tight">
            {{ $settings['cta_title'] ?? 'Siap Mewujudkan Rumah Impian Anda?' }}
        </h2>
        <p class="text-xs sm:text-sm text-brand-100 max-w-xl mx-auto leading-relaxed">
            {{ $settings['cta_subtitle'] ?? 'Konsultasikan kebutuhan pembangunan atau renovasi rumah Anda sekarang. Dapatkan estimasi RAB & survei lokasi GRATIS!' }}
        </p>
        <div class="pt-2 flex flex-wrap items-center justify-center gap-4">
            <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6285882835513' }}?text={{ urlencode($settings['whatsapp_text'] ?? 'Halo, saya ingin konsultasi gratis proyek rumah.') }}"
                target="_blank"
                class="bg-white hover:bg-slate-100 text-brand-900 px-8 py-4 rounded-2xl font-bold text-sm transition-all shadow-xl hover:scale-105 flex items-center gap-2">
                <i data-lucide="message-square" class="w-5 h-5 text-brand-600"></i>
                <span>Hubungi Mandor via WA</span>
            </a>
        </div>
    </div>
</section>
