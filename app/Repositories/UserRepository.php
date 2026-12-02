<?php

namespace App\Repositories;

use App\Contracts\Repositories\UserRepository as UserRepositoryContract;
use App\Models\User;

class UserRepository extends BaseRepository implements UserRepositoryContract
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function paginated(array $request)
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
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->orderBy($field, $sortOrder)
            ->paginate($perPage);
    }
}
