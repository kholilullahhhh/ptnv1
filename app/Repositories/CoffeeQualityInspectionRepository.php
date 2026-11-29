<?php

namespace App\Repositories;

use App\Contracts\Repositories\CoffeeQualityInspectionRepository as CoffeeQualityInspectionRepositoryContract;
use App\Models\CoffeeQualityInspection;

class CoffeeQualityInspectionRepository extends BaseRepository implements CoffeeQualityInspectionRepositoryContract
{
    public function __construct(CoffeeQualityInspection $model)
    {
        parent::__construct($model);
    }
}
