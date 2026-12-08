<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $service) {}
    public function index(Request $request)
    {
        $payments = $this->service->getPaginated($request->all());
        return view('pages.payments.index', compact('payments'));
    }
    public function create()
    {
        $users = User::where('id', '!=', auth()->id())->orderBy('name')->get();
        $contracts = \App\Models\Contract::orderByDesc('id')->get();
        $transactions = \App\Models\Transaction::orderByDesc('id')->get();
        return view('pages.payments.create', compact('users', 'contracts', 'transactions'));
    }
    public function store(\App\Http\Requests\PaymentRequest $request)
    {
        $this->service->create($request->validated());
        return redirect()->route('payments.index')->with('success', 'Pembayaran dicatat (pending).');
    }
    public function confirm(int $id)
    {
        $this->service->confirm($id);
        return redirect()->route('payments.index')->with('success', 'Pembayaran dikonfirmasi.');
    }
    public function reject(int $id)
    {
        $this->service->reject($id);
        return redirect()->route('payments.index')->with('success', 'Pembayaran ditolak.');
    }
}
