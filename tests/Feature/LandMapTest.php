<?php

use App\Models\ActivityLog;
use App\Models\CollectorAssignment;
use App\Models\CoffeeVariety;
use App\Models\FarmerLand;
use App\Models\LandVerification;
use App\Models\Media;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CoffeeMasterSeeder;
use Database\Seeders\CoffeeMenuSeeder;
use Database\Seeders\CoffeePhase4MenuSeeder;
use Database\Seeders\CoffeeRolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(CoffeeRolesSeeder::class);
    $this->seed(CoffeeMenuSeeder::class);
    $this->seed(CoffeePhase4MenuSeeder::class);
    $this->seed(CoffeeMasterSeeder::class);
});

function landMapUser(string $roleSlug, array $attrs = []): User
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

function landMapSquare(float $lon = 106.8, float $lat = -6.2, float $size = 0.001): array
{
    return [
        'type' => 'Polygon',
        'coordinates' => [[
            [$lon, $lat],
            [$lon + $size, $lat],
            [$lon + $size, $lat - $size],
            [$lon, $lat - $size],
            [$lon, $lat],
        ]],
    ];
}

function landMapLand(User $farmer, string $status = 'draft', array $attrs = []): FarmerLand
{
    $variety = CoffeeVariety::first();

    return FarmerLand::create(array_merge([
        'farmer_id' => $farmer->id,
        'name' => 'Lahan ' . uniqid(),
        'area_hectares' => 1.5,
        'variety_id' => $variety?->id,
        'status' => $status,
    ], $attrs));
}

test('land polygon is saved with server-calculated area and centroid', function () {
    $farmer = landMapUser('farmer');

    $response = $this->actingAs($farmer)->post(route('lands.store'), [
        'farmer_id' => $farmer->id,
        'name' => 'Lahan Peta',
        'address' => 'Desa Kopi',
        'area_hectares' => 999,
        'boundary_geojson' => json_encode(landMapSquare()),
        'detail_geojson' => json_encode([
            'type' => 'FeatureCollection',
            'features' => [[
                'type' => 'Feature',
                'properties' => ['type' => 'water', 'name' => 'Mata air'],
                'geometry' => ['type' => 'Point', 'coordinates' => [106.8005, -6.2005]],
            ]],
        ]),
    ]);

    $response->assertRedirect(route('lands.index'));

    $land = FarmerLand::firstOrFail();

    expect($land->status)->toBe('submitted')
        ->and($land->submitted_at)->not->toBeNull()
        ->and($land->land_code)->toStartWith('LH-')
        ->and($land->hasBoundary())->toBeTrue()
        ->and($land->boundary_geojson['type'])->toBe('Polygon')
        ->and((float) $land->calculated_area_sqm)->toBeGreaterThan(11500)
        ->and((float) $land->calculated_area_sqm)->toBeLessThan(13200)
        ->and((float) $land->calculated_area_hectare)->toBeGreaterThan(1.15)
        ->and((float) $land->calculated_area_hectare)->toBeLessThan(1.32)
        ->and((float) $land->area_hectares)->toBeLessThan(2)
        ->and((float) $land->centroid_latitude)->toBeGreaterThan(-6.21)
        ->and((float) $land->centroid_latitude)->toBeLessThan(-6.19)
        ->and((float) $land->centroid_longitude)->toBeGreaterThan(106.79)
        ->and((float) $land->centroid_longitude)->toBeLessThan(106.81)
        ->and($land->boundary_updated_at)->not->toBeNull()
        ->and($land->detail_geojson['features'])->toHaveCount(1)
        ->and($land->detail_geojson['features'][0]['properties']['type'])->toBe('water');

    expect(ActivityLog::where('subject_id', $land->id)->where('action', 'boundary_saved')->count())->toBe(1);
});

