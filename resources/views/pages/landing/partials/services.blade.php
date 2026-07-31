{{-- LAYANAN UTAMA SECTION --}}
<section id="layanan" class="py-16 bg-white border-y border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 reveal-init reveal-up">
            <span
                class="text-xs font-extrabold uppercase tracking-widest text-brand-600 bg-brand-50 border border-brand-200 px-3 py-1 rounded-full">Layanan
                Kami</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3">Solusi Konstruksi & Renovasi Menyeluruh</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">Dikerjakan oleh tim arsitek, teknik sipil, dan tukang berpengalaman tinggi untuk hasil sempurna.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach ($services as $index => $s)
                @php
                    $color = $s->theme_color ?? 'brand';
                    $bgGradient = match($color) {
                        'amber' => 'from-amber-500 to-amber-700 shadow-amber-500/20',
                        'sky' => 'from-sky-500 to-sky-700 shadow-sky-500/20',
                        default => 'from-brand-500 to-brand-700 shadow-brand-500/20',
                    };
                    $textColor = match($color) {
                        'amber' => 'text-amber-700 group-hover:text-amber-800',
                        'sky' => 'text-sky-700 group-hover:text-sky-800',
                        default => 'text-brand-700 group-hover:text-brand-800',
                    };
                    $checkColor = match($color) {
                        'amber' => 'text-amber-600',
                        'sky' => 'text-sky-600',
                        default => 'text-brand-600',
                    };
                @endphp
                <div
                    class="bg-slate-50 rounded-3xl p-7 border border-slate-200/80 card-hover-effect flex flex-col justify-between relative group overflow-hidden reveal-init reveal-up stagger-{{ $index + 1 }}">
                    <div>
                        <div
                            class="w-14 h-14 rounded-2xl bg-gradient-to-br {{ $bgGradient }} text-white flex items-center justify-center mb-6 shadow-md">
                            @if (!empty($s->image_url))
                                <img src="{{ $s->image_url }}" alt="{{ $s->title }}" class="w-8 h-8 object-contain">
                            @else
                                <i data-lucide="{{ $s->icon ?? 'home' }}" class="w-7 h-7"></i>
                            @endif
                        </div>
                        <h3 class="text-xl font-extrabold text-slate-900 mb-2">{{ $s->title }}</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-6">
                            {{ $s->description }}
                        </p>
                        @if (!empty($s->features) && is_array($s->features))
                            <ul class="space-y-2.5 text-xs font-semibold text-slate-700 border-t border-slate-200/80 pt-5">
                                @foreach ($s->features as $ft)
                                    <li class="flex items-center gap-2">
                                        <i data-lucide="check-circle-2" class="w-4 h-4 {{ $checkColor }}"></i> {{ $ft }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div class="pt-6">
                        <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6285882835513' }}?text={{ urlencode($s->whatsapp_text ?? 'Halo, saya tertarik dengan layanan ' . $s->title) }}"
                            target="_blank"
                            class="inline-flex items-center gap-1.5 text-xs font-bold {{ $textColor }} transition-all">
                            <span>Konsultasi {{ $s->title }}</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
