<?php

namespace App\Http\Controllers;

use App\Models\GlobalPrice;
use App\Models\PriceCalculation;
use App\Models\PriceFormula;
use App\Services\PriceCalculationService;

/**
 * Kalkulasi harga indikatif (W4) — hasilnya histori, bukan harga transaksi.
 */
class PriceCalculationController extends Controller
{
    public function __construct(
        protected PriceCalculationService $service
    ) {}

    public function index()
    {
        $calculations = PriceCalculation::with(['formula', 'globalPrice', 'exchangeRate', 'lot', 'creator'])
            ->latest('calculated_at')
            ->get();

        $formulas = PriceFormula::active()->with('commodity')->orderBy('name')->get();
        $prices = GlobalPrice::active()->with(['commodity', 'variety'])->orderByDesc('effective_date')->get();

        return view('pages.calculations.index', compact('calculations', 'formulas', 'prices'));
    }

    public function store(\App\Http\Requests\CalculatePriceRequest $request)
    {
        $calculation = $this->service->calculate($request->validated());

        $total = $calculation->inputs['indicative_total'] ?? null;

        return redirect()->route('calculations.index')
            ->with('success', "Harga indikatif: " . number_format((float) $calculation->indicative_price, 2)
                . " {$calculation->currency}/kg"
                . ($total !== null ? ' (total ' . number_format((float) $total, 2) . " {$calculation->currency})" : '')
                . ' — indikatif, bukan harga transaksi.');
    }
}
