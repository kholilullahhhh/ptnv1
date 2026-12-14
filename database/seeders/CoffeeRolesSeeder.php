<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoffeeRolesSeeder extends Seeder
{
    /**
     * Role utama sistem perdagangan kopi.
     * Role 'admin' & 'super-admin' sudah dibuat RoleAndMenuSeeder.
     * Idempoten — aman dijalankan berulang.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Farmer', 'slug' => 'farmer'],
            ['name' => 'Kelompok', 'slug' => 'kelompok'],
            ['name' => 'Collector', 'slug' => 'collector'],
            ['name' => 'Petugas Gudang', 'slug' => 'gudang'],
            ['name' => 'Cooperative', 'slug' => 'cooperative'],
            ['name' => 'Exporter', 'slug' => 'exporter'],
            ['name' => 'Pembeli', 'slug' => 'buyer'],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['slug' => $role['slug']],
                [
                    'name' => $role['name'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
