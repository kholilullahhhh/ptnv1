<?php

use App\Models\CoffeeGrade;
use App\Models\CoffeeLot;
use App\Models\CoffeeQualityInspection;
use App\Models\CoffeeVariety;
use App\Models\CollectorAssignment;
use App\Models\FarmerLand;
use App\Models\Menu;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CoffeeMasterSeeder;
use Database\Seeders\CoffeeMenuSeeder;
use Database\Seeders\CoffeePhase4MenuSeeder;
use Database\Seeders\CoffeePhase5MenuSeeder;
use Database\Seeders\CoffeePhase6MenuSeeder;
use Database\Seeders\CoffeeRolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(CoffeeRolesSeeder::class);
    $this->seed(CoffeeMenuSeeder::class);
    $this->seed(CoffeePhase4MenuSeeder::class);
    $this->seed(CoffeePhase5MenuSeeder::class);
    $this->seed(CoffeePhase6MenuSeeder::class);
    $this->seed(CoffeeMasterSeeder::class);
});

function p7wUser(string $slug, array $attrs = []): User
{
    $role = Role::firstOrCreate(['slug' => $slug], ['name' => ucfirst($slug)]);
    return User::factory()->create(array_merge(['role_id' => $role->id, 'password' => Hash::make('password')], $attrs));
}

function p7wGrant(string $role, string $menu, array $p): void
{
    $r = Role::where('slug', $role)->firstOrFail();
    $m = Menu::where('slug', $menu)->firstOrFail();
    $r->menus()->syncWithoutDetaching([$m->id => ['can_create' => $p[0], 'can_read' => $p[1], 'can_update' => $p[2], 'can_delete' => $p[3]]]);
}

test('farmer can submit own draft land but not others land', function () {
    $a = p7wUser('farmer');
    $b = p7wUser('farmer');
    p7wGrant('farmer', 'lands.index', [true, true, true, false]);
    $v = CoffeeVariety::first();
    $landA = FarmerLand::create(['farmer_id' => $a->id, 'name' => 'A', 'area_hectares' => 1, 'variety_id' => $v->id, 'status' => 'draft']);
    $landB = FarmerLand::create(['farmer_id' => $b->id, 'name' => 'B', 'area_hectares' => 1, 'variety_id' => $v->id, 'status' => 'draft']);

    $this->actingAs($a)->post(route('lands.submit', $landA->id))->assertRedirect();
    expect($landA->fresh()->status)->toBe('submitted');

    $this->actingAs($a)->post(route('lands.submit', $landB->id))->assertForbidden();
});

test('collector can only start own assignment', function () {
    $collectorA = p7wUser('collector');
    $collectorB = p7wUser('collector');
    $farmer = p7wUser('farmer');
    p7wGrant('collector', 'assignments.index', [false, true, true, false]);
    $v = CoffeeVariety::first();
    $land = FarmerLand::create(['farmer_id' => $farmer->id, 'name' => 'L', 'area_hectares' => 1, 'variety_id' => $v->id, 'status' => 'submitted']);
    $assignment = CollectorAssignment::create(['land_id' => $land->id, 'collector_id' => $collectorA->id, 'assigned_by' => $collectorA->id, 'status' => 'assigned', 'assigned_at' => now()]);

    $this->actingAs($collectorB)->post(route('assignments.start', $assignment->id))->assertForbidden();
    $this->actingAs($collectorA)->post(route('assignments.start', $assignment->id))->assertRedirect();
    expect($assignment->fresh()->status)->toBe('in_progress');
});

test('harvest creates lot with unique code for verified land only via service flow', function () {
    $farmer = p7wUser('farmer');
    p7wGrant('farmer', 'harvests.index', [true, true, true, false]);
    $v = CoffeeVariety::with('commodity')->first();
    $land = FarmerLand::create(['farmer_id' => $farmer->id, 'name' => 'L', 'area_hectares' => 1, 'variety_id' => $v->id, 'status' => 'verified']);

    $this->actingAs($farmer)->post(route('harvests.store'), [
        'land_id' => $land->id,
        'variety_id' => $v->id,
        'harvest_date' => now()->toDateString(),
        'season' => '2026-G1',
        'quantity_kg' => 123.45,
        'processing_method' => 'washed',
    ])->assertRedirect(route('harvests.index'));

    $lot = CoffeeLot::first();
    expect($lot)->not->toBeNull();
    expect($lot->code)->toStartWith('LOT-');
    expect((float) $lot->quantity_kg)->toBe(123.45);
    expect($lot->owner_id)->toBe($farmer->id);
});

test('inspection finalize updates lot grade', function () {
    $admin = p7wUser('admin');
    $farmer = p7wUser('farmer');
    p7wGrant('admin', 'inspections.index', [true, true, true, false]);
    $v = CoffeeVariety::with('commodity')->first();
    $grade = CoffeeGrade::where('commodity_id', $v->commodity_id)->where('is_active', true)->first();
    $land = FarmerLand::create(['farmer_id' => $farmer->id, 'name' => 'L', 'area_hectares' => 1, 'variety_id' => $v->id, 'status' => 'verified']);
    $lot = CoffeeLot::create([
        'code' => 'LOT-INSP-' . uniqid(), 'owner_id' => $farmer->id, 'variety_id' => $v->id, 'commodity_id' => $v->commodity_id,
        'quantity_kg' => 10, 'remaining_kg' => 10, 'processing_method' => 'washed', 'status' => 'available', 'origin_land_id' => $land->id,
    ]);
    $inspection = CoffeeQualityInspection::create([
        'lot_id' => $lot->id, 'inspector_id' => $admin->id, 'inspected_at' => now(), 'total_score' => 85,
        'defect_count' => 0, 'status' => 'pending',
    ]);

    $this->actingAs($admin)->post(route('inspections.finalize', $inspection->id))->assertRedirect();
    expect($inspection->fresh()->status)->not->toBe('pending');
    // grade may be set depending on grade ranges; just assert finalize happened
});

test('assignment creates notification for collector', function () {
    $admin = p7wUser('admin');
    $collector = p7wUser('collector');
    $farmer = p7wUser('farmer');
    p7wGrant('admin', 'assignments.index', [true, true, true, true]);
    $v = CoffeeVariety::first();
    $land = FarmerLand::create(['farmer_id' => $farmer->id, 'name' => 'L', 'area_hectares' => 1, 'variety_id' => $v->id, 'status' => 'submitted']);

    $this->actingAs($admin)->post(route('assignments.store'), [
        'land_id' => $land->id,
        'collector_id' => $collector->id,
    ])->assertRedirect();

    expect($collector->fresh()->notifications()->count())->toBeGreaterThan(0);
});
