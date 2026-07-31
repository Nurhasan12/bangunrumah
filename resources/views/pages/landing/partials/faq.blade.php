{{-- FAQ SECTION --}}
<section id="faq" class="py-16 bg-slate-50 border-b border-slate-200/80">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 reveal-init reveal-up">
            <span
                class="text-xs font-extrabold uppercase tracking-widest text-brand-600 bg-brand-50 border border-brand-200 px-3 py-1 rounded-full">Pertanyaan
                Umum</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3">FAQ Pembangunan & Renovasi</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">Jawaban lengkap untuk hal yang sering ditanyakan pemilik rumah sebelum memulai proyek.</p>
        </div>

        <div class="space-y-4 reveal-init reveal-up stagger-2" x-data="{ openFaq: null }">
            @foreach ($faqs as $index => $fq)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden transition-all">
                    <button @click="openFaq = (openFaq === {{ $index }} ? null : {{ $index }})"
                        class="w-full p-5 text-left font-bold text-slate-900 flex items-center justify-between text-xs sm:text-sm gap-4 hover:bg-slate-50 transition-colors">
                        <span class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-lg bg-brand-50 text-brand-700 font-extrabold text-xs flex items-center justify-center shrink-0">?</span>
                            <span>{{ $fq->question }}</span>
                        </span>
                        <i data-lucide="chevron-down"
                            :class="openFaq === {{ $index }} ? 'rotate-180 text-brand-600' : 'text-slate-400'"
                            class="w-4 h-4 transition-transform shrink-0"></i>
                    </button>
                    <div x-show="openFaq === {{ $index }}" x-collapse x-cloak class="px-5 pb-5 pt-1 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100">
                        <p class="pl-8">{{ $fq->answer }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
