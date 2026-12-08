<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoffeePhase4MenuSeeder extends Seeder
{
    /**
     * Menu & grant Phase 4: Lahan/Produksi/Inspeksi + Harga Acuan.
     * Idempoten (updateOrInsert) — aman dijalankan berulang.
     *
     * Slug menu = acuan middleware check.permission:{slug}.
     * Sidebar hanya menampilkan menu yang punya role_menu.can_read.
     */
    public function run(): void
    {
        $now = now();

        // 1. Parent menu
        $parents = [
            ['slug' => 'land-production', 'name' => 'Lahan & Produksi', 'icon' => 'ri-landscape-line', 'order_no' => 7],
            ['slug' => 'pricing', 'name' => 'Harga Acuan', 'icon' => 'ri-line-chart-line', 'order_no' => 8],
        ];

        foreach ($parents as $parent) {
            DB::table('menus')->updateOrInsert(
                ['slug' => $parent['slug']],
                [
                    'parent_id' => null,
                    'name' => $parent['name'],
                    'icon' => $parent['icon'],
                    'path' => null,
                    'order_no' => $parent['order_no'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $parentIds = DB::table('menus')->whereIn('slug', ['land-production', 'pricing'])->pluck('id', 'slug');

        // 2. Child menu
        $children = [
            ['slug' => 'lands.index', 'parent' => 'land-production', 'name' => 'Lahan Petani', 'path' => 'lands', 'icon' => 'ri-map-pin-2-line', 'order_no' => 1],
            ['slug' => 'assignments.index', 'parent' => 'land-production', 'name' => 'Penugasan Collector', 'path' => 'assignments', 'icon' => 'ri-user-received-2-line', 'order_no' => 2],
            ['slug' => 'verifications.index', 'parent' => 'land-production', 'name' => 'Verifikasi Lahan', 'path' => 'verifications', 'icon' => 'ri-shield-check-line', 'order_no' => 3],
            ['slug' => 'harvests.index', 'parent' => 'land-production', 'name' => 'Panen & Lot', 'path' => 'harvests', 'icon' => 'ri-seedling-line', 'order_no' => 4],
            ['slug' => 'lots.index', 'parent' => 'land-production', 'name' => 'Stok Lot', 'path' => 'lots', 'icon' => 'ri-archive-2-line', 'order_no' => 5],
            ['slug' => 'inspections.index', 'parent' => 'land-production', 'name' => 'Inspeksi Kualitas', 'path' => 'inspections', 'icon' => 'ri-microscope-line', 'order_no' => 6],
            ['slug' => 'prices.index', 'parent' => 'pricing', 'name' => 'Harga Global', 'path' => 'prices', 'icon' => 'ri-global-line', 'order_no' => 1],
            ['slug' => 'rates.index', 'parent' => 'pricing', 'name' => 'Kurs', 'path' => 'rates', 'icon' => 'ri-exchange-dollar-line', 'order_no' => 2],
            ['slug' => 'formulas.index', 'parent' => 'pricing', 'name' => 'Formula Harga', 'path' => 'formulas', 'icon' => 'ri-functions', 'order_no' => 3],
        ];

        foreach ($children as $child) {
            DB::table('menus')->updateOrInsert(
                ['slug' => $child['slug']],
                [
                    'parent_id' => $parentIds[$child['parent']] ?? null,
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

        // 3. Grants (mengacu SYSTEM_DESIGN.md §5)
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
        $cr = [true, true, false, false];
        $cru = [true, true, true, false];

        $adminRoles = ['super-admin', 'admin'];

        // Parent visibility
        foreach ($adminRoles as $r) {
            $grant($r, 'land-production', ...$full);
            $grant($r, 'pricing', ...$full);
        }
        foreach (['farmer', 'kelompok', 'collector', 'cooperative'] as $r) {
            $grant($r, 'land-production', ...$read);
        }
        foreach (['farmer', 'kelompok', 'cooperative', 'exporter', 'buyer'] as $r) {
            $grant($r, 'pricing', ...$read);
        }

        // lands.index — admin CRUD, farmer CRUD own, kelompok R, collector R assigned+verify, cooperative R verified
        foreach ($adminRoles as $r) {
            $grant($r, 'lands.index', ...$full);
        }
        $grant('farmer', 'lands.index', ...$full); // own-scoped in controller
        $grant('kelompok', 'lands.index', ...$read);
        $grant('collector', 'lands.index', false, true, true, false); // read + verify (update)
        $grant('cooperative', 'lands.index', ...$read);

        // assignments.index — admin CRUD, collector R own
        foreach ($adminRoles as $r) {
            $grant($r, 'assignments.index', ...$full);
        }
        $grant('collector', 'assignments.index', false, true, true, false); // read + start

        // verifications.index — admin R, farmer R own, collector CRUD assigned
        foreach ($adminRoles as $r) {
            $grant($r, 'verifications.index', ...$read);
        }
        $grant('farmer', 'verifications.index', ...$read);
        $grant('collector', 'verifications.index', true, true, true, true); // assigned-scoped

        // harvests.index — admin R, farmer CRUD own, kelompok R, cooperative R
        foreach ($adminRoles as $r) {
            $grant($r, 'harvests.index', ...$read);
        }
        $grant('farmer', 'harvests.index', ...$full); // own-scoped
        $grant('kelompok', 'harvests.index', ...$read);
        $grant('cooperative', 'harvests.index', ...$read);

        // lots.index — admin R, farmer R own, kelompok CRUD, cooperative CRUD
        foreach ($adminRoles as $r) {
            $grant($r, 'lots.index', ...$read);
        }
        $grant('farmer', 'lots.index', ...$read);
        $grant('kelompok', 'lots.index', ...$full);
        $grant('cooperative', 'lots.index', ...$full);

        // inspections.index — admin R, farmer R own lot, kelompok CR, cooperative CR
        foreach ($adminRoles as $r) {
            $grant($r, 'inspections.index', ...$read);
        }
        $grant('farmer', 'inspections.index', ...$read); // own lot
        $grant('kelompok', 'inspections.index', ...$cr);
        $grant('cooperative', 'inspections.index', ...$cr);

        // prices.index / rates.index / formulas.index — admin CRUD, others R (exporter R on prices)
        foreach (['prices.index', 'rates.index', 'formulas.index'] as $menuSlug) {
            foreach ($adminRoles as $r) {
                $grant($r, $menuSlug, ...$full);
            }
        }
        foreach (['farmer', 'kelompok', 'cooperative', 'exporter', 'buyer'] as $r) {
            $grant($r, 'prices.index', ...$read);
        }
        foreach (['farmer', 'kelompok', 'cooperative'] as $r) {
            $grant($r, 'rates.index', ...$read);
            $grant($r, 'formulas.index', ...$read);
        }
    }
}
