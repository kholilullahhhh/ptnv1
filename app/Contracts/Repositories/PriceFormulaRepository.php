<?php

namespace App\Contracts\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PriceFormulaRepository extends Repository
{
  public function paginated(array $request): LengthAwarePaginator;
}
