<?php

namespace App\Repositories;

use App\Contracts\Repositories\CoffeeCommodityRepository as CoffeeCommodityRepositoryContract;
use App\Models\CoffeeCommodity;

class CoffeeCommodityRepository extends BaseRepository implements CoffeeCommodityRepositoryContract
{
    public function __construct(CoffeeCommodity $model)
    {
        parent::__construct($model);
    }
}
