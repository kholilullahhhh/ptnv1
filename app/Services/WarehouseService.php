<?php

namespace App\Services;

use App\Contracts\Repositories\InventoryStockRepository;
use App\Models\StockGudang;
use App\Models\WarehouseIntake;

/**
 * Operasional gudang: pemantauan stok fisik.
 *
 * Stok tidak pernah diubah dari sini — sesuai aturan bisnis, stok hanya
 * berubah lewat stock_movements (handover/accept offer) dalam transaksi.
 */
class WarehouseService
{
    public function __construct(
        protected InventoryStockRepository $repository
    ) {}

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    public function summary(): array
    {
        return $this->repository->summary();
    }

    public function byCommodity(): array
    {
        return $this->repository->byCommodity();
    }

    /**
     * Penerimaan hasil olahan prosesor ke gudang koperasi.
     */
    public function intakes(int $limit = 10)
    {
        return WarehouseIntake::with(['processing.processor', 'lot', 'cooperative', 'product'])
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Stok gudang agregat per klon + petani + kelompok (tabel stok_gudang).
     */
    public function stokGudang(array $request)
    {
        $search = $request['search'] ?? null;

        return StockGudang::with(['klon', 'petani', 'kelompok'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('lokasi', 'like', '%' . $search . '%')
                        ->orWhereHas('klon', fn ($q) => $q->where('klon', 'like', '%' . $search . '%'))
                        ->orWhereHas('petani', fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
                        ->orWhereHas('kelompok', fn ($q) => $q->where('name', 'like', '%' . $search . '%'));
                });
            })
            ->orderByDesc('qty')
            ->paginate(15, ['*'], 'stok_page');
    }
}
