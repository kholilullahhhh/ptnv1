<?php
namespace App\Http\Requests;
class OfferRequest extends BaseRequest {
  public function rules(): array {
    return [
      'direction' => 'required|in:purchase,sale',
      'receiver_id' => 'required|exists:users,id',
      'lot_id' => 'required|exists:coffee_lots,id',
      'quantity_kg' => 'required|numeric|min:0.01',
      'unit_price' => 'required|numeric|min:0',
      'currency' => 'nullable|string|max:10',
      'valid_until' => 'nullable|date|after_or_equal:today',
      'notes' => 'nullable|string',
    ];
  }
}
