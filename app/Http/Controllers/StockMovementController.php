<?php

namespace App\Http\Controllers;

use App\Services\StockMovementService;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function __construct(protected StockMovementService $service) {}

    public function index(Request $request)
    {
        $movements = $this->service->getPaginated($request->all());
        return view('pages.stock.index', compact('movements'));
    }
}
