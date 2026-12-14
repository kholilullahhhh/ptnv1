<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CoffeeMasterSeeder extends Seeder
{
    /**
     * Data referensi komoditas kopi (bukan data transaksi).
     * Idempoten — updateOrInsert, aman dijalankan berulang.
     *
     * Sistem difokuskan pada kopi Robusta: hanya Robusta beserta
     * varietas dan grade-nya yang di-seed.
     */
    public function run(): void
    {
        $now = now();

        $commodities = [
            ['name' => 'Robusta', 'description' => 'Kopi robusta — kafein lebih tinggi, tubuh kuat, tahan penyakit.'],
        ];

        $commodityIds = [];
        foreach ($commodities as $commodity) {
            $slug = Str::slug($commodity['name']);
            DB::table('coffee_commodities')->updateOrInsert(
                ['slug' => $slug],
                [
                    'name' => $commodity['name'],
                    'description' => $commodity['description'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            $commodityIds[$slug] = DB::table('coffee_commodities')->where('slug', $slug)->value('id');
        }

        $varieties = [
            'robusta' => ['Kartika', 'Robusta Lokal'],
        ];

        foreach ($varieties as $commoditySlug => $names) {
            foreach ($names as $name) {
                DB::table('clones')->updateOrInsert(
                    ['commodity_id' => $commodityIds[$commoditySlug], 'slug' => Str::slug($name)],
                    [
                        'klon' => $name,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }

        $grades = [
            'robusta' => [
                ['code' => 'G1', 'name' => 'Grade 1', 'min_score' => 70, 'max_score' => 100, 'sort_order' => 1],
                ['code' => 'G2', 'name' => 'Grade 2', 'min_score' => 60, 'max_score' => 70, 'sort_order' => 2],
            ],
        ];

        foreach ($grades as $commoditySlug => $items) {
            foreach ($items as $grade) {
                DB::table('coffee_grades')->updateOrInsert(
                    ['commodity_id' => $commodityIds[$commoditySlug], 'code' => $grade['code']],
                    [
                        'name' => $grade['name'],
                        'min_score' => $grade['min_score'],
                        'max_score' => $grade['max_score'],
                        'sort_order' => $grade['sort_order'],
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}
