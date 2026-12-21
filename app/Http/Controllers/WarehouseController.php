<?php

namespace App\Http\Controllers;

use App\Services\WarehouseService;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function __construct(protected WarehouseService $service) {}

    public function index(Request $request)
    {
        $stocks = $this->service->getPaginated($request->all());
        $summary = $this->service->summary();
        $byCommodity = $this->service->byCommodity();
        $stokGudang = $this->service->stokGudang($request->all());
        $intakes = $this->service->intakes(10);

        return view('pages.warehouse.index', compact('stocks', 'summary', 'byCommodity', 'stokGudang', 'intakes'));
    }
}
