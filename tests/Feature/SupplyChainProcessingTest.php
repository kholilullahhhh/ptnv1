<?php

use App\Models\CoffeeLot;
use App\Models\CoffeeProcessing;
use App\Models\CoffeeVariety;
use App\Models\FarmerGroup;
use App\Models\FarmerLand;
use App\Models\FarmerProfile;
use App\Models\InventoryStock;
use App\Models\Organization;
use App\Models\Products;
use App\Models\Role;
use App\Models\User;
use App\Models\WarehouseIntake;
use App\Services\ProcessingService;
use Database\Seeders\CoffeeMasterSeeder;
use Database\Seeders\CoffeeMenuSeeder;
use Database\Seeders\CoffeePhase4MenuSeeder;
use Database\Seeders\CoffeePhase5MenuSeeder;
use Database\Seeders\CoffeeProsesorMenuSeeder;
use Database\Seeders\CoffeeRolesSeeder;
use Database\Seeders\CoffeeWarehouseMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(CoffeeRolesSeeder::class);
    $this->seed(CoffeeMenuSeeder::class);
    $this->seed(CoffeeMasterSeeder::class);
    $this->seed(CoffeePhase4MenuSeeder::class);
    $this->seed(CoffeePhase5MenuSeeder::class);
    $this->seed(CoffeeProsesorMenuSeeder::class);
    $this->seed(CoffeeWarehouseMenuSeeder::class);
});

function chainUser(string $roleSlug, ?string $name = null): User
{
    $role = Role::where('slug', $roleSlug)->firstOrFail();

    return User::factory()->create([
        'name' => $name ?? ucfirst($roleSlug) . ' Uji',
        'role_id' => $role->id,
        'password' => Hash::make('password'),
    ]);
}

function chainSourceLot(User $farmer): CoffeeLot
{
    $variety = CoffeeVariety::firstOrFail();

    $lot = CoffeeLot::create([
        'code' => 'LOT-SRC-' . uniqid(),
        'owner_id' => $farmer->id,
        'variety_id' => $variety->id,
        'commodity_id' => $variety->commodity_id,
        'quantity_kg' => 200,
        'remaining_kg' => 200,
        'processing_method' => 'natural',
        'status' => 'available',
        'location' => 'Gudang Kelompok',
    ]);

    InventoryStock::create([
        'owner_id' => $farmer->id,
        'lot_id' => $lot->id,
        'commodity_id' => $lot->commodity_id,
        'variety_id' => $lot->variety_id,
        'quantity_kg' => 200,
        'reserved_kg' => 0,
        'location' => 'Gudang Kelompok',
    ]);

    return $lot;
}

test('roles and menus reflect merged koperasi and new prosesor actor', function () {
    expect(Role::where('slug', 'gudang')->exists())->toBeFalse()
        ->and(Role::where('slug', 'prosesor')->exists())->toBeTrue()
        ->and(Role::where('slug', 'cooperative')->exists())->toBeTrue();

    $prosesor = chainUser('prosesor');
    $koperasi = chainUser('cooperative');

    expect($prosesor->hasPermission('processings.index', 'create'))->toBeTrue()
        ->and($prosesor->hasPermission('processings.index', 'read'))->toBeTrue()
        ->and($prosesor->hasPermission('warehouse.index', 'read'))->toBeFalse()
        ->and($koperasi->hasPermission('warehouse.index', 'read'))->toBeTrue()
        ->and($koperasi->hasPermission('processings.index', 'read'))->toBeTrue()
        ->and($koperasi->hasPermission('processings.index', 'create'))->toBeFalse();
});

