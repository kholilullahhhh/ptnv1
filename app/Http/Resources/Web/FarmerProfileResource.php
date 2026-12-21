<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\FarmerProfile
 */
class FarmerProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = parent::toArray($request);

        // NIK hanya terlihat oleh pemilik profilnya.
        $data['nik'] = $this->displayNik($request->user());

        return $data;
    }
}
