<?php

namespace App\Http\Controllers;

use App\Enums\ProductStatus;
use App\Http\Requests\Product\CatalogRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class ProductCatalogController extends Controller
{
    public function index(CatalogRequest $request): Response
    {
        $filters = $request->validated();

        $products = Product::query()
            ->published()
            ->with(['category', 'seller.sellerProfile', 'seller.addresses.state', 'primaryImage'])
            ->when($filters['buscar'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'ILIKE', "%{$search}%")
                        ->orWhere('description', 'ILIKE', "%{$search}%");
                });
            })
            ->when($filters['categoria'] ?? null, fn ($query, string $slug) => $query->whereHas('category', fn ($query) => $query->where('slug', $slug)))
            ->when($filters['precio_minimo'] ?? null, fn ($query, $price) => $query->where('price', '>=', $price))
            ->orderByDesc('sales_count')
            ->orderByDesc('views_count')
            ->latest('published_at');

        return Inertia::render('Products/Index', [
            'categories' => CategoryResource::collection(Category::query()->where('is_active', true)->orderBy('position')->get())->resolve(),
            'products' => ProductResource::collection($products->get())->resolve(),
            'filters' => [
                'search' => $filters['buscar'] ?? '',
                'category' => $filters['categoria'] ?? '',
                'minimumPrice' => $filters['precio_minimo'] ?? '',
                'maximumPrice' => $filters['precio_maximo'] ?? '',
                'availability' => $request->boolean('disponibles', true),
                'sort' => 'popular',
            ],
        ]);
    }

    public function show(Product $product): Response
    {
        abort_unless($product->status === ProductStatus::Published, 404);

        $product->increment('views_count');
        $product->refresh();

        $product->load(['category', 'seller.sellerProfile', 'seller.addresses.state', 'primaryImage', 'images']);

        return Inertia::render('Products/Show', [
            'product' => ProductResource::make($product)->resolve(),
        ]);
    }
}
