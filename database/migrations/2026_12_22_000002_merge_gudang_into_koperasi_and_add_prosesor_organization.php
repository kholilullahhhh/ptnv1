<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan aktor Prosesor pada tipe organisasi serta menggabungkan
 * tugas aktor Gudang (role gudang) ke Koperasi (role cooperative).
 *
 * Pada database yang sudah berjalan, user dengan role gudang dipindahkan
 * menjadi cooperative dan seluruh grant role_menu-nya digabungkan ke
 * cooperative sebelum role gudang dihapus.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE organizations MODIFY type ENUM('kelompok','cooperative','exporter','prosesor') NOT NULL");
        }

        if (! Schema::hasTable('roles') || ! Schema::hasTable('users') || ! Schema::hasTable('role_menu')) {
            return;
        }

        $gudang = DB::table('roles')->where('slug', 'gudang')->first();
        $cooperative = DB::table('roles')->where('slug', 'cooperative')->first();

        if (! $gudang) {
            return;
        }

        // Pastikan role cooperative ada agar user gudang tidak kehilangan akses.
        if (! $cooperative) {
            $cooperativeId = DB::table('roles')->insertGetId([
                'name' => 'Koperasi',
                'slug' => 'cooperative',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $cooperativeId = $cooperative->id;
        }

        DB::table('users')->where('role_id', $gudang->id)->update([
            'role_id' => $cooperativeId,
            'updated_at' => now(),
        ]);

        $gudangGrants = DB::table('role_menu')->where('role_id', $gudang->id)->get();
        foreach ($gudangGrants as $grant) {
            $existing = DB::table('role_menu')
                ->where('role_id', $cooperativeId)
                ->where('menu_id', $grant->menu_id)
                ->first();

            if ($existing) {
                DB::table('role_menu')
                    ->where('id', $existing->id)
                    ->update([
                        'can_create' => (bool) $existing->can_create || (bool) $grant->can_create,
                        'can_read' => (bool) $existing->can_read || (bool) $grant->can_read,
                        'can_update' => (bool) $existing->can_update || (bool) $grant->can_update,
                        'can_delete' => (bool) $existing->can_delete || (bool) $grant->can_delete,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('role_menu')->insert([
                    'role_id' => $cooperativeId,
                    'menu_id' => $grant->menu_id,
                    'can_create' => (bool) $grant->can_create,
                    'can_read' => (bool) $grant->can_read,
                    'can_update' => (bool) $grant->can_update,
                    'can_delete' => (bool) $grant->can_delete,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        DB::table('role_menu')->where('role_id', $gudang->id)->delete();
        DB::table('roles')->where('id', $gudang->id)->delete();
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::table('organizations')->where('type', 'prosesor')->update(['type' => 'cooperative']);
            DB::statement("ALTER TABLE organizations MODIFY type ENUM('kelompok','cooperative','exporter') NOT NULL");
        }
    }
};
