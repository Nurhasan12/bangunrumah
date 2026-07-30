{{-- CLIENT MONITORING MODAL --}}
<div x-show="monitoringModal" x-cloak class="fixed inset-0 z-50 glass-dark flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md border border-slate-200 overflow-hidden"
        @click.stop>
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
            <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="activity" class="w-4 h-4 text-brand-600"></i>
                Portal Pantau Proyek Klien
            </h3>
            <button @click="monitoringModal = false" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-lg">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <p class="text-xs text-slate-600 leading-relaxed">
                Masukkan Kode Proyek khusus Anda (*misal: <strong class="text-slate-800">PRJ-DIKI-001</strong>*)
                untuk melihat status absensi tukang & progres fisik real-time.
            </p>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Proyek *</label>
                <input type="text" x-model="trackingCode" placeholder="Contoh: PRJ-DIKI-001"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm text-slate-800 font-bold uppercase focus:ring-2 focus:ring-brand-500 focus:outline-none">
            </div>
            <div class="pt-2">
                <button @click="if (trackingCode) { window.location.href = '/pantau/' + trackingCode; }"
                    class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs py-3 rounded-xl transition-all shadow-md flex items-center justify-center gap-2">
                    <i data-lucide="search" class="w-4 h-4"></i> Cek Progres Proyek
                </button>
            </div>
        </div>
    </div>
</div>
