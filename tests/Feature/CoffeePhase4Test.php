<?php

use App\Models\CoffeeCommodity;
use App\Models\CoffeeHarvest;
use App\Models\CoffeeLot;
use App\Models\CoffeeQualityInspection;
use App\Models\CoffeeVariety;
use App\Models\ExchangeRate;
use App\Models\FarmerLand;
use App\Models\GlobalPrice;
use App\Models\Menu;
use App\Models\PriceFormula;
use App\Models\Role;
use App\Models\User;
use App\Services\HarvestService;
use App\Services\LandService;
use App\Services\PriceCalculationService;
use Database\Seeders\CoffeeMasterSeeder;
use Database\Seeders\CoffeeMenuSeeder;
use Database\Seeders\CoffeePhase4MenuSeeder;
use Database\Seeders\CoffeeRolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(CoffeeRolesSeeder::class);
    $this->seed(CoffeeMenuSeeder::class);
    $this->seed(CoffeePhase4MenuSeeder::class);
    $this->seed(CoffeeMasterSeeder::class);
});

function phase4User(string $roleSlug, array $attrs = []): User
{
    $role = Role::firstOrCreate(
        ['slug' => $roleSlug],
        ['name' => ucfirst(str_replace('-', ' ', $roleSlug))]
    );

    return User::factory()->create(array_merge([
        'role_id' => $role->id,
        'password' => Hash::make('password'),
    ], $attrs));
}

function grantPhase4(string $roleSlug, string $menuSlug, bool $c, bool $r, bool $u, bool $d): void
{
    $role = Role::where('slug', $roleSlug)->firstOrFail();
    $menu = Menu::where('slug', $menuSlug)->firstOrFail();
    $role->menus()->syncWithoutDetaching([
        $menu->id => ['can_create' => $c, 'can_read' => $r, 'can_update' => $u, 'can_delete' => $d],
    ]);
}

test('farmer cannot access other farmers land show (ownership)', function () {
    $farmerA = phase4User('farmer');
    $farmerB = phase4User('farmer');
    $variety = CoffeeVariety::first();

    $land = FarmerLand::create([
        'farmer_id' => $farmerA->id,
        'name' => 'Lahan A',
        'area_hectares' => 1.5,
        'variety_id' => $variety->id,
        'status' => 'draft',
    ]);

    $this->actingAs($farmerB)
        ->get(route('lands.show', $land->id))
        ->assertForbidden();
});

test('farmer can submit own draft land (W1)', function () {
    $farmer = phase4User('farmer');
    $variety = CoffeeVariety::first();

    $land = FarmerLand::create([
        'farmer_id' => $farmer->id,
        'name' => 'Lahan Submit',
        'area_hectares' => 2.0,
        'variety_id' => $variety->id,
        'status' => 'draft',
    ]);

    $this->actingAs($farmer)
        ->post(route('lands.submit', $land->id))
        ->assertRedirect(route('lands.index'));

    $land->refresh();
    expect($land->status)->toBe('submitted')
        ->and($land->submitted_at)->not->toBeNull();
});

test('harvest on verified land creates lot with unique code (W2)', function () {
    $farmer = phase4User('farmer');
    $variety = CoffeeVariety::with('commodity')->first();

    $land = FarmerLand::create([
        'farmer_id' => $farmer->id,
        'name' => 'Lahan Verified',
        'area_hectares' => 1.0,
        'variety_id' => $variety->id,
        'status' => 'verified',
    ]);

    $this->actingAs($farmer);

    $harvest = app(HarvestService::class)->create([
        'farmer_id' => $farmer->id,
        'land_id' => $land->id,
        'variety_id' => $variety->id,
        'harvest_date' => now()->toDateString(),
        'season' => '2026-1',
        'quantity_kg' => 120.5,
    ]);

    $lot = CoffeeLot::where('harvest_id', $harvest->id)->first();

    expect($lot)->not->toBeNull()
        ->and($lot->code)->toStartWith('LOT-' . now()->format('Ymd') . '-')
        ->and((float) $lot->quantity_kg)->toBe(120.5)
        ->and((float) $lot->remaining_kg)->toBe(120.5)
        ->and($lot->owner_id)->toBe($farmer->id)
        ->and($lot->commodity_id)->toBe($variety->commodity_id)
        ->and($lot->status)->toBe('available');
});

test('lot code is unique per day sequence', function () {
    $farmer = phase4User('farmer');
    $variety = CoffeeVariety::with('commodity')->first();
    $land = FarmerLand::create([
        'farmer_id' => $farmer->id,
        'name' => 'Lahan Verified 2',
        'area_hectares' => 1.0,
        'variety_id' => $variety->id,
        'status' => 'verified',
    ]);

    $this->actingAs($farmer);
    $service = app(HarvestService::class);

    $h1 = $service->create([
        'farmer_id' => $farmer->id, 'land_id' => $land->id, 'variety_id' => $variety->id,
        'harvest_date' => now()->toDateString(), 'season' => '2026-1', 'quantity_kg' => 10,
    ]);
    $h2 = $service->create([
        'farmer_id' => $farmer->id, 'land_id' => $land->id, 'variety_id' => $variety->id,
        'harvest_date' => now()->toDateString(), 'season' => '2026-1', 'quantity_kg' => 20,
    ]);

    $codes = CoffeeLot::whereIn('harvest_id', [$h1->id, $h2->id])->pluck('code');
    expect($codes)->toHaveCount(2)->and($codes->unique())->toHaveCount(2);
});

