<?php

namespace App\Http\Requests;

use App\Models\CatalogOrder;
use Illuminate\Validation\Rule;

class CatalogOrderRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_keys(CatalogOrder::STATUS_LABELS))],
            'payment_status' => ['required', Rule::in(array_keys(CatalogOrder::PAYMENT_STATUS_LABELS))],
        ];
    }
}
