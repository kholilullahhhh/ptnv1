<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Format respons login/register untuk web.
 * $resource = model User, token dikirim lewat constructor.
 */
class LoginWebResource extends JsonResource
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
            'expires_in'   => auth('api')->factory()->getTTL() * 60, // detik
            'user'         => new UserResource($this->resource),
        ];
    }
}
