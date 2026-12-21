<?php

use App\Models\CoffeeLot;
use App\Models\CoffeeVariety;
use App\Models\FarmerGroup;
use App\Models\FarmerProfile;
use App\Models\InventoryStock;
use App\Models\Role;
use App\Models\StockGudang;
use App\Models\User;
use Database\Seeders\CoffeeMasterSeeder;
use Database\Seeders\CoffeeMenuSeeder;
use Database\Seeders\CoffeePhase4MenuSeeder;
use Database\Seeders\CoffeePhase5MenuSeeder;
use Database\Seeders\CoffeePhase6MenuSeeder;
use Database\Seeders\CoffeeRolesSeeder;
use Database\Seeders\CoffeeWarehouseMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(CoffeeRolesSeeder::class);
    $this->seed(CoffeeMenuSeeder::class);
    $this->seed(CoffeePhase4MenuSeeder::class);
    $this->seed(CoffeePhase5MenuSeeder::class);
    $this->seed(CoffeePhase6MenuSeeder::class);
    $this->seed(CoffeeWarehouseMenuSeeder::class);
    $this->seed(CoffeeMasterSeeder::class);
});

test('varieties table is renamed to clones with klon column', function () {
    expect(Schema::hasTable('clones'))->toBeTrue()
        ->and(Schema::hasTable('coffee_varieties'))->toBeFalse()
        ->and(Schema::hasColumn('clones', 'klon'))->toBeTrue()
        ->and(Schema::hasColumn('clones', 'name'))->toBeFalse();

    $kartika = CoffeeVariety::where('klon', 'Kartika')->firstOrFail();
    expect($kartika->klon)->toBe('Kartika')
        ->and($kartika->name)->toBe('Kartika'); // alias kompatibilitas
});

test('stok_gudang stores clone farmer group price and qty for warehouse', function () {
    $gudangRole = Role::where('slug', 'cooperative')->firstOrFail();
    $gudang = User::factory()->create(['role_id' => $gudangRole->id, 'password' => Hash::make('password')]);

    $farmerRole = Role::where('slug', 'farmer')->firstOrFail();
    $farmer = User::factory()->create(['role_id' => $farmerRole->id]);
    $group = FarmerGroup::create([
        'name' => 'Kelompok Uji Klon',
        'leader_user_id' => $farmer->id,
        'village' => 'Desa Uji',
        'district' => 'Kabupaten Tanggamus, Lampung',
        'status' => 'active',
    ]);
    FarmerProfile::create(['user_id' => $farmer->id, 'farmer_group_id' => $group->id]);

    $klon = CoffeeVariety::where('klon', 'Kartika')->firstOrFail();

    $lot = CoffeeLot::create([
        'code' => 'LOT-KLON-001',
        'owner_id' => $farmer->id,
        'variety_id' => $klon->id,
        'commodity_id' => $klon->commodity_id,
        'quantity_kg' => 500,
        'remaining_kg' => 500,
        'processing_method' => 'natural',
        'status' => 'available',
        'location' => 'Gudang Uji',
    ]);

    InventoryStock::create([
        'owner_id' => $farmer->id,
        'lot_id' => $lot->id,
        'commodity_id' => $klon->commodity_id,
        'variety_id' => $klon->id,
        'quantity_kg' => 500,
        'reserved_kg' => 0,
        'location' => 'Gudang Uji',
    ]);

    $stok = StockGudang::create([
        'id_klon' => $klon->id,
        'id_petani' => $farmer->id,
        'id_kelompok' => $group->id,
        'harga' => 58000,
        'qty' => 500,
        'lokasi' => 'Gudang Uji',
        'satuan' => 'kg',
        'status' => 'tersedia',
    ]);

    expect($stok->klon->klon)->toBe('Kartika')
        ->and($stok->petani->id)->toBe($farmer->id)
        ->and($stok->kelompok->id)->toBe($group->id);

    $this->withoutVite();

    $this->actingAs($gudang)
        ->get(route('warehouse.index'))
        ->assertOk()
        ->assertSee('Stok Gudang per Klon')
        ->assertSee('Kartika')
        ->assertSee('Kelompok Uji Klon')
        ->assertSee('58,000.00')
        ->assertSee('500.00');
});
