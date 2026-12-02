<?php

namespace App\Repositories;

use App\Contracts\Repositories\PriceCalculationRepository as PriceCalculationRepositoryContract;
use App\Models\PriceCalculation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PriceCalculationRepository extends BaseRepository implements PriceCalculationRepositoryContract
{
    public function __construct(PriceCalculation $model)
    {
        parent::__construct($model);
    }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'calculated_at';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        return $this->model
            ->with(['formula', 'globalPrice', 'exchangeRate', 'lot', 'creator'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('currency', 'like', '%' . $search . '%')
                        ->orWhere('calculated_at', 'like', '%' . $search . '%')
                        ->orWhereHas('formula', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('globalPrice', function ($query) use ($search) {
                            $query->where('source', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('creator', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderBy($field, $sortOrder)
            ->paginate($perPage);
    }
}
