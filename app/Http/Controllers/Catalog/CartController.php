<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Models\Products;
use App\Services\Catalog\CartService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function __construct(protected CartService $cart) {}

    public function index()
    {
        $items = $this->cart->items();
        $subtotal = array_sum(array_column($items, 'subtotal'));

        return view('pages.public.cart.index', compact('items', 'subtotal'));
    }

    public function add(Request $request, Products $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:999',
        ]);

        try {
            $this->cart->add($product->id, (int) $validated['quantity']);
        } catch (ValidationException $e) {
            return back()->with('error', $e->validator->errors()->first());
        }

        return back()->with('success', $product->name . ' ditambahkan ke keranjang.');
    }

    public function update(Request $request, Products $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:0|max:999',
        ]);

        try {
            $this->cart->update($product->id, (int) $validated['quantity']);
        } catch (ValidationException $e) {
            return redirect()->route('public.cart.index')->with('error', $e->validator->errors()->first());
        }

        return redirect()->route('public.cart.index')->with('success', 'Jumlah produk diperbarui.');
    }

    public function remove(Products $product)
    {
        $this->cart->remove($product->id);

        return redirect()->route('public.cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }

    public function clear()
    {
        $this->cart->clear();

        return redirect()->route('public.cart.index')->with('success', 'Keranjang dikosongkan.');
    }
}
