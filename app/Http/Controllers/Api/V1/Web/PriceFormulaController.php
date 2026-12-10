<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\PriceFormulaRequest;
use App\Http\Resources\Web\PriceFormulaResource;
use App\Models\PriceFormula;
use App\Models\CoffeeCommodity;
use App\Models\CoffeeVariety;
use App\Models\CoffeeGrade;
use App\Services\PriceFormulaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class PriceFormulaController extends Controller
{
    public function __construct(
        protected PriceFormulaService $service
    ) {}

    /**
     * GET /api/v1/web/price-formulas
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $formulas = $this->service->getPaginated($request->all());

        return PriceFormulaResource::collection($formulas)
            ->additional(['success' => true]);
    }

    /**
     * GET /api/v1/web/price-formulas/options
     * Data dropdown untuk membuat formula baru.
     */
    public function options(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'commodities' => $this->availableCommodities(),
                'varieties'   => $this->availableVarieties(),
                'grades'      => $this->availableGrades(),
            ],
        ]);
    }

    /**
     * POST /api/v1/web/price-formulas
     */
    public function store(PriceFormulaRequest $request): JsonResponse
    {
        $this->service->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Formula harga berhasil dibuat',
        ], 201);
    }

    /**
     * GET /api/v1/web/price-formulas/{id}
     * Detail formula sekaligus data dropdown untuk form edit.
     */
    public function show(int $id): JsonResponse|PriceFormulaResource
    {
        $formula = PriceFormula::with([
            'commodity',
            'variety',
            'grade',
        ])->find($id);

        if (! $formula) {
            return $this->notFound();
        }

        return (new PriceFormulaResource($formula))
            ->additional([
                'success' => true,
                'options' => [
                    'commodities' => $this->availableCommodities(),
                    'varieties'   => $this->availableVarieties(),
                    'grades'      => $this->availableGrades(),
                ],
            ]);
    }

    /**
     * PUT /api/v1/web/price-formulas/{id}
     */
    public function update(PriceFormulaRequest $request, int $id): JsonResponse
    {
        try {
            $this->service->update($id, $request->validated());

            $formula = PriceFormula::with([
                'commodity',
                'variety',
                'grade',
            ])->find($id);

            if (! $formula) {
                return $this->notFound();
            }

            return (new PriceFormulaResource($formula))
                ->additional([
                    'success' => true,
                    'message' => 'Formula harga diperbarui',
                ])
                ->response();
        } catch (ModelNotFoundException $e) {
            return $this->notFound();
        }
    }

    /**
     * DELETE /api/v1/web/price-formulas/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Formula dihapus',
            ]);
        } catch (ModelNotFoundException $e) {
            return $this->notFound();
        } catch (HttpExceptionInterface $e) {
            throw $e;
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus formula: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Daftar komoditas aktif.
     */
    private function availableCommodities()
    {
        return CoffeeCommodity::where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Daftar varietas aktif.
     */
    private function availableVarieties()
    {
        return CoffeeVariety::where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Daftar grade.
     */
    private function availableGrades()
    {
        return CoffeeGrade::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Formula harga tidak ditemukan.',
        ], 404);
    }
}
