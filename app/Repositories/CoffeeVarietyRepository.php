<?php

namespace App\Repositories;

use App\Contracts\Repositories\CoffeeVarietyRepository as CoffeeVarietyRepositoryContract;
use App\Models\CoffeeVariety;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CoffeeVarietyRepository extends BaseRepository implements CoffeeVarietyRepositoryContract
{
    public function __construct(CoffeeVariety $model)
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
            ->with('commodity')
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
