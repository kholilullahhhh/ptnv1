<?php

namespace App\Services;

use App\Models\CoffeeLot;
use App\Repositories\CoffeeLotRepository;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class LotService extends BaseService
{
    public function __construct(CoffeeLotRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    /**
     * Buat lot manual (konsolidasi/pengolahan mengisi asal lewat lot_lineages).
     */
    public function create(array $data)
    {
        $data['code'] = $data['code'] ?? $this->generateLotCode();
        $data['remaining_kg'] = $data['remaining_kg'] ?? $data['quantity_kg'];
        $data['status'] = $data['status'] ?? 'available';
        $data['owner_id'] = $data['owner_id'] ?? auth()->id();

        try {
            return parent::create($data);
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                abort(422, 'Kode lot sudah digunakan — coba lagi.');
            }

            throw $e;
        }
    }

    /**
     * Format kode: LOT-YYYYMMDD-XXX.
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
     * Ownership: pemilik lot atau admin.
     */
    public function assertOwner(CoffeeLot $lot): void
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin'], true)) {
            return;
        }

        if ($lot->owner_id !== $user->id) {
            abort(403, 'Anda hanya dapat mengelola lot milik Anda sendiri.');
        }
    }

    /**
     * Hak melihat detail lot. Koperasi (termasuk tugas gudang) boleh membaca
     * semua lot (read-only) untuk keperluan pemantauan stok.
     */
    public function authorizeView(CoffeeLot $lot): void
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin', 'cooperative'], true)) {
            return;
        }

        if ($lot->owner_id !== $user->id) {
            abort(403, 'Anda hanya dapat melihat lot milik Anda sendiri.');
        }
    }

    /**
     * Lot sesuai hak akses pengguna (owner atau admin melihat semua).
     */
    public function visibleLots()
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        $query = CoffeeLot::with(['owner', 'commodity', 'variety', 'grade']);

        if (! in_array($slug, ['super-admin', 'admin', 'cooperative'], true)) {
            $query->where('owner_id', $user->id);
        }

        return $query->latest()->get();
    }
}
