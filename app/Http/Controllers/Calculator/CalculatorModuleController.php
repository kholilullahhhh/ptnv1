<?php

namespace App\Http\Controllers\Calculator;

use App\Helpers\ResponseHelper;
use App\Http\Requests\CalculatorPreviewRequest;
use App\Models\CalculatorScenario;
use App\Services\Calculator\CalculatorService;
use Illuminate\Http\Request;

class CalculatorModuleController extends CalculatorBaseController
{
    public const MODULES = [
        'cultivation' => [
            'title' => 'Kalkulator Biaya Budidaya',
            'subtitle' => 'Hitung biaya pra-panen dan panen per kg ceri dari parameter master yang dapat diverifikasi.',
            'view' => 'pages.calculator.cultivation',
            'record' => 'cultivation',
        ],
        'ceri-price' => [
            'title' => 'Kalkulator Harga Ceri',
            'subtitle' => 'Turunkan harga ceri asalan, ceri merah, dan reject dari biaya budidaya serta multiplier yang dapat diatur.',
            'view' => 'pages.calculator.ceri-price',
            'record' => 'full',
        ],
        'production' => [
            'title' => 'Kalkulator Produksi Green Bean',
            'subtitle' => 'Konversi ceri merah menjadi green bean dengan rendemen ideal 5:1 dan konservatif 5,5:1.',
            'view' => 'pages.calculator.production',
            'record' => 'production',
        ],
        'hpp' => [
            'title' => 'Kalkulator HPP dan Harga Jual',
            'subtitle' => 'Susun HPP per kg green bean lalu tetapkan harga jual berdasarkan target margin.',
            'view' => 'pages.calculator.hpp',
            'record' => 'hpp',
        ],
        'profit-bep' => [
            'title' => 'Kalkulator Profit dan BEP',
            'subtitle' => 'Analisis laba bulanan dan titik pulang pokok dengan model biaya tetap dan variabel.',
            'view' => 'pages.calculator.profit-bep',
            'record' => 'profit-bep',
        ],
        'distribution' => [
            'title' => 'Simulasi Distribusi Nilai',
            'subtitle' => 'Bagi nilai akhir green bean ke Petani, Kolektor, Prosesor, dan Koperasi berdasarkan komponen rumus.',
            'view' => 'pages.calculator.distribution',
            'record' => 'distribution',
        ],
    ];

    public function index(Request $request, ?string $module = null)
    {
        $module = $module ?: $request->route('module') ?: 'cultivation';
        abort_unless(isset(self::MODULES[$module]), 404);

        $scenario = $this->resolveScenario($request);
        $defaultInputs = $this->service->defaultInputs();
        $inputs = old('inputs', $scenario?->inputs ? array_merge($defaultInputs, $scenario->inputs) : $defaultInputs);
        $links = $scenario ? [
            'commodity_id' => $scenario->commodity_id,
            'variety_id' => $scenario->variety_id,
            'grade_id' => $scenario->grade_id,
            'land_id' => $scenario->land_id,
            'farmer_id' => $scenario->farmer_id,
            'lot_id' => $scenario->lot_id,
            'global_price_id' => $scenario->global_price_id,
            'exchange_rate_id' => $scenario->exchange_rate_id,
            'price_formula_id' => $scenario->price_formula_id,
        ] : [
            'commodity_id' => old('commodity_id'),
            'variety_id' => old('variety_id'),
            'grade_id' => old('grade_id'),
            'land_id' => old('land_id'),
            'farmer_id' => old('farmer_id'),
            'lot_id' => old('lot_id'),
            'global_price_id' => old('global_price_id'),
            'exchange_rate_id' => old('exchange_rate_id'),
            'price_formula_id' => old('price_formula_id'),
        ];

        $result = null;
        $selectedSnapshot = null;
        if ($scenario) {
            if ($request->filled('snapshot')) {
                $selectedSnapshot = $scenario->snapshots->firstWhere('id', (int) $request->input('snapshot'));
            }
            $selectedSnapshot = $selectedSnapshot ?: $scenario->latestSnapshot ?? $scenario->snapshots->first();
            $result = $selectedSnapshot?->result ?? $scenario->result?->result;
        }

        $meta = self::MODULES[$module];

        return view($meta['view'], array_merge($this->commonViewData(), [
            'module' => $module,
            'pageTitle' => $meta['title'],
            'pageSubtitle' => $meta['subtitle'],
            'recordModule' => $meta['record'],
            'scenario' => $scenario,
            'inputs' => $inputs,
            'links' => $links,
            'result' => $result,
            'snapshots' => $scenario?->snapshots ?? collect(),
            'selectedSnapshot' => $selectedSnapshot,
        ]));
    }

    public function calculate(CalculatorPreviewRequest $request, ?string $module = null)
    {
        $module = $module ?: $request->route('module') ?: 'cultivation';
        abort_unless(isset(self::MODULES[$module]), 404);

        $validated = $request->validated();
        $inputs = $request->input('inputs', []);
        $links = $this->linksFromRequest($request);

        if ($request->boolean('save_scenario')) {
            $name = trim((string) $request->input('name', ''));
            if ($name === '') {
                $name = self::MODULES[$module]['title'] . ' ' . now()->format('d/m/Y H:i');
            }

            $scenario = $this->service->saveScenario([
                'name' => $name,
                'description' => $request->input('description'),
                'module' => self::MODULES[$module]['record'],
                'inputs' => $inputs,
                'links' => $links,
                'snapshot_label' => 'Simpan dari ' . self::MODULES[$module]['title'],
            ]);

            if ($request->expectsJson()) {
                return ResponseHelper::success([
                    'scenario_id' => $scenario->id,
                    'redirect' => route('calculator.scenarios.show', $scenario->id),
                ], 'Skenario berhasil disimpan.');
            }

            return redirect()
                ->route('calculator.scenarios.show', $scenario->id)
                ->with('success', 'Skenario kalkulator berhasil disimpan.');
        }

        try {
            $result = $this->service->preview($inputs, $links);
        } catch (\RuntimeException $e) {
            if ($request->expectsJson()) {
                return ResponseHelper::error($e->getMessage());
            }

            return back()->withInput()->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            return ResponseHelper::success($result, 'Perhitungan selesai.');
        }

        $meta = self::MODULES[$module];
        $defaultInputs = $this->service->defaultInputs();
        $scenario = $request->filled('scenario_id')
            ? CalculatorScenario::with(['result', 'snapshots', 'creator'])->find((int) $request->input('scenario_id'))
            : null;
        if ($scenario) {
            $this->authorizeScenarioView($scenario);
        }

        return view($meta['view'], array_merge($this->commonViewData(), [
            'module' => $module,
            'pageTitle' => $meta['title'],
            'pageSubtitle' => $meta['subtitle'],
            'recordModule' => $meta['record'],
            'scenario' => $scenario,
            'inputs' => array_merge($defaultInputs, $this->service->cleanInputs($inputs)),
            'links' => $links,
            'result' => $result,
            'snapshots' => $scenario?->snapshots ?? collect(),
            'selectedSnapshot' => null,
        ]));
    }
}
