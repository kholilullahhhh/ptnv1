<?php

namespace App\Repositories;

use App\Contracts\Repositories\PriceCalculationRepository as PriceCalculationRepositoryContract;
use App\Models\PriceCalculation;

class PriceCalculationRepository extends BaseRepository implements PriceCalculationRepositoryContract
{
    public function __construct(PriceCalculation $model)
    {
        parent::__construct($model);
    }
}
