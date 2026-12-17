<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Fokus komoditas Robusta: pindahkan seluruh data Arabica ke Robusta.
 *
 * Langkah:
 * 1. Hapus riwayat harga acuan + formula + kalkulasi Arabica (data simulasi)
 *    agar tidak ada deret harga ganda saat deret Robusta dibangun ulang.
 * 2. Pindahkan referensi varietas, grade, dan komoditas Arabica pada data
 *    lahan, panen, lot, penawaran, stok, kontrak, serta harga ke Robusta.
 * 3. Hapus baris master Arabica (komoditas, varietas, grade).
 *
 * Idempoten: bila Arabica sudah tidak ada, seeder tidak melakukan apa pun.
 */
class CoffeeRobustaOnlySeeder extends Seeder
{
    public function run(): void
    {
        $robusta = DB::table('coffee_commodities')->where('slug', 'robusta')->first();
        $arabica = DB::table('coffee_commodities')->where('slug', 'arabica')->first();

        if (! $robusta || ! $arabica) {
            return;
        }

        $robustaVarieties = DB::table('clones')
            ->where('commodity_id', $robusta->id)
            ->orderBy('id')
            ->pluck('id')
            ->values();

        $robustaGrades = DB::table('coffee_grades')
            ->where('commodity_id', $robusta->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('id')
            ->values();

        // Tanpa master Robusta yang lengkap, konversi tidak dapat dilakukan.
        if ($robustaVarieties->isEmpty() || $robustaGrades->isEmpty()) {
            return;
        }

        $arabicaVarieties = DB::table('clones')
            ->where('commodity_id', $arabica->id)
            ->orderBy('id')
            ->pluck('id')
            ->values();

        $arabicaGrades = DB::table('coffee_grades')
            ->where('commodity_id', $arabica->id)
            ->orderBy('id')
            ->pluck('id')
            ->values();

        // Peta round-robin agar variasi varietas/grade Robusta tetap terpakai.
        $varietyMap = [];
        foreach ($arabicaVarieties as $index => $id) {
            $varietyMap[(int) $id] = (int) $robustaVarieties[$index % $robustaVarieties->count()];
        }

        $gradeMap = [];
        foreach ($arabicaGrades as $index => $id) {
            $gradeMap[(int) $id] = (int) $robustaGrades[$index % $robustaGrades->count()];
        }

        DB::transaction(function () use ($arabica, $robusta, $varietyMap, $gradeMap) {
            // 1. Bersihkan riwayat harga Arabica (FK restrict: kalkulasi dulu).
            $arabicaFormulaIds = DB::table('price_formulas')->where('commodity_id', $arabica->id)->pluck('id');
            $arabicaPriceIds = DB::table('global_prices')->where('commodity_id', $arabica->id)->pluck('id');

            DB::table('price_calculations')
                ->where(function ($query) use ($arabica, $arabicaFormulaIds, $arabicaPriceIds) {
                    $query->where('commodity_id', $arabica->id);

                    if ($arabicaFormulaIds->isNotEmpty()) {
                        $query->orWhereIn('formula_id', $arabicaFormulaIds);
                    }

                    if ($arabicaPriceIds->isNotEmpty()) {
                        $query->orWhereIn('global_price_id', $arabicaPriceIds);
                    }
                })
                ->delete();

            DB::table('price_formulas')->where('commodity_id', $arabica->id)->delete();
            DB::table('global_prices')->where('commodity_id', $arabica->id)->delete();

            // 2. Pindahkan referensi varietas.
            foreach ($varietyMap as $from => $to) {
                foreach ([
                    'farmer_lands',
                    'coffee_harvests',
                    'coffee_lots',
                    'price_formulas',
                    'offers',
                    'inventory_stocks',
                ] as $table) {
                    DB::table($table)->where('variety_id', $from)->update([
                        'variety_id' => $to,
                        'updated_at' => now(),
                    ]);
                }
            }

            // 3. Pindahkan referensi grade.
            foreach ($gradeMap as $from => $to) {
                foreach ([
                    'coffee_lots',
                    'coffee_quality_inspections',
                    'price_formulas',
                    'price_calculations',
                    'offers',
                    'inventory_stocks',
                    'contracts',
                ] as $table) {
                    DB::table($table)->where('grade_id', $from)->update([
                        'grade_id' => $to,
                        'updated_at' => now(),
                    ]);
                }
            }

            // 4. Pindahkan referensi komoditas.
            foreach ([
                'coffee_lots',
                'price_formulas',
                'price_calculations',
                'offers',
                'inventory_stocks',
                'contracts',
            ] as $table) {
                DB::table($table)->where('commodity_id', $arabica->id)->update([
                    'commodity_id' => $robusta->id,
                    'updated_at' => now(),
                ]);
            }

            // 5. Hapus master Arabica.
            DB::table('clones')->where('commodity_id', $arabica->id)->delete();
            DB::table('coffee_grades')->where('commodity_id', $arabica->id)->delete();
            DB::table('coffee_commodities')->where('id', $arabica->id)->delete();
        });
    }
}
