<?php
namespace App\Http\Requests;
class PaymentRequest extends BaseRequest {
  public function rules(): array {
    return [
      'contract_id' => 'nullable|exists:contracts,id',
      'transaction_id' => 'nullable|exists:transactions,id',
      'payee_id' => 'required|exists:users,id',
      'amount' => 'required|numeric|min:0.01',
      'currency' => 'nullable|string|max:10',
      'method' => 'required|in:transfer,cash,other',
      'paid_at' => 'nullable|date',
      'reference' => 'nullable|string|max:255',
      'notes' => 'nullable|string',
    ];
  }
}
