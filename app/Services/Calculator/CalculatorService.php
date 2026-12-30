<?php

namespace App\Services\Calculator;

use App\Contracts\Repositories\CalculatorParameterRepository;
use App\Models\CalculatorComparison;
use App\Models\CalculatorParameter;
use App\Models\CalculatorResult;
use App\Models\CalculatorResultSnapshot;
use App\Models\CalculatorScenario;
use App\Models\ExchangeRate;
use App\Models\GlobalPrice;
use App\Models\Offer;
use App\Models\PriceFormula;
use App\Services\OfferService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CalculatorService
{
    public const INPUT_KEYS = [
        'area_ha',
        'trees_per_ha',
        'ceri_per_tree_kg',
        'rendemen_percent',
        'conservative_rendemen_percent',
        'target_margin_percent',
        'monthly_capacity_gb_kg',
        'monthly_production_kg',
        'ceri_merah_multiplier',
        'collector_fee_per_kg_ceri',
        'koperasi_profit_share_percent',
        'assumed_greenbean_price',
        'ceri_asalan_price',
        'ceri_merah_price',
        'ceri_reject_price',
        'selling_price_per_kg_gb',
        'differential_usd',
    ];

    public const LINK_KEYS = [
        'commodity_id',
        'variety_id',
        'grade_id',
        'land_id',
        'farmer_id',
        'lot_id',
        'global_price_id',
        'exchange_rate_id',
        'price_formula_id',
    ];

    public function __construct(
        protected CalculatorEngine $engine,
        protected CalculatorParameterRepository $parameterRepository,
        protected OfferService $offerService,
    ) {}

    // ---------------------------------------------------------------------
    // Parameters
    // ---------------------------------------------------------------------

    public function parameterMap(): array
    {
        return $this->parameterRepository->forEngine()->mapWithKeys(function (CalculatorParameter $p) {
            return [
                $p->code => [
                    'code' => $p->code,
                    'value' => (float) $p->current_value,
                    'name' => $p->name,
                    'basis' => $p->basis,
                    'unit' => $p->unit,
                    'category' => $p->category,
                    'sort_order' => (int) $p->sort_order,
                    'latest_version' => (int) ($p->latest_version ?? 1),
                    'effective_date' => $p->effective_date?->toDateString(),
                    'source' => $p->source,
                ],
            ];
        })->all();
    }

    public function defaultInputs(): array
    {
        $map = $this->parameterMap();
        $value = fn (string $code, float $fallback = 0.0) => (float) ($map[$code]['value'] ?? $fallback);

        return [
            'area_ha' => $value('default_area_ha', 1),
            'trees_per_ha' => $value('default_trees_per_ha', 1600),
            'ceri_per_tree_kg' => $value('default_ceri_per_tree_kg', 3.75),
            'rendemen_percent' => $value('default_rendemen_percent', 20),
            'conservative_rendemen_percent' => $value('rendemen_conservative_percent', 18.18),
            'target_margin_percent' => $value('default_target_margin_percent', 10),
            'monthly_capacity_gb_kg' => $value('default_monthly_capacity_gb_kg', 2000),
            'monthly_production_kg' => $value('default_monthly_capacity_gb_kg', 2000),
            'ceri_merah_multiplier' => $value('ceri_merah_multiplier', 2),
            'collector_fee_per_kg_ceri' => $value('collector_fee_per_kg_ceri', 500),
            'koperasi_profit_share_percent' => $value('koperasi_profit_share_percent', 20),
            'assumed_greenbean_price' => $value('default_greenbean_price_per_kg', 70000),
            'differential_usd' => $value('default_differential_usd_per_kg', 0.8),
        ];
    }

    public function activeParametersGrouped(): Collection
    {
        return $this->parameterRepository->activeCollection()->groupBy('category');
    }

    // ---------------------------------------------------------------------
    // Calculation
    // ---------------------------------------------------------------------

    public function cleanInputs(array $inputs): array
    {
        $clean = [];
        foreach (self::INPUT_KEYS as $key) {
            if (array_key_exists($key, $inputs) && $inputs[$key] !== null && $inputs[$key] !== '' && is_numeric($inputs[$key])) {
                $clean[$key] = (float) $inputs[$key];
            }
        }

        if (isset($inputs['overrides']) && is_array($inputs['overrides'])) {
            $clean['overrides'] = [];
            foreach ($inputs['overrides'] as $code => $value) {
                if (is_string($code) && is_numeric($value)) {
                    $clean['overrides'][$code] = (float) $value;
                }
            }
        }

        return $clean;
    }

    public function cleanLinks(array $links): array
    {
        $clean = [];
        foreach (self::LINK_KEYS as $key) {
            if (! empty($links[$key])) {
                $clean[$key] = (int) $links[$key];
            }
        }

        return $clean;
    }

    public function preview(array $inputs, array $links = []): array
    {
        $cleanInputs = $this->cleanInputs($inputs);
        $cleanLinks = $this->cleanLinks($links);
        $marketContext = $this->buildMarketContext($cleanLinks, $cleanInputs);

        $engineInputs = $cleanInputs;
        $engineInputs['_market_context'] = $marketContext;

        return $this->engine->calculate($engineInputs, $this->parameterMap());
    }

    public function buildMarketContext(array $links, array $inputs = []): array
    {
        $params = $this->parameterMap();
        $param = fn (string $code, float $fallback = 0.0) => (float) ($params[$code]['value'] ?? $fallback);

        $globalPrice = null;
        if (! empty($links['global_price_id'])) {
            $globalPrice = GlobalPrice::find($links['global_price_id']);
        }
        if (! $globalPrice && ! empty($links['commodity_id'])) {
            $globalPrice = GlobalPrice::active()
                ->where('commodity_id', $links['commodity_id'])
                ->orderByDesc('effective_date')
                ->orderByDesc('id')
                ->first();
        }
        if (! $globalPrice) {
            $globalPrice = GlobalPrice::active()->orderByDesc('effective_date')->orderByDesc('id')->first();
        }

        $rate = null;
        if (! empty($links['exchange_rate_id'])) {
            $rate = ExchangeRate::find($links['exchange_rate_id']);
        }
        if (! $rate) {
            $rate = ExchangeRate::where('currency', 'USD')->orderByDesc('rate_date')->orderByDesc('id')->first()
                ?: ExchangeRate::orderByDesc('rate_date')->orderByDesc('id')->first();
        }

        $formula = null;
        if (! empty($links['price_formula_id'])) {
            $formula = PriceFormula::find($links['price_formula_id']);
        }
        if (! $formula && ! empty($links['commodity_id'])) {
            $formula = PriceFormula::active()->where('commodity_id', $links['commodity_id'])->latest('id')->first();
        }

        $priceUsd = $globalPrice ? (float) $globalPrice->price : $param('default_london_price_usd_per_kg', 2.666);
        $unit = $globalPrice?->unit ?: 'kg';
        $kurs = $rate ? (float) $rate->rate : $param('default_exchange_rate_idr_usd', 18417);
        $differentialUsd = isset($inputs['differential_usd']) && is_numeric($inputs['differential_usd'])
            ? (float) $inputs['differential_usd']
            : $param('default_differential_usd_per_kg', 0.8);

        $priceFormulaIndicative = null;
        if ($formula) {
            $lbPerKg = config('calculator.lb_per_kg', 2.20462);
            $perKgUsd = $priceUsd * ($unit === 'lb' ? $lbPerKg : 1);
            $priceFormulaIndicative = ($perKgUsd * $kurs
                + (float) $formula->processing_cost_per_kg
                + (float) $formula->distribution_cost_per_kg) * (1 + (float) $formula->margin_percent / 100);
        }

        return [
            'is_fallback' => ! $globalPrice && ! $rate,
            'global_price_id' => $globalPrice?->id,
            'source' => $globalPrice?->source,
            'effective_date' => $globalPrice?->effective_date?->toDateString(),
            'price_usd' => $priceUsd,
            'unit' => $unit,
            'exchange_rate_id' => $rate?->id,
            'kurs' => $kurs,
            'rate_date' => $rate?->rate_date?->toDateString(),
            'differential_usd' => $differentialUsd,
            'price_formula_id' => $formula?->id,
            'price_formula_name' => $formula?->name,
            'price_formula_indicative' => $priceFormulaIndicative,
        ];
    }

    public function parameterSnapshotHash(array $paramMap): string
    {
        $values = [];
        foreach ($paramMap as $code => $info) {
            $values[$code] = $info['value'] ?? $info;
        }
        ksort($values);

        return hash('sha256', json_encode($values, JSON_UNESCAPED_UNICODE));
    }

    public function snapshotParameterMap(array $paramMap): array
    {
        $out = [];
        foreach ($paramMap as $code => $info) {
            $out[$code] = [
                'value' => is_array($info) ? (float) ($info['value'] ?? 0) : (float) $info,
                'version' => is_array($info) ? (int) ($info['latest_version'] ?? 1) : 1,
                'name' => is_array($info) ? ($info['name'] ?? $code) : $code,
                'unit' => is_array($info) ? ($info['unit'] ?? null) : null,
                'basis' => is_array($info) ? ($info['basis'] ?? null) : null,
                'category' => is_array($info) ? ($info['category'] ?? null) : null,
            ];
        }

        return $out;
    }

    // ---------------------------------------------------------------------
    // Scenario persistence
    // ---------------------------------------------------------------------

    public function saveScenario(array $data, ?CalculatorScenario $scenario = null): CalculatorScenario
    {
        return DB::transaction(function () use ($data, $scenario) {
            $inputs = $this->cleanInputs($data['inputs'] ?? []);
            $links = $this->cleanLinks($data['links'] ?? $data);

            $payload = array_merge($links, [
                'name' => $data['name'] ?? ($scenario?->name ?: 'Skenario Kalkulator'),
                'description' => $data['description'] ?? $scenario?->description,
                'module' => $data['module'] ?? $scenario?->module ?? 'full',
                'inputs' => $inputs,
            ]);

            if ($scenario) {
                $payload['updated_by'] = Auth::id();
                $scenario->update($payload);
                $scenario->refresh();
            } else {
                $payload['code'] = $this->generateCode();
                $payload['status'] = 'saved';
                $payload['created_by'] = Auth::id();
                $payload['updated_by'] = Auth::id();
                $payload['formula_version'] = config('calculator.formula_version', '1.0');
                $scenario = CalculatorScenario::create($payload);
            }

            return $this->calculateAndPersist($scenario, $data['snapshot_label'] ?? null);
        });
    }

    public function calculateAndPersist(CalculatorScenario $scenario, ?string $snapshotLabel = null): CalculatorScenario
    {
        return DB::transaction(function () use ($scenario, $snapshotLabel) {
            $inputs = $scenario->inputs ?? [];
            $links = [
                'commodity_id' => $scenario->commodity_id,
                'variety_id' => $scenario->variety_id,
                'grade_id' => $scenario->grade_id,
                'land_id' => $scenario->land_id,
                'farmer_id' => $scenario->farmer_id,
                'lot_id' => $scenario->lot_id,
                'global_price_id' => $scenario->global_price_id,
                'exchange_rate_id' => $scenario->exchange_rate_id,
                'price_formula_id' => $scenario->price_formula_id,
            ];

            $result = $this->preview($inputs, $links);
            $paramMap = $this->parameterMap();
            $hash = $this->parameterSnapshotHash($paramMap);
            $summary = $result['summary'];

            CalculatorResult::updateOrCreate(
                ['scenario_id' => $scenario->id],
                [
                    'result' => $result,
                    'parameter_snapshot_hash' => $hash,
                    'total_farm_cost_per_kg_ceri' => $summary['total_farm_cost_per_kg_ceri'],
                    'harga_ceri_merah' => $summary['harga_ceri_merah'],
                    'hpp_per_kg_gb' => $summary['hpp_per_kg_gb'],
                    'selling_price_per_kg_gb' => $summary['selling_price_per_kg_gb'],
                    'profit_monthly' => $summary['profit_monthly'],
                    'bep_units_kg' => $summary['bep_units_kg'],
                    'bep_revenue' => $summary['bep_revenue'],
                    'calculated_at' => now(),
                    'calculated_by' => Auth::id(),
                ]
            );

            $snapshot = $this->createSnapshot($scenario, $result, $paramMap, $inputs, $snapshotLabel, $hash);

            $this->persistCostItems($scenario, $snapshot, $result);

            $scenario->update([
                'formula_version' => config('calculator.formula_version', '1.0'),
                'last_calculated_at' => now(),
            ]);

            return $scenario->refresh()->load(['result', 'latestSnapshot', 'snapshots']);
        });
    }

    public function recalculateScenario(CalculatorScenario $scenario, ?string $label = 'Hitung ulang dengan parameter terbaru'): CalculatorScenario
    {
        return $this->calculateAndPersist($scenario, $label);
    }

    public function duplicateScenario(CalculatorScenario $source): CalculatorScenario
    {
        return $this->saveScenario([
            'name' => $source->name . ' (Salinan)',
            'description' => $source->description,
            'module' => $source->module,
            'inputs' => $source->inputs ?? [],
            'links' => [
                'commodity_id' => $source->commodity_id,
                'variety_id' => $source->variety_id,
                'grade_id' => $source->grade_id,
                'land_id' => $source->land_id,
                'farmer_id' => $source->farmer_id,
                'lot_id' => $source->lot_id,
                'global_price_id' => $source->global_price_id,
                'exchange_rate_id' => $source->exchange_rate_id,
                'price_formula_id' => $source->price_formula_id,
            ],
            'snapshot_label' => 'Duplikasi dari ' . $source->code,
        ]);
    }

    public function deleteScenario(CalculatorScenario $scenario): void
    {
        DB::transaction(function () use ($scenario) {
            $scenario->delete();
        });
    }

    public function createSnapshot(
        CalculatorScenario $scenario,
        array $result,
        array $paramMap,
        array $inputs,
        ?string $label = null,
        ?string $hash = null
    ): CalculatorResultSnapshot {
        $version = ((int) CalculatorResultSnapshot::where('scenario_id', $scenario->id)->max('version')) + 1;
        $snapshotParams = $this->snapshotParameterMap($paramMap);
        $hash = $hash ?: $this->parameterSnapshotHash($paramMap);

        return CalculatorResultSnapshot::create([
            'scenario_id' => $scenario->id,
            'version' => $version,
            'label' => $label ?: 'Snapshot v' . $version,
            'inputs' => array_merge($inputs, [
                '_market_context' => $result['sections']['market_reference'] ?? null,
            ]),
            'parameters' => $snapshotParams,
            'formula_version' => $result['formula_version'] ?? config('calculator.formula_version', '1.0'),
            'result' => $result,
            'snapshot_hash' => hash('sha256', $hash . json_encode($result, JSON_UNESCAPED_UNICODE)),
            'saved_by' => Auth::id(),
        ]);
    }

    protected function persistCostItems(CalculatorScenario $scenario, CalculatorResultSnapshot $snapshot, array $result): void
    {
        \App\Models\CalculatorCostItem::where('scenario_id', $scenario->id)->delete();

        $sections = $result['sections'];
        $rows = [];
        $sort = 0;

        foreach (($sections['cultivation']['items'] ?? []) as $item) {
            $rows[] = [
                'scenario_id' => $scenario->id,
                'snapshot_id' => $snapshot->id,
                'parameter_code' => $item['parameter_code'] ?? null,
                'code' => $item['code'] ?? Str::slug($item['name'] ?? 'item'),
                'name' => $item['name'] ?? '-',
                'category' => $item['category'] ?? 'budidaya',
                'basis' => $item['basis'] ?? 'value',
                'quantity' => $item['quantity'] ?? 1,
                'unit' => $item['unit'] ?? null,
                'unit_cost' => $item['unit_cost'] ?? 0,
                'amount_per_unit' => $item['amount_per_unit'] ?? 0,
                'total_amount' => $item['total_amount'] ?? 0,
                'sort_order' => $sort++,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (($sections['production']['items'] ?? []) as $item) {
            $rows[] = [
                'scenario_id' => $scenario->id,
                'snapshot_id' => $snapshot->id,
                'parameter_code' => $item['parameter_code'] ?? null,
                'code' => $item['code'] ?? Str::slug($item['name'] ?? 'item'),
                'name' => $item['name'] ?? '-',
                'category' => 'pascapanen',
                'basis' => $item['basis'] ?? 'per_kg_gb',
                'quantity' => $item['quantity'] ?? 1,
                'unit' => $item['unit'] ?? null,
                'unit_cost' => $item['unit_cost'] ?? 0,
                'amount_per_unit' => $item['amount_per_unit'] ?? 0,
                'total_amount' => $item['total_amount'] ?? 0,
                'sort_order' => $sort++,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Biaya operasional tetap dialokasikan per kg GB.
        foreach ($this->parameterRepository->forEngine()->where('category', 'operasional') as $op) {
            $value = (float) $op->current_value;
            $capacity = (float) ($result['sections']['production']['monthly_capacity_gb_kg'] ?? 0);
            $perKg = $capacity > 0 ? $value / $capacity : 0;
            $rows[] = [
                'scenario_id' => $scenario->id,
                'snapshot_id' => $snapshot->id,
                'parameter_code' => $op->code,
                'code' => $op->code,
                'name' => $op->name,
                'category' => 'operasional',
                'basis' => $op->basis ?: 'per_month',
                'quantity' => 1,
                'unit' => $op->unit,
                'unit_cost' => $value,
                'amount_per_unit' => $perKg,
                'total_amount' => $value,
                'sort_order' => $sort++,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if ($rows) {
            \App\Models\CalculatorCostItem::insert($rows);
        }
    }

    protected function generateCode(): string
    {
        $base = 'KALK-' . now()->format('Ymd') . '-';
        $count = CalculatorScenario::withTrashed()->where('code', 'like', $base . '%')->count();

        do {
            $code = $base . str_pad((string) (++$count), 4, '0', STR_PAD_LEFT);
        } while (CalculatorScenario::withTrashed()->where('code', $code)->exists());

        return $code;
    }

    // ---------------------------------------------------------------------
    // Comparison
    // ---------------------------------------------------------------------

    public function compare(array $scenarioIds, ?string $name = null, ?string $notes = null): array
    {
        $ids = array_values(array_unique(array_map('intval', $scenarioIds)));
        $scenarios = CalculatorScenario::with(['result', 'creator'])
            ->whereIn('id', $ids)
            ->get()
            ->sortBy(fn ($s) => array_search($s->id, $ids))
            ->values();

        $metrics = [
            'total_farm_cost_per_kg_ceri' => 'Biaya Budidaya / kg Ceri',
            'harga_ceri_merah' => 'Harga Ceri Merah / kg',
            'raw_material_per_kg_gb' => 'Bahan Baku / kg GB',
            'variable_processing_per_kg_gb' => 'Biaya Proses Variabel / kg GB',
            'overhead_per_kg_gb' => 'Overhead Tetap / kg GB',
            'hpp_per_kg_gb' => 'HPP / kg GB',
            'selling_price_per_kg_gb' => 'Harga Jual / kg GB',
            'profit_monthly' => 'Laba Bulanan',
            'bep_units_kg' => 'BEP (kg)',
            'bep_revenue' => 'Omzet BEP',
        ];

        $columns = [];
        foreach ($scenarios as $scenario) {
            $r = $scenario->result?->result ?? [];
            $sections = $r['sections'] ?? [];
            $columns[] = [
                'id' => $scenario->id,
                'code' => $scenario->code,
                'name' => $scenario->name,
                'creator' => $scenario->creator?->name,
                'values' => [
                    'total_farm_cost_per_kg_ceri' => $r['summary']['total_farm_cost_per_kg_ceri'] ?? 0,
                    'harga_ceri_merah' => $r['summary']['harga_ceri_merah'] ?? 0,
                    'raw_material_per_kg_gb' => $sections['production']['raw_material_per_kg_gb'] ?? 0,
                    'variable_processing_per_kg_gb' => $sections['production']['variable_processing_per_kg_gb'] ?? 0,
                    'overhead_per_kg_gb' => $sections['production']['overhead_per_kg_gb'] ?? 0,
                    'hpp_per_kg_gb' => $r['summary']['hpp_per_kg_gb'] ?? 0,
                    'selling_price_per_kg_gb' => $r['summary']['selling_price_per_kg_gb'] ?? 0,
                    'profit_monthly' => $r['summary']['profit_monthly'] ?? 0,
                    'bep_units_kg' => $r['summary']['bep_units_kg'] ?? 0,
                    'bep_revenue' => $r['summary']['bep_revenue'] ?? 0,
                ],
            ];
        }

        $comparison = [
            'metrics' => $metrics,
            'columns' => $columns,
            'rendemen_comparison' => $scenarios->map(fn ($s) => [
                'scenario_id' => $s->id,
                'name' => $s->name,
                'rendemen_percent' => $s->inputs['rendemen_percent'] ?? null,
                'conservative_rendemen_percent' => $s->inputs['conservative_rendemen_percent'] ?? null,
                'ideal_hpp' => $s->result?->result['sections']['rendemen_comparison']['ideal']['hpp_per_kg_gb'] ?? null,
                'conservative_hpp' => $s->result?->result['sections']['rendemen_comparison']['conservative']['hpp_per_kg_gb'] ?? null,
            ])->values()->all(),
        ];

        $saved = null;
        if ($name) {
            $saved = CalculatorComparison::create([
                'name' => $name,
                'scenario_ids' => $ids,
                'comparison' => $comparison,
                'notes' => $notes,
                'created_by' => Auth::id(),
            ]);
        }

        return [
            'scenarios' => $scenarios,
            'comparison' => $comparison,
            'saved' => $saved,
        ];
    }

    // ---------------------------------------------------------------------
    // Offer integration (explicit confirmation required)
    // ---------------------------------------------------------------------

    public function createOfferFromScenario(CalculatorScenario $scenario, array $data, bool $confirmed): Offer
    {
        abort_unless($confirmed, 422, 'Konfirmasi eksplisit diperlukan sebelum menggunakan hasil kalkulator dalam penawaran.');

        $snapshot = null;
        if (! empty($data['snapshot_id'])) {
            $snapshot = $scenario->snapshots()->where('id', (int) $data['snapshot_id'])->first();
            abort_unless($snapshot, 422, 'Snapshot yang dipilih bukan milik skenario ini.');
        }
        if (! $snapshot) {
            $snapshot = $scenario->snapshots()->first();
        }
        if (! $snapshot) {
            $scenario = $this->calculateAndPersist($scenario, 'Snapshot sebelum penawaran');
            $snapshot = $scenario->snapshots()->firstOrFail();
        }

        $duration = $snapshot->result['summary']['selling_price_per_kg_gb'] ?? 0;

        $lotId = $data['lot_id'] ?? $scenario->lot_id;
        $commodityId = $data['commodity_id'] ?? $scenario->commodity_id;

        if (! $lotId && ! $commodityId) {
            abort(422, 'Tautkan skenario ke komoditas atau LOT terlebih dahulu sebelum membuat penawaran.');
        }

        $offerData = [
            'direction' => $data['direction'] ?? 'sale',
            'receiver_id' => $data['receiver_id'],
            'lot_id' => $lotId,
            'commodity_id' => $commodityId,
            'variety_id' => $data['variety_id'] ?? $scenario->variety_id,
            'grade_id' => $data['grade_id'] ?? $scenario->grade_id,
            'quantity_kg' => $data['quantity_kg'],
            'unit_price' => $data['unit_price'] ?? $duration,
            'currency' => $data['currency'] ?? 'IDR',
            'valid_until' => $data['valid_until'] ?? null,
            'notes' => $data['notes'] ?? ('Dibuat dari skenario kalkulator ' . $scenario->code . ' snapshot v' . $snapshot->version),
            'offerer_id' => Auth::id(),
            'calculator_scenario_id' => $scenario->id,
            'calculator_snapshot_id' => $snapshot->id,
        ];

        return $this->offerService->create($offerData);
    }

    // ---------------------------------------------------------------------
    // Dashboard data
    // ---------------------------------------------------------------------

    public function dashboardData(?int $userId = null, bool $viewAll = true): array
    {
        $query = CalculatorScenario::with(['result', 'creator'])
            ->whereHas('result')
            ->when(! $viewAll && $userId, fn ($q) => $q->where('created_by', $userId))
            ->orderByDesc('last_calculated_at')
            ->orderByDesc('id');

        $recent = (clone $query)->limit(10)->get();
        $all = (clone $query)->get();

        $latest = $recent->first();
        $latestResult = $latest?->result?->result ?? null;

        $chartScenarios = $all->sortBy('id')->take(-10)->values();

        $costStructure = [
            'labels' => ['Bahan Baku', 'Proses Variabel', 'Overhead Tetap'],
            'values' => $latestResult ? [
                $latestResult['sections']['production']['raw_material_per_kg_gb'] ?? 0,
                $latestResult['sections']['production']['variable_processing_per_kg_gb'] ?? 0,
                $latestResult['sections']['production']['overhead_per_kg_gb'] ?? 0,
            ] : [],
        ];

        $ceriPrices = [
            'labels' => $chartScenarios->pluck('name')->all(),
            'asalan' => $chartScenarios->map(fn ($s) => (float) ($s->result?->result['summary']['harga_ceri_asalan'] ?? 0))->all(),
            'merah' => $chartScenarios->map(fn ($s) => (float) ($s->result?->result['summary']['harga_ceri_merah'] ?? 0))->all(),
            'reject' => $chartScenarios->map(fn ($s) => (float) ($s->result?->result['summary']['harga_ceri_reject'] ?? 0))->all(),
        ];

        $hppRendemen = [
            'labels' => $chartScenarios->pluck('name')->all(),
            'ideal' => $chartScenarios->map(fn ($s) => (float) ($s->result?->result['sections']['rendemen_comparison']['ideal']['hpp_per_kg_gb'] ?? 0))->all(),
            'conservative' => $chartScenarios->map(fn ($s) => (float) ($s->result?->result['sections']['rendemen_comparison']['conservative']['hpp_per_kg_gb'] ?? 0))->all(),
        ];

        $sellingPrices = [
            'labels' => $chartScenarios->pluck('name')->all(),
            'hpp' => $chartScenarios->map(fn ($s) => (float) ($s->result?->result['summary']['hpp_per_kg_gb'] ?? 0))->all(),
            'selling' => $chartScenarios->map(fn ($s) => (float) ($s->result?->result['summary']['selling_price_per_kg_gb'] ?? 0))->all(),
        ];

        $distribution = $latestResult['sections']['distribution']['components'] ?? [];
        $valueDistribution = [
            'labels' => collect($distribution)->pluck('label')->values()->all(),
            'amounts' => collect($distribution)->pluck('amount')->map(fn ($v) => (float) $v)->values()->all(),
            'percents' => collect($distribution)->pluck('percent')->map(fn ($v) => (float) $v)->values()->all(),
        ];

        return [
            'total_scenarios' => $all->count(),
            'total_snapshots' => CalculatorResultSnapshot::when(! $viewAll && $userId, fn ($q) => $q->whereHas('scenario', fn ($sq) => $sq->where('created_by', $userId)))->count(),
            'total_parameters' => $this->parameterRepository->activeCollection()->count(),
            'latest' => $latest,
            'latest_result' => $latestResult,
            'recent' => $recent,
            'charts' => [
                'cost_structure' => $costStructure,
                'ceri_prices' => $ceriPrices,
                'hpp_rendemen' => $hppRendemen,
                'selling_prices' => $sellingPrices,
                'value_distribution' => $valueDistribution,
            ],
        ];
    }
}
