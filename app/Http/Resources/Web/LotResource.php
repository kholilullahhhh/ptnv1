<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\CoffeeLot
 */
class LotResource extends JsonResource
{
    /**
     * Sementara memakai seluruh kolom model (kolom hidden tetap tersembunyi)
     * beserta relasi yang sudah dimuat (commodity, variety, grade, originLand,
     * harvest, inspections, targetLineages). Data pemilik dibatasi ke id dan
     * nama saja. Persempit daftar field di sini setelah struktur tabel lot
     * dipastikan.
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'owner' => $this->whenLoaded('owner', fn () => [
                'id'   => $this->owner?->id,
                'name' => $this->owner?->name,
            ]),
        ]);
    }
}
