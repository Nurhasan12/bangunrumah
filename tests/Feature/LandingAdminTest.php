<?php

use App\Models\User;
use App\Models\LandingSetting;
use App\Models\LandingService;
use App\Models\LandingFeature;
use App\Models\LandingPortfolio;
use App\Models\LandingTestimonial;
use App\Models\LandingFaq;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->mandor = User::factory()->create(['role' => 'mandor']);
});

test('admin can access landing page management', function () {
    $response = $this->actingAs($this->admin)->get(route('admin.landing.index'));
    $response->assertStatus(200);
});

test('non-admin user receives 403 on landing page management', function () {
    $response = $this->actingAs($this->mandor)->get(route('admin.landing.index'));
    $response->assertStatus(403);
});

test('admin can update hero settings', function () {
    $response = $this->actingAs($this->admin)->post(route('admin.landing.settings.update'), [
        'hero_badge' => 'Jasa Mandor Terbaik',
        'hero_title' => 'Bangun Rumah Impian Tanpa Perantara',
        'whatsapp_number' => '6281234567890',
        'hero_image_url' => 'https://images.unsplash.com/photo-test',
    ]);

    $response->assertRedirect();
    expect(LandingSetting::get('hero_badge'))->toBe('Jasa Mandor Terbaik');
    expect(LandingSetting::get('hero_title'))->toBe('Bangun Rumah Impian Tanpa Perantara');
    expect(LandingSetting::get('whatsapp_number'))->toBe('6281234567890');
});

test('admin can add service with image url', function () {
    $response = $this->actingAs($this->admin)->post(route('admin.landing.services.store'), [
        'title' => 'Renovasi Kolam Renang',
        'description' => 'Layanan khusus kolam renang',
        'icon' => 'droplet',
        'theme_color' => 'sky',
        'image_url' => 'https://example.com/pool.jpg',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('landing_services', [
        'title' => 'Renovasi Kolam Renang',
        'image_path' => 'https://example.com/pool.jpg',
    ]);
});

test('admin can add portfolio, testimonial, and faq', function () {
    // Portfolio
    $this->actingAs($this->admin)->post(route('admin.landing.portfolios.store'), [
        'title' => 'Rumah Tropis Bogor',
        'category' => 'bangun',
        'location' => 'Bogor',
        'image_url' => 'https://example.com/house.jpg',
    ])->assertRedirect();

    $this->assertDatabaseHas('landing_portfolios', [
        'title' => 'Rumah Tropis Bogor',
    ]);

    // Testimonial
    $this->actingAs($this->admin)->post(route('admin.landing.testimonials.store'), [
        'client_name' => 'Bpk. Budi',
        'content' => 'Sangat bagus dan rapi.',
        'rating' => 5,
        'avatar_url' => 'https://example.com/avatar.jpg',
    ])->assertRedirect();

    $this->assertDatabaseHas('landing_testimonials', [
        'client_name' => 'Bpk. Budi',
    ]);

    // FAQ
    $this->actingAs($this->admin)->post(route('admin.landing.faqs.store'), [
        'question' => 'Apakah bisa dicicil?',
        'answer' => 'Pembayaran bertahap sesuai termin.',
    ])->assertRedirect();

    $this->assertDatabaseHas('landing_faqs', [
        'question' => 'Apakah bisa dicicil?',
    ]);
});

test('public landing page displays dynamic content from database', function () {
    LandingSetting::set('hero_title', 'Judul Unik Dari Database Test');

    $response = $this->get(route('home'));
    $response->assertStatus(200);
    $response->assertSee('Judul Unik Dari Database Test');
});
