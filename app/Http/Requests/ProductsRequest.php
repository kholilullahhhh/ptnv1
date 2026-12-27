<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class ProductsRequest extends BaseRequest
{
    public function rules(): array
    {
        $product = $this->route('product');
        $productId = is_object($product) ? $product->id : $product;

        return [
            'cover' => $this->isMethod('POST')
                ? 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
                : 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'name' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('products', 'slug')->ignore($productId),
            ],
            'sku' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($productId),
            ],
            'category' => 'nullable|string|max:100',
            'origin' => 'nullable|string|max:100',
            'lot_id' => 'nullable|integer|exists:coffee_lots,id',
            'processing_id' => 'nullable|integer|exists:coffee_processings,id',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:30',
            'weight_grams' => 'nullable|integer|min:0|max:1000000',
            'description' => 'required|string|max:255',
            'details' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ];
    }
}
