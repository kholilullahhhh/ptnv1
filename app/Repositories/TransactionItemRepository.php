<?php

namespace App\Repositories;

use App\Contracts\Repositories\TransactionItemRepository as Contract;
use App\Models\TransactionItem;

class TransactionItemRepository extends BaseRepository implements Contract
{
    public function __construct(TransactionItem $model) { parent::__construct($model); }
}
