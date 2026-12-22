<?php

use App\Models\CoffeeCommodity;
use App\Models\ExchangeRate;
use App\Models\GlobalPrice;
use App\Models\User;

function createPublicPrice(CoffeeCommodity $commodity, array $overrides = []): GlobalPrice
{
    return GlobalPrice::create(array_merge([
        'commodity_id' => $commodity->id,
        'source' => 'INTERMARKET_COFFEE',
        'price' => 3.25,
        'currency' => 'USD',
        'unit' => 'kg',
        'effective_date' => now()->toDateString(),
        'fetched_at' => now(),
        'status' => 'active',
        'created_by' => User::factory()->create()->id,
    ], $overrides));
}

test('public price chart endpoint returns aggregated price history', function () {
    $commodity = CoffeeCommodity::create(['name' => 'Robusta']);

    createPublicPrice($commodity, [
        'price' => 3.10,
        'effective_date' => now()->subDays(2)->toDateString(),
        'fetched_at' => now()->subDays(2),
    ]);
    createPublicPrice($commodity, [
        'price' => 3.40,
        'effective_date' => now()->toDateString(),
        'fetched_at' => now(),
    ]);

    $response = $this->getJson('/harga-acuan/data?range=5d');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.range', '5d')
        ->assertJsonPath('data.rangeLabel', '5 Hari')
        ->assertJsonPath('data.commodities.0.commodity', 'Robusta')
        ->assertJsonPath('data.commodities.0.points.0.price', 3.1)
        ->assertJsonPath('data.commodities.0.points.1.price', 3.4)
        ->assertJsonPath('data.commodities.0.latest.price', 3.4);

    expect((float) $response->json('data.commodities.0.change'))->toBeGreaterThan(0);
    expect($response->json('data.commodities.0.points'))->toHaveCount(2);
});

test('public price chart keeps the latest row per day', function () {
    $commodity = CoffeeCommodity::create(['name' => 'Robusta']);

    createPublicPrice($commodity, [
        'source' => 'SOURCE_EARLY',
        'price' => 2.00,
        'effective_date' => now()->toDateString(),
        'fetched_at' => now()->subHours(3),
    ]);
    createPublicPrice($commodity, [
        'source' => 'SOURCE_LATE',
        'price' => 2.50,
        'effective_date' => now()->toDateString(),
        'fetched_at' => now()->subHour(),
    ]);

    $response = $this->getJson('/harga-acuan/data?range=1m');

    $points = $response->json('data.commodities.0.points');
    expect($points)->toHaveCount(1);
    expect((float) $points[0]['price'])->toBe(2.5);
});

test('public price chart range only includes rows inside the window', function () {
    $commodity = CoffeeCommodity::create(['name' => 'Robusta']);

    createPublicPrice($commodity, [
        'price' => 1.00,
        'effective_date' => now()->subDays(20)->toDateString(),
        'fetched_at' => now()->subDays(20),
    ]);
    createPublicPrice($commodity, [
        'price' => 3.00,
        'effective_date' => now()->toDateString(),
        'fetched_at' => now(),
    ]);

    $response = $this->getJson('/harga-acuan/data?range=5d');

    $points = $response->json('data.commodities.0.points');
    expect($points)->toHaveCount(1);
    expect((float) $points[0]['price'])->toBe(3.0);
});

test('public price chart ignores inactive prices and falls back on invalid ranges', function () {
    $commodity = CoffeeCommodity::create(['name' => 'Robusta']);

    createPublicPrice($commodity, ['source' => 'INACTIVE_SOURCE', 'price' => 2.00, 'status' => 'inactive']);
    createPublicPrice($commodity, ['source' => 'ACTIVE_SOURCE', 'price' => 4.00, 'status' => 'active']);

    $response = $this->getJson('/harga-acuan/data?range=tidak-valid');

    $response->assertOk()
        ->assertJsonPath('data.range', '1m')
        ->assertJsonPath('data.rangeLabel', '1 Bulan');

    $points = $response->json('data.commodities.0.points');
    expect($points)->toHaveCount(1);
    expect((float) $points[0]['price'])->toBe(4.0);
});

