<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\GlobalPrice;
use App\Services\GlobalPriceService;
use Illuminate\Http\Request;

class GlobalPriceController extends Controller
{
    public function __construct(
        protected GlobalPriceService $service
    ) {}

    public function index(Request $request)
    {
        $prices = $this->service->getPaginated($request->all());

        return view('pages.prices.index', compact('prices'));
    }

    public function create()
    {
        $commodities = \App\Models\CoffeeCommodity::where('is_active', true)->orderBy('name')->get();
        $varieties = \App\Models\CoffeeVariety::where('is_active', true)->orderBy('name')->get();

        return view('pages.prices.create', compact('commodities', 'varieties'));
    }

    public function store(\App\Http\Requests\GlobalPriceRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('prices.index')->with('success', 'Harga acuan global tersimpan (indikatif)');
    }

    public function edit(int $id)
    {
        $price = GlobalPrice::findOrFail($id);
        $commodities = \App\Models\CoffeeCommodity::where('is_active', true)->orderBy('name')->get();
        $varieties = \App\Models\CoffeeVariety::where('is_active', true)->orderBy('name')->get();

        return view('pages.prices.edit', compact('price', 'commodities', 'varieties'));
    }

    public function update(\App\Http\Requests\GlobalPriceRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());

        return redirect()->route('prices.index')->with('success', 'Harga acuan diperbarui');
    }

    public function destroy(int $id)
    {
        try {
            $this->service->delete($id);

            if (request()->wantsJson()) {
                return ResponseHelper::success(null, 'Harga acuan dihapus');
            }

            return redirect()->route('prices.index')->with('success', 'Harga acuan dihapus');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return ResponseHelper::error('Gagal menghapus: ' . $e->getMessage());
            }

            return redirect()->back()->with('error', 'Gagal menghapus harga acuan');
        }
    }
}
