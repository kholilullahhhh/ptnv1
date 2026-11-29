<?php

namespace App\Repositories;

use App\Contracts\Repositories\CollectorReportRepository as CollectorReportRepositoryContract;
use App\Models\CollectorReport;

class CollectorReportRepository extends BaseRepository implements CollectorReportRepositoryContract
{
    public function __construct(CollectorReport $model)
    {
        parent::__construct($model);
    }
}
