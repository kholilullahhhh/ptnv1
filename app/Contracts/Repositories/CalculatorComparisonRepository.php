<?php

namespace App\Contracts\Repositories;

interface CalculatorComparisonRepository extends Repository
{
    public function recent(int $limit = 10);
}
