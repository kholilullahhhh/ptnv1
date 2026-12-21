<?php

namespace Database\Seeders\Demo;

use Database\Seeders\CatalogMenuSeeder;
use Database\Seeders\CoffeeMasterSeeder;
use Database\Seeders\CoffeeMenuSeeder;
use Database\Seeders\CoffeePhase4MenuSeeder;
use Database\Seeders\CoffeePhase5MenuSeeder;
use Database\Seeders\CoffeePhase6MenuSeeder;
use Database\Seeders\CoffeeProsesorMenuSeeder;
use Database\Seeders\CoffeeRobustaOnlySeeder;
use Database\Seeders\CoffeeRolesSeeder;
use Database\Seeders\CoffeeWarehouseMenuSeeder;
use Database\Seeders\MenuCleanupSeeder;
use Database\Seeders\RoleAndMenuSeeder;
use Database\Seeders\SettingSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure core reference data exists; idempotent seeders.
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
            CatalogMenuSeeder::class,
            MenuCleanupSeeder::class,
            SettingSeeder::class,
            UserSeeder::class,
        ]);

        $this->call([
            DemoUserSeeder::class,
            DemoOrganizationProfileSeeder::class,
            DemoCatalogProductSeeder::class,
            DemoLandSeeder::class,
            DemoHarvestLotSeeder::class,
            DemoQualityInspectionSeeder::class,
            DemoGlobalPriceSeeder::class,
            DemoTradingSeeder::class,
            DemoContractPaymentSeeder::class,
            DemoNotificationSeeder::class,
            DemoProcessingSeeder::class,
            DemoStockGudangSeeder::class,
        ]);
    }
}
