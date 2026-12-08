<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SystemHealthResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'php_version'     => $this['php_version'],
            'laravel_version' => $this['laravel_version'],
            'os'              => $this['os'],
            'server_software' => $this['server_software'],
            'memory_usage'    => $this['memory_usage'],

            'disk' => [
                'total'      => $this['disk']['total'],
                'free'       => $this['disk']['free'],
                'used'       => $this['disk']['used'],
                'percentage' => $this['disk']['percentage'],
            ],

            'db_connection' => [
                'status'   => $this['db_connection']['status'],
                'class'    => $this['db_connection']['class'],
                'database' => $this['db_connection']['database'] ?? null,
                'error'    => $this['db_connection']['error'] ?? null,
            ],

            'uptime' => $this['uptime'],
        ];
    }
}
