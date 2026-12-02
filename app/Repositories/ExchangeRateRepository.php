<?php

namespace App\Repositories;

use App\Contracts\Repositories\ExchangeRateRepository as ExchangeRateRepositoryContract;
use App\Models\ExchangeRate;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ExchangeRateRepository extends BaseRepository implements ExchangeRateRepositoryContract
{
    public function __construct(ExchangeRate $model)
    {
        parent::__construct($model);
    }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'rate_date';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        return $this->model
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('currency', 'like', '%' . $search . '%')
                        ->orWhere('source', 'like', '%' . $search . '%')
                        ->orWhere('rate_date', 'like', '%' . $search . '%');
                });
            })
            ->orderBy($field, $sortOrder)
            ->orderBy('currency')
            ->paginate($perPage);
    }
}
