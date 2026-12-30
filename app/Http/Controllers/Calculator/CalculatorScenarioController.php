<?php

namespace App\Http\Controllers\Calculator;

use App\Exports\CalculatorScenarioExport;
use App\Helpers\ResponseHelper;
use App\Http\Requests\CalculatorComparisonRequest;
use App\Http\Requests\CalculatorScenarioRequest;
use App\Http\Requests\CalculatorUseInOfferRequest;
use App\Models\CalculatorComparison;
use App\Models\CalculatorScenario;
use App\Models\CoffeeLot;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class CalculatorScenarioController extends CalculatorBaseController
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $viewAll = $user->hasPermission('calculator.cap.view-all-history', 'read');
        $scenarios = app(\App\Contracts\Repositories\CalculatorScenarioRepository::class)
            ->paginated($request->all(), $user->id, $viewAll);

        $comparisons = CalculatorComparison::with('creator')->orderByDesc('created_at')->limit(10)->get();

        return view('pages.calculator.history.index', array_merge($this->commonViewData(), [
            'pageTitle' => 'Riwayat Simulasi',
            'pageSubtitle' => 'Semua skenario kalkulator yang tersimpan beserta snapshot, perbandingan, dan ekspor.',
            'scenarios' => $scenarios,
            'comparisons' => $comparisons,
            'viewAll' => $viewAll,
        ]));
    }

    public function store(CalculatorScenarioRequest $request)
    {
        $scenario = $this->service->saveScenario([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'module' => $request->input('module', 'full'),
            'inputs' => $request->input('inputs', []),
            'links' => $this->linksFromRequest($request),
            'snapshot_label' => $request->input('snapshot_label') ?: 'Snapshot awal',
        ]);

        if ($request->expectsJson()) {
            return ResponseHelper::success(['scenario_id' => $scenario->id], 'Skenario berhasil disimpan.');
        }

        return redirect()
            ->route('calculator.scenarios.show', $scenario->id)
            ->with('success', 'Skenario kalkulator berhasil disimpan.');
    }

    public function show(Request $request, int $scenario)
    {
        $scenario = CalculatorScenario::with([
            'result', 'snapshots.saver', 'creator', 'updater', 'costItems',
            'commodity', 'variety', 'grade', 'farmer', 'land', 'lot', 'globalPrice', 'exchangeRate', 'priceFormula',
        ])->findOrFail($scenario);
        $this->authorizeScenarioView($scenario);

        $selectedSnapshot = null;
        if ($request->filled('snapshot')) {
            $selectedSnapshot = $scenario->snapshots->firstWhere('id', (int) $request->input('snapshot'));
        }
        $selectedSnapshot = $selectedSnapshot ?: $scenario->latestSnapshot ?? $scenario->snapshots->first();
        $result = $selectedSnapshot?->result ?? $scenario->result?->result;

        $users = User::where('id', '!=', auth()->id())->orderBy('name')->get();

        return view('pages.calculator.history.show', array_merge($this->commonViewData(), [
            'pageTitle' => 'Detail Skenario',
            'pageSubtitle' => $scenario->name,
            'scenario' => $scenario,
            'result' => $result,
            'snapshots' => $scenario->snapshots,
            'selectedSnapshot' => $selectedSnapshot,
            'offerUsers' => $users,
        ]));
    }

    public function update(CalculatorScenarioRequest $request, int $scenario)
    {
        $scenario = CalculatorScenario::findOrFail($scenario);
        $this->authorizeScenarioEdit($scenario);

        $updated = $this->service->saveScenario([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'module' => $request->input('module', $scenario->module),
            'inputs' => $request->input('inputs', $scenario->inputs ?? []),
            'links' => $this->linksFromRequest($request),
            'snapshot_label' => $request->input('snapshot_label') ?: 'Perubahan skenario',
        ], $scenario);

        if ($request->expectsJson()) {
            return ResponseHelper::success(['scenario_id' => $updated->id], 'Skenario diperbarui.');
        }

        return redirect()
            ->route('calculator.scenarios.show', $updated->id)
            ->with('success', 'Skenario berhasil diperbarui dan snapshot baru tersimpan.');
    }

    public function recalculate(Request $request, int $scenario)
    {
        $scenario = CalculatorScenario::findOrFail($scenario);
        $this->authorizeScenarioEdit($scenario);
        $updated = $this->service->recalculateScenario($scenario, $request->input('snapshot_label') ?: 'Hitung ulang dengan parameter terbaru');

        if ($request->expectsJson()) {
            return ResponseHelper::success(['scenario_id' => $updated->id], 'Skenario dihitung ulang.');
        }

        return redirect()
            ->route('calculator.scenarios.show', $updated->id)
            ->with('success', 'Skenario dihitung ulang dengan parameter terbaru.');
    }

    public function destroy(Request $request, int $scenario)
    {
        $scenario = CalculatorScenario::findOrFail($scenario);
        $this->authorizeScenarioEdit($scenario);
        $code = $scenario->code;
        $this->service->deleteScenario($scenario);

        if ($request->expectsJson()) {
            return ResponseHelper::success(null, 'Skenario ' . $code . ' dihapus.');
        }

        return redirect()
            ->route('calculator.scenarios.index')
            ->with('success', 'Skenario ' . $code . ' dihapus.');
    }

    public function duplicate(int $scenario)
    {
        $source = CalculatorScenario::findOrFail($scenario);
        $this->authorizeScenarioView($source);
        $copy = $this->service->duplicateScenario($source);

        return redirect()
            ->route('calculator.scenarios.show', $copy->id)
            ->with('success', 'Skenario berhasil diduplikasi.');
    }

    public function compare(CalculatorComparisonRequest $request)
    {
        $data = $this->service->compare(
            $request->input('scenario_ids'),
            $request->input('name'),
            $request->input('notes')
        );

        if ($request->expectsJson()) {
            return ResponseHelper::success($data, 'Perbandingan selesai.');
        }

        return view('pages.calculator.history.compare', array_merge($this->commonViewData(), [
            'pageTitle' => 'Perbandingan Skenario',
            'pageSubtitle' => 'Bandingkan HPP, harga jual, laba, BEP, dan rendemen antar skenario.',
            'scenarios' => $data['scenarios'],
            'comparison' => $data['comparison'],
            'savedComparison' => $data['saved'],
        ]));
    }

    public function showComparison(int $comparison)
    {
        $saved = CalculatorComparison::with('creator')->findOrFail($comparison);
        $scenarios = CalculatorScenario::with(['result', 'creator'])
            ->whereIn('id', $saved->scenario_ids ?? [])
            ->get();

        return view('pages.calculator.history.compare', array_merge($this->commonViewData(), [
            'pageTitle' => 'Perbandingan Skenario',
            'pageSubtitle' => $saved->name,
            'scenarios' => $scenarios,
            'comparison' => $saved->comparison,
            'savedComparison' => $saved,
        ]));
    }

    public function exportPdf(Request $request, int $scenario)
    {
        [$scenario, $result, $snapshot] = $this->resolveExportData($request, $scenario);
        $pdf = Pdf::loadView('pages.calculator.pdf', [
            'scenario' => $scenario,
            'result' => $result,
            'snapshot' => $snapshot,
            'printedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('kalkulator-' . $scenario->code . '.pdf');
    }

    public function exportExcel(Request $request, int $scenario)
    {
        [$scenario, $result, $snapshot] = $this->resolveExportData($request, $scenario);

        return Excel::download(
            new CalculatorScenarioExport($scenario, $result, $snapshot),
            'kalkulator-' . $scenario->code . '.xlsx'
        );
    }

    public function print(Request $request, int $scenario)
    {
        [$scenario, $result, $snapshot] = $this->resolveExportData($request, $scenario);

        return view('pages.calculator.print', [
            'scenario' => $scenario,
            'result' => $result,
            'snapshot' => $snapshot,
            'printedAt' => now(),
        ]);
    }

    public function useInOffer(CalculatorUseInOfferRequest $request, int $scenario)
    {
        $scenario = CalculatorScenario::findOrFail($scenario);
        $this->authorizeScenarioView($scenario);

        $validated = $request->validated();
        $offer = $this->service->createOfferFromScenario(
            $scenario,
            $validated,
            $request->input('confirmed') === '1' || $request->input('confirmed') === 'on' || $request->input('confirmed') === true || $request->input('confirmed') === 'yes'
        );

        if ($request->expectsJson()) {
            return ResponseHelper::success([
                'offer_id' => $offer->id,
                'redirect' => route('offers.show', $offer->id),
            ], 'Penawaran berhasil dibuat dari snapshot kalkulator.');
        }

        return redirect()
            ->route('offers.show', $offer->id)
            ->with('success', 'Penawaran ' . $offer->code . ' dibuat dari snapshot kalkulator.');
    }

    protected function resolveExportData(Request $request, int $scenarioId): array
    {
        $scenario = CalculatorScenario::with(['result', 'snapshots', 'creator', 'commodity', 'variety', 'grade', 'lot'])
            ->findOrFail($scenarioId);
        $this->authorizeScenarioView($scenario);

        $snapshot = null;
        if ($request->filled('snapshot')) {
            $snapshot = $scenario->snapshots->firstWhere('id', (int) $request->input('snapshot'));
        }
        $snapshot = $snapshot ?: $scenario->latestSnapshot ?? $scenario->snapshots->first();
        $result = $snapshot?->result ?? $scenario->result?->result;

        abort_if(! $result, 422, 'Skenario belum memiliki hasil perhitungan.');

        return [$scenario, $result, $snapshot];
    }
}
