<?php

namespace App\Services;

use App\Repositories\PriceFormulaRepository;

class PriceFormulaService extends BaseService
{
    public function __construct(PriceFormulaRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }
}
