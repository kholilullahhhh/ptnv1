<?php

namespace App\Repositories;

use App\Contracts\Repositories\CoffeeCommodityRepository as CoffeeCommodityRepositoryContract;
use App\Models\CoffeeCommodity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CoffeeCommodityRepository extends BaseRepository implements CoffeeCommodityRepositoryContract
{
    public function __construct(CoffeeCommodity $model)
    {
        parent::__construct($model);
    }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'id';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        return $this->model
            ->with(['varieties', 'grades'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('slug', 'like', '%' . $search . '%');
                });
            })
            ->orderBy($field, $sortOrder)
            ->paginate($perPage);
    }
}
