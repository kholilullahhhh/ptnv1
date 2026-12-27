<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProcessingRequest;
use App\Models\CoffeeLot;
use App\Models\CoffeeProcessing;
use App\Models\Role;
use App\Models\User;
use App\Services\ProcessingService;
use Illuminate\Http\Request;

class ProcessingController extends Controller
{
    public function __construct(protected ProcessingService $service) {}

    public function index(Request $request)
    {
        $processings = $this->service->getPaginated($request->all());

        return view('pages.processings.index', compact('processings'));
    }

    public function create()
    {
        $sourceLots = CoffeeLot::with(['owner', 'variety', 'grade'])
            ->whereIn('status', ['available', 'reserved'])
            ->where('remaining_kg', '>', 0)
            ->orderBy('code')
            ->get();

        $processTypes = CoffeeProcessing::PROCESS_TYPES;
        $methods = CoffeeProcessing::METHODS;

        $processors = in_array(auth()->user()->role->slug ?? '', ['super-admin', 'admin'], true)
            ? User::whereHas('role', fn ($q) => $q->where('slug', 'prosesor'))->orderBy('name')->get()
            : collect();

        return view('pages.processings.create', compact('sourceLots', 'processTypes', 'methods', 'processors'));
    }

    public function store(ProcessingRequest $request)
    {
        $processing = $this->service->create($request->validated());

        return redirect()->route('processings.show', $processing->id)
            ->with('success', "Proses '{$processing->code}' berhasil dicatat.");
    }

    public function show(int $id)
    {
        $processing = $this->service->find($id);
        $this->service->authorizeView($processing);

        $processing->load(['processor', 'sourceLot', 'outputLot.originLand', 'outputLot.grade', 'qcGrade', 'cooperative', 'intake', 'sourceLot.owner']);

        $cooperatives = in_array(auth()->user()->role->slug ?? '', ['super-admin', 'admin', 'prosesor'], true)
            ? User::whereHas('role', fn ($q) => $q->where('slug', 'cooperative'))->orderBy('name')->get()
            : collect();

        return view('pages.processings.show', compact('processing', 'cooperatives'));
    }

    public function qc(Request $request, int $id)
    {
        $data = $request->validate([
            'qc_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'moisture_content' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'defect_count' => ['nullable', 'integer', 'min:0'],
            'cup_notes' => ['nullable', 'string'],
            'qc_notes' => ['nullable', 'string'],
        ]);

        $processing = $this->service->qc($id, $data);

        return redirect()->route('processings.show', $processing->id)
            ->with('success', 'Hasil QC berhasil dicatat.');
    }

    public function handover(Request $request, int $id)
    {
        $data = $request->validate([
            'cooperative_id' => ['nullable', 'exists:users,id'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $processing = $this->service->handover($id, $data);

        return redirect()->route('processings.show', $processing->id)
            ->with('success', 'Hasil olahan berhasil diserahkan ke gudang Koperasi.');
    }
}
