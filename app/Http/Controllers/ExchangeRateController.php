<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\ExchangeRate;
use App\Services\ExchangeRateService;
use Illuminate\Http\Request;

class ExchangeRateController extends Controller
{
    public function __construct(
        protected ExchangeRateService $service
    ) {}

    public function index(Request $request)
    {
        $rates = $this->service->getPaginated($request->all());

        return view('pages.rates.index', compact('rates'));
    }

    public function create()
    {
        return view('pages.rates.create');
    }

    public function store(\App\Http\Requests\ExchangeRateRequest $request)
    {
        try {
            $this->service->create($request->validated());

            return redirect()->route('rates.index')->with('success', 'Kurs tersimpan');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withInput()->with('error', 'Kurs untuk mata uang dan tanggal tersebut sudah ada.');
        }
    }

    public function edit(int $id)
    {
        $rate = ExchangeRate::findOrFail($id);

        return view('pages.rates.edit', compact('rate'));
    }

    public function update(\App\Http\Requests\ExchangeRateRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());

        return redirect()->route('rates.index')->with('success', 'Kurs diperbarui');
    }

    public function destroy(int $id)
    {
        try {
            $this->service->delete($id);

            return redirect()->route('rates.index')->with('success', 'Kurs dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus kurs');
        }
    }
}
