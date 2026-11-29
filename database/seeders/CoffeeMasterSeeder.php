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
     */
    public function run(): void
    {
        $now = now();

        $commodities = [
            ['name' => 'Arabica', 'description' => 'Kopi arabika — profil asam, aroma kompleks, nilai ekspor tinggi.'],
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
            'arabica' => ['Gayo', 'Typica', 'Bourbon', 'Sidikalang'],
            'robusta' => ['Kartika', 'Robusta Lokal'],
        ];

        foreach ($varieties as $commoditySlug => $names) {
            foreach ($names as $name) {
                DB::table('coffee_varieties')->updateOrInsert(
                    ['commodity_id' => $commodityIds[$commoditySlug], 'slug' => Str::slug($name)],
                    [
                        'name' => $name,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }

        $grades = [
            'arabica' => [
                ['code' => 'A', 'name' => 'Grade A', 'min_score' => 80, 'max_score' => 100, 'sort_order' => 1],
                ['code' => 'AB', 'name' => 'Grade AB', 'min_score' => 75, 'max_score' => 80, 'sort_order' => 2],
                ['code' => 'PB', 'name' => 'Peaberry (PB)', 'min_score' => 75, 'max_score' => 100, 'sort_order' => 3],
            ],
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
