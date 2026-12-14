<?php

use App\Models\CoffeeCommodity;
use App\Models\CoffeeGrade;
use App\Models\CoffeeLot;
use App\Models\CoffeeVariety;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CoffeeMasterSeeder;
use Database\Seeders\CoffeeRobustaOnlySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('robusta-only seeder converts arabica reference data and is idempotent', function () {
    $this->seed(CoffeeMasterSeeder::class);

    $robusta = CoffeeCommodity::where('slug', 'robusta')->firstOrFail();
    $robustaVariety = CoffeeVariety::where('commodity_id', $robusta->id)->firstOrFail();
    $robustaGrade = CoffeeGrade::where('commodity_id', $robusta->id)->firstOrFail();

    $role = Role::firstOrCreate(['slug' => 'farmer'], ['name' => 'Farmer']);
    $farmer = User::factory()->create(['role_id' => $role->id]);

    $arabica = CoffeeCommodity::create(['name' => 'Arabica']);
    $arabicaVariety = CoffeeVariety::create(['commodity_id' => $arabica->id, 'name' => 'Gayo']);
    $arabicaGrade = CoffeeGrade::create([
        'commodity_id' => $arabica->id,
        'code' => 'A',
        'name' => 'Grade A',
        'min_score' => 80,
        'max_score' => 100,
        'sort_order' => 1,
    ]);

    $lot = CoffeeLot::create([
        'code' => 'LOT-ROBUSTA-ONLY-001',
        'owner_id' => $farmer->id,
        'variety_id' => $arabicaVariety->id,
        'commodity_id' => $arabica->id,
        'grade_id' => $arabicaGrade->id,
        'quantity_kg' => 100,
        'remaining_kg' => 100,
        'processing_method' => 'washed',
        'status' => 'available',
        'location' => 'Gudang Uji',
    ]);

    $this->seed(CoffeeRobustaOnlySeeder::class);
    $this->seed(CoffeeRobustaOnlySeeder::class); // idempotent rerun

    $lot->refresh();

    expect(CoffeeCommodity::where('slug', 'arabica')->exists())->toBeFalse()
        ->and(CoffeeCommodity::count())->toBe(1)
        ->and($lot->commodity_id)->toBe($robusta->id)
        ->and($lot->variety_id)->toBe($robustaVariety->id)
        ->and($lot->grade_id)->toBe($robustaGrade->id)
        ->and(CoffeeVariety::where('name', 'Gayo')->exists())->toBeFalse()
        ->and(CoffeeGrade::where('code', 'A')->exists())->toBeFalse();
});

test('coffee master seeder only seeds robusta', function () {
    $this->seed(CoffeeMasterSeeder::class);

    expect(CoffeeCommodity::pluck('slug')->all())->toBe(['robusta'])
        ->and(CoffeeVariety::pluck('klon')->sort()->values()->all())->toBe(['Kartika', 'Robusta Lokal'])
        ->and(CoffeeGrade::pluck('code')->all())->toBe(['G1', 'G2']);
});
