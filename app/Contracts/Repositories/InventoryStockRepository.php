<?php

namespace App\Contracts\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface InventoryStockRepository extends Repository
{
    public function paginated(array $request): LengthAwarePaginator;

    public function summary(): array;
}
