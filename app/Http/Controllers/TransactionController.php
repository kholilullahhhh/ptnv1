<?php
namespace App\Http\Controllers;
use App\Models\Transaction;
use App\Services\TransactionService;
class TransactionController extends Controller {
  public function __construct(protected TransactionService $service) {}
  public function index() { $transactions = $this->service->visible(); return view('pages.transactions.index', compact('transactions')); }
  public function show(int $id) { $tx = Transaction::with(['seller','buyer','offer','items.lot','payments'])->findOrFail($id); $this->service->assertParty($tx); return view('pages.transactions.show', compact('tx')); }
}
