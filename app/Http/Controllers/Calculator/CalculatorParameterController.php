<?php

namespace App\Http\Controllers\Calculator;

use App\Helpers\ResponseHelper;
use App\Http\Requests\CalculatorParameterRequest;
use App\Models\CalculatorParameter;
use App\Services\Calculator\CalculatorParameterService;
use Illuminate\Http\Request;

class CalculatorParameterController extends CalculatorBaseController
{
    public function __construct(
        \App\Services\Calculator\CalculatorService $service,
        protected CalculatorParameterService $parameterService
    ) {
        parent::__construct($service);
    }

    public function index(Request $request)
    {
        $parameters = $this->parameterService->getPaginated($request->all());

        return view('pages.calculator.parameters.index', array_merge($this->commonViewData(), [
            'pageTitle' => 'Pengaturan Parameter',
            'pageSubtitle' => 'Kelola parameter master kalkulator beserta versi, sumber, tanggal efektif, dan status aktif.',
            'parameters' => $parameters,
            'categories' => CalculatorParameter::CATEGORIES,
        ]));
    }

    public function create()
    {
        return view('pages.calculator.parameters.create', array_merge($this->commonViewData(), [
            'pageTitle' => 'Tambah Parameter',
            'pageSubtitle' => 'Tambahkan parameter master baru untuk mesin kalkulator.',
            'parameter' => new CalculatorParameter([
                'basis' => 'per_kg_gb',
                'value_type' => 'decimal',
                'is_active' => true,
                'effective_date' => now(),
                'current_value' => 0,
                'category' => 'budidaya',
            ]),
            'categories' => CalculatorParameter::CATEGORIES,
        ]));
    }

    public function store(CalculatorParameterRequest $request)
    {
        $this->parameterService->create($request->validated());

        return redirect()
            ->route('calculator.parameters.index')
            ->with('success', 'Parameter master berhasil ditambahkan.');
    }

    public function edit(int $parameter)
    {
        $model = $this->parameterService->find($parameter);

        return view('pages.calculator.parameters.edit', array_merge($this->commonViewData(), [
            'pageTitle' => 'Ubah Parameter',
            'pageSubtitle' => $model->name,
            'parameter' => $model,
            'versions' => $model->versions()->with('changedBy')->get(),
            'categories' => CalculatorParameter::CATEGORIES,
        ]));
    }

    public function update(CalculatorParameterRequest $request, int $parameter)
    {
        $this->parameterService->update($parameter, $request->validated());

        if ($request->expectsJson()) {
            return ResponseHelper::success(null, 'Parameter master diperbarui dan versi baru tercatat.');
        }

        return redirect()
            ->route('calculator.parameters.edit', $parameter)
            ->with('success', 'Parameter master diperbarui dan versi baru tercatat.');
    }

    public function destroy(Request $request, int $parameter)
    {
        $this->parameterService->delete($parameter);

        if ($request->expectsJson()) {
            return ResponseHelper::success(null, 'Parameter master berhasil dihapus/nonaktifkan.');
        }

        return redirect()
            ->route('calculator.parameters.index')
            ->with('success', 'Parameter master berhasil dihapus/nonaktifkan.');
    }

    public function versions(int $parameter)
    {
        $versions = $this->parameterService->versions($parameter);

        return ResponseHelper::success($versions, 'Riwayat versi parameter.');
    }
}
