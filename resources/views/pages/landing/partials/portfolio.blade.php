{{-- PORTOFOLIO SECTION --}}
<section id="portofolio" class="py-16 bg-slate-50 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6 reveal-init reveal-up">
            <div>
                <span
                    class="text-xs font-extrabold uppercase tracking-widest text-brand-600 bg-brand-50 border border-brand-200 px-3 py-1 rounded-full">Hasil
                    Kerja Nyata</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-3">Portofolio Pekerjaan Terbaru</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-2">Bukti pengerjaan langsung mandor & tukang berpengalaman kami di Jabodetabek.</p>
            </div>

            {{-- Category Tab Filter Buttons --}}
            <div class="flex items-center gap-2 bg-white p-1.5 rounded-2xl border border-slate-200 shadow-2xs self-start md:self-auto">
                <button @click="activeTab = 'semua'"
                    :class="activeTab === 'semua' ? 'bg-brand-600 text-white font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900 font-semibold'"
                    class="px-4 py-2 rounded-xl text-xs transition-all">
                    Semua Proyek
                </button>
                <button @click="activeTab = 'bangun'"
                    :class="activeTab === 'bangun' ? 'bg-brand-600 text-white font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900 font-semibold'"
                    class="px-4 py-2 rounded-xl text-xs transition-all">
                    Bangun Rumah
                </button>
                <button @click="activeTab = 'renovasi'"
                    :class="activeTab === 'renovasi' ? 'bg-brand-600 text-white font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900 font-semibold'"
                    class="px-4 py-2 rounded-xl text-xs transition-all">
                    Renovasi Total
                </button>
            </div>
        </div>

        {{-- Portfolio Cards Grid --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($portfolios as $index => $p)
                <div x-show="activeTab === 'semua' || activeTab === '{{ $p->category }}'" x-transition
                    class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-xs card-hover-effect flex flex-col justify-between group reveal-init reveal-up stagger-{{ ($index % 3) + 1 }}">
                    <div>
                        <div class="relative h-60 overflow-hidden bg-slate-100">
                            <img src="{{ $p->image_url }}" alt="{{ $p->title }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                            <div class="absolute top-4 left-4 flex gap-2">
                                <span
                                    class="px-3 py-1 bg-slate-900/80 backdrop-blur-md text-white text-[10px] font-bold rounded-full uppercase tracking-wider">
                                    {{ $p->category === 'bangun' ? 'Bangun Rumah' : 'Renovasi' }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between text-xs text-slate-500 font-medium mb-2">
                                <span class="flex items-center gap-1"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-brand-600"></i> {{ $p->location }}</span>
                                <span>{{ $p->year }}</span>
                            </div>
                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 mb-2 group-hover:text-brand-600 transition-colors">
                                {{ $p->title }}
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                {{ $p->description }}
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6285882835513' }}?text={{ urlencode('Halo, saya ingin tanya seputar proyek serupa: ' . $p->title) }}"
                            target="_blank"
                            class="inline-flex items-center gap-1 text-xs font-bold text-brand-600 hover:text-brand-700 transition-all">
                            <span>Tanya Proyek Serupa</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
