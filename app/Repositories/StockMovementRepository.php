<?php

namespace App\Repositories;

use App\Contracts\Repositories\StockMovementRepository as Contract;
use App\Models\StockMovement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StockMovementRepository extends BaseRepository implements Contract
{
    public function __construct(StockMovement $model) { parent::__construct($model); }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'created_at';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        $query = $this->model
            ->with(['lot', 'fromOwner', 'toOwner', 'creator'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('movement_type', 'like', '%' . $search . '%')
                        ->orWhereHas('lot', function ($query) use ($search) {
                            $query->where('code', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('fromOwner', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('toOwner', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderBy($field, $sortOrder);

        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        // Admin dan Koperasi (tugas gudang) melihat seluruh pergerakan stok.
        if (! in_array($slug, ['super-admin', 'admin', 'cooperative'], true)) {
            $query->where(fn ($qq) => $qq->where('from_owner_id', $user->id)
                ->orWhere('to_owner_id', $user->id)
                ->orWhereHas('lot', fn ($l) => $l->where('owner_id', $user->id)));
        }

        return $query->paginate($perPage);
    }
}
