<?php
namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommodityRequest;
use App\Http\Resources\Web\CommodityResource;
use App\Services\CoffeeCommodityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CommodityController extends Controller
{
    public function __construct(
        protected CoffeeCommodityService $service
    ) {}

    /**
     * GET /api/v1/web/commodities
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $commodities = $this->service->getPaginated($request->query());

        return CommodityResource::collection($commodities)
            ->additional(['success' => true]);
    }

    /**
     * POST /api/v1/web/commodities
     */
    public function store(CommodityRequest $request): JsonResponse
    {
        $commodity = $this->service->create($request->validated());

        return (new CommodityResource($commodity))
            ->additional([
                'success' => true,
                'message' => 'Komoditas berhasil ditambahkan',
            ])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * PUT/PATCH /api/v1/web/commodities/{id}
     */
    public function update(CommodityRequest $request, int $id): JsonResponse
    {
        $this->service->update($id, $request->validated());

        $commodity = $this->service->find($id);

        return (new CommodityResource($commodity))
            ->additional([
                'success' => true,
                'message' => 'Komoditas berhasil diperbarui',
            ])
            ->response();
    }

    /**
     * DELETE /api/v1/web/commodities/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Komoditas berhasil dihapus',
                'data'    => null,
            ]);

        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus komoditas: ' . $e->getMessage(),
                'data'    => null,
            ], 422);
        }
    }
}
