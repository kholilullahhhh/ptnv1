<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\User;
use App\Services\ContractService;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function __construct(protected ContractService $service) {}
    public function index(Request $request)
    {
        $contracts = $this->service->getPaginated($request->all());
        return view('pages.contracts.index', compact('contracts'));
    }
    public function create()
    {
        $users = User::orderBy('name')->get();
        $commodities = \App\Models\CoffeeCommodity::where('is_active', true)->orderBy('name')->get();
        $grades = \App\Models\CoffeeGrade::where('is_active', true)->orderBy('sort_order')->get();
        return view('pages.contracts.create', compact('users', 'commodities', 'grades'));
    }
    public function store(\App\Http\Requests\ContractRequest $request)
    {
        $this->service->create($request->validated());
        return redirect()->route('contracts.index')->with('success', 'Kontrak berhasil dibuat.');
    }
    public function show(int $id)
    {
        $contract = Contract::with(['buyer', 'seller', 'commodity', 'grade', 'payments', 'transactions'])->findOrFail($id);
        $this->service->assertParty($contract);
        return view('pages.contracts.show', compact('contract'));
    }
    public function edit(int $id)
    {
        $contract = Contract::findOrFail($id);
        $this->service->assertParty($contract);
        $users = User::orderBy('name')->get();
        $commodities = \App\Models\CoffeeCommodity::where('is_active', true)->orderBy('name')->get();
        $grades = \App\Models\CoffeeGrade::where('is_active', true)->orderBy('sort_order')->get();
        return view('pages.contracts.edit', compact('contract', 'users', 'commodities', 'grades'));
    }
    public function update(\App\Http\Requests\ContractRequest $request, int $id)
    {
        $contract = Contract::findOrFail($id);
        $this->service->assertParty($contract);
        $data = $request->validated();
        $data['total_value'] = (float)$data['quantity_kg'] * (float)$data['unit_price'];
        $this->service->update($id, $data);
        return redirect()->route('contracts.index')->with('success', 'Kontrak diperbarui.');
    }
}
