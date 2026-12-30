<?php

namespace App\Repositories;

use App\Contracts\Repositories\CalculatorComparisonRepository as CalculatorComparisonRepositoryContract;
use App\Models\CalculatorComparison;

class CalculatorComparisonRepository extends BaseRepository implements CalculatorComparisonRepositoryContract
{
    public function __construct(CalculatorComparison $model)
    {
        parent::__construct($model);
    }

    public function recent(int $limit = 10)
    {
        return $this->model->with('creator')->orderByDesc('created_at')->limit($limit)->get();
    }
}
