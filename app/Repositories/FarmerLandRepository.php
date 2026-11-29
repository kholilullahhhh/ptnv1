<?php

namespace App\Repositories;

use App\Contracts\Repositories\FarmerLandRepository as FarmerLandRepositoryContract;
use App\Models\FarmerLand;

class FarmerLandRepository extends BaseRepository implements FarmerLandRepositoryContract
{
    public function __construct(FarmerLand $model)
    {
        parent::__construct($model);
    }
}
