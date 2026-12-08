<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Resources\Web\PermissionResource;
use App\Models\Role;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class PermissionController extends Controller
{
    /**
     * GET /api/v1/web/permissions
     */
    public function index(Request $request): JsonResponse
    {
        $roles = Role::all();

        $selectedRoleId = $request->get('role_id');

        $selectedRole = $selectedRoleId
            ? Role::with('menus')->find($selectedRoleId)
            : null;

        $menus = Menu::whereNull('parent_id')
            ->with('children')
            ->orderBy('order_no')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'roles' => $roles,
                'selected_role' => $selectedRole
                    ? new PermissionResource($selectedRole)
                    : null,
                'menus' => $menus,
            ],
        ]);
    }

    /**
     * PUT /api/v1/web/permissions
     */
    public function update(Request $request): JsonResponse
    {
        $roleId = $request->input('role_id');
        $data = $request->input('permissions', []);

        try {
            DB::transaction(function () use ($roleId, $data) {
                if ($roleId) {
                    $role = Role::findOrFail($roleId);

                    $formattedData = [];

                    if (isset($data[$roleId])) {
                        foreach ($data[$roleId] as $menuId => $actions) {
                            $formattedData[$menuId] = [
                                'can_create' => isset($actions['c']),
                                'can_read'   => isset($actions['r']),
                                'can_update' => isset($actions['u']),
                                'can_delete' => isset($actions['d']),
                            ];
                        }
                    }

                    $role->menus()->sync($formattedData);

                    // Log manual because pivot sync doesn't trigger standard Eloquent events
                    $role->logCustomActivity(
                        'updated_permissions',
                        "Hak akses untuk role '{$role->name}' telah diperbarui",
                        ['permissions' => $formattedData]
                    );
                } else {
                    // Bulk update
                    foreach (Role::all() as $role) {
                        $formattedData = [];

                        if (isset($data[$role->id])) {
                            foreach ($data[$role->id] as $menuId => $actions) {
                                $formattedData[$menuId] = [
                                    'can_create' => isset($actions['c']),
                                    'can_read'   => isset($actions['r']),
                                    'can_update' => isset($actions['u']),
                                    'can_delete' => isset($actions['d']),
                                ];
                            }
                        }

                        $role->menus()->sync($formattedData);

                        // Log manual
                        $role->logCustomActivity(
                            'updated_permissions',
                            "Hak akses untuk role '{$role->name}' telah diperbarui (bulk)",
                            ['permissions' => $formattedData]
                        );
                    }
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Hak akses berhasil diperbarui',
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Role tidak ditemukan.',
            ], 404);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui hak akses: ' . $e->getMessage(),
            ], 422);
        }
    }
}
