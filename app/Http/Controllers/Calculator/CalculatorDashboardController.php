<?php

namespace App\Http\Controllers\Calculator;

use Illuminate\Http\Request;

class CalculatorDashboardController extends CalculatorBaseController
{
    public function index(Request $request)
    {
        $canViewAll = auth()->user()?->hasPermission('calculator.cap.view-all-history', 'read') ?? false;

        $dashboard = $this->service->dashboardData(auth()->id(), $canViewAll);

        return view('pages.calculator.dashboard', array_merge($this->commonViewData(), [
            'dashboard' => $dashboard,
            'pageTitle' => 'Dashboard Kalkulator',
            'pageSubtitle' => 'Ringkasan simulasi, struktur biaya, dan sebaran nilai perdagangan kopi dari data tersimpan.',
        ]));
    }
}
