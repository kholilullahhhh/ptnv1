<?php

namespace App\Services;

use App\Repositories\ProductsRepository;

class ProductsService extends BaseService
{
    public function __construct(ProductsRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    public function catalog(array $filters)
    {
        return $this->repository->published($filters);
    }

    public function featured(int $limit = 4)
    {
        return $this->repository->featured($limit);
    }

    public function categories(): array
    {
        return $this->repository->activeCategories();
    }

    public function findActiveBySlug(string $slug)
    {
        return $this->repository->findActiveBySlug($slug);
    }
}
