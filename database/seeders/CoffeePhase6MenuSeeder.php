<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoffeePhase6MenuSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('menus')->updateOrInsert(
            ['slug' => 'reports.index'],
            ['parent_id' => null, 'name' => 'Laporan', 'icon' => 'ri-bar-chart-2-line', 'path' => 'reports', 'order_no' => 10, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now]
        );

        $roleIds = DB::table('roles')->pluck('id', 'slug');
        $menuId = DB::table('menus')->where('slug', 'reports.index')->value('id');
        if (! $menuId) return;

        $grant = function (string $role, array $p) use ($roleIds, $menuId) {
            if (! $roleIds->has($role)) return;
            DB::table('role_menu')->updateOrInsert(['role_id' => $roleIds[$role], 'menu_id' => $menuId], [
                'can_create' => $p[0], 'can_read' => $p[1], 'can_update' => $p[2], 'can_delete' => $p[3], 'created_at' => now(), 'updated_at' => now(),
            ]);
        };

        foreach (['super-admin','admin','farmer','kelompok','collector','cooperative','exporter'] as $r) {
            $grant($r, [false, true, false, false]);
        }
    }
}
