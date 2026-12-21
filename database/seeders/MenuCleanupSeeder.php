<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuCleanupSeeder extends Seeder
{
    /**
     * Rapikan urutan sidebar modul kopi + katalog produk.
     * Idempoten: aman dijalankan berulang.
     */
    public function run(): void
    {
        $now = now();

        $orders = [
            'dashboard' => 1,
            'master-data' => 2,
            'land-production' => 3,
            'pricing' => 4,
            'trading' => 5,
            'processing' => 6,
            'catalog' => 7,
            'warehouse' => 8,
            'reports.index' => 9,
            'activity-log.index' => 10,
            'user-management' => 11,
            'api-docs' => 12,
            'profile.index' => 98,
            'settings.index' => 99,
            'system.health' => 100,
        ];

        foreach ($orders as $slug => $order) {
            DB::table('menus')->where('slug', $slug)->update([
                'order_no' => $order,
                'updated_at' => $now,
            ]);
        }
    }
}
