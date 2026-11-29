<?php

namespace App\Repositories;

use App\Contracts\Repositories\ExchangeRateRepository as ExchangeRateRepositoryContract;
use App\Models\ExchangeRate;

class ExchangeRateRepository extends BaseRepository implements ExchangeRateRepositoryContract
{
    public function __construct(ExchangeRate $model)
    {
        parent::__construct($model);
    }
}
