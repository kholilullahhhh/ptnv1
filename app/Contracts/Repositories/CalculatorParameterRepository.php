<?php

namespace App\Contracts\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CalculatorParameterRepository extends Repository
{
    public function paginated(array $request): LengthAwarePaginator;

    public function activeCollection(): Collection;

    public function forEngine(): Collection;
}
