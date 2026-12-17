<?php

namespace App\Http\Resources\Mobile;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FarmerLandResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'land_code'  => $this->land_code,
            'farmer_id'  => $this->farmer_id,
            'farmer'     => $this->whenLoaded('farmer', fn() => [
                'id'    => $this->farmer->id,
                'name'  => $this->farmer->name,
                'email' => $this->farmer->email,
            ]),
            'name'       => $this->name,
            'address'    => $this->address,
            'description' => $this->description,

            // Lokasi
            'latitude'   => $this->latitude,
            'longitude'  => $this->longitude,

            // Luas
            'area_hectares'           => $this->area_hectares,
            'calculated_area_hectare' => $this->calculated_area_hectare,
            'display_area_hectare'    => $this->display_area_hectare,

            // GeoJSON
            'boundary_geojson'   => $this->boundary_geojson,
            'has_boundary'       => $this->hasBoundary(),
            'centroid_latitude'  => $this->centroid_latitude,
            'centroid_longitude' => $this->centroid_longitude,
            'detail_geojson'     => $this->detail_geojson,
            'plant_count'        => $this->plant_count,

            // Varietas & tanam
            'variety'      => $this->whenLoaded('variety', fn() => $this->variety ? [
                'id'   => $this->variety->id,
                'name' => $this->variety->name,
            ] : null),
            'planting_year' => $this->planting_year,
            'altitude_mdpl' => $this->altitude_mdpl !== null ? (float) $this->altitude_mdpl : null,

            // Foto
            'photos'       => $this->photos ?? [],

            // Status
            'status'       => $this->status,
            'status_label' => $this->status_label,
            'map_color'    => $this->map_color,
            'submitted_at' => $this->submitted_at?->toIso8601String(),

            // Timestamp
            'boundary_updated_at' => $this->boundary_updated_at?->toIso8601String(),
            'created_at'          => $this->created_at?->toIso8601String(),
            'updated_at'          => $this->updated_at?->toIso8601String(),
        ];
    }
}
