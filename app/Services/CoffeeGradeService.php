<?php

namespace App\Services;

use App\Repositories\CoffeeGradeRepository;

class CoffeeGradeService extends BaseService
{
    public function __construct(CoffeeGradeRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }
}
