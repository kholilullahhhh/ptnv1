<?php

namespace App\Repositories;

use App\Contracts\Repositories\InventoryStockRepository as Contract;
use App\Models\InventoryStock;

class InventoryStockRepository extends BaseRepository implements Contract
{
    public function __construct(InventoryStock $model) { parent::__construct($model); }
}
