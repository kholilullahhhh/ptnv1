<?php

namespace App\Repositories;

use App\Contracts\Repositories\PriceFormulaRepository as PriceFormulaRepositoryContract;
use App\Models\PriceFormula;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PriceFormulaRepository extends BaseRepository implements PriceFormulaRepositoryContract
{
    public function __construct(PriceFormula $model)
    {
        parent::__construct($model);
    }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'created_at';
        $sortOrder = $request['sort_order'] ?? 'desc';
        $search = $request['search'] ?? null;

        return $this->model
            ->with(['commodity', 'variety', 'grade'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('target_currency', 'like', '%' . $search . '%')
                        ->orWhereHas('commodity', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('variety', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('grade', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderBy($field, $sortOrder)
            ->paginate($perPage);
    }
}
