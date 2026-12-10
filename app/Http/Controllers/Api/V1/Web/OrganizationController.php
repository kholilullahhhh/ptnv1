<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrganizationRequest;
use App\Http\Resources\Web\OrganizationResource;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use App\Services\OrganizationService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class OrganizationController extends Controller
{
    public function __construct(
        protected OrganizationService $service
    ) {}

    /**
     * GET /api/v1/web/organizations
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $organizations = $this->service->getPaginated($request->query());

        return OrganizationResource::collection($organizations)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/organizations/options
     * User yang bisa dihubungkan ke organisasi baru (pengganti create()).
     */
    public function options(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'users' => $this->availableUsers(),
            ],
        ]);
    }

    /**
     * POST /api/v1/web/organizations
     */
    public function store(OrganizationRequest $request): JsonResponse
    {
        $organization = $this->service->create($request->validated());

        $message = 'Organisasi berhasil ditambahkan';

        if ($organization instanceof Organization) {
            return (new OrganizationResource($organization->loadMissing('user')))
                ->additional(['success' => true, 'message' => $message])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json(['success' => true, 'message' => $message], 201);
    }

    /**
     * GET /api/v1/web/organizations/{id}
     * Detail organisasi (juga dipakai untuk mengisi form edit).
     */
    public function show(int $id): JsonResponse|OrganizationResource
    {
        $organization = $this->service->find($id);

        if (! $organization) {
            return $this->notFound();
        }

        return (new OrganizationResource($organization))
            ->additional(['success' => true]);
    }

    /**
     * PUT /api/v1/web/organizations/{id}
     */
    public function update(OrganizationRequest $request, int $id): JsonResponse
    {
        $this->service->update($id, $request->validated());

        $organization = $this->service->find($id);

        if (! $organization) {
            return $this->notFound();
        }

        return (new OrganizationResource($organization))
            ->additional([
                'success' => true,
                'message' => 'Organisasi berhasil diperbarui',
            ])
            ->response();
    }

    /**
     * DELETE /api/v1/web/organizations/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Organisasi berhasil dihapus',
            ]);
        } catch (ModelNotFoundException $e) {
            return $this->notFound();
        } catch (AuthorizationException | HttpExceptionInterface $e) {
            throw $e;
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus organisasi: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * User dengan role pengepul/cooperative/exporter yang belum terhubung ke organisasi manapun.
     */
    private function availableUsers()
    {
        $linkedUserIds = Organization::withTrashed()->pluck('user_id');

        return User::whereIn('role_id', Role::whereIn('slug', ['pengepul', 'cooperative', 'exporter'])->pluck('id'))
            ->whereNotIn('id', $linkedUserIds)
            ->with('role:id,name,slug')
            ->orderBy('name')
            ->get(['id', 'name', 'role_id'])
            ->map(fn ($user) => [
                'id'   => $user->id,
                'name' => $user->name,
                'role' => $user->role?->slug,
            ])
            ->values();
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Organisasi tidak ditemukan.',
        ], 404);
    }
}
