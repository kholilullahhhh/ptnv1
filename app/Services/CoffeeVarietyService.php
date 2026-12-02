<?php

namespace App\Services;

use App\Repositories\CoffeeVarietyRepository;

class CoffeeVarietyService extends BaseService
{
    public function __construct(CoffeeVarietyRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }
}
