<?php

namespace App\Repositories;

use App\Contracts\Repositories\PaymentRepository as Contract;
use App\Models\Payment;

class PaymentRepository extends BaseRepository implements Contract
{
    public function __construct(Payment $model) { parent::__construct($model); }
}
