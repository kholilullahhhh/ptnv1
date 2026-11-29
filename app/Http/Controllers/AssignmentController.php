<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignmentRequest;
use App\Models\CollectorAssignment;
use App\Services\AssignmentService;

class AssignmentController extends Controller
{
    public function __construct(
        protected AssignmentService $service
    ) {}

    /**
     * Admin melihat semua; collector hanya penugasan miliknya.
     */
    public function index()
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        $query = CollectorAssignment::with(['land.farmer', 'collector', 'assigner'])->latest();

        if ($slug === 'collector') {
            $query->where('collector_id', $user->id);
        }

        $assignments = $query->get();

        return view('pages.assignments.index', compact('assignments'));
    }

    public function create()
    {
        $lands = $this->service->assignableLands();
        $collectors = $this->service->collectors();

        return view('pages.assignments.create', compact('lands', 'collectors'));
    }

    public function store(AssignmentRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('assignments.index')->with('success', 'Penugasan berhasil dibuat');
    }

    /**
     * Collector memulai penugasan (W1).
     */
    public function start(int $id)
    {
        $this->service->start($id);

        return redirect()->route('assignments.index')->with('success', 'Penugasan dimulai');
    }

    public function destroy(int $id)
    {
        try {
            $this->service->cancel($id);

            return redirect()->route('assignments.index')->with('success', 'Penugasan dibatalkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membatalkan penugasan: ' . $e->getMessage());
        }
    }
}
