<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\VarietyRequest;
use App\Http\Resources\Web\CoffeeVarietyResource;
use App\Models\CoffeeCommodity;
use App\Services\CoffeeVarietyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class VarietyController extends Controller
{
    public function __construct(
        protected CoffeeVarietyService $service
    ) {}

    /**
     * GET /api/v1/web/varieties
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $data = $this->service->getPaginated($request->all());

        return CoffeeVarietyResource::collection($data)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/varieties/options
     * Pengganti create(): daftar commodity untuk form tambah varietas.
     */
    public function options(): JsonResponse
    {
        $commodities = CoffeeCommodity::orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'commodities' => $commodities->map(fn($c) => [
                    'id'   => $c->id,
                    'name' => $c->name,
                ])->values(),
            ],
        ]);
    }

    /**
     * POST /api/v1/web/varieties
     */
    public function store(VarietyRequest $request): JsonResponse
    {
        $variety = $this->service->create($request->validated());

        if ($variety) {
            $variety->load('commodity');

            return (new CoffeeVarietyResource($variety))
                ->additional([
                    'success' => true,
                    'message' => 'Varietas berhasil ditambahkan!',
                ])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json([
            'success' => true,
            'message' => 'Varietas berhasil ditambahkan!',
        ], 201);
    }

    /**
     * GET /api/v1/web/varieties/{id}
     */
    public function show(int $id): JsonResponse|CoffeeVarietyResource
    {
        $variety = $this->service->find($id);

        if (! $variety) {
            return $this->notFound();
        }

        $variety->load('commodity');

        return (new CoffeeVarietyResource($variety))
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/varieties/{id}/edit
     */
    public function edit(int $id): JsonResponse|CoffeeVarietyResource
    {
        $variety = $this->service->find($id);

        if (! $variety) {
            return $this->notFound();
        }

        $variety->load('commodity');

        return (new CoffeeVarietyResource($variety))
            ->additional(['success' => true]);
    }

    /**
     * PUT /api/v1/web/varieties/{id}
     */
    public function update(VarietyRequest $request, int $id): JsonResponse
    {
        $variety = $this->service->find($id);

        if (! $variety) {
            return $this->notFound();
        }

        $this->service->update($id, $request->validated());

        $variety = $this->service->find($id);

        if (! $variety) {
            return $this->notFound();
        }

        $variety->load('commodity');

        return (new CoffeeVarietyResource($variety))
            ->additional([
                'success' => true,
                'message' => 'Varietas berhasil diperbarui!',
            ])
            ->response();
    }

    /**
     * DELETE /api/v1/web/varieties/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $variety = $this->service->find($id);

        if (! $variety) {
            return $this->notFound();
        }

        try {
            $this->service->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Varietas berhasil dihapus!',
            ]);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus varietas: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Response ketika varietas tidak ditemukan.
     */
    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Varietas tidak ditemukan.',
        ], 404);
    }
}
