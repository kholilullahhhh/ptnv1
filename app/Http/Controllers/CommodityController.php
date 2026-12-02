<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\CommodityRequest;
use App\Services\CoffeeCommodityService;
use Illuminate\Http\Request;

class CommodityController extends Controller
{
    public function __construct(
        protected CoffeeCommodityService $service
    ) {}

    public function index(Request $request)
    {
        $commodities = $this->service->getPaginated($request->all());

        return view('pages.commodities.index', compact('commodities'));
    }

    public function create()
    {
        return view('pages.commodities.create');
    }

    public function store(CommodityRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('commodities.index')->with('success', 'Komoditas berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $commodity = $this->service->find($id);

        return view('pages.commodities.edit', compact('commodity'));
    }

    public function update(CommodityRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());

        return redirect()->route('commodities.index')->with('success', 'Komoditas berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        try {
            $this->service->delete($id);

            if (request()->wantsJson()) {
                return ResponseHelper::success(null, 'Komoditas berhasil dihapus');
            }

            return redirect()->route('commodities.index')->with('success', 'Komoditas berhasil dihapus');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return ResponseHelper::error('Gagal menghapus komoditas: ' . $e->getMessage());
            }

            return redirect()->back()->with('error', 'Gagal menghapus komoditas');
        }
    }
}
