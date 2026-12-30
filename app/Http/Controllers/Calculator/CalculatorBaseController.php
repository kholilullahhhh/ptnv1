<?php

namespace App\Http\Controllers\Calculator;

use App\Http\Controllers\Controller;
use App\Models\CalculatorParameter;
use App\Models\CalculatorScenario;
use App\Models\CoffeeCommodity;
use App\Models\CoffeeGrade;
use App\Models\CoffeeLot;
use App\Models\CoffeeVariety;
use App\Models\ExchangeRate;
use App\Models\FarmerLand;
use App\Models\GlobalPrice;
use App\Models\PriceFormula;
use App\Models\User;
use App\Services\Calculator\CalculatorService;
use Illuminate\Http\Request;

abstract class CalculatorBaseController extends Controller
{
    public function __construct(protected CalculatorService $service) {}

    protected function commonViewData(): array
    {
        $user = auth()->user();

        return [
            'defaultInputs' => $this->service->defaultInputs(),
            'parametersByCategory' => $this->service->activeParametersGrouped(),
            'parameterCategories' => CalculatorParameter::CATEGORIES,
            'commodities' => CoffeeCommodity::where('is_active', true)->orderBy('name')->get(),
            'varieties' => CoffeeVariety::where('is_active', true)->orderBy('klon')->get(),
            'grades' => CoffeeGrade::where('is_active', true)->orderBy('sort_order')->get(),
            'lands' => FarmerLand::with('farmer')->orderBy('name')->limit(200)->get(),
            'farmers' => User::farmers()->orderBy('name')->get(),
            'lots' => CoffeeLot::with(['owner', 'commodity'])->orderByDesc('id')->limit(100)->get(),
            'globalPrices' => GlobalPrice::active()->orderByDesc('effective_date')->limit(30)->get(),
            'exchangeRates' => ExchangeRate::orderByDesc('rate_date')->limit(30)->get(),
            'priceFormulas' => PriceFormula::active()->orderBy('name')->get(),
            'canSimulate' => $user?->hasPermission('calculator.cap.simulate', 'create') ?? false,
            'canEditParameter' => $user?->hasPermission('calculator.cap.edit-parameter', 'update') ?? false,
            'canDeleteSimulation' => $user?->hasPermission('calculator.cap.delete-simulation', 'delete') ?? false,
            'canManageParameters' => $user && (
                $user->hasPermission('calculator.cap.manage-parameters', 'create')
                || $user->hasPermission('calculator.cap.manage-parameters', 'update')
                || $user->hasPermission('calculator.cap.manage-parameters', 'delete')
            ),
            'canViewAllHistory' => $user?->hasPermission('calculator.cap.view-all-history', 'read') ?? false,
            'canExport' => $user?->hasPermission('calculator.cap.export', 'read') ?? false,
            'canUseInOffer' => $user?->hasPermission('calculator.cap.use-in-offer', 'create') ?? false,
        ];
    }

    protected function authorizeScenarioView(CalculatorScenario $scenario): void
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }
        if ((int) $scenario->created_by === (int) $user->id) {
            return;
        }
        if ($user->hasPermission('calculator.cap.view-all-history', 'read')) {
            return;
        }
        abort(403, 'Anda tidak memiliki izin melihat skenario milik pengguna lain.');
    }

    protected function authorizeScenarioEdit(CalculatorScenario $scenario): void
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }
        if ((int) $scenario->created_by === (int) $user->id) {
            return;
        }
        if ($user->hasPermission('calculator.cap.view-all-history', 'read')) {
            return;
        }
        abort(403, 'Anda tidak memiliki izin mengubah skenario milik pengguna lain.');
    }

    protected function resolveScenario(Request $request): ?CalculatorScenario
    {
        if (! $request->filled('scenario')) {
            return null;
        }
        $scenario = CalculatorScenario::with(['result', 'snapshots', 'creator'])
            ->findOrFail((int) $request->input('scenario'));
        $this->authorizeScenarioView($scenario);

        return $scenario;
    }

    protected function linksFromRequest(Request $request): array
    {
        $links = [];
        foreach (CalculatorService::LINK_KEYS as $key) {
            if ($request->filled($key)) {
                $links[$key] = (int) $request->input($key);
            }
        }

        return $links;
    }
}
