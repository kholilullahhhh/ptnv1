<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'action'        => $this->action,
            'description'   => $this->description,
            'user_id'       => $this->user_id,
            'user'          => $this->whenLoaded('user', fn () => [
                'id'   => $this->user?->id,
                'name' => $this->user?->name,
            ]),
            'subject_type'  => $this->subject_type,
            'subject_label' => $this->subject_type ? class_basename($this->subject_type) : null,
            'subject_id'    => $this->subject_id,
            'properties'    => $this->properties,
            'ip_address'    => $this->ip_address,
            'user_agent'    => $this->user_agent,
            'created_at'    => $this->created_at?->toIso8601String(),
        ];
    }
}
