<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CalculatorMenuSeeder extends Seeder
{
    /**
     * Menu & hak akses KALKULATOR PERDAGANGAN KOPI.
     * Idempoten (updateOrInsert) — aman dijalankan berulang.
     */
    public function run(): void
    {
        $now = now();

        // Parent menu
        DB::table('menus')->updateOrInsert(
            ['slug' => 'calculator'],
            [
                'parent_id' => null,
                'name' => 'Kalkulator Kopi',
                'icon' => 'ri-calculator-line',
                'path' => null,
                'order_no' => 9,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        $parentId = DB::table('menus')->where('slug', 'calculator')->value('id');

        $children = [
            ['slug' => 'calculator.dashboard', 'name' => 'Dashboard Kalkulator', 'path' => 'calculator', 'icon' => 'ri-dashboard-3-line', 'order_no' => 1],
            ['slug' => 'calculator.cultivation', 'name' => 'Biaya Budidaya', 'path' => 'calculator/biaya-budidaya', 'icon' => 'ri-plant-line', 'order_no' => 2],
            ['slug' => 'calculator.ceri-price', 'name' => 'Harga Ceri', 'path' => 'calculator/harga-ceri', 'icon' => 'ri-price-tag-3-line', 'order_no' => 3],
            ['slug' => 'calculator.production', 'name' => 'Produksi Green Bean', 'path' => 'calculator/produksi-green-bean', 'icon' => 'ri-seedling-line', 'order_no' => 4],
            ['slug' => 'calculator.hpp', 'name' => 'HPP & Harga Jual', 'path' => 'calculator/hpp-harga-jual', 'icon' => 'ri-money-dollar-circle-line', 'order_no' => 5],
            ['slug' => 'calculator.profit-bep', 'name' => 'Profit & BEP', 'path' => 'calculator/profit-bep', 'icon' => 'ri-line-chart-line', 'order_no' => 6],
            ['slug' => 'calculator.distribution', 'name' => 'Distribusi Nilai', 'path' => 'calculator/distribusi-nilai', 'icon' => 'ri-pie-chart-2-line', 'order_no' => 7],
            ['slug' => 'calculator.history', 'name' => 'Riwayat Simulasi', 'path' => 'calculator/riwayat', 'icon' => 'ri-history-line', 'order_no' => 8],
            ['slug' => 'calculator.parameters', 'name' => 'Pengaturan Parameter', 'path' => 'calculator/parameter', 'icon' => 'ri-settings-4-line', 'order_no' => 9],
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

        // Izin kapabilitas tersembunyi (tidak tampil di sidebar karena is_active=false).
        $capabilities = [
            ['slug' => 'calculator.cap.simulate', 'name' => 'Kalkulator: Buat Simulasi', 'icon' => 'ri-add-circle-line'],
            ['slug' => 'calculator.cap.edit-parameter', 'name' => 'Kalkulator: Ubah Parameter Skenario', 'icon' => 'ri-edit-2-line'],
            ['slug' => 'calculator.cap.delete-simulation', 'name' => 'Kalkulator: Hapus Simulasi', 'icon' => 'ri-delete-bin-line'],
            ['slug' => 'calculator.cap.manage-parameters', 'name' => 'Kalkulator: Kelola Parameter Master', 'icon' => 'ri-settings-3-line'],
            ['slug' => 'calculator.cap.view-all-history', 'name' => 'Kalkulator: Lihat Semua Riwayat', 'icon' => 'ri-eye-line'],
            ['slug' => 'calculator.cap.export', 'name' => 'Kalkulator: Ekspor Laporan', 'icon' => 'ri-download-2-line'],
            ['slug' => 'calculator.cap.use-in-offer', 'name' => 'Kalkulator: Gunakan Hasil di Penawaran', 'icon' => 'ri-file-transfer-line'],
        ];

        foreach ($capabilities as $idx => $cap) {
            DB::table('menus')->updateOrInsert(
                ['slug' => $cap['slug']],
                [
                    'parent_id' => null,
                    'name' => $cap['name'],
                    'icon' => $cap['icon'],
                    'path' => null,
                    'order_no' => 90 + $idx,
                    'is_active' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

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

        $visibleSlugs = array_column($children, 'slug');
        $full = [true, true, true, true];
        $read = [false, true, false, false];
        $cr = [true, true, false, false];
        $cru = [true, true, true, false];

        // Super admin & admin: akses penuh
        foreach (['super-admin', 'admin'] as $role) {
            $grant($role, 'calculator', ...$full);
            foreach ($visibleSlugs as $slug) {
                $grant($role, $slug, ...$full);
            }
            $grant($role, 'calculator.cap.simulate', ...$cr);
            $grant($role, 'calculator.cap.edit-parameter', ...$cru);
            $grant($role, 'calculator.cap.delete-simulation', true, true, true, true);
            $grant($role, 'calculator.cap.manage-parameters', true, true, true, true);
            $grant($role, 'calculator.cap.view-all-history', ...$read);
            $grant($role, 'calculator.cap.export', ...$read);
            $grant($role, 'calculator.cap.use-in-offer', ...$cr);
        }

        // Role internal/user: boleh simulasi, ubah, hapus milik sendiri, ekspor, pakai di penawaran
        foreach (['user'] as $role) {
            $grant($role, 'calculator', ...$read);
            foreach ($visibleSlugs as $slug) {
                $grant($role, $slug, ...$read);
            }
            $grant($role, 'calculator.cap.simulate', ...$cr);
            $grant($role, 'calculator.cap.edit-parameter', ...$cru);
            $grant($role, 'calculator.cap.delete-simulation', false, true, true, true);
            $grant($role, 'calculator.cap.export', ...$read);
            $grant($role, 'calculator.cap.use-in-offer', ...$cr);
        }

        // Prosesor & Koperasi: bisa lihat semua riwayat (benchmark), tidak kelola parameter master
        foreach (['prosesor', 'cooperative'] as $role) {
            $grant($role, 'calculator', ...$read);
            foreach ($visibleSlugs as $slug) {
                $grant($role, $slug, ...$read);
            }
            $grant($role, 'calculator.cap.simulate', ...$cr);
            $grant($role, 'calculator.cap.edit-parameter', ...$cru);
            $grant($role, 'calculator.cap.delete-simulation', false, true, true, true);
            $grant($role, 'calculator.cap.view-all-history', ...$read);
            $grant($role, 'calculator.cap.export', ...$read);
            $grant($role, 'calculator.cap.use-in-offer', ...$cr);
        }

        // Petani, Kelompok, Kolektor, Exporter, Buyer: simulasi & ekspor; hapus tidak diberikan
        foreach (['farmer', 'kelompok', 'collector', 'exporter', 'buyer'] as $role) {
            $grant($role, 'calculator', ...$read);
            foreach ($visibleSlugs as $slug) {
                $grant($role, $slug, ...$read);
            }
            $grant($role, 'calculator.cap.simulate', ...$cr);
            $grant($role, 'calculator.cap.edit-parameter', ...$cru);
            $grant($role, 'calculator.cap.export', ...$read);
            if (in_array($role, ['exporter', 'buyer', 'collector', 'kelompok'], true)) {
                $grant($role, 'calculator.cap.use-in-offer', ...$cr);
            }
        }

        // Visitor: tanpa akses
    }
}
