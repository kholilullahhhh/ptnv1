<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('coffee_varieties', 'clones');

        Schema::table('clones', function (Blueprint $table) {
            $table->renameColumn('name', 'klon');
        });

        Schema::create('stok_gudang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_klon')->constrained('clones')->restrictOnDelete();
            $table->foreignId('id_petani')->constrained('users')->restrictOnDelete();
            $table->foreignId('id_kelompok')->nullable()->constrained('farmer_groups')->nullOnDelete();
            $table->decimal('harga', 18, 2)->default(0);
            $table->decimal('qty', 12, 2)->default(0);
            $table->string('lokasi')->nullable();
            $table->string('satuan', 20)->default('kg');
            $table->string('status', 30)->default('tersedia');
            $table->timestamps();

            $table->index(['id_klon', 'id_petani']);
            $table->index(['id_petani', 'id_kelompok']);
        });

        $this->backfillStokGudang();
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_gudang');

        Schema::table('clones', function (Blueprint $table) {
            $table->renameColumn('klon', 'name');
        });

        Schema::rename('clones', 'coffee_varieties');
    }

    /**
     * Isi stok_gudang dari inventory_stocks: agregat per klon + petani +
     * kelompok (dari profil petani). Harga diambil dari penawaran terakhir
     * per klon; bila tidak ada, dari harga acuan global terakhir (USD→IDR).
     */
    private function backfillStokGudang(): void
    {
        if (! DB::getSchemaBuilder()->hasTable('inventory_stocks') || DB::table('inventory_stocks')->count() === 0) {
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

        foreach ($groups as $group) {
            DB::table('stok_gudang')->insert([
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
            ]);
        }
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
};
