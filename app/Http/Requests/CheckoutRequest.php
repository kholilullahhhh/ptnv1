<?php

namespace App\Http\Requests;

class CheckoutRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'customer_name' => 'required|string|max:150',
            'customer_email' => 'required|email|max:150',
            'customer_phone' => 'required|string|max:40',
            'shipping_address' => 'required|string|max:500',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'customer_name' => trim((string) $this->customer_name),
            'customer_email' => strtolower(trim((string) $this->customer_email)),
            'customer_phone' => trim((string) $this->customer_phone),
            'shipping_address' => trim((string) $this->shipping_address),
        ]);
    }
}
