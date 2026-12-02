<?php

namespace App\Contracts\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface FarmerProfileRepository extends Repository
{
  public function paginated(array $request): LengthAwarePaginator;
}
