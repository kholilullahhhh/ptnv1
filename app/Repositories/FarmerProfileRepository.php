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
        $groupId = $request['farmer_group_id'] ?? null;

        $query = $this->model->with(['user', 'group.leader']);

        // Petani hanya melihat profil anggota kelompoknya sendiri.
        $user = auth()->user();
        if ($user && ($user->role->slug ?? '') === 'farmer') {
            $ownGroupId = FarmerProfile::where('user_id', $user->id)->value('farmer_group_id');
            $query->where(function ($query) use ($user, $ownGroupId) {
                $query->where('user_id', $user->id);
                if ($ownGroupId) {
                    $query->orWhere('farmer_group_id', $ownGroupId);
                }
            });
        }

        return $query
            ->when($groupId, fn ($query) => $query->where('farmer_group_id', $groupId))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('user', function ($query) use ($search) {
                        $query->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })->orWhere('nik', 'like', '%' . $search . '%')
                        ->orWhereHas('group', function ($query) use ($search) {
                            $query->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderBy($field, $sortOrder)
            ->paginate($perPage);
    }
}