test('invalid boundary and coordinates are rejected without creating land', function () {
    $farmer = landMapUser('farmer');

    $bowtie = [
        'type' => 'Polygon',
        'coordinates' => [[
            [106.800, -6.200],
            [106.802, -6.202],
            [106.802, -6.200],
            [106.800, -6.202],
            [106.800, -6.200],
        ]],
    ];

    $this->actingAs($farmer)
        ->post(route('lands.store'), [
            'farmer_id' => $farmer->id,
            'name' => 'Lahan Tidak Valid',
            'area_hectares' => 1,
            'boundary_geojson' => json_encode($bowtie),
        ])
        ->assertSessionHasErrors('boundary_geojson');

    $outOfRange = landMapSquare();
    $outOfRange['coordinates'][0][0] = [200, -6.2];

    $this->actingAs($farmer)
        ->post(route('lands.store'), [
            'farmer_id' => $farmer->id,
            'name' => 'Lahan Luar Bumi',
            'area_hectares' => 1,
            'boundary_geojson' => json_encode($outOfRange),
        ])
        ->assertSessionHasErrors('boundary_geojson');

    expect(FarmerLand::count())->toBe(0);
});

test('boundary update recalculates area and records history', function () {
    $farmer = landMapUser('farmer');
    $land = landMapLand($farmer);

    $this->actingAs($farmer)
        ->put(route('lands.update', $land->id), [
            'name' => $land->name,
            'area_hectares' => 1.5,
            'boundary_geojson' => json_encode(landMapSquare()),
        ])
        ->assertRedirect(route('lands.index'));

    $land->refresh();
    $initialArea = (float) $land->calculated_area_sqm;

    expect($initialArea)->toBeGreaterThan(0);

    $this->actingAs($farmer)
        ->put(route('lands.update', $land->id), [
            'name' => $land->name,
            'area_hectares' => $land->area_hectares,
            'boundary_geojson' => json_encode(landMapSquare(106.8, -6.2, 0.002)),
        ])
        ->assertRedirect(route('lands.index'));

    $land->refresh();

    expect((float) $land->calculated_area_sqm)->toBeGreaterThan($initialArea * 3)
        ->and((float) $land->calculated_area_hectare)->toBeGreaterThan(4.5)
        ->and(ActivityLog::where('subject_id', $land->id)->where('action', 'boundary_updated')->count())->toBe(2);
});

test('boundary can be reset and calculated metadata cleared', function () {
    $farmer = landMapUser('farmer');
    $land = landMapLand($farmer, 'draft', [
        'boundary_geojson' => landMapSquare(),
        'centroid_latitude' => -6.2005,
        'centroid_longitude' => 106.8005,
        'calculated_area_sqm' => 12300,
        'calculated_area_hectare' => 1.23,
        'boundary_updated_at' => now(),
    ]);

    $this->actingAs($farmer)
        ->put(route('lands.update', $land->id), [
            'name' => $land->name,
            'area_hectares' => 1.1,
            'boundary_geojson' => null,
        ])
        ->assertRedirect(route('lands.index'));

    $land->refresh();

    expect($land->boundary_geojson)->toBeNull()
        ->and($land->calculated_area_sqm)->toBeNull()
        ->and($land->calculated_area_hectare)->toBeNull()
        ->and($land->centroid_latitude)->toBeNull()
        ->and($land->boundary_updated_at)->toBeNull()
        ->and((float) $land->area_hectares)->toBe(1.1);
});

test('farmer cannot update another farmers land', function () {
    $farmerA = landMapUser('farmer');
    $farmerB = landMapUser('farmer');
    $land = landMapLand($farmerA);

    $this->actingAs($farmerB)
        ->put(route('lands.update', $land->id), [
            'name' => 'Diambil alih',
            'area_hectares' => 2,
            'boundary_geojson' => json_encode(landMapSquare()),
        ])
        ->assertForbidden();

    expect($land->fresh()->name)->not->toBe('Diambil alih');
});

