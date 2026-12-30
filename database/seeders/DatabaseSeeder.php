<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleAndMenuSeeder::class,
            CoffeeRolesSeeder::class,
            CoffeeMenuSeeder::class,
            CoffeeMasterSeeder::class,
            CoffeeRobustaOnlySeeder::class,
            CoffeePhase4MenuSeeder::class,
            CoffeePhase5MenuSeeder::class,
            CoffeePhase6MenuSeeder::class,
            CoffeeProsesorMenuSeeder::class,
            CoffeeWarehouseMenuSeeder::class,
            MenuCleanupSeeder::class,
            CatalogMenuSeeder::class,
            UserSeeder::class,
            SettingSeeder::class,
            ExtraMenuSeeder::class,
            CalculatorMenuSeeder::class,
            CalculatorParameterSeeder::class,
            \Database\Seeders\Demo\DemoDataSeeder::class,
        ]);
    }
}


