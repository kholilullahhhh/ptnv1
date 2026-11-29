<?php

namespace App\Repositories;

use App\Contracts\Repositories\CoffeeHarvestRepository as CoffeeHarvestRepositoryContract;
use App\Models\CoffeeHarvest;

class CoffeeHarvestRepository extends BaseRepository implements CoffeeHarvestRepositoryContract
{
    public function __construct(CoffeeHarvest $model)
    {
        parent::__construct($model);
    }
}
