{{-- FLOATING SCROLL-TO-TOP BUTTON --}}
<button id="scrollToTopBtn"
    onclick="if(window.lenis){ window.lenis.scrollTo(0); } else { window.scrollTo({top: 0, behavior: 'smooth'}); }"
    class="fixed bottom-6 right-24 z-50 bg-slate-900/90 hover:bg-slate-900 text-white p-3.5 rounded-full shadow-xl backdrop-blur-md border border-slate-700/80 transition-all duration-300 opacity-0 pointer-events-none hover:scale-110 flex items-center justify-center">
    <i data-lucide="arrow-up" class="w-5 h-5"></i>
</button>

{{-- FLOATING WHATSAPP BUTTON --}}
<a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6285882835513' }}?text={{ urlencode($settings['whatsapp_text'] ?? 'Halo, saya ingin konsultasi proyek.') }}"
    target="_blank"
    class="fixed bottom-6 right-6 z-50 bg-emerald-500 hover:bg-emerald-600 text-white p-4 rounded-full shadow-2xl transition-all hover:scale-110 flex items-center justify-center animate-bounce">
    <i data-lucide="message-square" class="w-6 h-6"></i>
</a>