test('prosesor processes a lot, runs QC, and hands output to koperasi warehouse', function () {
    $farmer = chainUser('farmer', 'Petani Sumber');
    $prosesor = chainUser('prosesor', 'Prosesor Utama');
    $koperasi = chainUser('cooperative', 'Koperasi Penerima');
    Organization::create([
        'user_id' => $koperasi->id,
        'type' => 'cooperative',
        'name' => 'Koperasi Penerima',
        'status' => 'active',
    ]);

    $source = chainSourceLot($farmer);

    $this->actingAs($prosesor);

    $service = app(ProcessingService::class);
    $processing = $service->create([
        'source_lot_id' => $source->id,
        'process_type' => 'fine_robusta',
        'method' => 'natural',
        'input_kg' => 100,
        'output_kg' => 85,
        'location' => 'Gudang Prosesor Utama',
    ]);

    expect($processing->status)->toBe('processed')
        ->and($processing->code)->toStartWith('PRC-')
        ->and($processing->output_lot_id)->not->toBeNull()
        ->and((float) $processing->yield_percent)->toBe(85.0);

    $source->refresh();
    $output = CoffeeLot::findOrFail($processing->output_lot_id);
    expect((float) $source->remaining_kg)->toBe(100.0)
        ->and($output->owner_id)->toBe($prosesor->id)
        ->and((float) $output->remaining_kg)->toBe(85.0)
        ->and(InventoryStock::where('lot_id', $output->id)->where('owner_id', $prosesor->id)->exists())->toBeTrue();

    $processing = $service->qc($processing->id, [
        'qc_score' => 85,
        'moisture_content' => 11.5,
        'defect_count' => 2,
        'cup_notes' => 'Cokelat, rempah',
    ]);

    expect($processing->status)->toBe('qc_passed')
        ->and($processing->qc_grade_id)->not->toBeNull();

    $processing = $service->handover($processing->id, [
        'cooperative_id' => $koperasi->id,
    ]);

    $output->refresh();
    expect($processing->status)->toBe('in_warehouse')
        ->and($processing->cooperative_id)->toBe($koperasi->id)
        ->and($processing->handed_over_at)->not->toBeNull()
        ->and($output->owner_id)->toBe($koperasi->id)
        ->and(InventoryStock::where('lot_id', $output->id)->where('owner_id', $koperasi->id)->exists())->toBeTrue()
        ->and(WarehouseIntake::where('processing_id', $processing->id)->where('cooperative_id', $koperasi->id)->exists())->toBeTrue();

    // Prosesor lain tidak boleh mengakses proses milik prosesor utama.
    $otherProsesor = chainUser('prosesor', 'Prosesor Lain');
    $this->actingAs($otherProsesor)
        ->get(route('processings.show', $processing->id))
        ->assertForbidden();
});

test('prosesor and koperasi can access processing pages while farmer is forbidden', function () {
    $prosesor = chainUser('prosesor');
    $koperasi = chainUser('cooperative');
    $farmer = chainUser('farmer');

    $this->withoutVite();

    $this->actingAs($prosesor)->get(route('processings.index'))->assertOk();
    $this->actingAs($koperasi)->get(route('processings.index'))->assertOk();
    $this->actingAs($farmer)->get(route('processings.index'))->assertForbidden();
});

test('prosesor completes processing through HTTP flow and sees prosesor dashboard', function () {
    $farmer = chainUser('farmer', 'Petani HTTP');
    $prosesor = chainUser('prosesor', 'Prosesor HTTP');
    $koperasi = chainUser('cooperative', 'Koperasi HTTP');

    $source = chainSourceLot($farmer);

    $this->withoutVite();

    $this->actingAs($prosesor)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Dashboard Prosesor');

    $this->actingAs($prosesor)
        ->get(route('processings.create'))
        ->assertOk()
        ->assertSee('Form Pengolahan Kopi Robusta');

    $response = $this->actingAs($prosesor)
        ->post(route('processings.store'), [
            'source_lot_id' => $source->id,
            'process_type' => 'fine_robusta',
            'method' => 'natural',
            'input_kg' => 40,
            'output_kg' => 34,
            'location' => 'Gudang Prosesor HTTP',
        ]);

    $processing = CoffeeProcessing::firstOrFail();
    $response->assertRedirect(route('processings.show', $processing->id));

    $this->actingAs($prosesor)
        ->post(route('processings.qc', $processing->id), [
            'qc_score' => 86,
            'moisture_content' => 11.2,
            'defect_count' => 1,
        ])
        ->assertRedirect(route('processings.show', $processing->id));

    expect($processing->refresh()->status)->toBe('qc_passed');

    $this->actingAs($prosesor)
        ->post(route('processings.handover', $processing->id), [
            'cooperative_id' => $koperasi->id,
        ])
        ->assertRedirect(route('processings.show', $processing->id));

    expect($processing->refresh()->status)->toBe('in_warehouse')
        ->and(WarehouseIntake::where('processing_id', $processing->id)->exists())->toBeTrue();

    $this->actingAs($prosesor)
        ->get(route('processings.show', $processing->id))
        ->assertOk()
        ->assertSee('Penerimaan Gudang Koperasi');
});

