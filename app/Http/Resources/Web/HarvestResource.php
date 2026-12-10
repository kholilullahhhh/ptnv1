<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\CoffeeHarvest
 */
class HarvestResource extends JsonResource
{
    /**
     * Sementara memakai seluruh kolom model (kolom hidden tetap tersembunyi)
     * beserta relasi yang sudah dimuat (misalnya "lots"). Persempit daftar
     * field di sini setelah struktur tabel panen dipastikan.
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
}
