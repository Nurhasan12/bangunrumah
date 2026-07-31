<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingFaq;
use App\Models\LandingFeature;
use App\Models\LandingPortfolio;
use App\Models\LandingService;
use App\Models\LandingSetting;
use App\Models\LandingTestimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LandingAdminController extends Controller
{
    private function authorizeAdmin(): void
    {
        if (!auth()->user()?->isAdmin()) {
            abort(403, 'Hanya admin yang dapat mengelola landing page.');
        }
    }

    public function index()
    {
        $this->authorizeAdmin();

        $settings = [
            'hero_badge' => LandingSetting::get('hero_badge', 'Jasa Bangun & Renovasi Terpercaya'),
            'hero_title' => LandingSetting::get('hero_title', 'Wujudkan Hunian Impian dengan Tukang Berpengalaman'),
            'hero_subtitle' => LandingSetting::get('hero_subtitle', ''),
            'hero_image' => LandingSetting::get('hero_image', ''),
            'hero_badge_1_title' => LandingSetting::get('hero_badge_1_title', 'Garansi Struktur 10 Thn'),
            'hero_badge_1_subtitle' => LandingSetting::get('hero_badge_1_subtitle', 'Standardized SNI Material'),
            'hero_badge_2_title' => LandingSetting::get('hero_badge_2_title', 'Tukang Spesialis'),
            'hero_badge_2_subtitle' => LandingSetting::get('hero_badge_2_subtitle', 'Ahli Sipil & Mandor Ketat'),
            'exp_years' => LandingSetting::get('exp_years', '15+'),
            'completed_projects' => LandingSetting::get('completed_projects', '350+'),
            'satisfaction_rate' => LandingSetting::get('satisfaction_rate', '4.9/5'),
            'whatsapp_number' => LandingSetting::get('whatsapp_number', '6285882835513'),
            'whatsapp_text' => LandingSetting::get('whatsapp_text', ''),
            'company_email' => LandingSetting::get('company_email', 'halo@bangunrumah.biz.id'),
            'company_address' => LandingSetting::get('company_address', 'Jabodetabek & Bandung'),
            'cta_title' => LandingSetting::get('cta_title', 'Siap Mewujudkan Rumah Impian Anda?'),
            'cta_subtitle' => LandingSetting::get('cta_subtitle', ''),
            'is_maintenance' => LandingSetting::get('is_maintenance', '0'),
            'maintenance_title' => LandingSetting::get('maintenance_title', 'Website Sedang Dalam Pemeliharaan / Pengembangan'),
            'maintenance_subtitle' => LandingSetting::get('maintenance_subtitle', 'Kami sedang melakukan peningkatan sistem untuk memberikan pelayanan jasa bangun & renovasi rumah yang lebih baik. Silakan hubungi kami via WhatsApp jika ada pertanyaan atau konsultasi mendesak.'),
        ];

        $services = LandingService::orderBy('order')->orderBy('id')->get();
        $features = LandingFeature::orderBy('order')->orderBy('id')->get();
        $portfolios = LandingPortfolio::orderBy('order')->orderBy('id', 'desc')->get();
        $testimonials = LandingTestimonial::orderBy('order')->orderBy('id', 'desc')->get();
        $faqs = LandingFaq::orderBy('order')->orderBy('id')->get();

        return view('pages.admin.landing.index', compact(
            'settings',
            'services',
            'features',
            'portfolios',
            'testimonials',
            'faqs'
        ));
    }

    public function updateSettings(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'hero_badge' => 'required|string|max:255',
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'nullable|string',
            'hero_image_url' => 'nullable|string',
            'hero_image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'hero_badge_1_title' => 'nullable|string|max:255',
            'hero_badge_1_subtitle' => 'nullable|string|max:255',
            'hero_badge_2_title' => 'nullable|string|max:255',
            'hero_badge_2_subtitle' => 'nullable|string|max:255',
            'exp_years' => 'nullable|string|max:50',
            'completed_projects' => 'nullable|string|max:50',
            'satisfaction_rate' => 'nullable|string|max:50',
            'whatsapp_number' => 'required|string|max:50',
            'whatsapp_text' => 'nullable|string',
            'company_email' => 'nullable|string|max:255',
            'company_address' => 'nullable|string',
            'cta_title' => 'nullable|string|max:255',
            'cta_subtitle' => 'nullable|string',
            'is_maintenance' => 'nullable|in:0,1',
            'maintenance_title' => 'nullable|string|max:255',
            'maintenance_subtitle' => 'nullable|string',
        ], [
            'hero_image_file.image' => 'File gambar hero harus berupa foto yang valid.',
            'hero_image_file.mimes' => 'Format file gambar hero harus JPEG, PNG, JPG, GIF, atau WEBP.',
            'hero_image_file.max' => 'Ukuran file gambar hero melebihi batas maksimal (4 MB).',
        ]);

        // Handle Hero Image File or URL
        $heroImage = LandingSetting::get('hero_image', '');
        if ($request->hasFile('hero_image_file')) {
            $path = $request->file('hero_image_file')->store('landing', 'public');
            $heroImage = asset('storage/' . $path);
        } elseif ($request->filled('hero_image_url')) {
            $heroImage = trim($request->input('hero_image_url'));
        }

        LandingSetting::setMany([
            'hero_badge' => $validated['hero_badge'],
            'hero_title' => $validated['hero_title'],
            'hero_subtitle' => $validated['hero_subtitle'] ?? '',
            'hero_image' => $heroImage,
            'hero_badge_1_title' => $validated['hero_badge_1_title'] ?? '',
            'hero_badge_1_subtitle' => $validated['hero_badge_1_subtitle'] ?? '',
            'hero_badge_2_title' => $validated['hero_badge_2_title'] ?? '',
            'hero_badge_2_subtitle' => $validated['hero_badge_2_subtitle'] ?? '',
            'exp_years' => $validated['exp_years'] ?? '',
            'completed_projects' => $validated['completed_projects'] ?? '',
            'satisfaction_rate' => $validated['satisfaction_rate'] ?? '',
            'whatsapp_number' => $validated['whatsapp_number'],
            'whatsapp_text' => $validated['whatsapp_text'] ?? '',
            'company_email' => $validated['company_email'] ?? '',
            'company_address' => $validated['company_address'] ?? '',
            'cta_title' => $validated['cta_title'] ?? '',
            'cta_subtitle' => $validated['cta_subtitle'] ?? '',
            'is_maintenance' => $request->has('is_maintenance') ? $validated['is_maintenance'] : '0',
            'maintenance_title' => $validated['maintenance_title'] ?? 'Website Sedang Dalam Pemeliharaan / Pengembangan',
            'maintenance_subtitle' => $validated['maintenance_subtitle'] ?? '',
        ]);

        return redirect()->route('admin.landing.index', ['tab' => 'hero'])
            ->with('success', 'Pengaturan utama landing page berhasil diperbarui!')
            ->with('active_tab', 'hero');
    }

    // --- SERVICES ---
    public function storeService(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'theme_color' => 'nullable|string|max:50',
            'whatsapp_text' => 'nullable|string',
            'features_raw' => 'nullable|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'order' => 'nullable|integer',
        ], [
            'image_file.image' => 'File gambar layanan harus berupa foto yang valid.',
            'image_file.mimes' => 'Format gambar layanan harus JPEG, PNG, JPG, GIF, atau WEBP.',
            'image_file.max' => 'Ukuran gambar layanan melebihi batas maksimal (4 MB).',
        ]);

        $imagePath = null;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('landing/services', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = trim($request->input('image_url'));
        }

        $features = [];
        if (!empty($validated['features_raw'])) {
            $features = array_values(array_filter(array_map('trim', explode("\n", $validated['features_raw']))));
        }

        LandingService::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? 'home',
            'theme_color' => $validated['theme_color'] ?? 'brand',
            'whatsapp_text' => $validated['whatsapp_text'] ?? null,
            'features' => $features,
            'image_path' => $imagePath,
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('admin.landing.index', ['tab' => 'services'])
            ->with('success', 'Layanan berhasil ditambahkan!')
            ->with('active_tab', 'services');
    }

    public function updateService(Request $request, LandingService $service)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'theme_color' => 'nullable|string|max:50',
            'whatsapp_text' => 'nullable|string',
            'features_raw' => 'nullable|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'order' => 'nullable|integer',
        ], [
            'image_file.image' => 'File gambar layanan harus berupa foto yang valid.',
            'image_file.max' => 'Ukuran gambar layanan melebihi batas maksimal (4 MB).',
        ]);

        $imagePath = $service->image_path;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('landing/services', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = trim($request->input('image_url'));
        }

        $features = [];
        if (!empty($validated['features_raw'])) {
            $features = array_values(array_filter(array_map('trim', explode("\n", $validated['features_raw']))));
        }

        $service->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? 'home',
            'theme_color' => $validated['theme_color'] ?? 'brand',
            'whatsapp_text' => $validated['whatsapp_text'] ?? null,
            'features' => $features,
            'image_path' => $imagePath,
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('admin.landing.index', ['tab' => 'services'])
            ->with('success', 'Layanan berhasil diperbarui!')
            ->with('active_tab', 'services');
    }

    public function destroyService(LandingService $service)
    {
        $this->authorizeAdmin();
        $service->delete();
        return redirect()->route('admin.landing.index', ['tab' => 'services'])
            ->with('success', 'Layanan dihapus!')
            ->with('active_tab', 'services');
    }

    // --- FEATURES ---
    public function storeFeature(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'order' => 'nullable|integer',
        ], [
            'image_file.image' => 'File gambar keunggulan harus berupa foto yang valid.',
            'image_file.max' => 'Ukuran gambar keunggulan melebihi batas maksimal (4 MB).',
        ]);

        $imagePath = null;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('landing/features', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = trim($request->input('image_url'));
        }

        LandingFeature::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? 'check-circle-2',
            'image_path' => $imagePath,
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('admin.landing.index', ['tab' => 'features'])
            ->with('success', 'Keunggulan berhasil ditambahkan!')
            ->with('active_tab', 'features');
    }

    public function updateFeature(Request $request, LandingFeature $feature)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'order' => 'nullable|integer',
        ], [
            'image_file.image' => 'File gambar keunggulan harus berupa foto yang valid.',
            'image_file.max' => 'Ukuran gambar keunggulan melebihi batas maksimal (4 MB).',
        ]);

        $imagePath = $feature->image_path;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('landing/features', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = trim($request->input('image_url'));
        }

        $feature->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? 'check-circle-2',
            'image_path' => $imagePath,
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('admin.landing.index', ['tab' => 'features'])
            ->with('success', 'Keunggulan berhasil diperbarui!')
            ->with('active_tab', 'features');
    }

    public function destroyFeature(LandingFeature $feature)
    {
        $this->authorizeAdmin();
        $feature->delete();
        return redirect()->route('admin.landing.index', ['tab' => 'features'])
            ->with('success', 'Keunggulan dihapus!')
            ->with('active_tab', 'features');
    }

    // --- PORTFOLIOS ---
    public function storePortfolio(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:50',
            'location' => 'nullable|string|max:255',
            'year' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'order' => 'nullable|integer',
        ], [
            'title.required' => 'Nama/Judul proyek portofolio wajib diisi.',
            'image_file.image' => 'File foto proyek harus berupa gambar yang valid.',
            'image_file.mimes' => 'Format foto proyek harus JPEG, PNG, JPG, GIF, atau WEBP.',
            'image_file.max' => 'Ukuran foto proyek melebihi batas maksimal yang diperbolehkan (4 MB).',
        ]);

        $imagePath = null;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('landing/portfolios', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = trim($request->input('image_url'));
        }

        LandingPortfolio::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'location' => $validated['location'] ?? null,
            'year' => $validated['year'] ?? null,
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('admin.landing.index', ['tab' => 'portfolios'])
            ->with('success', 'Portofolio proyek berhasil ditambahkan!')
            ->with('active_tab', 'portfolios');
    }

    public function updatePortfolio(Request $request, LandingPortfolio $portfolio)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:50',
            'location' => 'nullable|string|max:255',
            'year' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'order' => 'nullable|integer',
        ], [
            'title.required' => 'Nama/Judul proyek portofolio wajib diisi.',
            'image_file.image' => 'File foto proyek harus berupa gambar yang valid.',
            'image_file.max' => 'Ukuran foto proyek melebihi batas maksimal yang diperbolehkan (4 MB).',
        ]);

        $imagePath = $portfolio->image_path;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('landing/portfolios', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = trim($request->input('image_url'));
        }

        $portfolio->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'location' => $validated['location'] ?? null,
            'year' => $validated['year'] ?? null,
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('admin.landing.index', ['tab' => 'portfolios'])
            ->with('success', 'Portofolio proyek berhasil diperbarui!')
            ->with('active_tab', 'portfolios');
    }

    public function destroyPortfolio(LandingPortfolio $portfolio)
    {
        $this->authorizeAdmin();
        $portfolio->delete();
        return redirect()->route('admin.landing.index', ['tab' => 'portfolios'])
            ->with('success', 'Portofolio proyek dihapus!')
            ->with('active_tab', 'portfolios');
    }

    // --- TESTIMONIALS ---
    public function storeTestimonial(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_role' => 'nullable|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string',
            'avatar_url' => 'nullable|string',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'order' => 'nullable|integer',
        ], [
            'client_name.required' => 'Nama pemilik rumah/klien wajib diisi.',
            'content.required' => 'Isi review/ulasan klien wajib diisi.',
            'avatar_file.image' => 'File foto avatar harus berupa gambar yang valid.',
            'avatar_file.max' => 'Ukuran foto avatar melebihi batas maksimal (4 MB).',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar_file')) {
            $avatarPath = $request->file('avatar_file')->store('landing/testimonials', 'public');
        } elseif ($request->filled('avatar_url')) {
            $avatarPath = trim($request->input('avatar_url'));
        }

        LandingTestimonial::create([
            'client_name' => $validated['client_name'],
            'client_role' => $validated['client_role'] ?? null,
            'rating' => $validated['rating'],
            'content' => $validated['content'],
            'avatar_path' => $avatarPath,
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('admin.landing.index', ['tab' => 'testimonials'])
            ->with('success', 'Testimoni berhasil ditambahkan!')
            ->with('active_tab', 'testimonials');
    }

    public function updateTestimonial(Request $request, LandingTestimonial $testimonial)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_role' => 'nullable|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string',
            'avatar_url' => 'nullable|string',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'order' => 'nullable|integer',
        ], [
            'avatar_file.image' => 'File foto avatar harus berupa gambar yang valid.',
            'avatar_file.max' => 'Ukuran foto avatar melebihi batas maksimal (4 MB).',
        ]);

        $avatarPath = $testimonial->avatar_path;
        if ($request->hasFile('avatar_file')) {
            $avatarPath = $request->file('avatar_file')->store('landing/testimonials', 'public');
        } elseif ($request->filled('avatar_url')) {
            $avatarPath = trim($request->input('avatar_url'));
        }

        $testimonial->update([
            'client_name' => $validated['client_name'],
            'client_role' => $validated['client_role'] ?? null,
            'rating' => $validated['rating'],
            'content' => $validated['content'],
            'avatar_path' => $avatarPath,
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('admin.landing.index', ['tab' => 'testimonials'])
            ->with('success', 'Testimoni berhasil diperbarui!')
            ->with('active_tab', 'testimonials');
    }

    public function destroyTestimonial(LandingTestimonial $testimonial)
    {
        $this->authorizeAdmin();
        $testimonial->delete();
        return redirect()->route('admin.landing.index', ['tab' => 'testimonials'])
            ->with('success', 'Testimoni dihapus!')
            ->with('active_tab', 'testimonials');
    }

    // --- FAQS ---
    public function storeFaq(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'order' => 'nullable|integer',
        ], [
            'question.required' => 'Pertanyaan FAQ wajib diisi.',
            'answer.required' => 'Jawaban FAQ wajib diisi.',
        ]);

        LandingFaq::create([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('admin.landing.index', ['tab' => 'faqs'])
            ->with('success', 'FAQ berhasil ditambahkan!')
            ->with('active_tab', 'faqs');
    }

    public function updateFaq(Request $request, LandingFaq $faq)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'order' => 'nullable|integer',
        ]);

        $faq->update([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('admin.landing.index', ['tab' => 'faqs'])
            ->with('success', 'FAQ berhasil diperbarui!')
            ->with('active_tab', 'faqs');
    }

    public function destroyFaq(LandingFaq $faq)
    {
        $this->authorizeAdmin();
        $faq->delete();
        return redirect()->route('admin.landing.index', ['tab' => 'faqs'])
            ->with('success', 'FAQ dihapus!')
            ->with('active_tab', 'faqs');
    }
}