test('assigned collector can view land detail but unassigned collector cannot', function () {
    $farmer = landMapUser('farmer');
    $assigned = landMapUser('collector');
    $unassigned = landMapUser('collector');
    $land = landMapLand($farmer, 'submitted', [
        'boundary_geojson' => landMapSquare(),
        'centroid_latitude' => -6.2005,
        'centroid_longitude' => 106.8005,
        'calculated_area_sqm' => 12300,
        'calculated_area_hectare' => 1.23,
    ]);

    CollectorAssignment::create([
        'land_id' => $land->id,
        'collector_id' => $assigned->id,
        'assigned_by' => $assigned->id,
        'status' => 'assigned',
        'assigned_at' => now(),
    ]);

    $this->withoutVite();
    $this->actingAs($assigned)
        ->get(route('lands.show', $land->id))
        ->assertOk()
        ->assertSee($land->name);

    $this->actingAs($unassigned)
        ->get(route('lands.show', $land->id))
        ->assertForbidden();
});

test('collector verification form only lists assigned lands', function () {
    $farmer = landMapUser('farmer');
    $collector = landMapUser('collector');

    $assignedLand = landMapLand($farmer, 'submitted', ['name' => 'Lahan Tugas Collector']);
    $otherLand = landMapLand($farmer, 'submitted', ['name' => 'Lahan Bukan Tugas']);

    CollectorAssignment::create([
        'land_id' => $assignedLand->id,
        'collector_id' => $collector->id,
        'assigned_by' => $collector->id,
        'status' => 'assigned',
        'assigned_at' => now(),
    ]);

    $this->withoutVite();
    $response = $this->actingAs($collector)->get(route('verifications.create'));

    $response->assertOk()
        ->assertSee('Lahan Tugas Collector')
        ->assertDontSee('Lahan Bukan Tugas');

    expect($response->viewData('lands')->pluck('id')->all())->toBe([$assignedLand->id])
        ->and($otherLand->status)->toBe('submitted');
});

test('collector verification stores uploaded photos and transitions status', function () {
    Storage::fake('public');

    $farmer = landMapUser('farmer');
    $collector = landMapUser('collector');
    $land = landMapLand($farmer, 'submitted', [
        'boundary_geojson' => landMapSquare(),
        'calculated_area_hectare' => 1.23,
    ]);

    $assignment = CollectorAssignment::create([
        'land_id' => $land->id,
        'collector_id' => $collector->id,
        'assigned_by' => $collector->id,
        'status' => 'assigned',
        'assigned_at' => now(),
    ]);

    $this->actingAs($collector)
        ->post(route('verifications.store'), [
            'land_id' => $land->id,
            'action' => 'approve',
            'report' => 'Batas lahan sesuai dengan kondisi lapangan.',
            'checked_area' => 1.23,
            'verified_area' => 1.23,
            'photos' => [UploadedFile::fake()->image('lahan.jpg', 640, 480)],
        ])
        ->assertRedirect(route('verifications.index'));

    $land->refresh();
    $verification = LandVerification::where('land_id', $land->id)->firstOrFail();
    $media = Media::firstOrFail();

    expect($land->status)->toBe('verified')
        ->and($assignment->fresh()->status)->toBe('completed')
        ->and($verification->action)->toBe('approve')
        ->and($verification->photos)->toHaveCount(1)
        ->and($verification->photos[0])->toBe($media->path)
        ->and($media->path)->toStartWith('verifications/');

    Storage::disk('public')->assertExists($media->path);
});

test('collector cannot verify a land without an active assignment', function () {
    $farmer = landMapUser('farmer');
    $collector = landMapUser('collector');
    $land = landMapLand($farmer, 'submitted', [
        'boundary_geojson' => landMapSquare(),
        'calculated_area_hectare' => 1.23,
    ]);

    $this->actingAs($collector)
        ->post(route('verifications.store'), [
            'land_id' => $land->id,
            'action' => 'approve',
            'report' => 'Lahan ini tidak ditugaskan kepada collector.',
            'checked_area' => 1.23,
        ])
        ->assertForbidden();

    expect($land->fresh()->status)->toBe('submitted')
        ->and(LandVerification::where('land_id', $land->id)->count())->toBe(0);
});

