<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignmentRequest;
use App\Http\Resources\Web\AssignmentResource;
use App\Models\CollectorAssignment;
use App\Services\AssignmentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AssignmentController extends Controller
{
    public function __construct(
        protected AssignmentService $service
    ) {}

    /**
     * GET /api/v1/web/assignments
     * Admin melihat semua; collector hanya penugasan miliknya
     * (pembatasan ini ditangani AssignmentService).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $assignments = $this->service->getPaginated($request->query());

        return AssignmentResource::collection($assignments)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/assignments/options
     * Data untuk form buat penugasan (pengganti create()).
     */
    public function options(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'lands'      => $this->service->assignableLands(),
                'collectors' => $this->service->collectors(),
            ],
        ]);
    }

    /**
     * POST /api/v1/web/assignments
     */
    public function store(AssignmentRequest $request): JsonResponse
    {
        $assignment = $this->service->create($request->validated());

        if ($assignment instanceof CollectorAssignment) {
            return (new AssignmentResource($assignment))
                ->additional([
                    'success' => true,
                    'message' => 'Penugasan berhasil dibuat',
                ])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json([
            'success' => true,
            'message' => 'Penugasan berhasil dibuat',
        ], 201);
    }

    /**
     * POST /api/v1/web/assignments/{id}/start
     * Collector memulai penugasan (W1).
     */
    public function start(int $id): JsonResponse
    {
        try {
            $this->service->start($id);

            return response()->json([
                'success' => true,
                'message' => 'Penugasan dimulai',
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Penugasan tidak ditemukan.',
            ], 404);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memulai penugasan: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * DELETE /api/v1/web/assignments/{id}
     * Membatalkan penugasan.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->cancel($id);

            return response()->json([
                'success' => true,
                'message' => 'Penugasan dibatalkan',
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Penugasan tidak ditemukan.',
            ], 404);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan penugasan: ' . $e->getMessage(),
            ], 422);
        }
    }
}
