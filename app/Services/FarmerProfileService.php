<?php

namespace App\Services;

use App\Repositories\FarmerProfileRepository;

class FarmerProfileService extends BaseService
{
    public function __construct(FarmerProfileRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    /**
     * Profil dianggap lengkap bila kelompok, NIK, tanggal lahir, alamat, dan telepon terisi.
     */
    public function create(array $data)
    {
        $data['is_complete'] = $this->isComplete($data);

        return parent::create($data);
    }

    public function update(int $id, array $data)
    {
        $existing = $this->find($id);
        $merged = array_merge($existing->only(['farmer_group_id', 'nik', 'birth_date', 'address', 'phone']), $data);
        $data['is_complete'] = $this->isComplete($merged);

        return parent::update($id, $data);
    }

    private function isComplete(array $data): bool
    {
        foreach (['farmer_group_id', 'nik', 'birth_date', 'address', 'phone'] as $field) {
            if (empty($data[$field])) {
                return false;
            }
        }

        return true;
    }
}
