<?php

namespace App\Http\Controllers;

use App\Models\CoffeeLot;
use App\Models\CoffeeQualityInspection;
use App\Services\InspectionService;

class InspectionController extends Controller
{
    public function __construct(
        protected InspectionService $service
    ) {}

    /**
     * Admin/collector: semua. Pemilik lot: miliknya sendiri.
     */
    public function index()
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        $query = CoffeeQualityInspection::with(['lot.owner', 'inspector', 'grade'])->latest('inspected_at');

        if (! in_array($slug, ['super-admin', 'admin', 'collector'], true)) {
            $query->whereHas('lot', fn ($q) => $q->where('owner_id', $user->id));
        }

        $inspections = $query->get();

        return view('pages.inspections.index', compact('inspections'));
    }

    public function create()
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin', 'collector'], true)) {
            $lots = CoffeeLot::with('owner')->orderBy('code')->get();
        } else {
            $lots = CoffeeLot::where('owner_id', $user->id)->orderBy('code')->get();
        }

        return view('pages.inspections.create', compact('lots'));
    }

    public function store(\App\Http\Requests\InspectionRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('inspections.index')->with('success', 'Inspeksi kualitas tercatat');
    }

    /**
     * Admin menyelesaikan inspeksi pending (W3).
     */
    public function finalize(int $id)
    {
        $this->service->finalize($id);

        return redirect()->route('inspections.index')->with('success', 'Inspeksi diselesaikan');
    }
}
