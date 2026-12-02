<?php

namespace App\Repositories;

use App\Contracts\Repositories\OrganizationRepository as OrganizationRepositoryContract;
use App\Models\Organization;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrganizationRepository extends BaseRepository implements OrganizationRepositoryContract
{
    public function __construct(Organization $model)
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
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('legal_name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%');
                });
            })
            ->orderBy($field, $sortOrder)
            ->paginate($perPage);
    }
}
