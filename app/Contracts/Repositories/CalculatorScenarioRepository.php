<?php

namespace App\Contracts\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CalculatorScenarioRepository extends Repository
{
    public function paginated(array $request, ?int $ownerId = null, bool $viewAll = false): LengthAwarePaginator;

    public function latestForUser(?int $ownerId, bool $viewAll = false, int $limit = 10);
}
