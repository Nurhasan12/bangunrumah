{{-- FOOTER --}}
<footer class="bg-navy-900 text-slate-400 text-xs border-t border-slate-800 pt-12 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <div class="md:col-span-2 space-y-3">
                <div class="flex items-center gap-2.5">
                    <div
                        class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-brand-600 flex items-center justify-center shadow-md shadow-brand-600/20 group-hover:scale-105 transition-transform overflow-hidden p-2">
                        <img src="{{ asset('logo.png') }}" alt="Logo bangunrumah.biz.id - Jasa Pemborong & Mandor Rumah" class="w-full h-full object-contain">
                    </div>
                    <span class="text-lg font-extrabold text-white">bangunrumah<span
                            class="text-brand-500">.biz.id</span></span>
                </div>
                <p class="text-slate-400 text-xs leading-relaxed max-w-sm">
                    Jasa spesialis konstruksi rumah tinggal, renovasi total, dan perbaikan terpercaya dengan tukang
                    berpengalaman & transparansi keuangan terjamin.
                </p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-3 uppercase tracking-wider text-[11px]">Layanan Kami</h4>
                <ul class="space-y-2 text-slate-400">
                    <li><a href="#layanan" class="hover:text-white transition-colors">Bangun Rumah Baru</a></li>
                    <li><a href="#layanan" class="hover:text-white transition-colors">Renovasi Total & Tingkat</a></li>
                    <li><a href="#layanan" class="hover:text-white transition-colors">Perbaikan & Maintenance</a></li>
                    <li><a href="#keunggulan" class="hover:text-white transition-colors">Transparansi RAB</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-3 uppercase tracking-wider text-[11px]">Kontak & Area</h4>
                <ul class="space-y-2 text-slate-400">
                    <li class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-brand-500"></i> {{ $settings['company_address'] ?? 'Jabodetabek & Bandung' }}
                    </li>
                    <li class="flex items-center gap-2">
                        <i data-lucide="phone" class="w-4 h-4 text-brand-500"></i> +{{ $settings['whatsapp_number'] ?? '6285882835513' }}
                    </li>
                    <li class="flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4 text-brand-500"></i> {{ $settings['company_email'] ?? 'halo@bangunrumah.biz.id' }}
                    </li>
                </ul>
            </div>
        </div>
        <div
            class="pt-6 border-t border-slate-800 flex flex-col sm:flex-row justify-between items-center gap-3 text-slate-500 text-[11px]">
            <div>
                © {{ date('Y') }} bangunrumah.biz.id. Hak Cipta Dilindungi.
            </div>
            <div class="flex items-center gap-3">
                @if (auth()->check())
                    <a href="{{ route('admin.dashboard') }}"
                        class="hover:text-white transition-colors font-bold">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-white transition-colors font-bold">Login
                        Admin</a>
                @endif
            </div>
        </div>
    </div>
</footer>
