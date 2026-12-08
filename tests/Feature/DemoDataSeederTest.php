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

    expect(User::where('email', 'like', '%@coftrace.test')->count())->toBe(38);
    expect(User::where('email', 'superadmin@coftrace.test')->exists())->toBeTrue();
    expect(User::whereHas('role', fn ($q) => $q->where('slug', 'farmer'))->where('email', 'like', '%@coftrace.test')->count())->toBe(15);
    expect(User::whereHas('role', fn ($q) => $q->where('slug', 'buyer'))->where('email', 'like', '%@coftrace.test')->count())->toBe(3);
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
});
