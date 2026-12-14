<?php

namespace App\Repositories;

use App\Contracts\Repositories\InventoryStockRepository as Contract;
use App\Models\InventoryStock;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class InventoryStockRepository extends BaseRepository implements Contract
{
    public function __construct(InventoryStock $model)
    {
        parent::__construct($model);
    }

    /**
     * Stok fisik per lot untuk halaman gudang.
     * Gudang melihat seluruh stok (lintas pemilik), bukan hanya miliknya.
     */
    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $search = $request['search'] ?? null;

        return $this->model
            ->with(['owner', 'lot', 'commodity', 'variety', 'grade'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('location', 'like', '%' . $search . '%')
                        ->orWhereHas('lot', function ($query) use ($search) {
                            $query->where('code', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('owner', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('commodity', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('variety', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderByRaw("COALESCE(location, '') asc")
            ->orderByDesc('quantity_kg')
            ->paginate($perPage);
    }

    /**
     * Ringkasan stok untuk kartu dashboard/header gudang.
     */
    public function summary(): array
    {
        $totals = $this->model
            ->selectRaw('COALESCE(SUM(quantity_kg), 0) as total_kg')
            ->selectRaw('COALESCE(SUM(reserved_kg), 0) as reserved_kg')
            ->selectRaw('COUNT(*) as stock_rows')
            ->selectRaw('COUNT(DISTINCT lot_id) as lot_count')
            ->selectRaw('COUNT(DISTINCT location) as location_count')
            ->first();

        $total = (float) ($totals->total_kg ?? 0);
        $reserved = (float) ($totals->reserved_kg ?? 0);

        return [
            'total_kg' => $total,
            'reserved_kg' => $reserved,
            'available_kg' => max(0, $total - $reserved),
            'lot_count' => (int) ($totals->lot_count ?? 0),
            'location_count' => (int) ($totals->location_count ?? 0),
            'stock_rows' => (int) ($totals->stock_rows ?? 0),
        ];
    }

    /**
     * Sebaran stok per komoditas (untuk ringkasan gudang).
     *
     * @return array<int, array{label: string, total: float, reserved: float}>
     */
    public function byCommodity(): array
    {
        return DB::table('inventory_stocks')
            ->join('coffee_commodities', 'coffee_commodities.id', '=', 'inventory_stocks.commodity_id')
            ->selectRaw('coffee_commodities.name as label')
            ->selectRaw('COALESCE(SUM(inventory_stocks.quantity_kg), 0) as total')
            ->selectRaw('COALESCE(SUM(inventory_stocks.reserved_kg), 0) as reserved')
            ->groupBy('coffee_commodities.name')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'label' => $row->label,
                'total' => (float) $row->total,
                'reserved' => (float) $row->reserved,
            ])
            ->all();
    }
}