test('price calculation produces indicative snapshot (W4)', function () {
    $admin = phase4User('admin');
    $commodity = CoffeeCommodity::where('slug', 'arabica')->firstOrFail();

    $globalPrice = GlobalPrice::create([
        'commodity_id' => $commodity->id,
        'source' => 'ICO',
        'price' => 2.00, // USD
        'currency' => 'USD',
        'unit' => 'kg',
        'effective_date' => now()->toDateString(),
        'status' => 'active',
        'created_by' => $admin->id,
    ]);

    $rate = ExchangeRate::create([
        'currency' => 'USD',
        'rate' => 16000,
        'rate_date' => now()->toDateString(),
        'source' => 'manual',
    ]);

    $formula = PriceFormula::create([
        'name' => 'Formula Test',
        'commodity_id' => $commodity->id,
        'processing_cost_per_kg' => 1000,
        'distribution_cost_per_kg' => 500,
        'margin_percent' => 10,
        'target_currency' => 'IDR',
        'is_active' => true,
    ]);

    $this->actingAs($admin);

    $calc = app(PriceCalculationService::class)->calculate([
        'formula_id' => $formula->id,
        'global_price_id' => $globalPrice->id,
        'exchange_rate_id' => $rate->id,
        'quantity_kg' => 10,
    ]);

    // base 2 USD/kg * 16000 = 32000; +1500 = 33500; +10% = 36850
    expect((float) $calc->indicative_price)->toBe(36850.0)
        ->and($calc->currency)->toBe('IDR')
        ->and((float) $calc->inputs['indicative_total'])->toBe(368500.0)
        ->and($calc->formula_id)->toBe($formula->id)
        ->and($calc->global_price_id)->toBe($globalPrice->id);
});

test('farmer with read-only prices cannot create calculation', function () {
    $farmer = phase4User('farmer');
    grantPhase4('farmer', 'prices.index', false, true, false, false);

    $commodity = CoffeeCommodity::first();
    $globalPrice = GlobalPrice::create([
        'commodity_id' => $commodity->id,
        'source' => 'ICO',
        'price' => 1,
        'currency' => 'USD',
        'unit' => 'kg',
        'effective_date' => now()->toDateString(),
        'status' => 'active',
        'created_by' => $farmer->id,
    ]);
    $rate = ExchangeRate::create(['currency' => 'USD', 'rate' => 16000, 'rate_date' => now()->toDateString(), 'source' => 'manual']);
    $formula = PriceFormula::create([
        'name' => 'F', 'commodity_id' => $commodity->id, 'processing_cost_per_kg' => 0,
        'distribution_cost_per_kg' => 0, 'margin_percent' => 0, 'target_currency' => 'IDR', 'is_active' => true,
    ]);

    $this->actingAs($farmer)
        ->post(route('calculations.store'), [
            'formula_id' => $formula->id,
            'global_price_id' => $globalPrice->id,
            'exchange_rate_id' => $rate->id,
            'quantity_kg' => 1,
        ])
        ->assertForbidden();
});

test('inspection by admin finalizes and updates lot grade (W3)', function () {
    $admin = phase4User('admin');
    grantPhase4('admin', 'inspections.index', true, true, true, true);
    $farmer = phase4User('farmer');
    $variety = CoffeeVariety::with('commodity.grades')->first();
    $commodity = $variety->commodity;
    $grade = $commodity->grades()->where('is_active', true)->orderByDesc('min_score')->first();

    $lot = CoffeeLot::create([
        'code' => 'LOT-TEST-001',
        'owner_id' => $farmer->id,
        'variety_id' => $variety->id,
        'commodity_id' => $commodity->id,
        'quantity_kg' => 100,
        'remaining_kg' => 100,
        'processing_method' => 'washed',
        'status' => 'available',
    ]);

    $score = (float) ($grade->min_score ?? 80);

    $this->actingAs($admin)
        ->post(route('inspections.store'), [
            'lot_id' => $lot->id,
            'total_score' => $score,
            'defect_count' => 0,
        ])
        ->assertRedirect(route('inspections.index'));

    $inspection = CoffeeQualityInspection::where('lot_id', $lot->id)->first();
    $lot->refresh();

    expect($inspection)->not->toBeNull()
        ->and($inspection->status)->toBe('passed')
        ->and($lot->grade_id)->toBe($grade->id);
});
