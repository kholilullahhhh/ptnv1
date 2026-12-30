<?php

namespace App\Repositories;

use App\Contracts\Repositories\CalculatorParameterRepository as CalculatorParameterRepositoryContract;
use App\Models\CalculatorParameter;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CalculatorParameterRepository extends BaseRepository implements CalculatorParameterRepositoryContract
{
    public function __construct(CalculatorParameter $model)
    {
        parent::__construct($model);
    }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(10, min(100, $perPage));

        return $this->model
            ->withCount('versions')
            ->when($request['category'] ?? null, fn ($q, $category) => $q->where('category', $category))
            ->when($request['status'] ?? null, function ($q, $status) {
                if ($status === 'active') {
                    $q->where('is_active', true);
                } elseif ($status === 'inactive') {
                    $q->where('is_active', false);
                }
            })
            ->when($request['search'] ?? null, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('code', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%')
                        ->orWhere('source', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('category')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function activeCollection(): Collection
    {
        return $this->model
            ->active()
            ->orderBy('category')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function forEngine(): Collection
    {
        return $this->model
            ->active()
            ->withMax('versions as latest_version', 'version')
            ->orderBy('category')
            ->orderBy('sort_order')
            ->get();
    }
}
