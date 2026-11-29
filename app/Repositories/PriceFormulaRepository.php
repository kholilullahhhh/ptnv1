<?php

namespace App\Repositories;

use App\Contracts\Repositories\PriceFormulaRepository as PriceFormulaRepositoryContract;
use App\Models\PriceFormula;

class PriceFormulaRepository extends BaseRepository implements PriceFormulaRepositoryContract
{
    public function __construct(PriceFormula $model)
    {
        parent::__construct($model);
    }
}
