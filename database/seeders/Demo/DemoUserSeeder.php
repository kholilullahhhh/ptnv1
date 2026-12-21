<?php

namespace Database\Seeders\Demo;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public const PASSWORD = 'Demo@12345';
    public const DOMAIN = '@coftrace.test';

    public function run(): void
    {
        $roleIds = Role::pluck('id', 'slug');

        $users = [
            ['name' => 'Super Admin COFTRACE', 'email' => 'superadmin@coftrace.test', 'role' => 'super-admin'],
            ['name' => 'Admin COFTRACE', 'email' => 'admin@coftrace.test', 'role' => 'admin'],
        ];

        for ($i = 1; $i <= 15; $i++) {
            $n = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $users[] = ['name' => "Petani Demo {$n}", 'email' => "farmer{$n}@coftrace.test", 'role' => 'farmer'];
        }
        for ($i = 1; $i <= 5; $i++) {
            $n = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $users[] = ['name' => "Kelompok Demo {$n}", 'email' => "kelompok{$n}@coftrace.test", 'role' => 'kelompok'];
        }
        for ($i = 1; $i <= 5; $i++) {
            $n = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $users[] = ['name' => "Collector Demo {$n}", 'email' => "collector{$n}@coftrace.test", 'role' => 'collector'];
        }
        for ($i = 1; $i <= 2; $i++) {
            $n = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $users[] = ['name' => "Prosesor Demo {$n}", 'email' => "prosesor{$n}@coftrace.test", 'role' => 'prosesor'];
        }
        for ($i = 1; $i <= 3; $i++) {
            $n = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $users[] = ['name' => "Koperasi Demo {$n}", 'email' => "cooperative{$n}@coftrace.test", 'role' => 'cooperative'];
        }
        for ($i = 1; $i <= 5; $i++) {
            $n = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $users[] = ['name' => "Eksportir Demo {$n}", 'email' => "exporter{$n}@coftrace.test", 'role' => 'exporter'];
        }
        for ($i = 1; $i <= 3; $i++) {
            $n = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $users[] = ['name' => "Pembeli Demo {$n}", 'email' => "buyer{$n}@coftrace.test", 'role' => 'buyer'];
        }

        // Bersihkan akun demo lama ber-role gudang (tugasnya sudah digabung ke Koperasi).
        User::where('email', 'like', 'gudang%@' . ltrim(self::DOMAIN, '@'))->delete();

        foreach ($users as $u) {
            $roleId = $roleIds[$u['role']] ?? null;
            if (! $roleId) {
                continue;
            }
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => self::PASSWORD,
                    'role_id' => $roleId,
                    'email_verified_at' => now(),
                ]
            );
        }
    }

    public static function usersByRole(string $role)
    {
        $roleId = Role::where('slug', $role)->value('id');
        return User::where('role_id', $roleId)->where('email', 'like', '%' . self::DOMAIN)->orderBy('email')->get();
    }
}
