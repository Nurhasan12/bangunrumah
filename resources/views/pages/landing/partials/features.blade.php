{{-- KEUNGGULAN / FEATURES SECTION --}}
<section id="keunggulan" class="py-16 bg-slate-900 text-white relative overflow-hidden">
    {{-- Decorative Glowing Orbs --}}
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-brand-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-2xl mx-auto mb-14 reveal-init reveal-up">
            <span
                class="text-xs font-extrabold uppercase tracking-widest text-brand-400 bg-brand-950/80 border border-brand-800/80 px-3 py-1 rounded-full">Keunggulan
                Kami</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-white mt-3">Mengapa Memilih bangunrumah.biz.id?</h2>
            <p class="text-xs sm:text-sm text-slate-400 mt-2">Komitmen transparansi & kualitas tinggi tanpa perantara kontraktor.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($features as $index => $f)
                <div
                    class="glass-dark p-6 rounded-3xl border border-slate-800 hover:border-brand-500/50 transition-all duration-300 hover:-translate-y-1 group reveal-init reveal-up stagger-{{ ($index % 3) + 1 }}">
                    <div
                        class="w-12 h-12 rounded-2xl bg-brand-500/10 border border-brand-500/20 text-brand-400 flex items-center justify-center mb-5 group-hover:bg-brand-500 group-hover:text-white transition-all duration-300">
                        @if (!empty($f->image_url))
                            <img src="{{ $f->image_url }}" alt="{{ $f->title }}" class="w-6 h-6 object-contain">
                        @else
                            <i data-lucide="{{ $f->icon ?? 'check-circle-2' }}" class="w-6 h-6"></i>
                        @endif
                    </div>
                    <h3 class="text-base sm:text-lg font-extrabold text-white mb-2">{{ $f->title }}</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        {{ $f->description }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
