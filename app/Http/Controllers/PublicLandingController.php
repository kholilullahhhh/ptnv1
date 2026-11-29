<?php

namespace App\Http\Controllers;

use App\Models\CoffeeCommodity;
use App\Models\GlobalPrice;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

class PublicLandingController extends Controller
{
    public function index()
    {
        $globalPrices = Cache::remember('public_landing_global_prices', 300, function () {
            return GlobalPrice::query()
                ->with(['commodity:id,name', 'variety:id,name'])
                ->active()
                ->orderByDesc('effective_date')
                ->orderByDesc('fetched_at')
                ->limit(6)
                ->get(['id', 'commodity_id', 'variety_id', 'source', 'price', 'currency', 'unit', 'effective_date', 'fetched_at', 'status']);
        });

        $commodities = Cache::remember('public_landing_commodities', 300, function () {
            return CoffeeCommodity::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']);
        });

        $latestPrice = $globalPrices->first();

        $auth = [
            'check' => auth()->check(),
            'dashboardUrl' => Route::has('dashboard') ? route('dashboard') : url('/dashboard'),
            'loginUrl' => Route::has('login') ? route('login') : url('/login'),
            'registerUrl' => Route::has('register') ? route('register') : null,
            'registrationEnabled' => get_setting('allow_registration', '1') === '1',
        ];

        return view('pages.public.landing', compact('globalPrices', 'commodities', 'latestPrice', 'auth'));
    }
}
