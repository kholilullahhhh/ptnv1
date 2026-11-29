<?php

namespace App\Repositories;

use App\Contracts\Repositories\OrganizationRepository as OrganizationRepositoryContract;
use App\Models\Organization;

class OrganizationRepository extends BaseRepository implements OrganizationRepositoryContract
{
    public function __construct(Organization $model)
    {
        parent::__construct($model);
    }
}
