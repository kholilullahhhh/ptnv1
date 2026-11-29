<?php

namespace App\Repositories;

use App\Contracts\Repositories\LotLineageRepository as LotLineageRepositoryContract;
use App\Models\LotLineage;

class LotLineageRepository extends BaseRepository implements LotLineageRepositoryContract
{
    public function __construct(LotLineage $model)
    {
        parent::__construct($model);
    }
}
