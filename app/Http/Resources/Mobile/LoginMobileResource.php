<?php

namespace App\Http\Resources\Mobile;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoginMobileResource extends JsonResource
{
    public function __construct($user, protected string $accessToken)
    {
        parent::__construct($user);
    }

    public function toArray(Request $request): array
    {
        return [
            'access_token' => $this->accessToken,
            'token_type'   => 'Bearer',
            'expires_in'   => config('jwt.ttl') * 60, // detik
            'user'         => new CollectorResource($this->resource),
        ];
    }
}
