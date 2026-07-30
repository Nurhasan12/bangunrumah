{{-- FAQ SECTION (ACCORDION) --}}
<section id="faq" class="py-16 bg-white border-t border-slate-200/80">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-xl mx-auto mb-10 reveal-init reveal-up">
            <span
                class="text-xs font-extrabold uppercase tracking-widest text-brand-600 bg-brand-50 border border-brand-200 px-3 py-1 rounded-full">FAQ</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3">Pertanyaan Sering Diajukan</h2>
        </div>

        <div class="space-y-4 reveal-init reveal-up stagger-1" x-data="{ activeFaq: null }">
            <div class="bg-slate-50 rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs">
                <button @click="activeFaq = activeFaq === 1 ? null : 1"
                    class="w-full p-5 text-left font-bold text-sm text-slate-900 flex justify-between items-center">
                    <span>Berapa biaya konsultasi & pembuatan RAB awal?</span>
                    <i :data-lucide="activeFaq === 1 ? 'chevron-up' : 'chevron-down'"
                        class="w-4 h-4 text-slate-400"></i>
                </button>
                <div x-show="activeFaq === 1" x-collapse
                    class="px-5 pb-5 text-xs text-slate-600 leading-relaxed border-t border-slate-200/60 pt-3">
                    Konsultasi awal, survei lokasi untuk wilayah Jabodetabek, dan pembuatan estimasi RAB pertama
                    adalah **GRATIS 100%** tanpa kewajiban apa pun.
                </div>
            </div>

            <div class="bg-slate-50 rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs">
                <button @click="activeFaq = activeFaq === 2 ? null : 2"
                    class="w-full p-5 text-left font-bold text-sm text-slate-900 flex justify-between items-center">
                    <span>Bagaimana sistem pembayaran proyeknya?</span>
                    <i :data-lucide="activeFaq === 2 ? 'chevron-up' : 'chevron-down'"
                        class="w-4 h-4 text-slate-400"></i>
                </button>
                <div x-show="activeFaq === 2" x-collapse
                    class="px-5 pb-5 text-xs text-slate-600 leading-relaxed border-t border-slate-200/60 pt-3">
                    Pembayaran dilakukan bertahap sesuai pencapaian progres fisik (termin). Setiap pelunasan
                    termin diverifikasi bersama laporan fisik dari tim lapangan.
                </div>
            </div>

            <div class="bg-slate-50 rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs">
                <button @click="activeFaq = activeFaq === 3 ? null : 3"
                    class="w-full p-5 text-left font-bold text-sm text-slate-900 flex justify-between items-center">
                    <span>Apakah ada garansi setelah pengerjaan selesai?</span>
                    <i :data-lucide="activeFaq === 3 ? 'chevron-up' : 'chevron-down'"
                        class="w-4 h-4 text-slate-400"></i>
                </button>
                <div x-show="activeFaq === 3" x-collapse
                    class="px-5 pb-5 text-xs text-slate-600 leading-relaxed border-t border-slate-200/60 pt-3">
                    Ya! Kami memberikan garansi struktur hingga 10 tahun untuk pembangunan rumah baru, serta
                    garansi masa pemeliharaan 3-6 bulan untuk pekerjaan renovasi & perbaikan.
                </div>
            </div>
        </div>
    </div>
</section>
