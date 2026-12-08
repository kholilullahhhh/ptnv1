<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\QualityInspection
 */
class InspectionResource extends JsonResource
{
    /**
     * Sementara memakai seluruh kolom model (kolom hidden tetap tersembunyi)
     * beserta relasi yang sudah dimuat. Persempit daftar field di sini
     * setelah struktur tabel inspeksi dipastikan.
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
}
