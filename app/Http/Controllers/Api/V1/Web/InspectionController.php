<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\InspectionRequest;
use App\Http\Resources\Web\InspectionResource;
use App\Models\CoffeeLot;
use App\Services\InspectionService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InspectionController extends Controller
{
    public function __construct(
        protected InspectionService $service
    ) {}

    /**
     * GET /api/v1/web/inspections
     * Admin/collector: semua. Pemilik lot: miliknya sendiri
     * (pembatasan ini ditangani InspectionService).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $inspections = $this->service->getPaginated($request->query());

        return InspectionResource::collection($inspections)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/inspections/options
     * Data dropdown lot untuk form create (pengganti create()).
     */
    public function options(Request $request): JsonResponse
    {
        $user = $request->user()->loadMissing('role');
        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin', 'collector'], true)) {
            $lots = CoffeeLot::with('owner')->orderBy('code')->get();
        } else {
            $lots = CoffeeLot::where('owner_id', $user->id)->orderBy('code')->get();
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'lots' => $lots,
            ],
        ]);
    }

    /**
     * POST /api/v1/web/inspections
     */
    public function store(InspectionRequest $request): JsonResponse
    {
        $inspection = $this->service->create($request->validated());

        if ($inspection instanceof Model) {
            return (new InspectionResource($inspection))
                ->additional([
                    'success' => true,
                    'message' => 'Inspeksi kualitas tercatat',
                ])
                ->response()
                ->setStatusCode(201);
        }

        return response()->json([
            'success' => true,
            'message' => 'Inspeksi kualitas tercatat',
        ], 201);
    }

    /**
     * POST /api/v1/web/inspections/{id}/finalize
     * Admin menyelesaikan inspeksi pending (W3).
     */
    public function finalize(int $id): JsonResponse
    {
        try {
            $this->service->finalize($id);

            return response()->json([
                'success' => true,
                'message' => 'Inspeksi diselesaikan',
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Inspeksi tidak ditemukan.',
            ], 404);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyelesaikan inspeksi: ' . $e->getMessage(),
            ], 422);
        }
    }
}
