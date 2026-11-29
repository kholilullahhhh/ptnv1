<?php

namespace App\Services;

use App\Repositories\CoffeeGradeRepository;

class CoffeeGradeService extends BaseService
{
    public function __construct(CoffeeGradeRepository $repository)
    {
        parent::__construct($repository);
    }
}
