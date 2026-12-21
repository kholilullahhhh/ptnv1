<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Menu & grant aktor Prosesor (pengolahan kopi Robusta).
 *
 * Prosesor bertugas menjalankan Fine Robusta / Robusta 6.1, QC hasil
 * olahan, menyimpan stok hasil olahan, lalu menyerahkannya ke gudang Koperasi.
 * Koperasi mendapat akses baca untuk memantau hasil olahan yang masuk.
 *
 * Idempoten: aman dijalankan berulang.
 */
class CoffeeProsesorMenuSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('menus')->updateOrInsert(
            ['slug' => 'processing'],
            [
                'parent_id' => null,
                'name' => 'Pengolahan Kopi',
                'icon' => 'ri-flask-line',
                'path' => null,
                'order_no' => 6,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        $parentId = DB::table('menus')->where('slug', 'processing')->value('id');

        DB::table('menus')->updateOrInsert(
            ['slug' => 'processings.index'],
            [
                'parent_id' => $parentId,
                'name' => 'Proses Kopi',
                'icon' => 'ri-flask-line',
                'path' => 'processings',
                'order_no' => 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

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

        foreach (['super-admin', 'admin'] as $roleSlug) {
            $grant($roleSlug, 'processing', ...$full);
            $grant($roleSlug, 'processings.index', ...$full);
        }

        // Prosesor: akses penuh modul pengolahan, QC, dan stok hasil olahan.
        $grant('prosesor', 'dashboard', ...$read);
        $grant('prosesor', 'processing', ...$full);
        $grant('prosesor', 'processings.index', ...$full);
        $grant('prosesor', 'land-production', ...$read);
        $grant('prosesor', 'lots.index', ...$full);
        $grant('prosesor', 'harvests.index', ...$read);
        $grant('prosesor', 'inspections.index', ...$full);
        $grant('prosesor', 'pricing', ...$read);
        $grant('prosesor', 'prices.index', ...$read);
        $grant('prosesor', 'trading', ...$read);
        $grant('prosesor', 'stock.index', ...$read);

        // Koperasi dapat memantau hasil olahan prosesor (read-only di menu proses).
        $grant('cooperative', 'processing', ...$read);
        $grant('cooperative', 'processings.index', ...$read);
    }
}
