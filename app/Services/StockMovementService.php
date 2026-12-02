<?php

namespace App\Services;

use App\Repositories\StockMovementRepository;

class StockMovementService extends BaseService
{
    public function __construct(StockMovementRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }
}
