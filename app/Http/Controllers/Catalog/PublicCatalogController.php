<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Services\ProductsService;
use Illuminate\Http\Request;

class PublicCatalogController extends Controller
{
    public function __construct(protected ProductsService $productsService) {}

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

        return view('pages.public.catalog.show', compact('product', 'related'));
    }
}
