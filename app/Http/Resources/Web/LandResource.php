<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\FarmerLand
 */
class LandResource extends JsonResource
{
    /**
     * Sementara memakai seluruh kolom model (kolom hidden tetap tersembunyi)
     * beserta relasi yang sudah dimuat (variety, verifications, reports,
     * assignments, harvests). Data petani dibatasi ke id dan nama saja.
     * Persempit daftar field di sini setelah struktur tabel lahan dipastikan.
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'farmer' => $this->whenLoaded('farmer', fn () => [
                'id'   => $this->farmer?->id,
                'name' => $this->farmer?->name,
            ]),
        ]);
    }
}
