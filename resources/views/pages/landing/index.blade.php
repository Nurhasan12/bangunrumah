<!DOCTYPE html>
<html class="scroll-smooth" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>bangunrumah.biz.id | Jasa Bangun &amp; Renovasi Rumah Profesional</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />

    <!-- Tailwind Configuration -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        // Warm Earthy & Deep Forest Palette
                        brand: {
                            50: "#f7f7f5",
                            100: "#eae8e1",
                            200: "#d5d0c3",
                            600: "#2d3a32",
                            700: "#1e2922",
                            800: "#141c17",
                        },
                        accent: {
                            DEFAULT: "#c87d55", // Terracotta Soft
                            dark: "#ab623c",
                            light: "#f7eee8"
                        },
                        surface: "#fcfbf9",
                        card: "#ffffff"
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 1rem;
        }
    </style>
</head>

<body class="bg-surface font-sans text-brand-800 antialiased selection:bg-brand-200 selection:text-brand-800">
    <!-- TopNavBar -->
    <nav
        class="w-full top-0 sticky z-50 bg-surface/90 backdrop-blur-md border-b border-brand-100 transition-all duration-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex justify-between items-center h-16">
            <a href="#" class="text-xl font-bold text-brand-700 tracking-tight flex items-center gap-1.5">
                <span
                    class="w-7 h-7 rounded bg-brand-700 text-surface flex items-center justify-center text-xs font-black">B</span>
                bangunrumah<span class="text-accent">.biz.id</span>
            </a>
            <div class="hidden md:flex items-center gap-6 text-sm font-semibold">
                <a class="text-brand-700 border-b-2 border-brand-700 pb-0.5" href="#hero">Beranda</a>
                <a class="text-brand-600/70 hover:text-brand-700 transition-colors" href="#layanan">Layanan</a>
                <a class="text-brand-600/70 hover:text-brand-700 transition-colors" href="#portofolio">Portofolio</a>
                <a class="text-brand-600/70 hover:text-brand-700 transition-colors" href="#tentang">Tentang Kami</a>
            </div>
            <a class="bg-brand-700 text-surface px-4 py-2 rounded-lg text-sm font-semibold hover:bg-brand-800 transition-all flex items-center gap-1.5 shadow-sm"
                href="https://wa.me/#">
                <span>Hubungi Kami</span>
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6">
        <!-- Hero Section -->
        <section class="py-8 sm:py-12 md:py-16 grid lg:grid-cols-12 gap-8 lg:gap-12 items-center" id="hero">
            <div class="lg:col-span-7 space-y-5">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 bg-brand-100 text-brand-700 rounded-full text-xs font-bold tracking-wider uppercase">
                    Keahlian Arsitektural &amp; Konstruksi
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-brand-800 leading-tight">
                    Wujudkan Rumah Impian Anda Bersama Ahlinya
                </h1>
                <p class="text-sm sm:text-base text-brand-600/80 max-w-xl leading-relaxed">
                    Membangun lebih dari sekadar dinding. Kami menciptakan ruang hunian mewah dengan presisi
                    arsitektural dan kualitas material premium untuk kenyamanan keluarga Anda.
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="https://wa.me/#"
                        class="bg-brand-700 text-surface px-6 py-3 rounded-lg font-bold text-sm hover:bg-brand-800 transition-all flex items-center gap-2 shadow-sm">
                        <span>Mulai Konsultasi Gratis</span>
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                    <a href="#portofolio"
                        class="border border-brand-200 text-brand-700 px-6 py-3 rounded-lg font-bold text-sm hover:bg-brand-100/50 transition-all">
                        Lihat Portofolio
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 relative">
                <div
                    class="aspect-[4/3] sm:aspect-[16/10] lg:aspect-[4/5] bg-brand-100 rounded-xl overflow-hidden border border-brand-200 shadow-md relative group">
                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        data-alt="Modern residential exterior"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCQu_IISxQAgj4LJMMt3L5tx7NBwR2mR4bLG6WdNBPncN1cbLg64lbvzCtkPOVqkOJgjqUAfcSkQWcqd6njAahyvp3hvucX_7tr3v4jOUuSwUhFj8UhT_jlILSpckwZ1jmbLEJ6NXL4OtnY7nHplv5VLNs2UHCV5OnwpRAdqhJKqu_g-0Bx4Miuf2gSirt5PBPO745V4QhGpwdNoS0F1sIIWszry7fgwpRD9Rl1Yr3Zq4IbrfLxNr31Pg" />
                </div>
            </div>
        </section>

        <!-- Layanan Section -->
        <section class="py-10 border-t border-brand-100" id="layanan">
            <div class="mb-8">
                <span class="text-xs font-bold uppercase tracking-widest text-accent">Layanan Unggulan</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-brand-800 mt-1">Solusi Konstruksi Menyeluruh</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div
                    class="bg-card border border-brand-100 rounded-xl p-6 flex flex-col hover:border-brand-600/40 transition-all shadow-sm">
                    <div class="w-10 h-10 bg-brand-100 rounded-lg flex items-center justify-center mb-4 text-brand-700">
                        <span class="material-symbols-outlined">home_work</span>
                    </div>
                    <h3 class="text-lg font-bold text-brand-800 mb-2">Bangun Rumah Baru</h3>
                    <p class="text-xs sm:text-sm text-brand-600/80 mb-5 flex-grow leading-relaxed">
                        Pembangunan hunian dari nol dengan perencanaan arsitektural matang dan pengawasan ketat di
                        setiap tahap konstruksi.
                    </p>
                    <ul class="space-y-2 border-t border-brand-50 pt-4 text-xs font-medium text-brand-700">
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-accent text-base">check_circle</span>
                            Desain Arsitek Custom
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-accent text-base">check_circle</span>
                            Pengurusan IMB/PBG
                        </li>
                    </ul>
                </div>

                <!-- Card 2 -->
                <div
                    class="bg-card border border-brand-100 rounded-xl p-6 flex flex-col hover:border-brand-600/40 transition-all shadow-sm">
                    <div class="w-10 h-10 bg-brand-100 rounded-lg flex items-center justify-center mb-4 text-brand-700">
                        <span class="material-symbols-outlined">architecture</span>
                    </div>
                    <h3 class="text-lg font-bold text-brand-800 mb-2">Renovasi Total</h3>
                    <p class="text-xs sm:text-sm text-brand-600/80 mb-5 flex-grow leading-relaxed">
                        Transformasi menyeluruh bangunan lama menjadi hunian modern yang lebih fungsional tanpa
                        mengorbankan integritas struktur.
                    </p>
                    <ul class="space-y-2 border-t border-brand-50 pt-4 text-xs font-medium text-brand-700">
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-accent text-base">check_circle</span>
                            Perkuatan Struktur
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-accent text-base">check_circle</span>
                            Update Fasad Modern
                        </li>
                    </ul>
                </div>

                <!-- Card 3 -->
                <div
                    class="bg-card border border-brand-100 rounded-xl p-6 flex flex-col hover:border-brand-600/40 transition-all shadow-sm">
                    <div class="w-10 h-10 bg-brand-100 rounded-lg flex items-center justify-center mb-4 text-brand-700">
                        <span class="material-symbols-outlined">format_paint</span>
                    </div>
                    <h3 class="text-lg font-bold text-brand-800 mb-2">Renovasi Ruangan</h3>
                    <p class="text-xs sm:text-sm text-brand-600/80 mb-5 flex-grow leading-relaxed">
                        Penyegaran interior spesifik mulai dari dapur, kamar mandi, hingga ruang tamu dengan detail
                        material premium.
                    </p>
                    <ul class="space-y-2 border-t border-brand-50 pt-4 text-xs font-medium text-brand-700">
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-accent text-base">check_circle</span>
                            Desain Interior Eksklusif
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-accent text-base">check_circle</span>
                            Pengerjaan Presisi
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Keunggulan Section -->
        <section class="py-10 my-4 bg-brand-700 text-surface rounded-2xl p-6 sm:p-10" id="tentang">
            <div class="grid lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-brand-200">Mengapa Memilih
                            Kami</span>
                        <h2 class="text-2xl sm:text-3xl font-bold mt-1 text-white">Standar Tertinggi untuk Hunian Anda
                        </h2>
                    </div>
                    <p class="text-xs sm:text-sm text-brand-100/80 leading-relaxed">
                        Kami memahami bahwa rumah adalah investasi terbesar dalam hidup Anda. Itulah mengapa kami
                        mengutamakan tiga pilar utama dalam setiap proyek.
                    </p>

                    <div class="space-y-4 pt-2">
                        <div class="flex gap-4 items-start">
                            <div
                                class="w-9 h-9 rounded-lg border border-brand-200/30 text-brand-100 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-lg">payments</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-white">Transparansi Biaya</h3>
                                <p class="text-xs text-brand-100/70 mt-0.5">Rencana Anggaran Biaya (RAB) detail dan
                                    terbuka tanpa biaya tersembunyi selama proses pembangunan.</p>
                            </div>
                        </div>

                        <div class="flex gap-4 items-start">
                            <div
                                class="w-9 h-9 rounded-lg border border-brand-200/30 text-brand-100 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-lg">verified</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-white">Garansi Struktur</h3>
                                <p class="text-xs text-brand-100/70 mt-0.5">Kami memberikan jaminan kualitas struktur
                                    hingga 10 tahun untuk memberikan ketenangan pikiran bagi Anda.</p>
                            </div>
                        </div>

                        <div class="flex gap-4 items-start">
                            <div
                                class="w-9 h-9 rounded-lg border border-brand-200/30 text-brand-100 flex items-center justify-center shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-lg">engineering</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-white">Tukang Profesional</h3>
                                <p class="text-xs text-brand-100/70 mt-0.5">Tim teknis dan tukang berpengalaman yang
                                    bekerja dengan standar operasional tinggi dan detail yang rapi.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 relative">
                    <div
                        class="aspect-square bg-brand-800 rounded-xl overflow-hidden border border-brand-600 p-2 relative">
                        <img class="w-full h-full object-cover rounded-lg"
                            data-alt="Professional construction engineer"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAT0Dy2YMKWVuxLY45Bh9UtrVtWitB4pDIL457LGhj8zuRDU0RVxwGFBGHeNyojSptTh9bT82rxdc1dN3H_yKWIblnZAd2txylIcOQz8loJBEd5cqy-uJYrN5uHzgyqmkUnBbhjoVU0e4RnjbnNbM9etzvuBFnu6ux06dGX3rsTK5fVHKlbwctQ_WFzNbcCda2FxLOWEMONtxURe1isoPqP21k4ao89PKj3zaIbCux9cKMKJPEysZqNPQ" />
                        <div
                            class="absolute bottom-4 left-4 bg-accent p-3 rounded-lg shadow-lg border border-surface/20">
                            <div class="text-2xl font-black text-white">15+</div>
                            <div class="text-[10px] font-bold uppercase tracking-wider text-surface/90">Tahun
                                Pengalaman</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Portofolio Section -->
        <section class="py-10 border-t border-brand-100" id="portofolio">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-6 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-accent">Portofolio</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-brand-800 mt-1">Hasil Karya Terpilih</h2>
                </div>
                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                    <button class="px-3 py-1.5 bg-brand-700 text-surface rounded-md">Semua</button>
                    <button
                        class="px-3 py-1.5 text-brand-600 hover:bg-brand-100 rounded-md transition-colors">Modern</button>
                    <button
                        class="px-3 py-1.5 text-brand-600 hover:bg-brand-100 rounded-md transition-colors">Klasik</button>
                    <button
                        class="px-3 py-1.5 text-brand-600 hover:bg-brand-100 rounded-md transition-colors">Interior</button>
                </div>
            </div>

            <div class="bento-grid">
                <!-- Project 1 -->
                <div
                    class="col-span-12 md:col-span-8 group cursor-pointer overflow-hidden rounded-xl border border-brand-100 relative bg-brand-100">
                    <div class="aspect-[16/9] overflow-hidden">
                        <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            data-alt="Minimalist luxury villa"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCj9DyhBvlG7kaRzm0X_DoOTCm0Uc7wMndRrnodT-phzPbmuqo13yipVrqjhL9TpYrpveK7PPr-l5_p23Xvq1V6maJObzWIUitVHdbdPw7kU_ErBGZ5KyKV-NSm505cO02zvf7U8U6OACIkMaiQCR6Shtb8ZZIVy44a8chFrfApmGEsA6yBdw5Az08DqQpALRgixbDA6_zmxDAiHVX7h7gUI20nCflm3GWI44LZZ-j9AJcSTqRDbNPGUA" />
                    </div>
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-brand-900/90 via-brand-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-5">
                        <span class="text-accent font-bold text-[10px] uppercase">Renovasi Total</span>
                        <h3 class="text-white text-base font-bold">Villa Menteng Heritage</h3>
                    </div>
                </div>

                <!-- Project 2 -->
                <div
                    class="col-span-12 md:col-span-4 group cursor-pointer overflow-hidden rounded-xl border border-brand-100 relative bg-brand-100">
                    <div class="aspect-square md:aspect-auto md:h-full overflow-hidden">
                        <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            data-alt="Modern kitchen renovation"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCU0NY6qAL7WomGsdOc5Ct56NASesE5NADUAtMGYYWeiLJPR6uPWb8kIwClInKos117sYa0AGDsowa2g_7mo-PKDFSJR09eCkHLOjKNB8MdKdqfgoaOBtCazYQtPDYqOx0HAiZMCeE_UGAiCAH5Ala9BFo6O2AXfUQLtXofF1HYcQrs4PMjCNhXRvrjoVZROco4pe6faP5-bmgC-cK1X4wA7-hiRS4bSznJ7sGXNIiYxVZ5kc2mvVsvXA" />
                    </div>
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-brand-900/90 via-brand-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-5">
                        <span class="text-accent font-bold text-[10px] uppercase">Interior</span>
                        <h3 class="text-white text-base font-bold">The Penthouse Kitchen</h3>
                    </div>
                </div>

                <!-- Project 3 -->
                <div
                    class="col-span-12 md:col-span-4 group cursor-pointer overflow-hidden rounded-xl border border-brand-100 relative bg-brand-100">
                    <div class="aspect-square md:aspect-auto md:h-full overflow-hidden">
                        <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            data-alt="Modern bathroom renovation"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuD52wSVGygnWpaxLVuvCuO6AeDCLscKeBaqLqneyIyC-Tg2MKmbRn7NjttCnU1FfpBwqGoAIfo1QAmLRtw6u95ht9VNCwRBFYhjKBeydWU-nFlJ2AlOQEIhRr68SWx7ZC5Ux-rWUNMAxxK-0lU6WdNtsmqazpci-vSGxp2pbeyYOBavGSWWm1JkqtJII3gz8mZDpfq4dckBGpvTVROzYaUGNNhNPltaN7cfaTdtDXcNG65wLzkJEA8i2Q" />
                    </div>
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-brand-900/90 via-brand-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-5">
                        <span class="text-accent font-bold text-[10px] uppercase">Renovasi Ruangan</span>
                        <h3 class="text-white text-base font-bold">Tropical Spa Bath</h3>
                    </div>
                </div>

                <!-- Project 4 -->
                <div
                    class="col-span-12 md:col-span-8 group cursor-pointer overflow-hidden rounded-xl border border-brand-100 relative bg-brand-100">
                    <div class="aspect-[16/9] overflow-hidden">
                        <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            data-alt="Contemporary home exterior"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYYo0Edg60CeLDTfr9I2S0FUqpk2fUKhaFxwN-RRgWqnuib5Ubm-y8qDZT19sCi4xFZmu1hjl23wVHnNbsgtnW_iAM7nkWLMHLV86CBkvgo1xN9FKVrzHi_ILpV2fxWyEBcnJYzNIz2qCuyljXTxKaFvwieV1z5-2GC0_k3afo0B75q-Q2K38mozKqbQKXhYPS7Z4GDxt4aicBmO0zoeGA3bGBAcaGFTb1Z4MSwsr7WHpak7XpLqJRRg" />
                    </div>
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-brand-900/90 via-brand-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-5">
                        <span class="text-accent font-bold text-[10px] uppercase">Bangun Baru</span>
                        <h3 class="text-white text-base font-bold">Modern Cube Residence</h3>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section
            class="py-10 my-4 bg-accent text-white rounded-2xl p-6 sm:p-10 text-center relative overflow-hidden shadow-sm">
            <div class="max-w-2xl mx-auto space-y-4 relative z-10">
                <h2 class="text-2xl sm:text-3xl font-extrabold">Siap Memulai Proyek Anda?</h2>
                <p class="text-xs sm:text-sm text-surface/90 leading-relaxed">
                    Dapatkan konsultasi desain awal bersama tim arsitek kami. Kami bantu mewujudkan visi rumah impian
                    Anda dengan standar kualitas tertinggi.
                </p>
                <div class="pt-2">
                    <a class="inline-flex items-center gap-2 bg-brand-700 hover:bg-brand-800 text-surface px-6 py-3.5 rounded-lg font-bold text-sm transition-all shadow-md"
                        href="https://wa.me/#">
                        <span class="material-symbols-outlined text-lg">chat_bubble</span>
                        <span>Konsultasi Gratis via WhatsApp</span>
                    </a>
                </div>
                <p class="text-[10px] uppercase tracking-wider text-surface/70 pt-1">Respon cepat dalam jam kerja
                    (08.00 - 17.00)</p>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="w-full bg-brand-800 text-brand-100 border-t border-brand-700 mt-8 text-xs">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-2 space-y-3">
                    <div class="text-lg font-bold text-white tracking-tight">
                        bangunrumah<span class="text-accent">.biz.id</span>
                    </div>
                    <p class="text-brand-100/70 max-w-sm leading-relaxed">
                        Mitra terpercaya untuk konstruksi hunian mewah dan renovasi berkualitas di Indonesia.
                        Menggabungkan estetika arsitektural dengan integritas struktural.
                    </p>
                    <div class="flex gap-2 pt-1">
                        <a class="w-8 h-8 rounded border border-brand-600 flex items-center justify-center text-brand-200 hover:text-white transition-colors"
                            href="#">
                            <span class="material-symbols-outlined text-base">public</span>
                        </a>
                        <a class="w-8 h-8 rounded border border-brand-600 flex items-center justify-center text-brand-200 hover:text-white transition-colors"
                            href="#">
                            <span class="material-symbols-outlined text-base">share</span>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-3 uppercase tracking-wider text-[11px]">Navigasi</h4>
                    <ul class="space-y-2 text-brand-100/70">
                        <li><a class="hover:text-white transition-colors" href="#hero">Beranda</a></li>
                        <li><a class="hover:text-white transition-colors" href="#layanan">Layanan</a></li>
                        <li><a class="hover:text-white transition-colors" href="#portofolio">Portofolio</a></li>
                        <li><a class="hover:text-white transition-colors" href="#tentang">Tentang Kami</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold mb-3 uppercase tracking-wider text-[11px]">Kontak</h4>
                    <ul class="space-y-2 text-brand-100/70">
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-accent text-sm shrink-0">location_on</span>
                            <span>Jl. Arsitektur No. 123, Jakarta Selatan, Indonesia</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-accent text-sm shrink-0">call</span>
                            <span>+62 812 3456 7890</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-accent text-sm shrink-0">mail</span>
                            <span>info@bangunrumah.biz.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div
                class="pt-6 border-t border-brand-700 flex flex-col md:flex-row justify-between items-center gap-4 text-brand-100/60 text-[11px]">
                <div>
                    © 2026 bangunrumah.biz.id. Seluruh Hak Cipta Dilindungi.
                </div>
                <div class="flex gap-4 uppercase tracking-wider">
                    <a class="hover:text-white transition-colors" href="#">Syarat &amp; Ketentuan</a>
                    <a class="hover:text-white transition-colors" href="#">Kebijakan Privasi</a>
                    <a class="hover:text-white transition-colors" href="#">FAQ</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Smooth Intersection Observer for Subtle Fade-in
        const observerOptions = {
            threshold: 0.05
        };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    entry.target.classList.remove('opacity-0', 'translate-y-4');
                }
            });
        }, observerOptions);

        document.querySelectorAll('section').forEach(el => {
            el.classList.add('transition-all', 'duration-700', 'opacity-0', 'translate-y-4');
            observer.observe(el);
        });
    </script>
</body>

</html>
