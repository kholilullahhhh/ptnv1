<?php

namespace App\Repositories;

use App\Contracts\Repositories\CoffeeVarietyRepository as CoffeeVarietyRepositoryContract;
use App\Models\CoffeeVariety;

class CoffeeVarietyRepository extends BaseRepository implements CoffeeVarietyRepositoryContract
{
    public function __construct(CoffeeVariety $model)
    {
        parent::__construct($model);
    }
}
