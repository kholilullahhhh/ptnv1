<?php

namespace App\Contracts\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrganizationRepository extends Repository
{
  public function paginated(array $request): LengthAwarePaginator;
}
