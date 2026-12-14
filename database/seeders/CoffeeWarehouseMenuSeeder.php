<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Menu & grant aktor "Petugas Gudang" (gudang).
 *
 * Peran gudang: memantau stok fisik di gudang, pergerakan stok, lot,
 * panen masuk, dan hasil inspeksi kualitas. Stok tetap hanya berubah
 * melalui pergerakan sah (stock_movements), sehingga grant-nya read-only.
 *
 * Idempoten (updateOrInsert) — aman dijalankan berulang.
 */
class CoffeeWarehouseMenuSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Parent menu
        DB::table('menus')->updateOrInsert(
            ['slug' => 'warehouse'],
            [
                'parent_id' => null,
                'name' => 'Gudang',
                'icon' => 'ri-store-3-line',
                'path' => null,
                'order_no' => 6,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        $parentId = DB::table('menus')->where('slug', 'warehouse')->value('id');

        // 2. Child menu
        DB::table('menus')->updateOrInsert(
            ['slug' => 'warehouse.index'],
            [
                'parent_id' => $parentId,
                'name' => 'Stok Gudang',
                'icon' => 'ri-inbox-archive-line',
                'path' => 'warehouse',
                'order_no' => 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // 3. Grants
        $roleIds = DB::table('roles')->pluck('id', 'slug');
        $menuIds = DB::table('menus')->pluck('id', 'slug');

        $grant = function (string $roleSlug, string $menuSlug, bool $c, bool $r, bool $u, bool $d) use ($roleIds, $menuIds) {
            if (! $roleIds->has($roleSlug) || ! $menuIds->has($menuSlug)) {
                return;
            }

            DB::table('role_menu')->updateOrInsert(
                ['role_id' => $roleIds[$roleSlug], 'menu_id' => $menuIds[$menuSlug]],
                [
                    'can_create' => $c,
                    'can_read' => $r,
                    'can_update' => $u,
                    'can_delete' => $d,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        };

        $full = [true, true, true, true];
        $read = [false, true, false, false];

        // Admin mengelola modul gudang.
        foreach (['super-admin', 'admin'] as $roleSlug) {
            $grant($roleSlug, 'warehouse', ...$full);
            $grant($roleSlug, 'warehouse.index', ...$full);
        }

        // Gudang: dashboard + visibilitas menu induk.
        $grant('gudang', 'dashboard', ...$read);
        $grant('gudang', 'warehouse', ...$read);
        $grant('gudang', 'warehouse.index', ...$read);
        $grant('gudang', 'land-production', ...$read);
        $grant('gudang', 'trading', ...$read);

        // Gudang membaca data produksi & stok yang dibutuhkan untuk operasional.
        foreach (['lots.index', 'harvests.index', 'inspections.index', 'stock.index'] as $menuSlug) {
            $grant('gudang', $menuSlug, ...$read);
        }
    }
}
