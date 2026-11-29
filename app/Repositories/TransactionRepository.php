<?php

namespace App\Repositories;

use App\Contracts\Repositories\TransactionRepository as Contract;
use App\Models\Transaction;

class TransactionRepository extends BaseRepository implements Contract
{
    public function __construct(Transaction $model) { parent::__construct($model); }
}
