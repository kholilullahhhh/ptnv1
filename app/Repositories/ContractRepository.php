<?php

namespace App\Repositories;

use App\Contracts\Repositories\ContractRepository as Contract;
use App\Models\Contract as Model;

class ContractRepository extends BaseRepository implements Contract
{
    public function __construct(Model $model) { parent::__construct($model); }
}
