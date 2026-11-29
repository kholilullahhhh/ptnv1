<?php

namespace App\Repositories;

use App\Contracts\Repositories\GlobalPriceRepository as GlobalPriceRepositoryContract;
use App\Models\GlobalPrice;

class GlobalPriceRepository extends BaseRepository implements GlobalPriceRepositoryContract
{
    public function __construct(GlobalPrice $model)
    {
        parent::__construct($model);
    }
}
