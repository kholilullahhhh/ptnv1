<?php

namespace App\Repositories;

use App\Contracts\Repositories\FarmerGroupRepository as FarmerGroupRepositoryContract;
use App\Models\FarmerGroup;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FarmerGroupRepository extends BaseRepository implements FarmerGroupRepositoryContract
{
    public function __construct(FarmerGroup $model)
    {
        parent::__construct($model);
    }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = (int) ($request['per_page'] ?? 15);
        $perPage = max(15, $perPage);
        $field = $request['sort_field'] ?? 'name';
        $sortOrder = $request['sort_order'] ?? 'asc';
        $search = $request['search'] ?? null;

        return $this->model
            ->with('leader')
            ->withCount('profiles')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('village', 'like', '%' . $search . '%')
                        ->orWhere('district', 'like', '%' . $search . '%')
                        ->orWhereHas('leader', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderBy($field, $sortOrder)
            ->paginate($perPage);
    }

    public function activeOptions()
    {
        return $this->model
            ->active()
            ->with('leader:id,name')
            ->withCount('profiles')
            ->orderBy('name')
            ->get(['id', 'name', 'village', 'district', 'leader_user_id']);
    }
}
