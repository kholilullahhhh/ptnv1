<?php

namespace App\Services;

use App\Repositories\CoffeeCommodityRepository;

class CoffeeCommodityService extends BaseService
{
    public function __construct(CoffeeCommodityRepository $repository)
    {
        parent::__construct($repository);
    }
}
