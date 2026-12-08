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
            CoffeePhase4MenuSeeder::class,
            CoffeePhase5MenuSeeder::class,
            CoffeePhase6MenuSeeder::class,
            MenuCleanupSeeder::class,
            UserSeeder::class,
            CollectorSeeder::class,
            SettingSeeder::class,
            ExtraMenuSeeder::class,
        ]);
    }
}


