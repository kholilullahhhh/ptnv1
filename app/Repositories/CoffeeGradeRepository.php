<?php

namespace App\Repositories;

use App\Contracts\Repositories\CoffeeGradeRepository as CoffeeGradeRepositoryContract;
use App\Models\CoffeeGrade;

class CoffeeGradeRepository extends BaseRepository implements CoffeeGradeRepositoryContract
{
    public function __construct(CoffeeGrade $model)
    {
        parent::__construct($model);
    }
}
