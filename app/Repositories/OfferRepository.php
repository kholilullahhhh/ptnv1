<?php

namespace App\Repositories;

use App\Contracts\Repositories\OfferRepository as Contract;
use App\Models\Offer;

class OfferRepository extends BaseRepository implements Contract
{
    public function __construct(Offer $model) { parent::__construct($model); }
}
