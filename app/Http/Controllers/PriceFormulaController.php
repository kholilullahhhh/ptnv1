<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\PriceFormula;
use App\Services\PriceFormulaService;
use Illuminate\Http\Request;

class PriceFormulaController extends Controller
{
    public function __construct(
        protected PriceFormulaService $service
    ) {}

    public function index(Request $request)
    {
        $formulas = $this->service->getPaginated($request->all());

        return view('pages.formulas.index', compact('formulas'));
    }

    public function create()
    {
        $commodities = \App\Models\CoffeeCommodity::where('is_active', true)->orderBy('name')->get();
        $varieties = \App\Models\CoffeeVariety::where('is_active', true)->orderBy('name')->get();
        $grades = \App\Models\CoffeeGrade::where('is_active', true)->orderBy('sort_order')->get();

        return view('pages.formulas.create', compact('commodities', 'varieties', 'grades'));
    }

    public function store(\App\Http\Requests\PriceFormulaRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('formulas.index')->with('success', 'Formula harga berhasil dibuat');
    }

    public function edit(int $id)
    {
        $formula = PriceFormula::findOrFail($id);
        $commodities = \App\Models\CoffeeCommodity::where('is_active', true)->orderBy('name')->get();
        $varieties = \App\Models\CoffeeVariety::where('is_active', true)->orderBy('name')->get();
        $grades = \App\Models\CoffeeGrade::where('is_active', true)->orderBy('sort_order')->get();

        return view('pages.formulas.edit', compact('formula', 'commodities', 'varieties', 'grades'));
    }

    public function update(\App\Http\Requests\PriceFormulaRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());

        return redirect()->route('formulas.index')->with('success', 'Formula harga diperbarui');
    }

    public function destroy(int $id)
    {
        try {
            $this->service->delete($id);

            if (request()->wantsJson()) {
                return ResponseHelper::success(null, 'Formula dihapus');
            }

            return redirect()->route('formulas.index')->with('success', 'Formula dihapus');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return ResponseHelper::error('Gagal menghapus formula: ' . $e->getMessage());
            }

            return redirect()->back()->with('error', 'Gagal menghapus formula');
        }
    }
}
