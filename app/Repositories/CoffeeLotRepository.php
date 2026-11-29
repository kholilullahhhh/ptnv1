<?php

namespace App\Repositories;

use App\Contracts\Repositories\CoffeeLotRepository as CoffeeLotRepositoryContract;
use App\Models\CoffeeLot;

class CoffeeLotRepository extends BaseRepository implements CoffeeLotRepositoryContract
{
    public function __construct(CoffeeLot $model)
    {
        parent::__construct($model);
    }
}
