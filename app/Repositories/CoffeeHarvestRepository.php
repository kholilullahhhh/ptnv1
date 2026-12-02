<?php

namespace App\Repositories;

use App\Contracts\Repositories\CoffeeHarvestRepository as CoffeeHarvestRepositoryContract;
use App\Models\CoffeeHarvest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CoffeeHarvestRepository extends BaseRepository implements CoffeeHarvestRepositoryContract
{
    public function __construct(CoffeeHarvest $model)
    {
        parent::__construct($model);
    }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'harvest_date';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        $query = $this->model
            ->with(['farmer', 'land', 'variety', 'lots'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('farmer', function ($query) use ($search) {
                        $query->where('name', 'like', '%' . $search . '%');
                    })->orWhereHas('land', function ($query) use ($search) {
                        $query->where('name', 'like', '%' . $search . '%');
                    })->orWhereHas('variety', function ($query) use ($search) {
                        $query->where('name', 'like', '%' . $search . '%');
                    })->orWhere('harvest_date', 'like', '%' . $search . '%');
                });
            })
            ->orderBy($field, $sortOrder);

        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if ($slug === 'farmer') {
            $query->where('farmer_id', $user->id);
        }

        return $query->paginate($perPage);
    }
}
