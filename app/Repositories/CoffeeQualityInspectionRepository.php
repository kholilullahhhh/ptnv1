<?php

namespace App\Repositories;

use App\Contracts\Repositories\CoffeeQualityInspectionRepository as CoffeeQualityInspectionRepositoryContract;
use App\Models\CoffeeQualityInspection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CoffeeQualityInspectionRepository extends BaseRepository implements CoffeeQualityInspectionRepositoryContract
{
    public function __construct(CoffeeQualityInspection $model)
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

        $query = $this->model
            ->with(['lot.owner', 'inspector', 'grade'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('id', 'like', '%' . $search . '%')
                        ->orWhereHas('lot', function ($query) use ($search) {
                            $query->where('code', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('inspector', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('grade', function ($query) use ($search) {
                            $query->where('code', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderBy($field, $sortOrder);

        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (! in_array($slug, ['super-admin', 'admin', 'collector', 'cooperative'], true)) {
            $query->whereHas('lot', fn ($q) => $q->where('owner_id', $user->id));
        }

        return $query->paginate($perPage);
    }
}
