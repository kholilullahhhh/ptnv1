<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Resources\Web\DashboardResource;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $service) {}

    /**
     * GET /api/v1/web/dashboard?period=30d
     */
    public function __invoke(Request $request): DashboardResource
    {
        $user = $request->user()->loadMissing('role');
        $roleSlug = $user->role->slug ?? '';
        $userId = $user->id;

        // Pengganti pemilihan view: frontend memakai "type" untuk menentukan tampilan dashboard
        $type = match ($roleSlug) {
            'super-admin', 'admin' => 'admin',
            'farmer' => 'farmer',
            'pengepul' => 'pengepul',
            'collector' => 'collector',
            'cooperative' => 'cooperative',
            'exporter' => 'exporter',
            default => 'user',
        };

        $period = in_array($request->get('period'), ['7d', '30d', '90d', '6m', '1y'], true)
            ? $request->get('period')
            : '30d';

        $data = match ($roleSlug) {
            'super-admin', 'admin' => [
                'stats' => $this->service->adminStats(),
                'userChart' => $this->service->userCountsByRole(),
                'activities' => $this->service->recentActivities(8),
                'globalPrices' => $this->service->latestGlobalPrices(5),
                'trend' => $this->service->transactionTrend($period),
                'statusDist' => $this->service->transactionStatusDistribution(),
                'gradeDist' => $this->service->lotGradeDistribution(),
                'pendingLands' => $this->service->pendingLands(5),
                'recentTransactions' => $this->service->recentTransactions(5),
                'alerts' => $this->service->operationalAlerts(),
                'stockSummary' => $this->service->stockSummary(),
                'rfqContractSummary' => $this->service->rfqContractSummary(),
                'period' => $period,
            ],
            'farmer' => [
                'profile' => $this->service->farmerProfileForUser($userId),
                'menuCount' => $user->role->menus()->count(),
                'activities' => $this->service->activitiesForUser($userId),
            ],
            'pengepul', 'cooperative' => [
                'organization' => $this->service->organizationForUser($userId),
                'stats' => $this->service->foundationStats(),
                'menuCount' => $user->role->menus()->count(),
                'activities' => $this->service->recentActivities(),
            ],
            'exporter' => [
                'organization' => $this->service->organizationForUser($userId),
                'stats' => $this->service->foundationStats(),
                'menuCount' => $user->role->menus()->count(),
                'activities' => $this->service->recentActivities(),
            ],
            'collector' => [
                'menuCount' => $user->role->menus()->count(),
                'activities' => $this->service->activitiesForUser($userId),
            ],
            default => [],
        };

        return (new DashboardResource($type, $data))
            ->additional(['success' => true]);
    }
}
