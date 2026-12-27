<?php

namespace App\Contracts\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProductsRepository extends Repository
{
    public function paginated(array $request): LengthAwarePaginator;

    public function published(array $filters): LengthAwarePaginator;

    public function featured(int $limit = 4): Collection;

    public function activeCategories(): array;

    public function findActiveBySlug(string $slug);
}
