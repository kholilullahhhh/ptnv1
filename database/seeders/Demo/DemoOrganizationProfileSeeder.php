<?php

namespace Database\Seeders\Demo;

use App\Models\FarmerGroup;
use App\Models\FarmerProfile;
use App\Models\Organization;
use Illuminate\Database\Seeder;

class DemoOrganizationProfileSeeder extends Seeder
{
    /**
     * Satu kelompok demo berisi 5 petani dan dipimpin petani pertama di rombongan.
     */
    private const GROUP_SIZE = 5;

    public function run(): void
    {
        $farmers = DemoUserSeeder::usersByRole('farmer');

        // 1. Profil petani
        foreach ($farmers as $i => $user) {
            $n = $i + 1;
            FarmerProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nik' => '3276DEMO' . str_pad((string) $n, 8, '0', STR_PAD_LEFT),
                    'birth_date' => now()->subYears(25 + ($n % 20))->subDays($n * 17)->toDateString(),
                    'address' => 'Desa Kopi Demo ' . $n . ', Kabupaten Tanggamus, Lampung',
                    'phone' => '0812000' . str_pad((string) $n, 4, '0', STR_PAD_LEFT),
                    'bank_account' => 'BCA-DEMO-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT),
                    'is_complete' => $n % 5 !== 0,
                ]
            );
        }

        // 2. Kelompok petani + ketua, lalu tautkan seluruh petani demo
        // Sentra Robusta Lampung (Tanggamus, Way Kanan, Lampung Barat).
        $groupConfigs = [
            ['name' => 'Kelompok Tani Robusta Sejahtera', 'village' => 'Desa Kopi Demo 1', 'district' => 'Kabupaten Tanggamus, Lampung'],
            ['name' => 'Kelompok Tani Way Kanan Makmur', 'village' => 'Desa Kopi Demo 6', 'district' => 'Kabupaten Way Kanan, Lampung'],
            ['name' => 'Kelompok Tani Lampung Barat Raya', 'village' => 'Desa Kopi Demo 11', 'district' => 'Kabupaten Lampung Barat, Lampung'],
        ];

        foreach ($groupConfigs as $groupIndex => $config) {
            $leader = $farmers[$groupIndex * self::GROUP_SIZE] ?? null;

            if (! $leader) {
                continue;
            }

            // Hindari bentrok unique leader_user_id bila seeder dijalankan ulang.
            FarmerGroup::where('leader_user_id', $leader->id)
                ->where('name', '!=', $config['name'])
                ->update(['leader_user_id' => null]);

            $group = FarmerGroup::updateOrCreate(
                ['name' => $config['name']],
                [
                    'leader_user_id' => $leader->id,
                    'village' => $config['village'],
                    'district' => $config['district'],
                    'address' => $config['village'] . ', ' . $config['district'],
                    'phone' => '0813000' . str_pad((string) ($groupIndex + 1), 4, '0', STR_PAD_LEFT),
                    'founded_at' => now()->subYears(3 + $groupIndex)->toDateString(),
                    'status' => 'active',
                ]
            );

            $members = $farmers->slice($groupIndex * self::GROUP_SIZE, self::GROUP_SIZE);

            foreach ($members as $member) {
                FarmerProfile::where('user_id', $member->id)->update([
                    'farmer_group_id' => $group->id,
                    'joined_at' => $member->created_at?->toDateString() ?? now()->toDateString(),
                ]);
            }
        }

        // Bersihkan kelompok penampung yang dibuat migration bila sudah kosong.
        FarmerGroup::where('notes', 'like', 'Dibuat otomatis%')
            ->whereDoesntHave('profiles')
            ->forceDelete();

        // 3. Organisasi dagang (kelompok/koperasi/eksportir)
        $orgConfigs = [
            ['role' => 'kelompok', 'type' => 'kelompok', 'prefix' => 'Kelompok'],
            ['role' => 'prosesor', 'type' => 'prosesor', 'prefix' => 'Prosesor'],
            ['role' => 'cooperative', 'type' => 'cooperative', 'prefix' => 'Koperasi'],
            ['role' => 'exporter', 'type' => 'exporter', 'prefix' => 'Eksportir'],
        ];

        foreach ($orgConfigs as $cfg) {
            $users = DemoUserSeeder::usersByRole($cfg['role']);
            foreach ($users as $i => $user) {
                $n = $i + 1;
                Organization::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'type' => $cfg['type'],
                        'name' => $cfg['prefix'] . ' Demo ' . str_pad((string) $n, 2, '0', STR_PAD_LEFT),
                        'legal_name' => $cfg['prefix'] . ' Demo Legal ' . str_pad((string) $n, 2, '0', STR_PAD_LEFT),
                        'email' => $user->email,
                        'phone' => '0823000' . str_pad((string) ($n + ($cfg['type'] === 'exporter' ? 50 : 0)), 4, '0', STR_PAD_LEFT),
                        'address' => 'Jl. Perdagangan Kopi Demo No. ' . $n . ', Bandar Lampung, Lampung',
                        'npwp' => '99.000.' . str_pad((string) $n, 3, '0', STR_PAD_LEFT) . '.0-000.000',
                        'status' => 'active',
                    ]
                );
            }
        }
    }
}
