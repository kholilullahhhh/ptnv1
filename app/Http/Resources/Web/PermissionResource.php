<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Role
 */
class PermissionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'   => $this->id,
            'name' => $this->name,

            'menus' => $this->whenLoaded('menus', function () {
                return $this->menus->map(fn ($menu) => [
                    'id'         => $menu->id,
                    'name'       => $menu->name,
                    'parent_id'  => $menu->parent_id,
                    'can_create' => (bool) $menu->pivot->can_create,
                    'can_read'   => (bool) $menu->pivot->can_read,
                    'can_update' => (bool) $menu->pivot->can_update,
                    'can_delete' => (bool) $menu->pivot->can_delete,
                ])->values();
            }),
        ];
    }
}
