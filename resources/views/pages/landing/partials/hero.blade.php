{{-- HERO SECTION --}}
<section id="hero" class="relative pt-8 pb-16 md:pt-16 md:pb-24 overflow-hidden hero-gradient">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-12 items-center">
            {{-- Left Hero Text Content --}}
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                @if (!empty($settings['hero_badge']))
                    <div
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-brand-50 border border-brand-200 text-brand-700 rounded-full text-xs font-bold tracking-wide shadow-2xs reveal-init stagger-1">
                        <span class="w-2 h-2 rounded-full bg-brand-500 animate-ping"></span>
                        <span>{{ $settings['hero_badge'] }}</span>
                    </div>
                @endif

                <h1
                    class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 leading-[1.15] tracking-tight reveal-init stagger-2">
                    {{ $settings['hero_title'] ?? 'Wujudkan Hunian Impian dengan Tukang Berpengalaman' }}
                </h1>

                @if (!empty($settings['hero_subtitle']))
                    <p
                        class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto lg:mx-0 leading-relaxed reveal-init stagger-3">
                        {{ $settings['hero_subtitle'] }}
                    </p>
                @endif

                {{-- Hero CTA Buttons --}}
                <div
                    class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2 reveal-init stagger-4">
                    <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6285882835513' }}?text={{ urlencode($settings['whatsapp_text'] ?? 'Halo, saya ingin konsultasi gratis proyek rumah.') }}"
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
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $settings['exp_years'] ?? '15+' }}</div>
                        <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mt-0.5">
                            Tahun Pengalaman</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-brand-600">{{ $settings['completed_projects'] ?? '350+' }}</div>
                        <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mt-0.5">
                            Proyek Selesai</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-amber-500">{{ $settings['satisfaction_rate'] ?? '4.9/5' }}</div>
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
                        <img src="{{ !empty($settings['hero_image']) ? $settings['hero_image'] : 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80' }}"
                            alt="Desain Rumah Modern bangunrumah.biz.id"
                            class="w-full h-80 sm:h-96 object-cover rounded-2xl transition-transform duration-700 hover:scale-105" />

                        @if (!empty($settings['hero_badge_1_title']))
                            {{-- Floating Badge 1 --}}
                            <div
                                class="absolute top-6 left-6 glass-panel px-4 py-2.5 rounded-2xl shadow-lg border border-white/60 flex items-center gap-3 animate-float">
                                <div
                                    class="w-9 h-9 rounded-xl bg-brand-500 text-white flex items-center justify-center font-bold">
                                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-extrabold text-slate-900">{{ $settings['hero_badge_1_title'] }}</div>
                                    <div class="text-[10px] text-slate-500 font-medium">{{ $settings['hero_badge_1_subtitle'] ?? '' }}</div>
                                </div>
                            </div>
                        @endif

                        @if (!empty($settings['hero_badge_2_title']))
                            {{-- Floating Badge 2 --}}
                            <div
                                class="absolute bottom-6 right-6 glass-panel px-4 py-2.5 rounded-2xl shadow-lg border border-white/60 flex items-center gap-3">
                                <div
                                    class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold">
                                    <i data-lucide="users" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-extrabold text-slate-900">{{ $settings['hero_badge_2_title'] }}</div>
                                    <div class="text-[10px] text-slate-500 font-medium">{{ $settings['hero_badge_2_subtitle'] ?? '' }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
