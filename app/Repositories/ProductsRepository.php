<?php

namespace App\Repositories;

use App\Contracts\Repositories\ProductsRepository as ProductsRepositoryContract;
use App\Models\Products;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductsRepository extends BaseRepository implements ProductsRepositoryContract
{
    public function __construct(Products $model)
    {
        $this->model = $model;
    }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'id';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        return $this->model
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->orderBy($field, $sortOrder)
            ->paginate($perPage);
    }
}