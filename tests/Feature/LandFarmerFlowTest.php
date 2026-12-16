<?php

use App\Models\CollectorAssignment;
use App\Models\CoffeeVariety;
use App\Models\FarmerLand;
use App\Models\LandVerification;
use App\Models\Role;
use App\Models\User;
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

function lffUser(string $roleSlug): User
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

function lffLand(User $farmer, string $status = 'submitted', array $attrs = []): FarmerLand
{
    return FarmerLand::create(array_merge([
        'farmer_id' => $farmer->id,
        'name' => 'Kebun ' . uniqid(),
        'area_hectares' => 0.5,
        'status' => $status,
    ], $attrs));
}

function lffSquare(): array
{
    return [
        'type' => 'Polygon',
        'coordinates' => [[
            [106.800, -6.200],
            [106.801, -6.200],
            [106.801, -6.201],
            [106.800, -6.201],
            [106.800, -6.200],
        ]],
    ];
}

test('farmer input only needs land name then goes to verification queue', function () {
    $farmer = lffUser('farmer');

    $this->actingAs($farmer)
        ->post(route('lands.store'), [
            'farmer_id' => $farmer->id,
            'name' => 'Kebun Belakang Rumah',
        ])
        ->assertRedirect(route('lands.index'))
        ->assertSessionHas('success');

    $land = FarmerLand::firstOrFail();

    expect($land->status)->toBe('submitted')
        ->and($land->submitted_at)->not->toBeNull()
        ->and($land->variety_id)->toBeNull()
        ->and($land->hasBoundary())->toBeFalse()
        ->and((float) $land->area_hectares)->toBe(0.0)
        ->and($land->latitude)->toBeNull()
        ->and($land->photos)->toBeNull();
});

test('farmer simple form hides advanced fields and polygon editor', function () {
    $farmer = lffUser('farmer');

    $this->withoutVite();

    $this->actingAs($farmer)
        ->get(route('lands.create'))
        ->assertOk()
        ->assertSee('Data Lahan Saya')
        ->assertSee('Simpan & Ajukan Verifikasi', false)
        ->assertDontSee('Perkiraan Luas')
        ->assertDontSee('Titik Lokasi')
        ->assertDontSee('Foto Lahan')
        ->assertDontSee('Lokasi Saya')
        ->assertDontSee('Jenis Kopi')
        ->assertDontSee('Gambar Polygon')
        ->assertDontSee('land-editor-map', false);
});

test('collector sees the submitted queue and opening survey claims the land', function () {
    $farmer = lffUser('farmer');
    $collector = lffUser('collector');
    $land = lffLand($farmer);

    $this->withoutVite();

    $this->actingAs($collector)
        ->get(route('lands.index'))
        ->assertOk()
        ->assertSee($land->name);

    $this->actingAs($collector)
        ->get(route('lands.survey', $land->id))
        ->assertOk()
        ->assertSee('Lengkapi & Verifikasi', false)
        ->assertSee('Hasil Survei & Verifikasi', false);

    $assignment = CollectorAssignment::where('land_id', $land->id)->firstOrFail();

    expect($assignment->collector_id)->toBe($collector->id)
        ->and($assignment->status)->toBe('assigned')
        ->and($land->fresh()->status)->toBe('submitted');
});

test('collector completes land data and verifies it in one submission', function () {
    $farmer = lffUser('farmer');
    $collector = lffUser('collector');
    $variety = CoffeeVariety::firstOrFail();
    $land = lffLand($farmer);

    CollectorAssignment::create([
        'land_id' => $land->id,
        'collector_id' => $collector->id,
        'assigned_by' => $collector->id,
        'status' => 'assigned',
        'assigned_at' => now(),
    ]);

    $this->actingAs($collector)
        ->post(route('lands.survey.store', $land->id), [
            'name' => $land->name,
            'address' => 'Desa Kopi, Kecamatan Lereng',
            'area_hectares' => 0.6,
            'variety_id' => $variety->id,
            'planting_year' => 2020,
            'altitude_mdpl' => 1250,
            'plant_count' => 420,
            'boundary_geojson' => json_encode(lffSquare()),
            'action' => 'approve',
            'report' => 'Batas dan kondisi tanaman sesuai dengan laporan petani.',
            'checked_area' => 0.6,
            'verified_area' => 0.58,
        ])
        ->assertRedirect(route('lands.index'))
        ->assertSessionHas('success');

    $land->refresh();

    expect($land->status)->toBe('verified')
        ->and($land->variety_id)->toBe($variety->id)
        ->and($land->planting_year)->toBe(2020)
        ->and((float) $land->altitude_mdpl)->toBe(1250.0)
        ->and($land->altitude_label)->toBe('1.250 mdpl')
        ->and($land->plant_count)->toBe(420)
        ->and($land->hasBoundary())->toBeTrue()
        ->and((float) $land->calculated_area_hectare)->toBeGreaterThan(0)
        ->and($land->completed_at)->not->toBeNull()
        ->and($land->completed_by)->toBe($collector->id)
        ->and($land->is_data_complete)->toBeTrue();

    expect(CollectorAssignment::where('land_id', $land->id)->firstOrFail()->status)->toBe('completed')
        ->and(LandVerification::where('land_id', $land->id)->count())->toBe(1);
});

