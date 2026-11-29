<?php

namespace App\Repositories;

use App\Contracts\Repositories\CollectorAssignmentRepository as CollectorAssignmentRepositoryContract;
use App\Models\CollectorAssignment;

class CollectorAssignmentRepository extends BaseRepository implements CollectorAssignmentRepositoryContract
{
    public function __construct(CollectorAssignment $model)
    {
        parent::__construct($model);
    }
}
