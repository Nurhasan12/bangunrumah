@extends('layouts.admin')

@section('title', 'Kelola Landing Page — bangunrumah.biz.id')

@section('content')
    <div x-data="{
        tab: (new URLSearchParams(window.location.search).get('tab')) || '{{ session('active_tab', 'hero') }}',
        setTab(t) {
            this.tab = t;
            const url = new URL(window.location.href);
            url.searchParams.set('tab', t);
            window.history.replaceState(null, '', url.toString());
        },
        editPortfolioModal: false,
        editPortfolioData: { id: null, title: '', category: 'bangun', location: '', year: '', description: '', image_url: '' },
        editServiceModal: false,
        editServiceData: { id: null, title: '', icon: 'home', theme_color: 'brand', description: '', whatsapp_text: '', features_raw: '', image_url: '' },
        editFeatureModal: false,
        editFeatureData: { id: null, title: '', icon: 'check-circle-2', description: '', image_url: '' },
        editTestimonialModal: false,
        editTestimonialData: { id: null, client_name: '', client_role: '', rating: 5, content: '', avatar_url: '' },
        editFaqModal: false,
        editFaqData: { id: null, question: '', answer: '' }
    }" class="space-y-6">

        {{-- Top Banner --}}
        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div>
                <div
                    class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-lg text-xs font-extrabold mb-1">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600"></i> Akses Khusus Admin
                </div>
                <h1 class="text-xl font-black text-slate-900 flex items-center gap-2">
                    <i data-lucide="globe" class="w-6 h-6 text-emerald-600"></i>
                    Kelola Content Landing Page Utama
                </h1>
                <p class="text-xs text-slate-500 font-medium mt-1">
                    Kelola seluruh teks, gambar, layanan, portofolio proyek, testimoni, dan FAQ di halaman publik secara
                    dinamis.
                </p>
            </div>
            <div>
                <a href="{{ route('home') }}" target="_blank"
                    class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md transition-all">
                    <i data-lucide="external-link" class="w-4 h-4"></i>
                    <span>Buka Landing Page</span>
                </a>
            </div>
        </div>

        {{-- Alert Success Notification
    @if (session('success'))
        <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-900 text-xs font-extrabold rounded-2xl flex items-center gap-3 shadow-xs">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-700 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif --}}

        {{-- Alert Error Notification (Validation / Max File Size Exceeded) --}}
        {{-- @if ($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-300 text-rose-900 text-xs font-bold rounded-2xl space-y-1.5 shadow-xs">
            <div class="flex items-center gap-2 font-black text-rose-950">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <span>Terjadi kesalahan input / gagal unggah file:</span>
            </div>
            <ul class="list-disc list-inside pl-6 text-xs space-y-0.5 font-semibold text-rose-800">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif --}}

        {{-- Tab Navigation Buttons --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-1 border-b border-slate-200 scrollbar-none">
            <button type="button" @click="setTab('hero')"
                :class="tab === 'hero' ? 'bg-emerald-600 text-white font-extrabold shadow-md' :
                    'bg-slate-100 text-slate-700 hover:text-slate-900 hover:bg-slate-200 font-bold border border-slate-300'"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs transition-all shrink-0 cursor-pointer">
                <i data-lucide="layout" class="w-4 h-4"></i> Banner Hero & Kontak
            </button>

            <button type="button" @click="setTab('portfolios')"
                :class="tab === 'portfolios' ? 'bg-emerald-600 text-white font-extrabold shadow-md' :
                    'bg-slate-100 text-slate-700 hover:text-slate-900 hover:bg-slate-200 font-bold border border-slate-300'"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs transition-all shrink-0 cursor-pointer">
                <i data-lucide="image" class="w-4 h-4"></i> Portofolio Proyek ({{ $portfolios->count() }})
            </button>

            <button type="button" @click="setTab('services')"
                :class="tab === 'services' ? 'bg-emerald-600 text-white font-extrabold shadow-md' :
                    'bg-slate-100 text-slate-700 hover:text-slate-900 hover:bg-slate-200 font-bold border border-slate-300'"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs transition-all shrink-0 cursor-pointer">
                <i data-lucide="home" class="w-4 h-4"></i> Layanan Utama ({{ $services->count() }})
            </button>

            <button type="button" @click="setTab('features')"
                :class="tab === 'features' ? 'bg-emerald-600 text-white font-extrabold shadow-md' :
                    'bg-slate-100 text-slate-700 hover:text-slate-900 hover:bg-slate-200 font-bold border border-slate-300'"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs transition-all shrink-0 cursor-pointer">
                <i data-lucide="award" class="w-4 h-4"></i> Keunggulan ({{ $features->count() }})
            </button>

            <button type="button" @click="setTab('testimonials')"
                :class="tab === 'testimonials' ? 'bg-emerald-600 text-white font-extrabold shadow-md' :
                    'bg-slate-100 text-slate-700 hover:text-slate-900 hover:bg-slate-200 font-bold border border-slate-300'"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs transition-all shrink-0 cursor-pointer">
                <i data-lucide="message-square" class="w-4 h-4"></i> Testimoni ({{ $testimonials->count() }})
            </button>

            <button type="button" @click="setTab('faqs')"
                :class="tab === 'faqs' ? 'bg-emerald-600 text-white font-extrabold shadow-md' :
                    'bg-slate-100 text-slate-700 hover:text-slate-900 hover:bg-slate-200 font-bold border border-slate-300'"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs transition-all shrink-0 cursor-pointer">
                <i data-lucide="help-circle" class="w-4 h-4"></i> FAQ ({{ $faqs->count() }})
            </button>
        </div>

        {{-- ════════════════════ TAB 1: HERO & GENERAL SETTINGS ════════════════════ --}}
        <div x-show="tab === 'hero'" class="space-y-6">
            <form action="{{ route('admin.landing.settings.update', ['tab' => 'hero']) }}" method="POST"
                enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-6 shadow-xs">
                @csrf

                {{-- Mode Maintenance & Status Landing Page --}}
                <div class="p-5 rounded-2xl border transition-all shadow-xs space-y-4 {{ ($settings['is_maintenance'] ?? '0') === '1' ? 'bg-amber-50/90 border-amber-300' : 'bg-slate-50 border-slate-200' }}">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b pb-3 border-slate-200/80">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider">Status Landing Page & Mode Maintenance</h2>
                                @if(($settings['is_maintenance'] ?? '0') === '1')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-black bg-amber-500 text-white animate-pulse shadow-xs">
                                        <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i> Maintenance / Dalam Pengembangan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-black bg-emerald-600 text-white shadow-xs">
                                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i> Normal (Landing Page Aktif)
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 mt-1 font-medium">
                                Jika Mode Maintenance diaktifkan, pengunjung utama website akan langsung diarahkan ke halaman pemeliharaan/pengembangan.
                            </p>
                        </div>

                        {{-- Toggle Status Switch --}}
                        <div class="shrink-0">
                            <select name="is_maintenance" class="rounded-xl border px-3.5 py-2 text-xs font-black focus:ring-2 focus:ring-emerald-500 cursor-pointer shadow-xs {{ ($settings['is_maintenance'] ?? '0') === '1' ? 'bg-amber-100 text-amber-900 border-amber-400' : 'bg-white text-emerald-800 border-slate-300' }}">
                                <option value="0" {{ old('is_maintenance', $settings['is_maintenance'] ?? '0') == '0' ? 'selected' : '' }}>🟢 Normal (Landing Page Aktif)</option>
                                <option value="1" {{ old('is_maintenance', $settings['is_maintenance'] ?? '0') == '1' ? 'selected' : '' }}>🔴 Maintenance / Dalam Pengembangan</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Judul Halaman Maintenance</label>
                            <input type="text" name="maintenance_title" value="{{ old('maintenance_title', $settings['maintenance_title'] ?? '') }}"
                                placeholder="Website Sedang Dalam Pemeliharaan / Pengembangan"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-amber-500 bg-white">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Keterangan / Sub-Judul Maintenance</label>
                            <input type="text" name="maintenance_subtitle" value="{{ old('maintenance_subtitle', $settings['maintenance_subtitle'] ?? '') }}"
                                placeholder="Kami sedang melakukan peningkatan sistem untuk pelayanan yang lebih baik."
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-medium text-slate-800 focus:ring-2 focus:ring-amber-500 bg-white">
                        </div>
                    </div>
                </div>

                <div class="border-b border-slate-200 pb-4">
                    <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider">1. Hero Banner Utama</h2>
                    <p class="text-xs text-slate-500 mt-0.5 font-medium">Pengaturan teks headline utama dan gambar di bagian
                        paling atas website.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Badge Tagline Hero *</label>
                        <input type="text" name="hero_badge" value="{{ old('hero_badge', $settings['hero_badge']) }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Nomor WhatsApp Resmi (Format 62...)
                            *</label>
                        <input type="text" name="whatsapp_number"
                            value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" required
                            placeholder="Contoh: 6285882835513"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Judul Utama (Headline) *</label>
                        <input type="text" name="hero_title" value="{{ old('hero_title', $settings['hero_title']) }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-black text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Sub-Judul Deskripsi Hero</label>
                        <textarea name="hero_subtitle" rows="3"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs text-slate-800 font-medium focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('hero_subtitle', $settings['hero_subtitle']) }}</textarea>
                    </div>
                </div>

                {{-- Dual Input Gambar Hero (Upload File vs Link URL) --}}
                <div x-data="{ heroImgMode: 'url' }" class="p-4 bg-slate-50 rounded-xl border border-slate-300 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <label class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                            <i data-lucide="image" class="w-4 h-4 text-emerald-600"></i>
                            Gambar Visual Hero
                        </label>
                        <div
                            class="flex items-center gap-1 bg-slate-200 p-1 rounded-xl border border-slate-300 text-xs font-bold">
                            <button type="button" @click="heroImgMode = 'url'"
                                :class="heroImgMode === 'url' ? 'bg-emerald-600 text-white shadow-xs' :
                                    'text-slate-700 hover:text-slate-900 hover:bg-slate-300'"
                                class="px-3 py-1 rounded-lg transition-all cursor-pointer">🔗 Link URL</button>
                            <button type="button" @click="heroImgMode = 'file'"
                                :class="heroImgMode === 'file' ? 'bg-emerald-600 text-white shadow-xs' :
                                    'text-slate-700 hover:text-slate-900 hover:bg-slate-300'"
                                class="px-3 py-1 rounded-lg transition-all cursor-pointer">📁 Upload File Gambar (Max
                                4MB)</button>
                        </div>
                    </div>

                    <div x-show="heroImgMode === 'url'" class="space-y-1">
                        <input type="text" name="hero_image_url"
                            value="{{ old('hero_image_url', $settings['hero_image']) }}"
                            placeholder="https://images.unsplash.com/photo-..."
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs text-slate-800 font-medium focus:ring-2 focus:ring-emerald-500 bg-white">
                        <p class="text-[11px] text-slate-500 font-medium">Tempel link URL foto langsung dari Unsplash /
                            internet.</p>
                    </div>

                    <div x-show="heroImgMode === 'file'" x-cloak class="space-y-1">
                        <input type="file" name="hero_image_file" accept="image/*"
                            class="w-full text-xs text-slate-700 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer">
                        <p class="text-[11px] text-slate-500 font-medium">Upload file gambar dari komputer (JPG/PNG/WEBP
                            max 4MB).</p>
                    </div>

                    @if (!empty($settings['hero_image']))
                        <div class="pt-2 flex items-center gap-3">
                            <img src="{{ $settings['hero_image'] }}" alt="Hero Preview"
                                class="w-24 h-16 object-cover rounded-xl border border-slate-300 shadow-xs">
                            <span class="text-xs text-slate-600 font-semibold">Preview Gambar Saat Ini</span>
                        </div>
                    @endif
                </div>

                <div class="border-b border-slate-200 pt-4 pb-2">
                    <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider">2. Metric Counters & Floating
                        Badges</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Pengalaman</label>
                        <input type="text" name="exp_years" value="{{ old('exp_years', $settings['exp_years']) }}"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Proyek Selesai</label>
                        <input type="text" name="completed_projects"
                            value="{{ old('completed_projects', $settings['completed_projects']) }}"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Rating Kepuasan</label>
                        <input type="text" name="satisfaction_rate"
                            value="{{ old('satisfaction_rate', $settings['satisfaction_rate']) }}"
                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-300 space-y-2">
                        <span class="text-xs font-black text-slate-800 block">Floating Badge 1 (Kiri Atas Hero)</span>
                        <input type="text" name="hero_badge_1_title"
                            value="{{ old('hero_badge_1_title', $settings['hero_badge_1_title']) }}"
                            placeholder="Judul Badge"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs font-bold bg-white">
                        <input type="text" name="hero_badge_1_subtitle"
                            value="{{ old('hero_badge_1_subtitle', $settings['hero_badge_1_subtitle']) }}"
                            placeholder="Sub-Judul Badge"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs bg-white">
                    </div>

                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-300 space-y-2">
                        <span class="text-xs font-black text-slate-800 block">Floating Badge 2 (Kanan Bawah Hero)</span>
                        <input type="text" name="hero_badge_2_title"
                            value="{{ old('hero_badge_2_title', $settings['hero_badge_2_title']) }}"
                            placeholder="Judul Badge"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs font-bold bg-white">
                        <input type="text" name="hero_badge_2_subtitle"
                            value="{{ old('hero_badge_2_subtitle', $settings['hero_badge_2_subtitle']) }}"
                            placeholder="Sub-Judul Badge"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs bg-white">
                    </div>
                </div>

                <div class="border-b border-slate-200 pt-4 pb-2">
                    <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider">3. Kontak & Banner CTA</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Email Kontak Resmi</label>
                        <input type="email" name="company_email"
                            value="{{ old('company_email', $settings['company_email']) }}"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-medium text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Area Operasional / Alamat
                            Singkat</label>
                        <input type="text" name="company_address"
                            value="{{ old('company_address', $settings['company_address']) }}"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-medium text-slate-900">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-800 mb-1">Judul Banner CTA (Bawah Landing
                            Page)</label>
                        <input type="text" name="cta_title" value="{{ old('cta_title', $settings['cta_title']) }}"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold text-slate-900">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-800 mb-1">Deskripsi Banner CTA</label>
                        <textarea name="cta_subtitle" rows="2"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs text-slate-800 font-medium">{{ old('cta_subtitle', $settings['cta_subtitle']) }}</textarea>
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-200">
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs px-6 py-3 rounded-xl shadow-md transition-all cursor-pointer">
                        💾 Simpan Pengaturan Hero & Banner
                    </button>
                </div>
            </form>
        </div>

        {{-- ════════════════════ TAB 2: PORTFOLIO (PORTOFOLIO PROYEK) ════════════════════ --}}
        <div x-show="tab === 'portfolios'" class="space-y-6" x-cloak>
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-4 h-4 text-emerald-600"></i>
                        Tambah Portofolio Proyek Baru
                    </h2>
                    <span class="text-xs text-slate-500 font-semibold">Total saat ini: {{ $portfolios->count() }}
                        proyek</span>
                </div>

                <form action="{{ route('admin.landing.portfolios.store', ['tab' => 'portfolios']) }}" method="POST"
                    enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Nama / Judul Proyek *</label>
                            <input type="text" name="title" required
                                placeholder="Contoh: Rumah Minimalis Modern 2 Lantai"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Kategori Proyek *</label>
                            <select name="category" required
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold bg-white text-slate-900 focus:ring-2 focus:ring-emerald-500">
                                <option value="bangun">Bangun Rumah Baru</option>
                                <option value="renovasi">Renovasi Total</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Tahun Pekerjaan</label>
                            <input type="text" name="year" value="{{ date('Y') }}" placeholder="2024"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Lokasi Proyek</label>
                            <input type="text" name="location" placeholder="Contoh: BSD City, Tangerang Selatan"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Deskripsi Singkat</label>
                            <input type="text" name="description" placeholder="Penjelasan singkat konsep proyek..."
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-medium text-slate-900 focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>

                    {{-- Dual Input Gambar Portofolio --}}
                    <div x-data="{ portImgMode: 'url' }" class="p-4 bg-slate-50 rounded-xl border border-slate-300 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <label class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                                <i data-lucide="image" class="w-4 h-4 text-emerald-600"></i>
                                Foto Proyek / Hasil Pekerjaan
                            </label>
                            <div
                                class="flex items-center gap-1 bg-slate-200 p-1 rounded-xl border border-slate-300 text-xs font-bold">
                                <button type="button" @click="portImgMode = 'url'"
                                    :class="portImgMode === 'url' ? 'bg-emerald-600 text-white shadow-xs' :
                                        'text-slate-700 hover:text-slate-900 hover:bg-slate-300'"
                                    class="px-3 py-1 rounded-lg transition-all cursor-pointer">🔗 Link URL</button>
                                <button type="button" @click="portImgMode = 'file'"
                                    :class="portImgMode === 'file' ? 'bg-emerald-600 text-white shadow-xs' :
                                        'text-slate-700 hover:text-slate-900 hover:bg-slate-300'"
                                    class="px-3 py-1 rounded-lg transition-all cursor-pointer">📁 Upload File (Max
                                    4MB)</button>
                            </div>
                        </div>

                        <div x-show="portImgMode === 'url'">
                            <input type="text" name="image_url" placeholder="https://images.unsplash.com/photo-..."
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs text-slate-900 font-medium focus:ring-2 focus:ring-emerald-500 bg-white">
                            <p class="text-[11px] text-slate-500 font-medium mt-1">Tempelkan URL foto proyek langsung dari
                                internet.</p>
                        </div>

                        <div x-show="portImgMode === 'file'" x-cloak>
                            <input type="file" name="image_file" accept="image/*"
                                class="w-full text-xs text-slate-700 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer">
                            <p class="text-[11px] text-slate-500 font-medium mt-1">Upload foto proyek dari komputer
                                (JPG/PNG/WEBP max 4MB).</p>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs px-6 py-3 rounded-xl shadow-md transition-all cursor-pointer flex items-center gap-2">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>Simpan Portofolio Proyek</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Daftar Portofolio --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($portfolios as $p)
                    <div
                        class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col justify-between hover:border-slate-300 transition-all">
                        <div>
                            <div class="relative h-48 bg-slate-100 overflow-hidden">
                                <img src="{{ $p->image_url }}" alt="{{ $p->title }}"
                                    class="w-full h-full object-cover">
                                <span
                                    class="absolute top-3 left-3 bg-slate-900/85 text-white px-2.5 py-1 rounded-lg text-[10px] font-extrabold uppercase tracking-wider">
                                    {{ $p->category === 'bangun' ? 'Bangun Rumah' : 'Renovasi' }}
                                </span>
                            </div>
                            <div class="p-4 space-y-1.5">
                                <h4 class="text-sm font-extrabold text-slate-900 leading-snug">{{ $p->title }}</h4>
                                <p class="text-xs text-slate-500 font-semibold">📍 {{ $p->location ?? 'Jabodetabek' }}
                                    ({{ $p->year ?? date('Y') }})</p>
                                <p class="text-xs text-slate-600 leading-relaxed font-medium">{{ $p->description }}</p>
                            </div>
                        </div>
                        <div class="p-4 pt-2 border-t border-slate-100 flex items-center justify-between">
                            <button type="button"
                                @click="editPortfolioData = { id: {{ $p->id }}, title: '{{ addslashes($p->title) }}', category: '{{ $p->category }}', location: '{{ addslashes($p->location ?? '') }}', year: '{{ $p->year }}', description: '{{ addslashes($p->description ?? '') }}', image_url: '{{ addslashes($p->image_path ?? '') }}' }; editPortfolioModal = true"
                                class="text-amber-800 hover:text-amber-900 bg-amber-50 hover:bg-amber-100 border border-amber-200 px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1 cursor-pointer">
                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Edit
                            </button>
                            <form
                                action="{{ route('admin.landing.portfolios.destroy', ['portfolio' => $p->id, 'tab' => 'portfolios']) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus portofolio {{ addslashes($p->title) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1 cursor-pointer">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ════════════════════ TAB 3: SERVICES (LAYANAN UTAMA) ════════════════════ --}}
        <div x-show="tab === 'services'" class="space-y-6" x-cloak>
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-4 h-4 text-emerald-600"></i>
                    Tambah Layanan Utama Baru
                </h2>
                <form action="{{ route('admin.landing.services.store', ['tab' => 'services']) }}" method="POST"
                    enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Nama Layanan *</label>
                            <input type="text" name="title" required placeholder="Contoh: Bangun Rumah Baru"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Icon Lucide (home / layers /
                                wrench)</label>
                            <input type="text" name="icon" value="home"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-semibold text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Warna Tema (brand / amber /
                                sky)</label>
                            <select name="theme_color"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold bg-white text-slate-900">
                                <option value="brand">Hijau (brand)</option>
                                <option value="amber">Kuning (amber)</option>
                                <option value="sky">Biru (sky)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Deskripsi Ringkas Layanan</label>
                        <textarea name="description" rows="2" placeholder="Deskripsi singkat mengenai layanan..."
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs text-slate-900 font-medium"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Poin-poin Fitur (1 Poin Per
                            Baris)</label>
                        <textarea name="features_raw" rows="3"
                            placeholder="Desain Arsitek 2D/3D Custom&#10;Pengurusan Perizinan PBG/IMB&#10;Garansi Struktur Bangunan"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs text-slate-900 font-mono"></textarea>
                    </div>

                    {{-- Dual Input Gambar / Icon --}}
                    <div x-data="{ imgMode: 'url' }" class="p-4 bg-slate-50 rounded-xl border border-slate-300 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">Gambar / Icon Tambahan (Opsional)</span>
                            <div
                                class="flex items-center gap-1 bg-slate-200 p-1 rounded-xl border border-slate-300 text-xs font-bold">
                                <button type="button" @click="imgMode = 'url'"
                                    :class="imgMode === 'url' ? 'bg-emerald-600 text-white' : 'text-slate-700'"
                                    class="px-3 py-1 rounded-lg">Link URL</button>
                                <button type="button" @click="imgMode = 'file'"
                                    :class="imgMode === 'file' ? 'bg-emerald-600 text-white' : 'text-slate-700'"
                                    class="px-3 py-1 rounded-lg">Upload File (Max 4MB)</button>
                            </div>
                        </div>
                        <div x-show="imgMode === 'url'">
                            <input type="text" name="image_url" placeholder="https://..."
                                class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white text-slate-900">
                        </div>
                        <div x-show="imgMode === 'file'" x-cloak>
                            <input type="file" name="image_file" accept="image/*"
                                class="w-full text-xs text-slate-700 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-100 file:text-emerald-800">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold px-6 py-3 rounded-xl shadow-md transition cursor-pointer">
                            Tambah Layanan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Daftar Services --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($services as $s)
                    <div
                        class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div
                                    class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">
                                    <i data-lucide="{{ $s->icon }}" class="w-5 h-5"></i>
                                </div>
                                <form
                                    action="{{ route('admin.landing.services.destroy', ['service' => $s->id, 'tab' => 'services']) }}"
                                    method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 p-1.5 rounded-lg border border-rose-200 cursor-pointer"><i
                                            data-lucide="trash-2" class="w-4 h-4"></i></button>
                                </form>
                            </div>

                            <h3 class="text-base font-extrabold text-slate-900">{{ $s->title }}</h3>
                            <p class="text-xs text-slate-600 leading-relaxed font-medium">{{ $s->description }}</p>

                            @if (!empty($s->features))
                                <ul class="space-y-1 pt-2 border-t border-slate-100 text-xs text-slate-700 font-medium">
                                    @foreach ($s->features as $ft)
                                        <li class="flex items-center gap-1.5"><i data-lucide="check"
                                                class="w-3.5 h-3.5 text-emerald-600"></i> {{ $ft }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ════════════════════ TAB 4: FEATURES (KEUNGGULAN) ════════════════════ --}}
        <div x-show="tab === 'features'" class="space-y-6" x-cloak>
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-4 h-4 text-emerald-600"></i>
                    Tambah Poin Keunggulan Baru
                </h2>
                <form action="{{ route('admin.landing.features.store', ['tab' => 'features']) }}" method="POST"
                    enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Judul Keunggulan *</label>
                            <input type="text" name="title" required placeholder="Contoh: RAB Transparan 100%"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Icon Lucide (calculator /
                                shield-check)</label>
                            <input type="text" name="icon" value="check-circle-2"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-semibold text-slate-900">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Deskripsi Penjelasan</label>
                        <textarea name="description" rows="2" placeholder="Penjelasan rincian keunggulan..."
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs text-slate-900 font-medium"></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold px-6 py-3 rounded-xl shadow-md transition cursor-pointer">
                            Tambah Keunggulan
                        </button>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($features as $f)
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex justify-between gap-3">
                        <div>
                            <div
                                class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center mb-2">
                                <i data-lucide="{{ $f->icon }}" class="w-4 h-4"></i>
                            </div>
                            <h4 class="text-xs font-extrabold text-slate-900 mb-1">{{ $f->title }}</h4>
                            <p class="text-[11px] text-slate-600 leading-relaxed font-medium">{{ $f->description }}</p>
                        </div>
                        <form
                            action="{{ route('admin.landing.features.destroy', ['feature' => $f->id, 'tab' => 'features']) }}"
                            method="POST" onsubmit="return confirm('Hapus keunggulan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 p-1.5 rounded-lg border border-rose-200 cursor-pointer"><i
                                    data-lucide="trash-2" class="w-4 h-4"></i></button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ════════════════════ TAB 5: TESTIMONIALS ════════════════════ --}}
        <div x-show="tab === 'testimonials'" class="space-y-6" x-cloak>
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-4 h-4 text-emerald-600"></i>
                    Tambah Testimoni Klien Baru
                </h2>
                <form action="{{ route('admin.landing.testimonials.store', ['tab' => 'testimonials']) }}" method="POST"
                    enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Nama Pemilik Rumah / Klien
                                *</label>
                            <input type="text" name="client_name" required placeholder="Contoh: Bpk. Hendra Kusuma"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Lokasi / Tipe Proyek</label>
                            <input type="text" name="client_role" placeholder="Contoh: Pemilik Rumah 2 Lantai — BSD"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-medium text-slate-900">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">Rating Bintang (1-5)</label>
                            <select name="rating"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold bg-white text-slate-900">
                                <option value="5">⭐⭐⭐⭐⭐ (5 Bintang)</option>
                                <option value="4">⭐⭐⭐⭐ (4 Bintang)</option>
                                <option value="3">⭐⭐⭐ (3 Bintang)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Isi Review / Ulasan Klien *</label>
                        <textarea name="content" rows="3" required placeholder="Tuliskan pengalaman positif klien..."
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs text-slate-900 font-medium"></textarea>
                    </div>

                    {{-- Dual Input Avatar --}}
                    <div x-data="{ avatarMode: 'url' }" class="p-4 bg-slate-50 rounded-xl border border-slate-300 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">Foto Profil / Avatar Klien (Opsional)</span>
                            <div
                                class="flex items-center gap-1 bg-slate-200 p-1 rounded-xl border border-slate-300 text-xs font-bold">
                                <button type="button" @click="avatarMode = 'url'"
                                    :class="avatarMode === 'url' ? 'bg-emerald-600 text-white' : 'text-slate-700'"
                                    class="px-3 py-1 rounded-lg">Link URL</button>
                                <button type="button" @click="avatarMode = 'file'"
                                    :class="avatarMode === 'file' ? 'bg-emerald-600 text-white' : 'text-slate-700'"
                                    class="px-3 py-1 rounded-lg">Upload File (Max 4MB)</button>
                            </div>
                        </div>
                        <div x-show="avatarMode === 'url'">
                            <input type="text" name="avatar_url" placeholder="https://..."
                                class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white text-slate-900">
                        </div>
                        <div x-show="avatarMode === 'file'" x-cloak>
                            <input type="file" name="avatar_file" accept="image/*"
                                class="w-full text-xs text-slate-700 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-100 file:text-emerald-800">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold px-6 py-3 rounded-xl shadow-md transition cursor-pointer">
                            Simpan Testimoni
                        </button>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($testimonials as $t)
                    <div
                        class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between space-y-4">
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                @if (!empty($t->avatar_url))
                                    <img src="{{ $t->avatar_url }}" alt="{{ $t->client_name }}"
                                        class="w-10 h-10 rounded-full object-cover border border-slate-200">
                                @else
                                    <div
                                        class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-800 font-extrabold flex items-center justify-center text-sm">
                                        {{ substr($t->client_name, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <h4 class="text-xs font-extrabold text-slate-900">{{ $t->client_name }}</h4>
                                    <p class="text-[11px] text-slate-500 font-semibold">{{ $t->client_role }}</p>
                                </div>
                            </div>
                            <div class="text-amber-400 text-xs">
                                @for ($i = 0; $i < $t->rating; $i++)
                                    ★
                                @endfor
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed font-medium italic">"{{ $t->content }}"</p>
                        </div>

                        <div class="pt-2 border-t border-slate-100 flex justify-end">
                            <form
                                action="{{ route('admin.landing.testimonials.destroy', ['testimonial' => $t->id, 'tab' => 'testimonials']) }}"
                                method="POST" onsubmit="return confirm('Hapus testimoni ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-3 py-1 rounded-xl text-xs font-bold transition flex items-center gap-1 cursor-pointer">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ════════════════════ TAB 6: FAQS ════════════════════ --}}
        <div x-show="tab === 'faqs'" class="space-y-6" x-cloak>
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-4 h-4 text-emerald-600"></i>
                    Tambah Pertanyaan FAQ Baru
                </h2>
                <form action="{{ route('admin.landing.faqs.store', ['tab' => 'faqs']) }}" method="POST"
                    class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Pertanyaan *</label>
                        <input type="text" name="question" required
                            placeholder="Contoh: Berapa biaya konsultasi & pembuatan RAB awal?"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold text-slate-900">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Jawaban *</label>
                        <textarea name="answer" rows="3" required placeholder="Tuliskan jawaban yang komprehensif..."
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs text-slate-900 font-medium"></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold px-6 py-3 rounded-xl shadow-md transition cursor-pointer">
                            Simpan FAQ
                        </button>
                    </div>
                </form>
            </div>

            <div class="space-y-3">
                @foreach ($faqs as $fq)
                    <div
                        class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-start justify-between gap-4">
                        <div class="space-y-1 flex-1">
                            <h4 class="text-xs font-extrabold text-slate-900 flex items-center gap-2">
                                <span class="text-emerald-600">❓</span> {{ $fq->question }}
                            </h4>
                            <p class="text-xs text-slate-600 leading-relaxed font-medium pl-6">{{ $fq->answer }}</p>
                        </div>
                        <form action="{{ route('admin.landing.faqs.destroy', ['faq' => $fq->id, 'tab' => 'faqs']) }}"
                            method="POST" onsubmit="return confirm('Hapus FAQ ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 p-1.5 rounded-lg border border-rose-200 cursor-pointer"><i
                                    data-lucide="trash-2" class="w-4 h-4"></i></button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- MODAL EDIT PORTOFOLIO --}}
        <div x-show="editPortfolioModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden p-6 space-y-4"
                @click.stop>
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <h3 class="text-sm font-black text-slate-900 flex items-center gap-2">
                        <i data-lucide="edit-3" class="w-4 h-4 text-emerald-600"></i>
                        Edit Portofolio Proyek
                    </h3>
                    <button type="button" @click="editPortfolioModal = false"
                        class="text-slate-400 hover:text-slate-600 p-1">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <template x-if="editPortfolioData.id">
                    <form :action="'/admin/landing/portfolios/' + editPortfolioData.id + '?tab=portfolios'" method="POST"
                        enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="block text-xs font-bold text-slate-800 mb-1">Judul Proyek *</label>
                                <input type="text" name="title" x-model="editPortfolioData.title" required
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold text-slate-900">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">Kategori *</label>
                                <select name="category" x-model="editPortfolioData.category" required
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold text-slate-900">
                                    <option value="bangun">Bangun Rumah Baru</option>
                                    <option value="renovasi">Renovasi Total</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">Tahun</label>
                                <input type="text" name="year" x-model="editPortfolioData.year"
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold text-slate-900">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">Lokasi</label>
                                <input type="text" name="location" x-model="editPortfolioData.location"
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-medium text-slate-900">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">Deskripsi</label>
                                <input type="text" name="description" x-model="editPortfolioData.description"
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-medium text-slate-900">
                            </div>
                        </div>

                        <div x-data="{ editImgMode: 'url' }" class="p-3 bg-slate-50 rounded-xl border border-slate-300 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900">Ubah Foto Proyek</span>
                                <div class="flex items-center gap-1 text-[11px] font-bold">
                                    <button type="button" @click="editImgMode = 'url'"
                                        :class="editImgMode === 'url' ? 'text-emerald-700 font-black' : 'text-slate-500'">Link
                                        URL</button>
                                    <span>|</span>
                                    <button type="button" @click="editImgMode = 'file'"
                                        :class="editImgMode === 'file' ? 'text-emerald-700 font-black' : 'text-slate-500'">Upload
                                        File (Max 4MB)</button>
                                </div>
                            </div>
                            <div x-show="editImgMode === 'url'">
                                <input type="text" name="image_url" x-model="editPortfolioData.image_url"
                                    placeholder="https://..."
                                    class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs bg-white text-slate-900">
                            </div>
                            <div x-show="editImgMode === 'file'" x-cloak>
                                <input type="file" name="image_file" accept="image/*"
                                    class="w-full text-xs text-slate-700">
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 pt-2 border-t border-slate-200">
                            <button type="button" @click="editPortfolioModal = false"
                                class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                            <button type="submit"
                                class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold rounded-xl shadow-xs">Simpan
                                Perubahan</button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    </div>
@endsection