test('public price chart marks simulated sources', function () {
    $commodity = CoffeeCommodity::create(['name' => 'Robusta']);

    createPublicPrice($commodity, [
        'source' => 'SIMULATED_GLOBAL_COFFEE_PRICE',
        'notes' => '[DEMO][SIMULATED] Harga indikatif',
    ]);

    $this->getJson('/harga-acuan/data')
        ->assertOk()
        ->assertJsonPath('data.isSimulated', true)
        ->assertJsonPath('data.commodities.0.isSimulated', true);
});

test('public price chart returns empty lists when no prices exist', function () {
    $this->getJson('/harga-acuan/data')
        ->assertOk()
        ->assertJsonPath('data.commodities', [])
        ->assertJsonPath('data.sources', [])
        ->assertJsonPath('data.totalRows', 0);
});

test('public price chart converts USD prices to rupiah using the latest stored rate', function () {
    $commodity = CoffeeCommodity::create(['name' => 'Robusta']);

    ExchangeRate::create([
        'currency' => 'USD',
        'rate' => 16000,
        'rate_date' => now()->toDateString(),
        'source' => 'BANK_INDONESIA',
    ]);

    createPublicPrice($commodity, ['price' => 3.25]);

    $this->getJson('/harga-acuan/data')
        ->assertOk()
        ->assertJsonPath('data.exchangeRate.currency', 'USD')
        ->assertJsonPath('data.exchangeRate.rate', 16000)
        ->assertJsonPath('data.exchangeRate.source', 'BANK_INDONESIA')
        ->assertJsonPath('data.exchangeRate.isLive', false)
        ->assertJsonPath('data.exchangeRate.isSimulated', false)
        ->assertJsonPath('data.commodities.0.latest.priceIdr', 52000)
        ->assertJsonPath('data.commodities.0.points.0.priceIdr', 52000);
});

test('public exchange rate endpoint returns the latest stored USD rate', function () {
    ExchangeRate::create([
        'currency' => 'USD',
        'rate' => 15500,
        'rate_date' => now()->subDay()->toDateString(),
        'source' => 'OLD_RATE',
    ]);
    ExchangeRate::create([
        'currency' => 'USD',
        'rate' => 16250,
        'rate_date' => now()->toDateString(),
        'source' => 'SIMULATED_RATE',
    ]);

    $this->getJson('/harga-acuan/kurs')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.rate', 16250)
        ->assertJsonPath('data.source', 'SIMULATED_RATE')
        ->assertJsonPath('data.isSimulated', true);
});

test('public price chart skips rupiah conversion when no rate is stored', function () {
    $commodity = CoffeeCommodity::create(['name' => 'Robusta']);

    createPublicPrice($commodity, ['price' => 2.1]);

    $this->getJson('/harga-acuan/data')
        ->assertOk()
        ->assertJsonPath('data.exchangeRate', null)
        ->assertJsonPath('data.commodities.0.latest.priceIdr', null);
});

test('landing page hides the live price chart while the pricing page renders it', function () {
    // Section Pergerakan Harga di beranda disembunyikan sementara.
    $this->get('/')
        ->assertOk()
        ->assertDontSee('data-price-chart', false);

    $commodity = CoffeeCommodity::create(['name' => 'Robusta']);
    createPublicPrice($commodity);

    $response = $this->get('/harga-acuan');

    $response->assertOk();
    $response->assertSee('data-price-chart', false);
    $response->assertSee('data-chart-ranges', false);
    $response->assertSee('1 Hari');
    $response->assertSee('5 Hari');
    $response->assertSee('3 Bulan');
    $response->assertSee('6 Bulan');
    $response->assertSee('1 Tahun');
    $response->assertSee('Semua');
    $response->assertSee(route('public.pricing.data'), false);
});
