<?php

namespace Database\Seeders\Demo;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Bangun ulang tabel stok_gudang dari inventory_stocks untuk data demo.
 *
 * Migration backfill hanya berjalan saat stok sudah ada; pada database
 * fresh stok demo baru dibuat sesudahnya, jadi agregasi per
 * klon + petani + kelompok + lokasi ini dijalankan sebagai langkah terakhir
 * demo. Idempoten: tabel dikosongkan lalu diisi ulang dari sumber yang sama.
 */
class DemoStockGudangSeeder extends Seeder
{
    public function run(): void
    {
        if (! DB::getSchemaBuilder()->hasTable('stok_gudang') || DB::table('inventory_stocks')->count() === 0) {
            return;
        }

        $groups = DB::table('inventory_stocks')
            ->leftJoin('farmer_profiles', 'farmer_profiles.user_id', '=', 'inventory_stocks.owner_id')
            ->selectRaw('inventory_stocks.variety_id as id_klon')
            ->selectRaw('inventory_stocks.owner_id as id_petani')
            ->selectRaw('farmer_profiles.farmer_group_id as id_kelompok')
            ->selectRaw('COALESCE(inventory_stocks.location, ?) as lokasi', ['Gudang Utama'])
            ->selectRaw('SUM(inventory_stocks.quantity_kg) as qty')
            ->groupBy('inventory_stocks.variety_id', 'inventory_stocks.owner_id', 'farmer_profiles.farmer_group_id', 'inventory_stocks.location')
            ->get();

        $now = now();
        $rows = $groups->map(fn ($group) => [
            'id_klon' => $group->id_klon,
            'id_petani' => $group->id_petani,
            'id_kelompok' => $group->id_kelompok,
            'harga' => $this->hargaPerKlon((int) $group->id_klon),
            'qty' => $group->qty,
            'lokasi' => $group->lokasi,
            'satuan' => 'kg',
            'status' => 'tersedia',
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        DB::transaction(function () use ($rows) {
            DB::table('stok_gudang')->delete();
            if ($rows !== []) {
                DB::table('stok_gudang')->insert($rows);
            }
        });
    }

    private function hargaPerKlon(int $cloneId): float
    {
        $offer = DB::table('offers')
            ->where('variety_id', $cloneId)
            ->whereNotNull('unit_price')
            ->orderByDesc('id')
            ->first();

        if ($offer) {
            $price = (float) $offer->unit_price;

            return strtoupper((string) $offer->currency) === 'USD'
                ? $price * $this->latestUsdRate()
                : $price;
        }

        $global = DB::table('global_prices')
            ->where('status', 'active')
            ->orderByDesc('effective_date')
            ->orderByDesc('id')
            ->first();

        return $global ? (float) $global->price * $this->latestUsdRate() : 0.0;
    }

    private function latestUsdRate(): float
    {
        $rate = DB::table('exchange_rates')
            ->where('currency', 'USD')
            ->orderByDesc('rate_date')
            ->orderByDesc('id')
            ->value('rate');

        return $rate ? (float) $rate : 16000.0;
    }
}
