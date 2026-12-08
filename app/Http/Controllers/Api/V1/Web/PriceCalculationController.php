<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\CalculatePriceRequest;
use App\Http\Resources\Web\PriceCalculationResource;
use App\Models\GlobalPrice;
use App\Models\PriceFormula;
use App\Services\PriceCalculationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PriceCalculationController extends Controller
{
    public function __construct(
        protected PriceCalculationService $service
    ) {}

    /**
     * GET /api/v1/web/price-calculations
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $calculations = $this->service->getPaginated($request->all());

        $formulas = PriceFormula::active()
            ->with('commodity')
            ->orderBy('name')
            ->get();

        $prices = GlobalPrice::active()
            ->with(['commodity', 'variety'])
            ->orderByDesc('effective_date')
            ->get();

        return PriceCalculationResource::collection($calculations)
            ->additional([
                'success' => true,
                'formulas' => $formulas,
                'prices' => $prices,
            ]);
    }

    /**
     * POST /api/v1/web/price-calculations
     */
    public function store(CalculatePriceRequest $request): JsonResponse
    {
        $calculation = $this->service->calculate($request->validated());

        $calculation->loadMissing([
            'formula',
            'globalPrice',
            'exchangeRate',
            'lot',
            'commodity',
            'grade',
            'creator',
        ]);

        $total = $calculation->inputs['indicative_total'] ?? null;

        $message = 'Kalkulasi harga indikatif berhasil dilakukan';

        return (new PriceCalculationResource($calculation))
            ->additional([
                'success' => true,
                'message' => $message,
                'note' => 'Harga bersifat indikatif, bukan harga transaksi.',
                'summary' => [
                    'indicative_price' => $calculation->indicative_price,
                    'currency' => $calculation->currency,
                    'unit' => 'kg',
                    'indicative_total' => $total,
                ],
            ])
            ->response()
            ->setStatusCode(201);
    }
}
