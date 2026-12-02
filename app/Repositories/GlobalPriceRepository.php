<?php

namespace App\Repositories;

use App\Contracts\Repositories\GlobalPriceRepository as GlobalPriceRepositoryContract;
use App\Models\GlobalPrice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GlobalPriceRepository extends BaseRepository implements GlobalPriceRepositoryContract
{
    public function __construct(GlobalPrice $model)
    {
        parent::__construct($model);
    }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'effective_date';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        return $this->model
            ->with(['commodity', 'variety', 'creator'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('source', 'like', '%' . $search . '%')
                        ->orWhere('currency', 'like', '%' . $search . '%')
                        ->orWhere('status', 'like', '%' . $search . '%')
                        ->orWhere('effective_date', 'like', '%' . $search . '%')
                        ->orWhereHas('commodity', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('variety', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderBy($field, $sortOrder)
            ->paginate($perPage);
    }
}
