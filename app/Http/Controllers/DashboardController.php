<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $service)
    {
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $roleSlug = $user->role->slug ?? '';
        $userId = $user->id;

        $view = match ($roleSlug) {
            'super-admin', 'admin' => 'pages.dashboard.admin',
            'farmer' => 'pages.dashboard.farmer',
            'pengepul' => 'pages.dashboard.pengepul',
            'collector' => 'pages.dashboard.collector',
            'cooperative' => 'pages.dashboard.cooperative',
            'exporter' => 'pages.dashboard.exporter',
            default => 'pages.dashboard.user',
        };

        $period = in_array($request->get('period'), ['7d','30d','90d','6m','1y'], true) ? $request->get('period') : '30d';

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

        return view($view, $data);
    }
}
