<?php

namespace App\Http\Controllers;

use App\Models\CoffeeHarvest;
use App\Models\FarmerLand;
use App\Services\HarvestService;

class HarvestController extends Controller
{
    public function __construct(
        protected HarvestService $service
    ) {}

    /**
     * Petani melihat panennya sendiri; role lain melihat semua.
     */
    public function index()
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        $query = CoffeeHarvest::with(['farmer', 'land', 'variety', 'lots'])->latest('harvest_date');

        if ($slug === 'farmer') {
            $query->where('farmer_id', $user->id);
        }

        $harvests = $query->get();

        return view('pages.harvests.index', compact('harvests'));
    }

    public function create()
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin'], true)) {
            $lands = FarmerLand::where('status', 'verified')->with('farmer')->get();
        } else {
            $lands = FarmerLand::where('farmer_id', $user->id)
                ->where('status', 'verified')
                ->get();
        }

        $varieties = \App\Models\CoffeeVariety::where('is_active', true)->with('commodity')->orderBy('name')->get();

        return view('pages.harvests.create', compact('lands', 'varieties'));
    }

    public function store(\App\Http\Requests\HarvestRequest $request)
    {
        $data = $request->validated();

        // Panen selalu tercatat atas nama pemilik lahan
        $land = FarmerLand::findOrFail($data['land_id']);
        $data['farmer_id'] = $land->farmer_id;

        $harvest = $this->service->create($data);
        $lot = $harvest->lots()->first();

        return redirect()->route('harvests.index')
            ->with('success', "Panen tercatat — lot '{$lot->code}' dibuat otomatis.");
    }

    public function edit(int $id)
    {
        $harvest = CoffeeHarvest::findOrFail($id);
        $this->service->assertOwner($harvest);

        $lands = FarmerLand::where('farmer_id', $harvest->farmer_id)->where('status', 'verified')->get();
        $varieties = \App\Models\CoffeeVariety::where('is_active', true)->with('commodity')->orderBy('name')->get();

        return view('pages.harvests.edit', compact('harvest', 'lands', 'varieties'));
    }

    public function update(\App\Http\Requests\HarvestRequest $request, int $id)
    {
        $harvest = CoffeeHarvest::findOrFail($id);
        $this->service->assertOwner($harvest);

        $this->service->update($id, $request->validated());

        return redirect()->route('harvests.index')->with('success', 'Panen berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $harvest = CoffeeHarvest::findOrFail($id);
        $this->service->assertOwner($harvest);

        $this->service->delete($id);

        return redirect()->route('harvests.index')->with('success', 'Panen berhasil dihapus');
    }
}
