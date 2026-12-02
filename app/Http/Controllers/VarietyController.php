<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\VarietyRequest;
use App\Models\CoffeeCommodity;
use App\Services\CoffeeVarietyService;
use Illuminate\Http\Request;

class VarietyController extends Controller
{
    public function __construct(
        protected CoffeeVarietyService $service
    ) {}

    public function index(Request $request)
    {
        $varieties = $this->service->getPaginated($request->all());

        return view('pages.varieties.index', compact('varieties'));
    }

    public function create()
    {
        $commodities = CoffeeCommodity::orderBy('name')->get();

        return view('pages.varieties.create', compact('commodities'));
    }

    public function store(VarietyRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('varieties.index')->with('success', 'Varietas berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $variety = $this->service->find($id);
        $commodities = CoffeeCommodity::orderBy('name')->get();

        return view('pages.varieties.edit', compact('variety', 'commodities'));
    }

    public function update(VarietyRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());

        return redirect()->route('varieties.index')->with('success', 'Varietas berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        try {
            $this->service->delete($id);

            if (request()->wantsJson()) {
                return ResponseHelper::success(null, 'Varietas berhasil dihapus');
            }

            return redirect()->route('varieties.index')->with('success', 'Varietas berhasil dihapus');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return ResponseHelper::error('Gagal menghapus varietas: ' . $e->getMessage());
            }

            return redirect()->back()->with('error', 'Gagal menghapus varietas');
        }
    }
}