test('catalog product linked to chain shows lahan petani kelompok prosesor koperasi provenance', function () {
    $farmer = chainUser('farmer', 'Petani Rantai');
    $prosesor = chainUser('prosesor', 'Prosesor Rantai');
    $koperasi = chainUser('cooperative', 'Koperasi Rantai');
    Organization::create([
        'user_id' => $koperasi->id,
        'type' => 'cooperative',
        'name' => 'Koperasi Rantai',
        'status' => 'active',
    ]);

    $group = FarmerGroup::create([
        'name' => 'Kelompok Rantai',
        'district' => 'Lampung Barat',
        'status' => 'active',
    ]);
    FarmerProfile::create([
        'user_id' => $farmer->id,
        'farmer_group_id' => $group->id,
        'is_complete' => true,
    ]);
    $land = FarmerLand::create([
        'farmer_id' => $farmer->id,
        'name' => 'Lahan Rantai',
        'address' => 'Desa Uji',
        'area_hectares' => 2,
        'status' => 'verified',
        'boundary_geojson' => [
            'type' => 'Polygon',
            'coordinates' => [[
                [105.2, -5.1], [105.201, -5.1], [105.201, -5.101], [105.2, -5.101], [105.2, -5.1],
            ]],
        ],
        'centroid_latitude' => -5.1005,
        'centroid_longitude' => 105.2005,
        'calculated_area_hectare' => 1.25,
    ]);

    $source = chainSourceLot($farmer);
    $source->update(['origin_land_id' => $land->id]);

    $this->actingAs($prosesor);
    $service = app(ProcessingService::class);
    $processing = $service->create([
        'source_lot_id' => $source->id,
        'process_type' => 'robusta_6_1',
        'method' => 'honey',
        'input_kg' => 50,
    ]);
    $service->qc($processing->id, ['qc_score' => 84]);
    $processing = $service->handover($processing->id, ['cooperative_id' => $koperasi->id]);

    $product = Products::create([
        'cover' => 'images/landing/quality-green-beans.jpg',
        'name' => 'Robusta Rantai Uji',
        'sku' => 'RB-CHAIN-' . uniqid(),
        'category' => 'Green Bean',
        'origin' => 'Lampung',
        'price' => 90000,
        'quantity' => 10,
        'unit' => 'kg',
        'weight_grams' => 1000,
        'description' => 'Produk uji rantai pasok.',
        'is_active' => true,
        'lot_id' => $processing->output_lot_id,
        'processing_id' => $processing->id,
    ]);

    $this->withoutVite();

    $this->get(route('public.catalog.show', $product->slug))
        ->assertOk()
        ->assertSee('Perjalanan kopi dari kebun hingga ke gudang.')
        ->assertSee('Transparansi Rantai Pasok')
        ->assertSee('Lahan Rantai')
        ->assertSee('Petani Rantai')
        ->assertSee('Kelompok Rantai')
        ->assertSee('Prosesor Rantai')
        ->assertSee('Koperasi Rantai')
        ->assertSee('Robusta 6.1')
        // Peta polygon lahan asal produk ikut tampil.
        ->assertSee('Asal-Usul Produk')
        ->assertSee('Jejak kebun asal produk ini.')
        ->assertSee('lp-land-map-layout', false)
        ->assertSee('land-detail-map', false)
        ->assertSee('land-map-data', false)
        ->assertSee('Polygon')
        ->assertSee('105.2')
        ->assertSee('1,2500 ha');

    $adminRole = Role::firstOrCreate(['slug' => 'super-admin'], ['name' => 'Super Admin']);
    $admin = User::factory()->create(['name' => 'Admin Rantai', 'role_id' => $adminRole->id]);
    $this->withoutVite();
    $this->actingAs($admin)
        ->get(route('products.show', $product->id))
        ->assertOk()
        ->assertSee('Rantai Pasok Produk')
        ->assertSee('Kelompok Rantai')
        ->assertSee('Prosesor Rantai');

    $this->actingAs($admin)
        ->get(route('products.create'))
        ->assertOk()
        ->assertSee('Proses Prosesor');

    // Produk unggulan di beranda menampilkan mini rantai pasok miliknya sendiri.
    $product->update(['is_featured' => true]);
    $this->get(route('public.landing'))
        ->assertOk()
        ->assertSee('scj-mini', false)
        ->assertSee('Rantai Pasok Produk')
        ->assertSee('Petani Rantai')
        ->assertSee('Kelompok Rantai')
        ->assertSee($processing->code);
});
