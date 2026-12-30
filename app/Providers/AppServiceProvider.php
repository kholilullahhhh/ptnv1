<?php

namespace App\Providers;

use App\Helpers\ViewConfigHelper;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Repository bindings (contract => concrete)
        $this->app->bind(
            \App\Contracts\Repositories\UserRepository::class,
            \App\Repositories\UserRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\RoleRepository::class,
            \App\Repositories\RoleRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\MenuRepository::class,
            \App\Repositories\MenuRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\ProductsRepository::class,
            \App\Repositories\ProductsRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\CatalogOrderRepository::class,
            \App\Repositories\CatalogOrderRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\OrganizationRepository::class,
            \App\Repositories\OrganizationRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\FarmerProfileRepository::class,
            \App\Repositories\FarmerProfileRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\FarmerGroupRepository::class,
            \App\Repositories\FarmerGroupRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\CoffeeCommodityRepository::class,
            \App\Repositories\CoffeeCommodityRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\CoffeeVarietyRepository::class,
            \App\Repositories\CoffeeVarietyRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\CoffeeGradeRepository::class,
            \App\Repositories\CoffeeGradeRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\FarmerLandRepository::class,
            \App\Repositories\FarmerLandRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\CollectorAssignmentRepository::class,
            \App\Repositories\CollectorAssignmentRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\LandVerificationRepository::class,
            \App\Repositories\LandVerificationRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\CollectorReportRepository::class,
            \App\Repositories\CollectorReportRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\CoffeeHarvestRepository::class,
            \App\Repositories\CoffeeHarvestRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\CoffeeLotRepository::class,
            \App\Repositories\CoffeeLotRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\LotLineageRepository::class,
            \App\Repositories\LotLineageRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\CoffeeQualityInspectionRepository::class,
            \App\Repositories\CoffeeQualityInspectionRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\GlobalPriceRepository::class,
            \App\Repositories\GlobalPriceRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\ExchangeRateRepository::class,
            \App\Repositories\ExchangeRateRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\PriceFormulaRepository::class,
            \App\Repositories\PriceFormulaRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\PriceCalculationRepository::class,
            \App\Repositories\PriceCalculationRepository::class
        );
        $this->app->bind(\App\Contracts\Repositories\OfferRepository::class, \App\Repositories\OfferRepository::class);
        $this->app->bind(\App\Contracts\Repositories\TransactionRepository::class, \App\Repositories\TransactionRepository::class);
        $this->app->bind(\App\Contracts\Repositories\TransactionItemRepository::class, \App\Repositories\TransactionItemRepository::class);
        $this->app->bind(\App\Contracts\Repositories\InventoryStockRepository::class, \App\Repositories\InventoryStockRepository::class);
        $this->app->bind(\App\Contracts\Repositories\StockMovementRepository::class, \App\Repositories\StockMovementRepository::class);
        $this->app->bind(
            \App\Contracts\Repositories\CoffeeProcessingRepository::class,
            \App\Repositories\CoffeeProcessingRepository::class
        );
        $this->app->bind(\App\Contracts\Repositories\ContractRepository::class, \App\Repositories\ContractRepository::class);
        $this->app->bind(\App\Contracts\Repositories\PaymentRepository::class, \App\Repositories\PaymentRepository::class);

        // Kalkulator Perdagangan Kopi
        $this->app->bind(
            \App\Contracts\Repositories\CalculatorParameterRepository::class,
            \App\Repositories\CalculatorParameterRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\CalculatorScenarioRepository::class,
            \App\Repositories\CalculatorScenarioRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\CalculatorSnapshotRepository::class,
            \App\Repositories\CalculatorSnapshotRepository::class
        );
        $this->app->bind(
            \App\Contracts\Repositories\CalculatorComparisonRepository::class,
            \App\Repositories\CalculatorComparisonRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Define Gates for authorization
        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            if ($user->role && $user->role->slug === 'super-admin') {
                return true;
            }
        });

        \Illuminate\Support\Facades\Gate::define('access', function ($user, $slug, $action) {
            return $user->hasPermission($slug, $action);
        });

        // Use Bootstrap 5 for pagination
        \Illuminate\Pagination\Paginator::useBootstrapFive();

        // Create Helper alias for ViewConfigHelper
        if (! class_exists('Helper')) {
            class_alias(ViewConfigHelper::class, 'Helper');
        }

        // Blade directive for settings
        \Illuminate\Support\Facades\Blade::directive('setting', function ($expression) {
            return "<?php echo get_setting($expression); ?>";
        });

        // Share menu data with all views
        View::composer('*', function ($view) {
            $menus = collect();

            // Only authenticated users get a sidebar; guests see none.
            $role = auth()->check() ? auth()->user()->role : null;

            if ($role) {
                $menus = $role->menus()
                    ->where('menus.is_active', true)
                    ->whereNull('menus.parent_id')
                    ->wherePivot('can_read', true)
                    ->with(['children' => function ($q) use ($role) {
                        $q->where('menus.is_active', true)
                            ->whereHas('roles', function ($rq) use ($role) {
                                $rq->where('roles.id', $role->id)->where('can_read', true);
                            })->orderBy('menus.order_no');
                    }])
                    ->orderBy('order_no')
                    ->get();
            }

            $view->with('menuData', [$menus]);
            $view->with('menuHorizontal', [[]]); // Placeholder
        });

        // Share template variables config from Database or defaults
        $settingService = app(\App\Services\SettingService::class);

        config([
            'variables' => [
                'templateName' => $settingService->get('app_name', 'COFTRACE'),
                'templateDescription' => $settingService->get('app_description', 'Base project builder'),
                'templateKeyword' => $settingService->get('app_keywords', 'laravel, dashboard'),
                'templateLogo' => $settingService->get('app_logo'),
                'templateFavicon' => $settingService->get('app_favicon'),
                'templateVersion' => '1.0.0',
                'templateFree' => false,
                'templatePrefix' => '',
                'templateSuffix' => '',
                'templateDomain' => 'localhost',
                'templateAuthor' => 'COFTRACE',
                'templateAuthorUrl' => '#',
                'creatorName' => 'COFTRACE',
                'creatorUrl' => '#',
                'documentation' => 'https://demos.pixinvent.com/materialize-html-admin-template/documentation/',
                'contactEmail' => $settingService->get('contact_email'),
                'contactPhone' => $settingService->get('contact_phone'),
                'socialInstagram' => $settingService->get('social_instagram'),
            ],
        ]);
    }
}
