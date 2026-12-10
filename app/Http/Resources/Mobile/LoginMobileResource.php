<?php

namespace App\Http\Resources\Mobile;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Format respons login/register untuk mobile (collector).
 * $resource = model Collector, token dikirim lewat constructor.
 */
class LoginMobileResource extends JsonResource
{
    public function __construct($collector, protected string $accessToken)
    {
        parent::__construct($collector);
    }

    public function toArray(Request $request): array
    {
        return [
            'access_token' => $this->accessToken,
            'token_type'   => 'Bearer',
            'expires_in'   => auth('collector')->factory()->getTTL() * 60, // detik
            'user'         => new CollectorResource($this->resource),
        ];
    }
}
