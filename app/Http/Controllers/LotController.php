<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\CoffeeLot;
use App\Services\LotService;
use Illuminate\Http\Request;

class LotController extends Controller
{
    public function __construct(
        protected LotService $service
    ) {}

    public function index(Request $request)
    {
        $lots = $this->service->getPaginated($request->all());

        return view('pages.lots.index', compact('lots'));
    }

    public function create()
    {
        $user = auth()->user();

        $commodities = \App\Models\CoffeeCommodity::where('is_active', true)->orderBy('name')->get();
        $varieties = \App\Models\CoffeeVariety::where('is_active', true)->orderBy('klon')->get();
        $grades = \App\Models\CoffeeGrade::where('is_active', true)->orderBy('sort_order')->get();

        // Pemilik lot default = diri sendiri; admin memilih pemilik
        $owners = in_array($user->role->slug ?? '', ['super-admin', 'admin'], true)
            ? \App\Models\User::orderBy('name')->get()
            : collect([$user]);

        return view('pages.lots.create', compact('commodities', 'varieties', 'grades', 'owners'));
    }

    public function store(\App\Http\Requests\LotRequest $request)
    {
        $data = $request->validated();

        if (($user = auth()->user())->role->slug !== 'super-admin' && $user->role->slug !== 'admin') {
            $data['owner_id'] = $user->id;
        }

        $lot = $this->service->create($data);

        return redirect()->route('lots.index')->with('success', "Lot '{$lot->code}' berhasil dibuat");
    }

    public function show(int $id)
    {
        $lot = CoffeeLot::with([
            'owner', 'commodity', 'variety', 'grade', 'originLand', 'harvest',
            'inspections.inspector', 'targetLineages.sourceLot',
        ])->findOrFail($id);

        $this->service->authorizeView($lot);

        return view('pages.lots.show', compact('lot'));
    }

    public function edit(int $id)
    {
        $lot = CoffeeLot::findOrFail($id);
        $this->service->assertOwner($lot);

        $commodities = \App\Models\CoffeeCommodity::where('is_active', true)->orderBy('name')->get();
        $varieties = \App\Models\CoffeeVariety::where('is_active', true)->orderBy('klon')->get();
        $grades = \App\Models\CoffeeGrade::where('is_active', true)->orderBy('sort_order')->get();

        return view('pages.lots.edit', compact('lot', 'commodities', 'varieties', 'grades'));
    }

    public function update(\App\Http\Requests\LotRequest $request, int $id)
    {
        $lot = CoffeeLot::findOrFail($id);
        $this->service->assertOwner($lot);

        $data = $request->validated();
        unset($data['harvest_id']);

        // Kuantitas asli tidak dapat diubah — sisa mengikuti pergerakan stok (Phase 5)
        unset($data['quantity_kg'], $data['owner_id']);

        $this->service->update($id, $data);

        return redirect()->route('lots.index')->with('success', 'Lot berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $lot = CoffeeLot::findOrFail($id);
        $this->service->assertOwner($lot);

        try {
            $this->service->delete($id);

            if (request()->wantsJson()) {
                return ResponseHelper::success(null, 'Lot berhasil dihapus');
            }

            return redirect()->route('lots.index')->with('success', 'Lot berhasil dihapus');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return ResponseHelper::error('Gagal menghapus lot: ' . $e->getMessage());
            }

            return redirect()->back()->with('error', 'Gagal menghapus lot');
        }
    }
}
