<?php

namespace App\Repositories;

use App\Contracts\Repositories\LandVerificationRepository as LandVerificationRepositoryContract;
use App\Models\LandVerification;

class LandVerificationRepository extends BaseRepository implements LandVerificationRepositoryContract
{
    public function __construct(LandVerification $model)
    {
        parent::__construct($model);
    }
}
