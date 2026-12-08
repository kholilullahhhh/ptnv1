<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\GlobalPriceRequest;
use App\Http\Resources\Web\GlobalPriceResource;
use App\Models\CoffeeCommodity;
use App\Models\CoffeeVariety;
use App\Models\GlobalPrice;
use App\Services\GlobalPriceService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GlobalPriceController extends Controller
{
    /** Relasi yang ditampilkan di respons. */
    private const RELATIONS = ['commodity:id,name', 'variety:id,name', 'creator:id,name'];

    public function __construct(
        protected GlobalPriceService $service
    ) {}

    /**
     * GET /api/v1/web/prices
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $prices = $this->service->getPaginated($request->query());

        return GlobalPriceResource::collection($prices)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/prices/options
     * Data dropdown untuk form create/edit (pengganti create() dan edit()).
     */
    public function options(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'commodities' => CoffeeCommodity::where('is_active', true)->orderBy('name')->get(['id', 'name']),
                'varieties'   => CoffeeVariety::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            ],
        ]);
    }

    /**
     * GET /api/v1/web/prices/{id}
     * Pengganti halaman edit: mengambil satu data untuk diisi ke form.
     */
    public function show(int $id): GlobalPriceResource
    {
        return (new GlobalPriceResource(GlobalPrice::with(self::RELATIONS)->findOrFail($id)))
            ->additional(['success' => true]);
    }

    /**
     * POST /api/v1/web/prices
     */
    public function store(GlobalPriceRequest $request): JsonResponse
    {
        $price = $this->service->create($request->validated());

        if ($price instanceof GlobalPrice) {
            return (new GlobalPriceResource($price->loadMissing(self::RELATIONS)))
                ->additional([
                    'success' => true,
                    'message' => 'Harga acuan global tersimpan (indikatif)',
                ])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json([
            'success' => true,
            'message' => 'Harga acuan global tersimpan (indikatif)',
        ], 201);
    }

    /**
     * PUT /api/v1/web/prices/{id}
     */
    public function update(GlobalPriceRequest $request, int $id): JsonResponse
    {
        $this->service->update($id, $request->validated());

        return (new GlobalPriceResource(GlobalPrice::with(self::RELATIONS)->findOrFail($id)))
            ->additional([
                'success' => true,
                'message' => 'Harga acuan diperbarui',
            ])
            ->response();
    }

    /**
     * DELETE /api/v1/web/prices/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Harga acuan dihapus',
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Harga acuan tidak ditemukan.',
            ], 404);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus: ' . $e->getMessage(),
            ], 422);
        }
    }
}
