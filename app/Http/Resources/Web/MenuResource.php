<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Menu
 */
class MenuResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'parent_id' => $this->parent_id,
            'parent'    => $this->whenLoaded('parent', fn() => [
                'id'   => $this->parent?->id,
                'name' => $this->parent?->name,
            ]),
            'name'      => $this->name,
            'icon'      => $this->icon,
            'path'      => $this->path,
            'slug'      => $this->slug,
            'order_no'  => $this->order_no,
            'is_active' => (bool) $this->is_active,
            // Submenu (rekursif), tampil jika relasi children dimuat
            'children'  => MenuResource::collection($this->whenLoaded('children')),
            // Hak akses per role, tampil jika relasi roles dimuat
            'roles'     => $this->whenLoaded('roles', fn() => $this->roles->map(fn($role) => [
                'id'          => $role->id,
                'name'        => $role->name,
                'slug'        => $role->slug,
                'permissions' => [
                    'can_create' => (bool) $role->pivot->can_create,
                    'can_read'   => (bool) $role->pivot->can_read,
                    'can_update' => (bool) $role->pivot->can_update,
                    'can_delete' => (bool) $role->pivot->can_delete,
                ],
            ])->values()),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
