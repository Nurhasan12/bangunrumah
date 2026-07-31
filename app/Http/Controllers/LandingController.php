<?php

namespace App\Http\Controllers;

use App\Models\LandingFaq;
use App\Models\LandingFeature;
use App\Models\LandingPortfolio;
use App\Models\LandingService;
use App\Models\LandingSetting;
use App\Models\LandingTestimonial;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $settings = [
            'hero_badge' => LandingSetting::get('hero_badge', 'Jasa Bangun & Renovasi Terpercaya'),
            'hero_title' => LandingSetting::get('hero_title', 'Wujudkan Hunian Impian dengan Tukang Berpengalaman'),
            'hero_subtitle' => LandingSetting::get('hero_subtitle', ''),
            'hero_image' => LandingSetting::get('hero_image', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80'),
            'hero_badge_1_title' => LandingSetting::get('hero_badge_1_title', 'Garansi Struktur 10 Thn'),
            'hero_badge_1_subtitle' => LandingSetting::get('hero_badge_1_subtitle', 'Standardized SNI Material'),
            'hero_badge_2_title' => LandingSetting::get('hero_badge_2_title', 'Tukang Spesialis'),
            'hero_badge_2_subtitle' => LandingSetting::get('hero_badge_2_subtitle', 'Ahli Sipil & Mandor Ketat'),
            'exp_years' => LandingSetting::get('exp_years', '15+'),
            'completed_projects' => LandingSetting::get('completed_projects', '350+'),
            'satisfaction_rate' => LandingSetting::get('satisfaction_rate', '4.9/5'),
            'whatsapp_number' => LandingSetting::get('whatsapp_number', '6285882835513'),
            'whatsapp_text' => LandingSetting::get('whatsapp_text', 'Halo bangunrumah.biz.id, saya ingin konsultasi gratis proyek rumah.'),
            'company_email' => LandingSetting::get('company_email', 'halo@bangunrumah.biz.id'),
            'company_address' => LandingSetting::get('company_address', 'Jabodetabek & Bandung'),
            'cta_title' => LandingSetting::get('cta_title', 'Siap Mewujudkan Rumah Impian Anda?'),
            'cta_subtitle' => LandingSetting::get('cta_subtitle', ''),
            'is_maintenance' => LandingSetting::get('is_maintenance', '0'),
            'maintenance_title' => LandingSetting::get('maintenance_title', 'Website Sedang Dalam Pemeliharaan / Pengembangan'),
            'maintenance_subtitle' => LandingSetting::get('maintenance_subtitle', 'Kami sedang melakukan peningkatan sistem untuk memberikan pelayanan jasa bangun & renovasi rumah yang lebih baik. Silakan hubungi kami via WhatsApp jika ada pertanyaan atau konsultasi mendesak.'),
        ];

        if (($settings['is_maintenance'] ?? '0') === '1') {
            return view('pages.landing.maintenance', compact('settings'));
        }

        $services = LandingService::orderBy('order')->orderBy('id')->get();
        $features = LandingFeature::orderBy('order')->orderBy('id')->get();
        $portfolios = LandingPortfolio::orderBy('order')->orderBy('id', 'desc')->get();
        $testimonials = LandingTestimonial::orderBy('order')->orderBy('id', 'desc')->get();
        $faqs = LandingFaq::orderBy('order')->orderBy('id')->get();

        return view('pages.landing.index', compact(
            'settings',
            'services',
            'features',
            'portfolios',
            'testimonials',
            'faqs'
        ));
    }
}
