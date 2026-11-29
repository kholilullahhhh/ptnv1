<?php

namespace App\Repositories;

use App\Contracts\Repositories\StockMovementRepository as Contract;
use App\Models\StockMovement;

class StockMovementRepository extends BaseRepository implements Contract
{
    public function __construct(StockMovement $model) { parent::__construct($model); }
}
