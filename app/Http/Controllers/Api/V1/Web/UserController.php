<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Contracts\Repositories\RoleRepository;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Resources\Web\UserResource;
use App\Services\FileUploadService;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    public function __construct(
        protected UserService $service,
        protected RoleRepository $roleRepository,
        protected FileUploadService $fileUploadService
    ) {}

    /**
     * GET /api/v1/web/users
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $data = $this->service->getPaginated($request->all());

        return UserResource::collection($data)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/users/options
     * Data tambahan untuk form tambah user (daftar role).
     */
    public function options(): JsonResponse
    {
        $roles = $this->roleRepository->all();

        return response()->json([
            'success' => true,
            'data'    => [
                'roles' => $roles->map(fn($role) => [
                    'id'   => $role->id,
                    'name' => $role->name,
                    'slug' => $role->slug,
                ])->values(),
            ],
        ]);
    }

    /**
     * POST /api/v1/web/users
     */
    public function store(UserRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $media = $this->fileUploadService->upload($request->file('avatar'), 'avatars');
            $data['avatar'] = $media->path;
        }

        $user = $this->service->store($data);

        if ($user) {
            $user->load('role');

            return (new UserResource($user))
                ->additional([
                    'success' => true,
                    'message' => 'User berhasil ditambahkan!',
                ])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json([
            'success' => true,
            'message' => 'User berhasil ditambahkan!',
        ], 201);
    }

    /**
     * GET /api/v1/web/users/{id}
     * Detail user.
     */
    public function show(int $id): JsonResponse|UserResource
    {
        $user = $this->service->find($id);

        if (! $user) {
            return $this->notFound();
        }

        $user->load('role');

        return (new UserResource($user))
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/users/{id}/edit
     * Detail user untuk mengisi form edit.
     */
    public function edit(int $id): JsonResponse|UserResource
    {
        $user = $this->service->find($id);

        if (! $user) {
            return $this->notFound();
        }

        $user->load('role');

        return (new UserResource($user))
            ->additional(['success' => true]);
    }

    /**
     * PUT /api/v1/web/users/{id}
     */
    public function update(UserRequest $request, int $id): JsonResponse
    {
        $user = $this->service->find($id);

        if (! $user) {
            return $this->notFound();
        }

        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $media = $this->fileUploadService->replace($user->avatar, $request->file('avatar'), 'avatars');
            $data['avatar'] = $media->path;
        }

        $this->service->update($id, $data);

        $user = $this->service->find($id);

        if (! $user) {
            return $this->notFound();
        }

        $user->load('role');

        return (new UserResource($user))
            ->additional([
                'success' => true,
                'message' => 'User berhasil diperbarui!',
            ])
            ->response();
    }

    /**
     * DELETE /api/v1/web/users/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $user = $this->service->find($id);

        if (! $user) {
            return $this->notFound();
        }

        // Hapus avatar jika ada
        if ($user->avatar) {
            $media = \App\Models\Media::where('path', $user->avatar)->first();

            if ($media) {
                $this->fileUploadService->delete($media);
            }
        }

        $this->service->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus!',
        ]);
    }

    /**
     * Response ketika user tidak ditemukan.
     */
    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'User tidak ditemukan.',
        ], 404);
    }
}
