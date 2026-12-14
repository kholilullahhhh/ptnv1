<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuCleanupSeeder extends Seeder
{
    /**
     * Rapikan urutan sidebar dan sembunyikan menu katalog produk.
     * Idempoten: aman dijalankan berulang.
     */
    public function run(): void
    {
        $now = now();

        // Hapus menu katalog produk dari sidebar (menu + grants).
        $productMenuId = DB::table('menus')->where('slug', 'products.index')->value('id');
        if ($productMenuId) {
            DB::table('role_menu')->where('menu_id', $productMenuId)->delete();
            DB::table('menus')->where('id', $productMenuId)->delete();
        }

        $orders = [
            'dashboard' => 1,
            'master-data' => 2,
            'land-production' => 3,
            'pricing' => 4,
            'trading' => 5,
            'warehouse' => 6,
            'reports.index' => 7,
            'activity-log.index' => 8,
            'user-management' => 9,
            'api-docs' => 10,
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
