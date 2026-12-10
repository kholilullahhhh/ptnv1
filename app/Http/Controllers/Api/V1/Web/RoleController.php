<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use App\Http\Resources\Web\RoleResource;
use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class RoleController extends Controller
{
    public function __construct(
        protected RoleService $service
    ) {}

    /**
     * GET /api/v1/web/roles
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $roles = $this->service->getPaginated($request->query());

        return RoleResource::collection($roles)
            ->additional(['success' => true]);
    }

    /**
     * POST /api/v1/web/roles
     */
    public function store(RoleRequest $request): JsonResponse
    {
        $role = $this->service->create($request->validated());

        $message = 'Role berhasil ditambahkan';

        if ($role instanceof Role) {
            return (new RoleResource($role))
                ->additional(['success' => true, 'message' => $message])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json(['success' => true, 'message' => $message], 201);
    }

    /**
     * GET /api/v1/web/roles/{id}
     * Detail role (juga dipakai untuk mengisi form edit).
     */
    public function show(int $id): JsonResponse|RoleResource
    {
        $role = $this->service->find($id);

        if (! $role) {
            return $this->notFound();
        }

        return (new RoleResource($role))
            ->additional(['success' => true]);
    }

    /**
     * PUT /api/v1/web/roles/{id}
     */
    public function update(RoleRequest $request, int $id): JsonResponse
    {
        $this->service->update($id, $request->validated());

        $role = $this->service->find($id);

        if (! $role) {
            return $this->notFound();
        }

        return (new RoleResource($role))
            ->additional([
                'success' => true,
                'message' => 'Role berhasil diperbarui',
            ])
            ->response();
    }

    /**
     * DELETE /api/v1/web/roles/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil dihapus',
            ]);
        } catch (ModelNotFoundException $e) {
            return $this->notFound();
        } catch (AuthorizationException | HttpExceptionInterface $e) {
            throw $e;
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus role: ' . $e->getMessage(),
            ], 422);
        }
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Role tidak ditemukan.',
        ], 404);
    }
}
