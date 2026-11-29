<?php
namespace App\Http\Requests;
class ContractRequest extends BaseRequest {
  public function rules(): array {
    return [
      'buyer_id' => 'required|exists:users,id',
      'seller_id' => 'required|exists:users,id|different:buyer_id',
      'commodity_id' => 'required|exists:coffee_commodities,id',
      'grade_id' => 'nullable|exists:coffee_grades,id',
      'quantity_kg' => 'required|numeric|min:0.01',
      'unit_price' => 'required|numeric|min:0',
      'currency' => 'nullable|string|max:10',
      'start_date' => 'nullable|date',
      'end_date' => 'nullable|date|after_or_equal:start_date',
      'status' => 'nullable|in:draft,active,partially_fulfilled,fulfilled,cancelled,expired',
      'payment_terms' => 'nullable|array',
    ];
  }
}
