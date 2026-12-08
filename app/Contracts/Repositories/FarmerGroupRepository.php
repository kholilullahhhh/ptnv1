<?php

namespace App\Contracts\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface FarmerGroupRepository extends Repository
{
    public function paginated(array $request): LengthAwarePaginator;

    /**
     * Kelompok aktif untuk pilihan (dropdown registrasi & form petani).
     */
    public function activeOptions();
}
