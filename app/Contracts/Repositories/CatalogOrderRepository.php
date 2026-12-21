<?php

namespace App\Contracts\Repositories;

use App\Models\CatalogOrder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CatalogOrderRepository extends Repository
{
    public function paginated(array $filters): LengthAwarePaginator;

    public function findByCode(string $code): ?CatalogOrder;

    public function stats(): array;
}
