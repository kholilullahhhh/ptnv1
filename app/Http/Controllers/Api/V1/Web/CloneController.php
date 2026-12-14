<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\VarietyRequest;
use App\Http\Resources\Web\CoffeeCloneResource;
use App\Models\CoffeeCommodity;
use App\Services\CoffeeVarietyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CloneController extends Controller
{
    public function __construct(
        protected CoffeeVarietyService $service
    ) {}

    /**
     * GET /api/v1/web/clones — daftar klon (publik, read-only).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $data = $this->service->getPaginated($request->all());

        return CoffeeCloneResource::collection($data)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/clones/options — opsi untuk dropdown form (publik).
     */
    public function options(): JsonResponse
    {
        $commodities = CoffeeCommodity::orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => [
                'commodities' => $commodities->map(fn ($c) => [
                    'id' => $c->id,
                    'name' => $c->name,
                ])->values(),
            ],
        ]);
    }

    /**
     * POST /api/v1/web/clones — tambah klon (JWT web).
     */
    public function store(VarietyRequest $request): JsonResponse
    {
        $clone = $this->service->create($request->validated());

        if ($clone) {
            $clone->load('commodity');

            return (new CoffeeCloneResource($clone))
                ->additional([
                    'success' => true,
                    'message' => 'Klon berhasil ditambahkan!',
                ])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json([
            'success' => true,
            'message' => 'Klon berhasil ditambahkan!',
        ], 201);
    }

    /**
     * GET /api/v1/web/clones/{id} — detail klon (publik, read-only).
     */
    public function show(int $id): JsonResponse|CoffeeCloneResource
    {
        $clone = $this->service->find($id);

        if (! $clone) {
            return $this->notFound();
        }

        $clone->load('commodity');

        return (new CoffeeCloneResource($clone))
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/clones/{id}/edit — data edit klon (JWT web).
     */
    public function edit(int $id): JsonResponse|CoffeeCloneResource
    {
        $clone = $this->service->find($id);

        if (! $clone) {
            return $this->notFound();
        }

        $clone->load('commodity');

        return (new CoffeeCloneResource($clone))
            ->additional(['success' => true]);
    }

    /**
     * PUT /api/v1/web/clones/{id} — perbarui klon (JWT web).
     */
    public function update(VarietyRequest $request, int $id): JsonResponse
    {
        $clone = $this->service->find($id);

        if (! $clone) {
            return $this->notFound();
        }

        $this->service->update($id, $request->validated());

        $clone = $this->service->find($id);

        if (! $clone) {
            return $this->notFound();
        }

        $clone->load('commodity');

        return (new CoffeeCloneResource($clone))
            ->additional([
                'success' => true,
                'message' => 'Klon berhasil diperbarui!',
            ])
            ->response();
    }

    /**
     * DELETE /api/v1/web/clones/{id} — hapus klon (JWT web).
     */
    public function destroy(int $id): JsonResponse
    {
        $clone = $this->service->find($id);

        if (! $clone) {
            return $this->notFound();
        }

        try {
            $this->service->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Klon berhasil dihapus!',
            ]);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus klon: '.$e->getMessage(),
            ], 422);
        }
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Klon tidak ditemukan.',
        ], 404);
    }
}
