<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Services\LandService;
use App\Services\ProductsService;
use Illuminate\Http\Request;

class PublicCatalogController extends Controller
{
    public function __construct(
        protected ProductsService $productsService,
        protected LandService $landService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'category', 'sort']);
        $products = $this->productsService->catalog($filters);
        $categories = $this->productsService->categories();

        return view('pages.public.catalog.index', compact('products', 'categories', 'filters'));
    }

    public function show(string $slug)
    {
        $product = $this->productsService->findActiveBySlug($slug);
        $related = $this->productsService->catalog([
            'category' => $product->category,
            'sort' => 'featured',
            'per_page' => 5,
        ])->getCollection()->where('id', '!=', $product->id)->take(4)->values();

        // Peta polygon lahan asal produk (jika lahan memiliki batas koordinat).
        $originLand = $product->lot?->originLand ?? $product->processing?->sourceLot?->originLand;
        $landMap = $originLand && $originLand->hasBoundary()
            ? array_merge($this->landService->mapData($originLand), [
                'address' => $originLand->address,
                'altitude' => $originLand->altitude_label,
            ])
            : null;

        return view('pages.public.catalog.show', compact('product', 'related', 'originLand', 'landMap'));
    }
}
