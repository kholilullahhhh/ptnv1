<?php

use App\Models\CoffeeCommodity;
use App\Models\ExchangeRate;
use App\Models\GlobalPrice;
use App\Models\User;

test('public landing page is accessible', function () {
    $response = $this->get('/');
    $response->assertOk();
    $response->assertSee('Dari Origin hingga');
    $response->assertSee('Platform Perdagangan Kopi Premium');
    $response->assertDontSee('Premium Coffee Trading Platform');
    $response->assertDontSee('From Origin to');
    // Hero memakai slideshow 5 foto baru dengan crossfade halus.
    expect(substr_count($response->getContent(), 'class="lp-hero-slide"'))->toBe(5);
    $response->assertDontSee('<video', false);
    $response->assertDontSee('hero-coffee.mp4', false);
    // Section Harga Acuan Global, Pergerakan Harga, dan Penjamin Mutu
    // sedang disembunyikan dari beranda.
    $response->assertDontSee('Harga Acuan Global');
    $response->assertDontSee('Pergerakan Harga');
    $response->assertDontSee('Enam peran, satu alur perdagangan yang terhubung.');
});

test('landing page shows login link for guest', function () {
    $response = $this->get('/');
    $response->assertOk();
    $response->assertSee(route('login'));
});

test('landing page renders workflow and benefits sections', function () {
    $response = $this->get('/');
    $response->assertOk();

    $response->assertSee('Alur Perdagangan');
    $response->assertSee('Proses terstruktur, dari registrasi hingga ekspor.');
    $response->assertSee('Registrasi & pendataan petani');
    $response->assertSee('Kontrak, pembayaran, pengiriman');
    $response->assertSee('<ol class="lp-step-list">', false);
    $response->assertSee('class="lp-story-img lp-workflow-img"', false);
    $response->assertDontSee('style="min-height:300px;"', false);

    $response->assertSee('Manfaat');
    $response->assertSee('Nilai nyata bagi setiap pelaku ekosistem.');
    $response->assertSee('<div class="lp-benefit">', false);
    $response->assertSee('Batas peran jelas: verifikasi, bukan transaksi.');
});

test('landing page renders customer reviews with clear simulation label', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('Cerita dari Mitra Kami')
        ->assertSee('Kepercayaan tumbuh dari setiap transaksi.')
        ->assertSee('lp-review-featured', false)
        ->assertSee('ri-star-fill', false)
        ->assertSee('Roastery Partner')
        ->assertSee('Robusta Lampung Green Bean Grade 1')
        ->assertSee('Simulasi')
        ->assertSee('bukan testimoni pelanggan aktual');
});

test('public landing pages expose the requested seven routes', function () {
    $routes = [
        ['/', 'Beranda', 'Dari Origin hingga'],
        ['/tentang', 'Tentang', 'Kepercayaan'],
        ['/harga-acuan', 'Harga Acuan', 'Referensi pasar'],
        ['/ekosistem', 'Penjamin Mutu', 'enam aktor'],
        ['/alur', 'Alur', 'Proses terstruktur'],
        ['/traceability', 'Traceability', 'cerita yang dapat ditelusuri'],
        ['/faq', 'FAQ', 'Pertanyaan yang sering diajukan'],
    ];

    foreach ($routes as [$uri, $titleKeyword, $headingKeyword]) {
        $response = $this->get($uri);
        $response->assertOk();
        $response->assertSee($titleKeyword);
        $response->assertSee($headingKeyword);
    }
});

test('public navigation uses named routes and marks the active page', function () {
    $response = $this->get('/tentang');
    $response->assertOk();

    $response->assertSee(route('public.about'), false);
    $response->assertSee(route('public.pricing'), false);
    $response->assertSee(route('public.ecosystem'), false);
    $response->assertSee(route('public.workflow'), false);
    $response->assertSee(route('public.traceability'), false);
    $response->assertSee(route('public.faq'), false);
    $response->assertSee(route('public.landing'), false);
    $response->assertSee('aria-current="page"', false);

    foreach (['#about', '#pricing-ref', '#ecosystem', '#workflow', '#traceability', '#faq'] as $anchor) {
        $response->assertDontSee('href="' . $anchor, false);
    }
});

test('pricing page shows empty state when no global price is available', function () {
    $this->get('/harga-acuan')->assertOk()->assertSee('Data harga acuan global belum tersedia.');
});

test('pricing page renders global reference prices from database', function () {
    $commodity = CoffeeCommodity::create(['name' => 'Robusta']);
    $createdBy = User::factory()->create()->id;

    GlobalPrice::create([
        'commodity_id' => $commodity->id,
        'source' => 'INTERMARKET_COFFEE',
        'price' => 3.25,
        'currency' => 'USD',
        'unit' => 'kg',
        'effective_date' => now()->toDateString(),
        'fetched_at' => now(),
        'status' => 'active',
        'created_by' => $createdBy,
    ]);

    $this->get('/harga-acuan')
        ->assertOk()
        ->assertSee('Robusta')
        ->assertSee('Indikatif')
        ->assertSee('bukan harga transaksi');
});

test('pricing page shows USD and realtime rupiah conversion', function () {
    $commodity = CoffeeCommodity::create(['name' => 'Robusta']);

    ExchangeRate::create([
        'currency' => 'USD',
        'rate' => 16000,
        'rate_date' => now()->toDateString(),
        'source' => 'BANK_INDONESIA',
    ]);

    GlobalPrice::create([
        'commodity_id' => $commodity->id,
        'source' => 'INTERMARKET_COFFEE',
        'price' => 2.11,
        'currency' => 'USD',
        'unit' => 'kg',
        'effective_date' => now()->toDateString(),
        'fetched_at' => now(),
        'status' => 'active',
        'created_by' => User::factory()->create()->id,
    ]);

    $this->get('/harga-acuan')
        ->assertOk()
        ->assertSee('Harga (USD)')
        ->assertSee('Setara Rupiah')
        ->assertSee('Rp 33.760')
        ->assertSee('Kurs USD → IDR')
        ->assertSee('data-live-rate', false)
        ->assertSee(route('public.pricing.rate'), false);
});

test('faq page renders search, filters, and accordion', function () {
    $response = $this->get('/faq');
    $response->assertOk();
    $response->assertSee('id="faqSearch"', false);
    $response->assertSee('lp-faq-filter');
    $response->assertSee('lp-accordion');
});

test('traceability page handles missing lot data gracefully', function () {
    $this->get('/traceability')->assertOk()->assertSee('Belum ada contoh lot');
});

test('sitemap lists the public landing pages', function () {
    $response = $this->get('/sitemap.xml');
    $response->assertOk();
    $response->assertSee(route('public.about'));
});
