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
                        alt="Jasa Bangun Rumah Baru 2 Lantai Minimalis Tropis Ciledug Tangerang - bangunrumah.biz.id"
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
                        alt="Jasa Renovasi Fasad Rumah Minimalis Modern Kebayoran Baru Jakarta Selatan - bangunrumah.biz.id"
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
                        alt="Jasa Perbaikan Atap Bocor Waterproofing & Sanitair Bandung - bangunrumah.biz.id"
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
