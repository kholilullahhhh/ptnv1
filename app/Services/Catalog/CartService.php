<?php

namespace App\Services\Catalog;

use App\Models\Products;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class CartService
{
    public const SESSION_KEY = 'catalog_cart';

    /**
     * Jumlah per produk yang tersimpan di session (belum divalidasi ke DB).
     *
     * @return array<int, int>
     */
    public function quantities(): array
    {
        $raw = Session::get(self::SESSION_KEY, []);
        if (! is_array($raw)) {
            return [];
        }

        $quantities = [];
        foreach ($raw as $productId => $quantity) {
            $id = (int) $productId;
            $qty = (int) $quantity;
            if ($id > 0 && $qty > 0) {
                $quantities[$id] = $qty;
            }
        }

        return $quantities;
    }

    /**
     * Item keranjang yang sudah dicocokkan dengan produk aktif & stok terkini.
     *
     * @return array<int, array{product: Products, quantity: int, unit_price: int, subtotal: int}>
     */
    public function items(): array
    {
        $quantities = $this->quantities();
        if ($quantities === []) {
            return [];
        }

        $products = Products::query()
            ->active()
            ->whereIn('id', array_keys($quantities))
            ->get()
            ->keyBy('id');

        $items = [];
        $cleaned = [];

        foreach ($quantities as $productId => $quantity) {
            $product = $products->get($productId);
            if (! $product || (int) $product->quantity < 1) {
                continue;
            }

            $quantity = min($quantity, (int) $product->quantity);
            if ($quantity < 1) {
                continue;
            }

            $cleaned[$productId] = $quantity;
            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'unit_price' => (int) $product->price,
                'subtotal' => (int) $product->price * $quantity,
            ];
        }

        if ($cleaned !== $quantities) {
            Session::put(self::SESSION_KEY, $cleaned);
        }

        return $items;
    }

    public function subtotal(): int
    {
        return array_sum(array_column($this->items(), 'subtotal'));
    }

    public function count(): int
    {
        return array_sum($this->quantities());
    }

    public function isEmpty(): bool
    {
        return $this->items() === [];
    }

    public function add(int $productId, int $quantity = 1): void
    {
        $product = Products::query()->active()->find($productId);
        if (! $product) {
            throw ValidationException::withMessages([
                'quantity' => 'Produk tidak ditemukan atau sudah tidak aktif.',
            ]);
        }

        $quantity = max(1, $quantity);
        $quantities = $this->quantities();
        $newQuantity = ($quantities[$productId] ?? 0) + $quantity;

        if ($newQuantity > (int) $product->quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'Stok ' . $product->name . ' tidak mencukupi (tersisa ' . $product->quantity . ').',
            ]);
        }

        $quantities[$productId] = $newQuantity;
        Session::put(self::SESSION_KEY, $quantities);
    }

    public function update(int $productId, int $quantity): void
    {
        $quantities = $this->quantities();

        if ($quantity <= 0) {
            $this->remove($productId);

            return;
        }

        $product = Products::query()->active()->find($productId);
        if (! $product) {
            $this->remove($productId);

            return;
        }

        if ($quantity > (int) $product->quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'Stok ' . $product->name . ' tidak mencukupi (tersisa ' . $product->quantity . ').',
            ]);
        }

        $quantities[$productId] = $quantity;
        Session::put(self::SESSION_KEY, $quantities);
    }

    public function remove(int $productId): void
    {
        $quantities = $this->quantities();
        unset($quantities[$productId]);
        Session::put(self::SESSION_KEY, $quantities);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }
}
