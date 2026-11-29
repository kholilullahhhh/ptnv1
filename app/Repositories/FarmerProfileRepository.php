<?php

namespace App\Repositories;

use App\Contracts\Repositories\FarmerProfileRepository as FarmerProfileRepositoryContract;
use App\Models\FarmerProfile;

class FarmerProfileRepository extends BaseRepository implements FarmerProfileRepositoryContract
{
    public function __construct(FarmerProfile $model)
    {
        parent::__construct($model);
    }
}
