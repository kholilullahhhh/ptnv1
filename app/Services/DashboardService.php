<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\CoffeeCommodity;
use App\Models\CoffeeHarvest;
use App\Models\CoffeeLot;
use App\Models\CoffeeProcessing;
use App\Models\Contract;
use App\Models\FarmerLand;
use App\Models\FarmerProfile;
use App\Models\GlobalPrice;
use App\Models\InventoryStock;
use App\Models\Offer;
use App\Models\Organization;
use App\Models\Payment;
use App\Models\Role;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function adminStats(): array
    {
        return [
            'farmers' => FarmerProfile::count(),
            'kelompok' => Organization::where('type', 'kelompok')->count(),
            'cooperatives' => Organization::where('type', 'cooperative')->count(),
            'exporters' => Organization::where('type', 'exporter')->count(),
            'lands_total' => FarmerLand::count(),
            'lands_pending' => FarmerLand::whereIn('status', ['submitted', 'revision'])->count(),
            'lots_total' => CoffeeLot::count(),
            'transactions_total' => Transaction::count(),
            'stock_available_kg' => (float) InventoryStock::sum('quantity_kg'),
            'contracts_active' => Contract::whereIn('status', ['active', 'partially_fulfilled'])->count(),
        ];
    }

    /**
     * Statistik aktor Prosesor: pengolahan, hasil olahan, QC, dan serah terima.
     */
    public function prosesorStats(int $userId): array
    {
        $base = CoffeeProcessing::query()->where('processor_id', $userId);

        return [
            'total' => (clone $base)->count(),
            'processed_kg' => (float) (clone $base)->sum('input_kg'),
            'output_kg' => (float) (clone $base)->sum('output_kg'),
            'qc_passed' => (clone $base)->where('status', 'qc_passed')->count(),
            'in_warehouse' => (clone $base)->where('status', 'in_warehouse')->count(),
            'available_source_kg' => (float) InventoryStock::query()
                ->where('owner_id', '!=', $userId)
                ->sum('quantity_kg'),
        ];
    }

    /**
     * Proses pengolahan terbaru milik prosesor.
     */
    public function recentProcessings(int $userId, int $limit = 6)
    {
        return CoffeeProcessing::with(['sourceLot', 'outputLot', 'qcGrade'])
            ->where('processor_id', $userId)
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Statistik operasional petugas gudang.
     */
    public function warehouseStats(): array
    {
        $totals = InventoryStock::query()
            ->selectRaw('COALESCE(SUM(quantity_kg), 0) as total_kg')
            ->selectRaw('COALESCE(SUM(reserved_kg), 0) as reserved_kg')
            ->selectRaw('COUNT(DISTINCT lot_id) as lot_count')
            ->selectRaw('COUNT(DISTINCT location) as location_count')
            ->first();

        $total = (float) ($totals->total_kg ?? 0);
        $reserved = (float) ($totals->reserved_kg ?? 0);

        return [
            'total_kg' => $total,
            'reserved_kg' => $reserved,
            'available_kg' => max(0, $total - $reserved),
            'lot_count' => (int) ($totals->lot_count ?? 0),
            'location_count' => (int) ($totals->location_count ?? 0),
            'movements_today' => StockMovement::whereDate('created_at', now()->toDateString())->count(),
            'movements_month' => StockMovement::where('created_at', '>=', now()->startOfMonth())->count(),
        ];
    }

    /**
     * Pergerakan stok terbaru (semua pemilik) untuk dashboard gudang.
     */
    public function recentStockMovements(int $limit = 8)
    {
        return StockMovement::with(['lot', 'fromOwner', 'toOwner'])
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Sebaran stok per komoditas.
     *
     * @return array<int, object{label: string, total: float, reserved: float}>
     */
    public function stockByCommodity(): array
    {
        return DB::table('inventory_stocks')
            ->join('coffee_commodities', 'coffee_commodities.id', '=', 'inventory_stocks.commodity_id')
            ->selectRaw('coffee_commodities.name as label')
            ->selectRaw('COALESCE(SUM(inventory_stocks.quantity_kg), 0) as total')
            ->selectRaw('COALESCE(SUM(inventory_stocks.reserved_kg), 0) as reserved')
            ->groupBy('coffee_commodities.name')
            ->orderByDesc('total')
            ->get()
            ->all();
    }

    public function userCountsByRole(): array
    {
        return Role::withCount('users')
            ->orderBy('id')
            ->get()
            ->mapWithKeys(fn (Role $role) => [$role->name => (int) $role->users_count])
            ->toArray();
    }

    public function latestGlobalPrices(int $limit = 5)
    {
        return GlobalPrice::with(['commodity:id,name', 'variety:id,name'])
            ->orderByDesc('effective_date')
            ->orderByDesc('fetched_at')
            ->limit($limit)
            ->get();
    }

    public function transactionTrend(string $period = '30d'): array
    {
        [$start, $groupExpr, $labelFormat] = $this->periodConfig($period, 'transacted_at');

        $rows = Transaction::query()
            ->whereNotNull('transacted_at')
            ->where('transacted_at', '>=', $start)
            ->selectRaw("$groupExpr as period_key")
            ->selectRaw('COUNT(*) as total_count')
            ->selectRaw('COALESCE(SUM(total_amount),0) as total_amount')
            ->groupBy('period_key')
            ->orderBy('period_key')
            ->get();

        return [
            'labels' => $rows->map(fn ($r) => $this->formatPeriodLabel($r->period_key, $period))->values()->all(),
            'counts' => $rows->pluck('total_count')->map(fn ($v) => (int) $v)->values()->all(),
            'amounts' => $rows->pluck('total_amount')->map(fn ($v) => (float) $v)->values()->all(),
        ];
    }

    public function transactionStatusDistribution(): array
    {
        $rows = Transaction::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();
        return [
            'labels' => $rows->pluck('status')->map(fn ($s) => ucfirst(str_replace('_', ' ', (string) $s)))->values()->all(),
            'values' => $rows->pluck('total')->map(fn ($v) => (int) $v)->values()->all(),
        ];
    }

    public function lotGradeDistribution(): array
    {
        $rows = CoffeeLot::leftJoin('coffee_grades', 'coffee_grades.id', '=', 'coffee_lots.grade_id')
            ->selectRaw("COALESCE(coffee_grades.name, 'Belum dinilai') as label")
            ->selectRaw('COUNT(coffee_lots.id) as total')
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();
        return [
            'labels' => $rows->pluck('label')->values()->all(),
            'values' => $rows->pluck('total')->map(fn ($v) => (int) $v)->values()->all(),
        ];
    }

    public function pendingLands(int $limit = 5)
    {
        return FarmerLand::with(['farmer:id,name', 'assignments.collector:id,name'])
            ->whereIn('status', ['submitted', 'revision'])
            ->latest('submitted_at')
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function recentTransactions(int $limit = 5)
    {
        return Transaction::with(['seller:id,name', 'buyer:id,name'])
            ->latest('transacted_at')
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function recentActivities(int $limit = 8)
    {
        return ActivityLog::with('user:id,name')->latest()->take($limit)->get();
    }

    public function operationalAlerts(): array
    {
        $alerts = [];
        $pendingLands = FarmerLand::whereIn('status', ['submitted', 'revision'])->count();
        if ($pendingLands > 0) {
            $alerts[] = ['type' => 'warning', 'icon' => 'ri-map-pin-line', 'message' => "$pendingLands lahan menunggu verifikasi/revisi.", 'route' => route('lands.index')];
        }
        $pendingPayments = Payment::where('status', 'pending')->count();
        if ($pendingPayments > 0) {
            $alerts[] = ['type' => 'info', 'icon' => 'ri-bank-card-line', 'message' => "$pendingPayments pembayaran menunggu konfirmasi.", 'route' => route('payments.index')];
        }
        $openOffers = Offer::where('status', 'pending')->count();
        if ($openOffers > 0) {
            $alerts[] = ['type' => 'primary', 'icon' => 'ri-exchange-dollar-line', 'message' => "$openOffers penawaran masih pending.", 'route' => route('offers.index')];
        }
        $expiringContracts = Contract::whereIn('status', ['active', 'partially_fulfilled'])
            ->whereNotNull('end_date')
            ->whereBetween('end_date', [now()->toDateString(), now()->addDays(30)->toDateString()])
            ->count();
        if ($expiringContracts > 0) {
            $alerts[] = ['type' => 'danger', 'icon' => 'ri-file-warning-line', 'message' => "$expiringContracts kontrak mendekati tenggat 30 hari.", 'route' => route('contracts.index')];
        }
        return $alerts;
    }

    public function stockSummary(): array
    {
        return [
            'total_kg' => (float) InventoryStock::sum('quantity_kg'),
            'reserved_kg' => (float) InventoryStock::sum('reserved_kg'),
            'by_commodity' => InventoryStock::join('coffee_commodities', 'coffee_commodities.id', '=', 'inventory_stocks.commodity_id')
                ->selectRaw('coffee_commodities.name as label, COALESCE(SUM(inventory_stocks.quantity_kg),0) as total')
                ->groupBy('coffee_commodities.name')->orderByDesc('total')->limit(5)->get(),
        ];
    }

    public function rfqContractSummary(): array
    {
        // RFQ/shipment modules may not be implemented; detect tables safely.
        $hasRfq = \Illuminate\Support\Facades\Schema::hasTable('rfqs');
        $hasShipments = \Illuminate\Support\Facades\Schema::hasTable('shipments');
        return [
            'rfq_available' => $hasRfq,
            'shipments_available' => $hasShipments,
            'contracts_active' => Contract::whereIn('status', ['active', 'partially_fulfilled'])->count(),
            'contracts_done' => Contract::whereIn('status', ['fulfilled', 'cancelled', 'expired'])->count(),
        ];
    }

    private function periodConfig(string $period, string $column): array
    {
        $now = now();
        $driver = DB::connection()->getDriverName();
        $dateDay = $driver === 'sqlite' ? "date($column)" : "DATE($column)";
        $dateMonth = $driver === 'sqlite' ? "strftime('%Y-%m', $column)" : "DATE_FORMAT($column, '%Y-%m')";
        return match ($period) {
            '7d' => [$now->copy()->subDays(6)->startOfDay(), $dateDay, 'd M'],
            '90d' => [$now->copy()->subDays(89)->startOfDay(), $dateDay, 'd M'],
            '6m' => [$now->copy()->subMonths(5)->startOfMonth(), $dateMonth, 'M Y'],
            '1y' => [$now->copy()->subMonths(11)->startOfMonth(), $dateMonth, 'M Y'],
            default => [$now->copy()->subDays(29)->startOfDay(), $dateDay, 'd M'],
        };
    }

    private function formatPeriodLabel(string $key, string $period): string
    {
        try {
            if (in_array($period, ['6m', '1y'], true)) {
                return Carbon::createFromFormat('Y-m', $key)->translatedFormat('M Y');
            }
            return Carbon::parse($key)->translatedFormat('d M');
        } catch (\Throwable) {
            return $key;
        }
    }

    // --- kept for existing role dashboards
    public function foundationStats(): array
    {
        return [
            'users' => User::count(),
            'farmers' => FarmerProfile::count(),
            'organizations' => Organization::count(),
            'commodities' => CoffeeCommodity::count(),
        ];
    }

    public function activitiesForUser(int $userId, int $limit = 8)
    {
        return ActivityLog::with('user')->where('user_id', $userId)->latest()->take($limit)->get();
    }

    public function organizationForUser(int $userId): ?Organization
    {
        return Organization::where('user_id', $userId)->first();
    }

    public function farmerProfileForUser(int $userId): ?FarmerProfile
    {
        return FarmerProfile::with([
            'group' => fn ($query) => $query->withCount('profiles'),
            'group.leader',
        ])->where('user_id', $userId)->first();
    }
}
