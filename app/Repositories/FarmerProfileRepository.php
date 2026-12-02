<?php

namespace App\Repositories;

use App\Contracts\Repositories\FarmerProfileRepository as FarmerProfileRepositoryContract;
use App\Models\FarmerProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FarmerProfileRepository extends BaseRepository implements FarmerProfileRepositoryContract
{
    public function __construct(FarmerProfile $model)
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
            ->with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('user', function ($query) use ($search) {
                        $query->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })->orWhere('nik', 'like', '%' . $search . '%');
                });
            })
            ->orderBy($field, $sortOrder)
            ->paginate($perPage);
    }
}
