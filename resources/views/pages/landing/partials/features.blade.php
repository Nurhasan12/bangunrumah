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
