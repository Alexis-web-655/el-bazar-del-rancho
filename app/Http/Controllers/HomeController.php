<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('position')
            ->limit(8)
            ->get();

        $products = Product::query()
            ->published()
            ->where('stock', '>', 0)
            ->with(['category', 'seller.sellerProfile', 'seller.addresses.state', 'primaryImage'])
            ->orderByDesc('sales_count')
            ->orderByDesc('views_count')
            ->latest('published_at')
            ->limit(4)
            ->get();

        return Inertia::render('Home', [
            'categories' => CategoryResource::collection($categories)->resolve(),
            'featuredProducts' => ProductResource::collection($products)->resolve(),
        ]);
    }
}
