<?php

namespace App\Services;

use App\Models\CoffeeHarvest;
use App\Models\CoffeeLot;
use App\Repositories\CoffeeHarvestRepository;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Panen → otomatis membuat lot dengan kode unik (W2 awal).
 */
class HarvestService extends BaseService
{
    public function __construct(CoffeeHarvestRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    /**
     * Catat panen + buat lot tersedia, dalam satu transaksi.
     */
    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $harvest = parent::create($data);

            $land = $harvest->land;
            $variety = $harvest->variety;

            $lot = CoffeeLot::create([
                'code' => $this->generateLotCode(),
                'harvest_id' => $harvest->id,
                'owner_id' => $harvest->farmer_id,
                'variety_id' => $harvest->variety_id,
                'grade_id' => null,
                'commodity_id' => $variety->commodity_id,
                'quantity_kg' => $harvest->quantity_kg,
                'remaining_kg' => $harvest->quantity_kg,
                'processing_method' => 'washed',
                'status' => 'available',
                'origin_land_id' => $harvest->land_id,
                'location' => $land->name,
            ]);

            $harvest->logCustomActivity(
                'harvested',
                "Panen {$harvest->quantity_kg} kg menciptakan lot '{$lot->code}'"
            );

            return $harvest;
        });
    }

    public function update(int $id, array $data)
    {
        $harvest = $this->find($id);

        // Panen dengan lot sudah terlanjur dibuat tidak boleh diubah kuantitasnya
        unset($data['quantity_kg']);

        return parent::update($id, $data);
    }

    public function delete(int $id)
    {
        $harvest = $this->find($id);

        abort_if(
            $harvest->lots()->exists(),
            403,
            'Panen sudah memiliki lot — hapus lot terlebih dahulu.'
        );

        return parent::delete($id);
    }

    /**
     * Format kode: LOT-YYYYMMDD-XXX (XXX urut harian).
     */
    public function generateLotCode(): string
    {
        $prefix = 'LOT-' . now()->format('Ymd') . '-';

        $count = CoffeeLot::withTrashed()
            ->where('code', 'like', $prefix . '%')
            ->count();

        return $prefix . str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
    }

    /**
     * Ownership check untuk harvest.
     */
    public function assertOwner(CoffeeHarvest $harvest): void
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin'], true)) {
            return;
        }

        if ($harvest->farmer_id !== $user->id) {
            abort(403, 'Anda hanya dapat mengelola panen milik Anda sendiri.');
        }
    }
}
