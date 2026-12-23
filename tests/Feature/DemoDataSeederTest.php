<?php

use Database\Seeders\CoffeeMasterSeeder;
use Database\Seeders\CoffeeMenuSeeder;
use Database\Seeders\CoffeePhase4MenuSeeder;
use Database\Seeders\CoffeePhase5MenuSeeder;
use Database\Seeders\CoffeePhase6MenuSeeder;
use Database\Seeders\CoffeeRolesSeeder;
use Database\Seeders\Demo\DemoDataSeeder;
use Database\Seeders\MenuCleanupSeeder;
use Database\Seeders\RoleAndMenuSeeder;
use Database\Seeders\SettingSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Offer;
use App\Models\Payment;
use App\Models\Contract;
use App\Models\FarmerGroup;
use App\Models\FarmerLand;
use App\Models\FarmerProfile;

uses(RefreshDatabase::class);

it('seeds demo data idempotently for all roles', function () {
    $this->seed([
        RoleAndMenuSeeder::class,
        CoffeeRolesSeeder::class,
        CoffeeMenuSeeder::class,
        CoffeeMasterSeeder::class,
        CoffeePhase4MenuSeeder::class,
        CoffeePhase5MenuSeeder::class,
        CoffeePhase6MenuSeeder::class,
        MenuCleanupSeeder::class,
        UserSeeder::class,
        SettingSeeder::class,
        DemoDataSeeder::class,
    ]);

    $this->seed([DemoDataSeeder::class]); // idempotent rerun

    expect(User::where('email', 'like', '%@coftrace.test')->count())->toBe(40);
    expect(User::where('email', 'superadmin@coftrace.test')->exists())->toBeTrue();
    expect(User::whereHas('role', fn ($q) => $q->where('slug', 'farmer'))->where('email', 'like', '%@coftrace.test')->count())->toBe(15);
    expect(User::whereHas('role', fn ($q) => $q->where('slug', 'buyer'))->where('email', 'like', '%@coftrace.test')->count())->toBe(3);
    expect(User::whereHas('role', fn ($q) => $q->where('slug', 'prosesor'))->where('email', 'like', '%@coftrace.test')->count())->toBe(2);
    expect(Offer::where('code', 'like', 'DEMO-OFR-%')->count())->toBeGreaterThanOrEqual(20);
    expect(Contract::where('code', 'like', 'DEMO-CTR-%')->count())->toBe(6);
    expect(Payment::where('code', 'like', 'DEMO-PAY-%')->count())->toBeGreaterThanOrEqual(8);

    // Setiap petani demo tergabung dalam satu kelompok yang punya ketua.
    expect(FarmerGroup::count())->toBe(3);
    expect(FarmerProfile::count())->toBe(15);
    expect(FarmerProfile::whereNull('farmer_group_id')->count())->toBe(0);

    foreach (FarmerGroup::all() as $group) {
        expect($group->leader_user_id)->not->toBeNull();
        expect($group->profiles()->count())->toBe(5);
        expect(FarmerProfile::where('user_id', $group->leader_user_id)->value('farmer_group_id'))
            ->toBe($group->id);
    }

    // Lahan demo terkonsentrasi di sentra Robusta Lampung, semua centroid
    // berada dalam wilayah Lampung, dan tidak ada dua titik berdekatan (< 5 km).
    $lands = FarmerLand::where('name', 'like', 'Lahan Demo %')->get();
    expect($lands)->toHaveCount(25);

    $provinces = $lands->map(function ($land) {
        $parts = array_map('trim', explode(',', (string) $land->address));

        return end($parts);
    })->unique()->values();
    expect($provinces->all())->toBe(['Lampung']);

    foreach ($lands as $land) {
        expect((float) $land->centroid_latitude)->toBeBetween(-6.0, -3.7)
            ->and((float) $land->centroid_longitude)->toBeBetween(103.5, 106.2);
    }

    $points = $lands->map(fn ($l) => [(float) $l->centroid_latitude, (float) $l->centroid_longitude])->all();
    $minDistanceKm = PHP_FLOAT_MAX;
    for ($i = 0; $i < count($points); $i++) {
        for ($j = $i + 1; $j < count($points); $j++) {
            $dLat = ($points[$i][0] - $points[$j][0]) * 111.0;
            $dLon = ($points[$i][1] - $points[$j][1]) * 111.0 * cos(deg2rad($points[$i][0]));
            $minDistanceKm = min($minDistanceKm, hypot($dLat, $dLon));
        }
    }
    expect($minDistanceKm)->toBeGreaterThan(5.0);

    // Setiap lahan demo memiliki ketinggian (mdpl) sesuai wilayahnya.
    expect($lands->whereNull('altitude_mdpl'))->toBeEmpty()
        ->and((float) $lands->max('altitude_mdpl'))->toBeGreaterThan(500.0)
        ->and((float) $lands->min('altitude_mdpl'))->toBeLessThan(200.0);
});
