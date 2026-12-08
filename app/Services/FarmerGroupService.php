<?php

namespace App\Services;

use App\Models\FarmerGroup;
use App\Models\FarmerProfile;
use App\Repositories\FarmerGroupRepository;

class FarmerGroupService extends BaseService
{
    public function __construct(FarmerGroupRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    public function activeOptions()
    {
        return $this->repository->activeOptions();
    }

    public function create(array $data)
    {
        $data['status'] = $data['status'] ?? 'active';

        $group = parent::create($data);
        $this->syncLeaderProfile($group);

        return $group;
    }

    public function update(int $id, array $data)
    {
        $group = parent::update($id, $data);
        $this->syncLeaderProfile($group);

        return $group;
    }

    /**
     * Ketua kelompok otomatis menjadi anggota kelompoknya.
     */
    private function syncLeaderProfile(FarmerGroup $group): void
    {
        if (! $group->leader_user_id) {
            return;
        }

        $profile = FarmerProfile::withTrashed()->firstOrNew(['user_id' => $group->leader_user_id]);
        $profile->farmer_group_id = $group->id;
        $profile->joined_at = $profile->joined_at ?? now()->toDateString();
        $profile->deleted_at = null;
        $profile->save();
    }
}
