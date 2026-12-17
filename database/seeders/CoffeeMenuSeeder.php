<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoffeeMenuSeeder extends Seeder
{
    /**
     * Menu "Master Data" + grant permission untuk 6 role utama.
     * Idempoten — updateOrInsert, aman dijalankan berulang.
     *
     * Catatan: sidebar membutuhkan baris pivot role_menu.can_read,
     * jadi grant di bawah WAJIB ada agar menu muncul (termasuk super-admin).
     */
    public function run(): void
    {
        $now = now();

        // 1. Menu parent
        DB::table('menus')->updateOrInsert(
            ['slug' => 'master-data'],
            [
                'parent_id' => null,
                'name' => 'Master Data',
                'icon' => 'ri-database-2-line',
                'path' => null,
                'order_no' => 2,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        $parentId = DB::table('menus')->where('slug', 'master-data')->value('id');

        // 2. Menu anak
        $children = [
            ['slug' => 'organizations.index', 'name' => 'Organisasi', 'path' => 'organizations', 'icon' => 'ri-building-line', 'order_no' => 1],
            ['slug' => 'farmer-groups.index', 'name' => 'Kelompok Petani', 'path' => 'farmer-groups', 'icon' => 'ri-group-line', 'order_no' => 2],
            ['slug' => 'farmers.index', 'name' => 'Data Petani', 'path' => 'farmers', 'icon' => 'ri-plant-line', 'order_no' => 3],
            ['slug' => 'commodities.index', 'name' => 'Komoditas & Grade', 'path' => 'commodities', 'icon' => 'ri-seedling-line', 'order_no' => 4],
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

        // 3. Grant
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

        $allRoles = ['admin', 'farmer', 'kelompok', 'collector', 'cooperative', 'exporter', 'buyer'];
        $adminRoles = ['super-admin', 'admin'];
        $readerRoles = ['farmer', 'kelompok', 'cooperative', 'exporter'];

        // Dashboard (read) & Profil (full, self-service) untuk 6 role utama
        foreach ($allRoles as $roleSlug) {
            $grant($roleSlug, 'dashboard', ...$read);
            $grant($roleSlug, 'profile.index', ...$full);
        }

        // Master Data (parent)
        foreach ($adminRoles as $roleSlug) {
            $grant($roleSlug, 'master-data', ...$full);
        }
        foreach ($readerRoles as $roleSlug) {
            $grant($roleSlug, 'master-data', ...$read);
        }

        // Organisasi: admin only
        foreach ($adminRoles as $roleSlug) {
            $grant($roleSlug, 'organizations.index', ...$full);
        }

        // Data Petani: admin CRUD; kelompok & koperasi baca (daftar pemasok);
        // petani baca terbatas anggota kelompoknya sendiri (scoped di repository).
        foreach ($adminRoles as $roleSlug) {
            $grant($roleSlug, 'farmers.index', ...$full);
        }
        foreach (['kelompok', 'cooperative', 'farmer'] as $roleSlug) {
            $grant($roleSlug, 'farmers.index', ...$read);
        }

        // Kelompok Petani: admin CRUD; petani & mitra baca daftar kelompok
        foreach ($adminRoles as $roleSlug) {
            $grant($roleSlug, 'farmer-groups.index', ...$full);
        }
        foreach ($readerRoles as $roleSlug) {
            $grant($roleSlug, 'farmer-groups.index', ...$read);
        }

        // Komoditas & Grade: admin CRUD; petani, kelompok, koperasi, eksportir baca
        foreach ($adminRoles as $roleSlug) {
            $grant($roleSlug, 'commodities.index', ...$full);
        }
        foreach ($readerRoles as $roleSlug) {
            $grant($roleSlug, 'commodities.index', ...$read);
        }
    }
}
