<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Menu "Katalog Produk" di admin panel: produk + pesanan pelanggan.
 * Idempoten: aman dijalankan berulang.
 */
class CatalogMenuSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('menus')->updateOrInsert(
            ['slug' => 'catalog'],
            [
                'parent_id' => null,
                'name' => 'Katalog Produk',
                'icon' => 'ri-store-2-line',
                'path' => null,
                'order_no' => 7,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        $parentId = DB::table('menus')->where('slug', 'catalog')->value('id');

        $children = [
            ['slug' => 'products.index', 'name' => 'Produk', 'path' => 'products', 'icon' => 'ri-price-tag-3-line', 'order_no' => 1],
            ['slug' => 'catalog-orders.index', 'name' => 'Pesanan', 'path' => 'catalog-orders', 'icon' => 'ri-shopping-bag-3-line', 'order_no' => 2],
        ];

        foreach ($children as $child) {
            DB::table('menus')->updateOrInsert(
                ['slug' => $child['slug']],
                [
                    'parent_id' => $parentId,
                    'name' => $child['name'],
                    'icon' => $child['icon'],
                    'path' => $child['path'],
                    'order_no' => $child['order_no'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $roleIds = DB::table('roles')->pluck('id', 'slug');
        $menuIds = DB::table('menus')->pluck('id', 'slug');

        foreach (['super-admin', 'admin'] as $roleSlug) {
            if (! $roleIds->has($roleSlug)) {
                continue;
            }

            foreach (['catalog', 'products.index', 'catalog-orders.index'] as $menuSlug) {
                if (! $menuIds->has($menuSlug)) {
                    continue;
                }

                DB::table('role_menu')->updateOrInsert(
                    ['role_id' => $roleIds[$roleSlug], 'menu_id' => $menuIds[$menuSlug]],
                    [
                        'can_create' => true,
                        'can_read' => true,
                        'can_update' => true,
                        'can_delete' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }

        // Visitor tetap dapat melihat katalog produk (read-only) seperti sebelumnya.
        if ($roleIds->has('visitor')) {
            foreach (['catalog', 'products.index'] as $menuSlug) {
                if (! $menuIds->has($menuSlug)) {
                    continue;
                }

                DB::table('role_menu')->updateOrInsert(
                    ['role_id' => $roleIds['visitor'], 'menu_id' => $menuIds[$menuSlug]],
                    [
                        'can_create' => false,
                        'can_read' => true,
                        'can_update' => false,
                        'can_delete' => false,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}
