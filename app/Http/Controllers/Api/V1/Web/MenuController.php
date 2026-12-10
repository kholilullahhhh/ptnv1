<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuRequest;
use App\Http\Resources\Web\MenuResource;
use App\Services\MenuService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MenuController extends Controller
{
    public function __construct(
        protected MenuService $service
    ) {}

    /**
     * GET /api/v1/web/menus
     * Daftar menu dalam bentuk pohon (menu induk beserta children).
     */
    public function index(): AnonymousResourceCollection
    {
        return MenuResource::collection($this->service->getMenuTree())
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/menus/options
     * Pilihan menu induk untuk form create/edit (pengganti create() dan edit()).
     */
    public function options(): JsonResponse
    {
        $parentMenus = collect($this->service->all())->map(fn($menu) => [
            'id'        => $menu->id,
            'name'      => $menu->name,
            'parent_id' => $menu->parent_id,
        ])->values();

        return response()->json([
            'success' => true,
            'data'    => [
                'parent_menus' => $parentMenus,
            ],
        ]);
    }

    /**
     * POST /api/v1/web/menus
     */
    public function store(MenuRequest $request): JsonResponse
    {
        $menu = $this->service->create($request->validated());

        if ($menu instanceof Model) {
            return (new MenuResource($menu))
                ->additional([
                    'success' => true,
                    'message' => 'Menu berhasil ditambahkan',
                ])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil ditambahkan',
        ], 201);
    }

    /**
     * GET /api/v1/web/menus/{id}
     * Detail menu (juga dipakai untuk mengisi form edit).
     */
    public function show(int $id): JsonResponse|MenuResource
    {
        $menu = $this->service->find($id);

        if (! $menu) {
            return $this->notFound();
        }

        return (new MenuResource($menu))
            ->additional(['success' => true]);
    }

    /**
     * PUT /api/v1/web/menus/{id}
     */
    public function update(MenuRequest $request, int $id): JsonResponse
    {
        $this->service->update($id, $request->validated());

        $menu = $this->service->find($id);

        if (! $menu) {
            return $this->notFound();
        }

        return (new MenuResource($menu))
            ->additional([
                'success' => true,
                'message' => 'Menu berhasil diperbarui',
            ])
            ->response();
    }

    /**
     * DELETE /api/v1/web/menus/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil dihapus',
        ]);
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Menu tidak ditemukan.',
        ], 404);
    }
}