test('land altitude above maximum is rejected on survey', function () {
    $farmer = lffUser('farmer');
    $collector = lffUser('collector');
    $land = lffLand($farmer);

    CollectorAssignment::create([
        'land_id' => $land->id,
        'collector_id' => $collector->id,
        'assigned_by' => $collector->id,
        'status' => 'assigned',
        'assigned_at' => now(),
    ]);

    $this->actingAs($collector)
        ->post(route('lands.survey.store', $land->id), [
            'name' => $land->name,
            'area_hectares' => 0.5,
            'altitude_mdpl' => 6000,
            'action' => 'approve',
            'report' => 'Uji validasi ketinggian.',
            'checked_area' => 0.5,
        ])
        ->assertSessionHasErrors('altitude_mdpl');
});

test('approving a land without coffee variety is rejected', function () {
    $farmer = lffUser('farmer');
    $collector = lffUser('collector');
    $land = lffLand($farmer);

    CollectorAssignment::create([
        'land_id' => $land->id,
        'collector_id' => $collector->id,
        'assigned_by' => $collector->id,
        'status' => 'assigned',
        'assigned_at' => now(),
    ]);

    $this->actingAs($collector)
        ->post(route('lands.survey.store', $land->id), [
            'name' => $land->name,
            'area_hectares' => 0.5,
            'action' => 'approve',
            'report' => 'Lahan sesuai.',
            'checked_area' => 0.5,
        ])
        ->assertSessionHasErrors('variety_id');

    expect($land->fresh()->status)->toBe('submitted')
        ->and(LandVerification::where('land_id', $land->id)->count())->toBe(0);
});

test('land already claimed by another collector cannot be taken again', function () {
    $farmer = lffUser('farmer');
    $first = lffUser('collector');
    $second = lffUser('collector');
    $land = lffLand($farmer);

    CollectorAssignment::create([
        'land_id' => $land->id,
        'collector_id' => $first->id,
        'assigned_by' => $first->id,
        'status' => 'assigned',
        'assigned_at' => now(),
    ]);

    $this->actingAs($second)
        ->get(route('lands.survey', $land->id))
        ->assertForbidden();
});

test('farmer cannot edit a land while collector is surveying it', function () {
    $farmer = lffUser('farmer');
    $collector = lffUser('collector');
    $land = lffLand($farmer);

    CollectorAssignment::create([
        'land_id' => $land->id,
        'collector_id' => $collector->id,
        'assigned_by' => $collector->id,
        'status' => 'assigned',
        'assigned_at' => now(),
    ]);

    $this->actingAs($farmer)
        ->put(route('lands.update', $land->id), [
            'name' => 'Diubah saat survei',
            'area_hectares' => 1,
        ])
        ->assertForbidden();
});

test('farmer editing a revision resubmits the land automatically', function () {
    $farmer = lffUser('farmer');
    $land = lffLand($farmer, 'revision');

    $this->actingAs($farmer)
        ->put(route('lands.update', $land->id), [
            'name' => 'Kebun Setelah Revisi',
            'area_hectares' => 0.7,
        ])
        ->assertRedirect(route('lands.index'));

    $land->refresh();

    expect($land->name)->toBe('Kebun Setelah Revisi')
        ->and($land->status)->toBe('submitted')
        ->and($land->submitted_at)->not->toBeNull();
});

test('verified land cannot be surveyed again', function () {
    $farmer = lffUser('farmer');
    $collector = lffUser('collector');
    $land = lffLand($farmer, 'verified', ['variety_id' => CoffeeVariety::firstOrFail()->id]);

    $this->actingAs($collector)
        ->get(route('lands.survey', $land->id))
        ->assertForbidden();
});

test('revision land waits for the farmer before it can be surveyed again', function () {
    $farmer = lffUser('farmer');
    $collector = lffUser('collector');
    $land = lffLand($farmer, 'revision');

    $this->actingAs($collector)
        ->get(route('lands.survey', $land->id))
        ->assertForbidden();

    expect(CollectorAssignment::where('land_id', $land->id)->count())->toBe(0);
});

test('rejecting a land does not mark its data as completed', function () {
    $farmer = lffUser('farmer');
    $collector = lffUser('collector');
    $variety = CoffeeVariety::firstOrFail();
    $land = lffLand($farmer);

    CollectorAssignment::create([
        'land_id' => $land->id,
        'collector_id' => $collector->id,
        'assigned_by' => $collector->id,
        'status' => 'assigned',
        'assigned_at' => now(),
    ]);

    $this->actingAs($collector)
        ->post(route('lands.survey.store', $land->id), [
            'name' => $land->name,
            'area_hectares' => 0.5,
            'variety_id' => $variety->id,
            'action' => 'reject',
            'report' => 'Lahan bukan tanaman kopi.',
            'checked_area' => 0.5,
        ])
        ->assertRedirect(route('lands.index'));

    $land->refresh();

    expect($land->status)->toBe('rejected')
        ->and($land->completed_at)->toBeNull()
        ->and($land->completed_by)->toBeNull();
});
