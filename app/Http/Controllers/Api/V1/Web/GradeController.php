<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\GradeRequest;
use App\Http\Resources\Web\GradeResource;
use App\Models\CoffeeCommodity;
use App\Services\CoffeeGradeService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GradeController extends Controller
{
    public function __construct(
        protected CoffeeGradeService $service
    ) {}

    /**
     * GET /api/v1/web/grades
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $grades = $this->service->getPaginated($request->query());

        return GradeResource::collection($grades)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/grades/options
     * Data dropdown untuk form create/edit (pengganti create() dan edit()).
     */
    public function options(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'commodities' => CoffeeCommodity::orderBy('name')->get(['id', 'name']),
            ],
        ]);
    }

    /**
     * GET /api/v1/web/grades/{id}
     * Pengganti halaman edit: mengambil satu data untuk diisi ke form.
     */
    public function show(int $id): JsonResponse|GradeResource
    {
        $grade = $this->service->find($id);

        if (! $grade) {
            return $this->notFound();
        }

        return (new GradeResource($grade))->additional(['success' => true]);
    }

    /**
     * POST /api/v1/web/grades
     */
    public function store(GradeRequest $request): JsonResponse
    {
        $grade = $this->service->create($request->validated());

        if ($grade instanceof Model) {
            return (new GradeResource($grade))
                ->additional([
                    'success' => true,
                    'message' => 'Grade berhasil ditambahkan',
                ])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json([
            'success' => true,
            'message' => 'Grade berhasil ditambahkan',
        ], 201);
    }

    /**
     * PUT /api/v1/web/grades/{id}
     */
    public function update(GradeRequest $request, int $id): JsonResponse
    {
        $this->service->update($id, $request->validated());

        $grade = $this->service->find($id);

        if (! $grade) {
            return $this->notFound();
        }

        return (new GradeResource($grade))
            ->additional([
                'success' => true,
                'message' => 'Grade berhasil diperbarui',
            ])
            ->response();
    }

    /**
     * DELETE /api/v1/web/grades/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Grade berhasil dihapus',
            ]);
        } catch (ModelNotFoundException $e) {
            return $this->notFound();
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus grade: ' . $e->getMessage(),
            ], 422);
        }
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Grade tidak ditemukan.',
        ], 404);
    }
}