test('land pages render with the map editor and status legend', function () {
    $farmer = landMapUser('farmer');
    $admin = landMapUser('super-admin');
    $land = landMapLand($farmer, 'draft', [
        'boundary_geojson' => landMapSquare(),
        'centroid_latitude' => -6.2005,
        'centroid_longitude' => 106.8005,
        'calculated_area_sqm' => 12300,
        'calculated_area_hectare' => 1.23,
    ]);

    $this->withoutVite();

    $this->actingAs($farmer)
        ->get(route('lands.index'))
        ->assertOk()
        ->assertSee('Peta Sebaran Lahan')
        ->assertSee('lands-overview-map', false);

    // Petani memakai form ringkas tanpa peta/polygon, luas, titik, dan foto.
    $this->actingAs($farmer)
        ->get(route('lands.create'))
        ->assertOk()
        ->assertSee('Data Lahan Saya')
        ->assertDontSee('Perkiraan Luas')
        ->assertSee('Simpan & Ajukan Verifikasi', false)
        ->assertDontSee('land-editor-map', false);

    $this->actingAs($farmer)
        ->get(route('lands.edit', $land->id))
        ->assertOk()
        ->assertSee($land->name)
        ->assertDontSee('land-editor-map', false);

    // Admin tetap memakai form lengkap dengan editor peta.
    $this->actingAs($admin)
        ->get(route('lands.create'))
        ->assertOk()
        ->assertSee('Peta Batas Lahan')
        ->assertSee('land-editor-map', false);
});

test('visualization status colors follow the requested legend', function () {
    expect(FarmerLand::MAP_COLORS)->toMatchArray([
        'draft' => '#FFC107',
        'submitted' => '#FFB300',
        'verified' => '#28A745',
        'rejected' => '#DC3545',
        'revision' => '#FD7E14',
    ]);

    $land = new FarmerLand(['status' => 'verified']);
    expect($land->map_color)->toBe('#28A745')
        ->and($land->status_label)->toBe('Terverifikasi');
});

test('land can only be deleted by its owner', function () {
    $owner = landMapUser('farmer');
    $other = landMapUser('farmer');
    $land = landMapLand($owner, 'draft', ['boundary_geojson' => landMapSquare()]);

    $this->actingAs($other)
        ->deleteJson(route('lands.destroy', $land->id))
        ->assertForbidden();

    expect($land->fresh())->not->toBeNull();

    $this->actingAs($owner)
        ->deleteJson(route('lands.destroy', $land->id))
        ->assertOk()
        ->assertJson(['success' => true]);

    expect(FarmerLand::withTrashed()->find($land->id)?->trashed())->toBeTrue();
});

test('admin create form targets the only available farmer', function () {
    $admin = landMapUser('super-admin');
    $farmer = landMapUser('farmer');

    $this->withoutVite();

    $this->actingAs($admin)
        ->get(route('lands.create'))
        ->assertOk()
        ->assertSee('id="farmer_id" value="' . $farmer->id . '"', false);
});

test('land detail page shows boundary activity history', function () {
    $farmer = landMapUser('farmer');

    $this->actingAs($farmer)->post(route('lands.store'), [
        'farmer_id' => $farmer->id,
        'name' => 'Lahan Riwayat',
        'area_hectares' => 1,
        'boundary_geojson' => json_encode(landMapSquare()),
    ])->assertRedirect(route('lands.index'));

    $land = FarmerLand::firstOrFail();

    $this->withoutVite();

    $this->actingAs($farmer)
        ->get(route('lands.show', $land->id))
        ->assertOk()
        ->assertSee('Riwayat Perubahan')
        ->assertSee("Batas lahan '{$land->name}' disimpan");
});
