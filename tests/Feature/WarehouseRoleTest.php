<?php

use App\Models\CoffeeLot;
use App\Models\CoffeeVariety;
use App\Models\InventoryStock;
use App\Models\Role;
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

function warehouseUser(string $roleSlug = 'gudang'): User
{
    $role = Role::firstOrCreate(
        ['slug' => $roleSlug],
        ['name' => ucfirst(str_replace('-', ' ', $roleSlug))]
    );

    return User::factory()->create([
        'role_id' => $role->id,
        'password' => Hash::make('password'),
    ]);
}

function warehouseLot(User $owner, string $code = 'LOT-WH-001'): CoffeeLot
{
    $variety = CoffeeVariety::firstOrFail();

    return CoffeeLot::create([
        'code' => $code,
        'owner_id' => $owner->id,
        'variety_id' => $variety->id,
        'commodity_id' => $variety->commodity_id,
        'quantity_kg' => 250,
        'remaining_kg' => 250,
        'processing_method' => 'washed',
        'status' => 'available',
        'location' => 'Gudang Utama',
    ]);
}

test('gudang role gets read-only warehouse permissions', function () {
    $gudang = warehouseUser();

    expect($gudang->hasPermission('dashboard', 'read'))->toBeTrue()
        ->and($gudang->hasPermission('warehouse.index', 'read'))->toBeTrue()
        ->and($gudang->hasPermission('warehouse.index', 'create'))->toBeFalse()
        ->and($gudang->hasPermission('lots.index', 'read'))->toBeTrue()
        ->and($gudang->hasPermission('lots.index', 'update'))->toBeFalse()
        ->and($gudang->hasPermission('harvests.index', 'read'))->toBeTrue()
        ->and($gudang->hasPermission('inspections.index', 'read'))->toBeTrue()
        ->and($gudang->hasPermission('stock.index', 'read'))->toBeTrue();
});

test('gudang can monitor all stock on the warehouse page', function () {
    $gudang = warehouseUser();
    $otherFarmer = warehouseUser('farmer');
    $lot = warehouseLot($otherFarmer);

    InventoryStock::create([
        'owner_id' => $otherFarmer->id,
        'lot_id' => $lot->id,
        'commodity_id' => $lot->commodity_id,
        'variety_id' => $lot->variety_id,
        'quantity_kg' => 250,
        'reserved_kg' => 50,
        'location' => 'Gudang Utama',
    ]);

    $this->withoutVite();

    $this->actingAs($gudang)
        ->get(route('warehouse.index'))
        ->assertOk()
        ->assertSee('Stok Gudang')
        ->assertSee($lot->code)
        ->assertSee('Gudang Utama')
        ->assertSee('200.00')
        ->assertSee('50.00');
});

test('gudang can read every lot, harvest, inspection and stock movement page', function () {
    $gudang = warehouseUser();
    $otherFarmer = warehouseUser('farmer');
    $lot = warehouseLot($otherFarmer);

    $this->withoutVite();

    $this->actingAs($gudang)
        ->get(route('lots.index'))
        ->assertOk()
        ->assertSee($lot->code);

    $this->actingAs($gudang)
        ->get(route('lots.show', $lot->id))
        ->assertOk()
        ->assertSee($lot->code);

    $this->actingAs($gudang)
        ->get(route('harvests.index'))
        ->assertOk();

    $this->actingAs($gudang)
        ->get(route('inspections.index'))
        ->assertOk();

    $this->actingAs($gudang)
        ->get(route('stock.index'))
        ->assertOk();
});

test('gudang cannot create or modify operational records', function () {
    $gudang = warehouseUser();
    $otherFarmer = warehouseUser('farmer');
    $lot = warehouseLot($otherFarmer);

    $this->actingAs($gudang)
        ->get(route('lots.create'))
        ->assertForbidden();

    $this->actingAs($gudang)
        ->get(route('lots.edit', $lot->id))
        ->assertForbidden();

    $this->actingAs($gudang)
        ->get(route('harvests.create'))
        ->assertForbidden();

    $this->actingAs($gudang)
        ->get(route('inspections.create'))
        ->assertForbidden();
});

test('gudang dashboard shows stock summary and warehouse menu', function () {
    $gudang = warehouseUser();
    $otherFarmer = warehouseUser('farmer');
    $lot = warehouseLot($otherFarmer);

    InventoryStock::create([
        'owner_id' => $otherFarmer->id,
        'lot_id' => $lot->id,
        'commodity_id' => $lot->commodity_id,
        'variety_id' => $lot->variety_id,
        'quantity_kg' => 250,
        'reserved_kg' => 0,
        'location' => 'Gudang Utama',
    ]);

    $this->withoutVite();

    $this->actingAs($gudang)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Dashboard Gudang')
        ->assertSee('Total Stok')
        ->assertSee('250.00 kg')
        ->assertSee('Stok Gudang');
});
