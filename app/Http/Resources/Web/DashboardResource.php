<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Format respons dashboard web.
 * "type" menentukan tampilan dashboard di frontend (admin, farmer, dst),
 * sisanya adalah data sesuai role.
 */
class DashboardResource extends JsonResource
{
    public function __construct(protected string $type, protected array $payload)
    {
        parent::__construct($payload);
    }

    public function toArray(Request $request): array
    {
        return array_merge(['type' => $this->type], $this->payload);
    }
}
