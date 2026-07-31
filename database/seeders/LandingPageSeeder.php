<?php

namespace Database\Seeders;

use App\Models\LandingFaq;
use App\Models\LandingFeature;
use App\Models\LandingPortfolio;
use App\Models\LandingService;
use App\Models\LandingSetting;
use App\Models\LandingTestimonial;
use Illuminate\Database\Seeder;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        // 1. General Settings
        LandingSetting::setMany([
            'hero_badge' => 'Jasa Bangun & Renovasi Terpercaya',
            'hero_title' => 'Wujudkan Hunian Impian dengan Tukang Berpengalaman',
            'hero_subtitle' => 'Layanan konstruksi rumah profesional di Jabodetabek. Melayani Bangun Rumah Baru, Renovasi Total, & Perbaikan Rumah dengan transparansi RAB 100% serta fitur pantau proyek online real-time.',
            'hero_image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
            'hero_badge_1_title' => 'Garansi Struktur 10 Thn',
            'hero_badge_1_subtitle' => 'Standardized SNI Material',
            'hero_badge_2_title' => 'Tukang Spesialis',
            'hero_badge_2_subtitle' => 'Ahli Sipil & Mandor Ketat',
            'exp_years' => '15+',
            'completed_projects' => '350+',
            'satisfaction_rate' => '4.9/5',
            'whatsapp_number' => '6285882835513',
            'whatsapp_text' => 'Halo bangunrumah.biz.id, saya ingin konsultasi gratis proyek rumah.',
            'company_email' => 'halo@bangunrumah.biz.id',
            'company_address' => 'Jabodetabek & Bandung',
            'cta_title' => 'Siap Mewujudkan Rumah Impian Anda?',
            'cta_subtitle' => 'Konsultasikan kebutuhan pembangunan atau renovasi rumah Anda sekarang. Dapatkan estimasi RAB & survei lokasi GRATIS!',
        ]);

        // 2. Services
        if (LandingService::count() === 0) {
            LandingService::create([
                'title' => 'Bangun Rumah Baru',
                'description' => 'Pembangunan hunian dari nol sesuai konsep impian Anda (Minimalis, Modern, Klasik, Industrial) dengan perencanaan arsitektur presisi & IMB/PBG.',
                'icon' => 'home',
                'theme_color' => 'brand',
                'whatsapp_text' => 'Halo, saya tertarik dengan layanan Bangun Rumah Baru',
                'features' => [
                    'Desain Arsitek 2D/3D Custom',
                    'Pengurusan Perizinan PBG/IMB',
                    'Garansi Struktur Bangunan 10 Tahun',
                ],
                'order' => 1,
            ]);

            LandingService::create([
                'title' => 'Renovasi Total & Penambahan Lantai',
                'description' => 'Mengubah rumah lama menjadi tampilan modern yang lebih segar, luas, & fungsional. Peningkatan lantai 2/3 dengan perhitungan beban struktur aman.',
                'icon' => 'layers',
                'theme_color' => 'amber',
                'whatsapp_text' => 'Halo, saya tertarik dengan layanan Renovasi Rumah',
                'features' => [
                    'Perhitungan Kekuatan Pondasi & Kolom',
                    'Fasad Modern & Penataan Ulang Tata Ruang',
                    'Pekerjaan Rapi Tanpa Merusak Bangunan Sekitar',
                ],
                'order' => 2,
            ]);

            LandingService::create([
                'title' => 'Perbaikan & Maintenance Home Service',
                'description' => 'Solusi cepat untuk perbaikan rumah bocor, dak berjamur, pengecatan ulang, instalasi pipa & listrik, hingga perbaikan atap & plafond.',
                'icon' => 'wrench',
                'theme_color' => 'sky',
                'whatsapp_text' => 'Halo, saya butuh jasa perbaikan / maintenance rumah',
                'features' => [
                    'Waterproofing Anti Bocor Bergaransi',
                    'Perbaikan Kelistrikan & Plambing',
                    'Penanganan Cepat Respon 24/7',
                ],
                'order' => 3,
            ]);
        }

        // 3. Features
        if (LandingFeature::count() === 0) {
            $features = [
                [
                    'title' => 'RAB Transparan 100%',
                    'description' => 'Rincian biaya bahan & jasa dijelaskan terbuka di awal tanpa ada biaya siluman di tengah jalan.',
                    'icon' => 'calculator',
                    'order' => 1,
                ],
                [
                    'title' => 'Monitoring Progress Online Realtime',
                    'description' => 'Fitur akses kode khusus untuk pemilik rumah memantau progres fisik & pencairan dana langsung dari HP.',
                    'icon' => 'smartphone',
                    'order' => 2,
                ],
                [
                    'title' => 'Garansi Struktur 10 Tahun',
                    'description' => 'Jaminan pemeliharaan & ketahanan struktur bangunan jangka panjang untuk ketenangan keluarga Anda.',
                    'icon' => 'shield-check',
                    'order' => 3,
                ],
                [
                    'title' => 'Tanpa Perantara Kontraktor',
                    'description' => 'Pekerjaan ditangani langsung oleh Mandor & Tukang berpengalaman sehingga biaya lebih hemat dan efisien.',
                    'icon' => 'user-check',
                    'order' => 4,
                ],
                [
                    'title' => 'Tenaga Ahli & Tukang Berpengalaman',
                    'description' => 'Tim tukang spesialis yang sudah teruji belasan tahun menangani berbagai model bangunan di Jabodetabek.',
                    'icon' => 'users',
                    'order' => 5,
                ],
                [
                    'title' => 'Material SNI Berkualitas',
                    'description' => 'Setiap material besi, semen, dan bahan bangunan yang digunakan memenuhi standar kualitas tinggi SNI.',
                    'icon' => 'award',
                    'order' => 6,
                ],
            ];

            foreach ($features as $f) {
                LandingFeature::create($f);
            }
        }

        // 4. Portfolios
        if (LandingPortfolio::count() === 0) {
            $portfolios = [
                [
                    'title' => 'Rumah Minimalis Modern 2 Lantai',
                    'category' => 'bangun',
                    'location' => 'BSD City, Tangerang Selatan',
                    'year' => '2024',
                    'image_path' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80',
                    'description' => 'Pembangunan rumah dari nol dengan konsep minimalis tropis, pencahayaan alami maksimal, dan finishing mewah.',
                    'order' => 1,
                ],
                [
                    'title' => 'Renovasi Total & Fasad Industrial',
                    'category' => 'renovasi',
                    'location' => 'Bintaro, Tangerang Selatan',
                    'year' => '2024',
                    'image_path' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80',
                    'description' => 'Peremajaan total rumah tua menjadi hunian kekinian bergaya industrial dengan tambahan area mezzanine.',
                    'order' => 2,
                ],
                [
                    'title' => 'Hunian Kontemporer Hook',
                    'category' => 'bangun',
                    'location' => 'Cibubur, Jakarta Timur',
                    'year' => '2023',
                    'image_path' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=800&q=80',
                    'description' => 'Pembangunan di lahan hook dengan tata ruang terbuka, carport 2 mobil, dan taman rooftop minimalis.',
                    'order' => 3,
                ],
                [
                    'title' => 'Penambahan Lantai 2 & Balkon',
                    'category' => 'renovasi',
                    'location' => 'Kemang, Jakarta Selatan',
                    'year' => '2024',
                    'image_path' => 'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?auto=format&fit=crop&w=800&q=80',
                    'description' => 'Peningkatan struktur lantai 2 menggunakan dak bondek pracetak hemat waktu dengan balkon santai modern.',
                    'order' => 4,
                ],
                [
                    'title' => 'Rumah Mewah Tropis Modern',
                    'category' => 'bangun',
                    'location' => 'Summarecon Bekasi',
                    'year' => '2023',
                    'image_path' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=800&q=80',
                    'description' => 'Desain rumah megah dengan kolam renang pribadi, ceiling tinggi, serta sirkulasi udara optimal.',
                    'order' => 5,
                ],
                [
                    'title' => 'Renovasi Interior & Dapur Minimalis',
                    'category' => 'renovasi',
                    'location' => 'Depok, Jawa Barat',
                    'year' => '2024',
                    'image_path' => 'https://images.unsplash.com/photo-1600573472550-8090b5e0745e?auto=format&fit=crop&w=800&q=80',
                    'description' => 'Penataan ulang ruang keluarga, mini bar kitchen set, dan plafon gypsum artistik dengan pencahayaan LED hidden.',
                    'order' => 6,
                ],
            ];

            foreach ($portfolios as $p) {
                LandingPortfolio::create($p);
            }
        }

        // 5. Testimonials
        if (LandingTestimonial::count() === 0) {
            $testimonials = [
                [
                    'client_name' => 'Bpk. Hendra Kusuma',
                    'client_role' => 'Pemilik Rumah 2 Lantai — BSD City',
                    'rating' => 5,
                    'content' => 'Sangat puas bangun rumah bareng tim bangunrumah.biz.id. Hasil rapi, RAB transparan dari awal tanpa ada biaya mendadak. Fitur pantau proyek online-nya bikin tenang walaupun saya sibuk kerja.',
                    'avatar_path' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80',
                    'order' => 1,
                ],
                [
                    'client_name' => 'Ibu Ratna Pertiwi',
                    'client_role' => 'Renovasi Total & Fasad — Bintaro',
                    'rating' => 5,
                    'content' => 'Rumah lama peninggalan orang tua disulap jadi modern banget. Mandor dan tukangnya komunikatif, pengerjaan cepat dan dak lantai 2 tidak ada bocor sama sekali saat hujan deras.',
                    'avatar_path' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=200&q=80',
                    'order' => 2,
                ],
                [
                    'client_name' => 'Bpk. Ahmad Fauzi',
                    'client_role' => 'Bangun Baru 1 Lantai — Bekasi',
                    'rating' => 5,
                    'content' => 'Biaya riil banget dibanding pakai kontraktor besar. Hasil bangunan kokoh, bahan SNI sesuai kesepakatan di RAB. Rekomended buat yang mau bangun rumah tanpa ribet!',
                    'avatar_path' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80',
                    'order' => 3,
                ],
            ];

            foreach ($testimonials as $t) {
                LandingTestimonial::create($t);
            }
        }

        // 6. FAQs
        if (LandingFaq::count() === 0) {
            $faqs = [
                [
                    'question' => 'Berapa biaya konsultasi & pembuatan RAB awal?',
                    'answer' => 'Konsultasi awal, survei lokasi untuk wilayah Jabodetabek, dan pembuatan estimasi RAB pertama adalah GRATIS 100% tanpa kewajiban apa pun.',
                    'order' => 1,
                ],
                [
                    'question' => 'Bagaimana sistem pembayaran proyeknya?',
                    'answer' => 'Pembayaran dilakukan bertahap sesuai pencapaian progres fisik (termin). Setiap pelunasan termin diverifikasi bersama laporan fisik dari tim lapangan.',
                    'order' => 2,
                ],
                [
                    'question' => 'Apakah ada garansi setelah pengerjaan selesai?',
                    'answer' => 'Ya! Kami memberikan garansi struktur hingga 10 tahun untuk pembangunan rumah baru, serta garansi masa pemeliharaan 3-6 bulan untuk pekerjaan renovasi & perbaikan.',
                    'order' => 3,
                ],
                [
                    'question' => 'Bagaimana cara pemantauan progres bagi pemilik rumah yang sibuk?',
                    'answer' => 'Kami menyediakan fitur Monitoring Online Realtime di website ini. Pemilik rumah diberi kode akses unik untuk melihat foto progres harian, penggunaan bahan, dan status pembayaran kapan saja dari HP.',
                    'order' => 4,
                ],
                [
                    'question' => 'Apakah material bangunan ditentukan oleh pemilik rumah?',
                    'answer' => 'Bebas! Anda dapat menggunakan rekomendasi paket spesifikasi material dari kami (dengan standar SNI) atau menentukan sendiri merk/spesifikasi khusus yang Anda inginkan.',
                    'order' => 5,
                ],
            ];

            foreach ($faqs as $fq) {
                LandingFaq::create($fq);
            }
        }
    }
}
