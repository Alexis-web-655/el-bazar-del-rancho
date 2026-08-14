<?php

namespace App\Http\Controllers\Seller;

use App\Enums\ProductStatus;
use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\GoogleDriveService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
            'role:seller',
            new Middleware('throttle:product-publication', only: ['store']),
            new Middleware('throttle:marketplace-write', only: ['update', 'destroy', 'restore']),
        ];
    }

    public function index(): Response
    {
        Gate::authorize('viewAny', Product::class);

        $products = Product::query()->withTrashed()
            ->when(! Auth::user()->hasRole(RoleName::Admin), fn ($query) => $query->where('seller_id', Auth::id()))
            ->with(['category', 'seller.sellerProfile', 'seller.addresses.state', 'primaryImage'])
            ->latest()
            ->get();

        return Inertia::render('Seller/Products/Index', [
            'products' => ProductResource::collection($products)->resolve(),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Product::class);

        return Inertia::render('Seller/Products/Create', $this->formOptions());
    }

    public function store(StoreProductRequest $request, GoogleDriveService $googleDrive): RedirectResponse
    {
        if (! $googleDrive->isConnected()) {
            return back()->withInput()->with('error', 'Google Drive no está conectado. Solicita al administrador que autorice la cuenta institucional.');
        }

        $data = $request->validated();
        unset($data['images']);
        $sellerId = $this->sellerId($data['seller_id'] ?? null);

        $product = Product::query()->create([
            ...$data,
            'seller_id' => $sellerId,
            'slug' => $this->uniqueSlug($data['name']),
            'published_at' => $data['status'] === ProductStatus::Published->value ? now() : null,
        ]);

        try {
            $product->load('category');
            $googleDrive->uploadProductImages($product, $request->file('images', []));
        } catch (\Throwable $exception) {
            report($exception);
            $product->forceDelete();

            return back()->withInput()->with('error', 'No fue posible cargar las imágenes en Google Drive. Intenta nuevamente.');
        }

        return to_route('seller.products.edit', $product)->with('success', 'Producto creado correctamente.');
    }

    public function edit(Product $product): Response
    {
        Gate::authorize('update', $product);
        $product->load(['category', 'seller.sellerProfile', 'seller.addresses.state', 'primaryImage', 'images']);

        return Inertia::render('Seller/Products/Edit', [
            ...$this->formOptions(),
            'product' => ProductResource::make($product)->resolve(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product, GoogleDriveService $googleDrive): RedirectResponse
    {
        $data = $request->validated();
        unset($data['images']);
        $wasPublished = $product->status === ProductStatus::Published;

        $product->update([
            ...$data,
            'seller_id' => $this->sellerId($data['seller_id'] ?? $product->seller_id),
            'published_at' => $data['status'] === ProductStatus::Published->value
                ? ($wasPublished ? $product->published_at : now())
                : null,
        ]);

        if ($request->hasFile('images')) {
            if (! $googleDrive->isConnected()) {
                return back()->with('error', 'Los datos se actualizaron, pero Google Drive no está conectado para reemplazar las imágenes.');
            }

            try {
                $product->load('category');
                $googleDrive->replaceProductImages($product, $request->file('images', []));
            } catch (\Throwable $exception) {
                report($exception);

                return back()->with('error', 'Los datos se actualizaron, pero no fue posible reemplazar las imágenes en Google Drive.');
            }
        }

        return back()->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);
        $product->update(['status' => ProductStatus::Inactive]);
        $product->delete();

        return to_route('seller.products.index')->with('success', 'Producto desactivado correctamente.');
    }

    public function restore(string $product): RedirectResponse
    {
        $product = Product::onlyTrashed()->where('slug', $product)->firstOrFail();
        Gate::authorize('restore', $product);
        $product->restore();

        return back()->with('success', 'Producto restaurado como inactivo.');
    }

    private function formOptions(): array
    {
        return [
            'categories' => CategoryResource::collection(Category::query()->where('is_active', true)->orderBy('position')->get())->resolve(),
            'sellers' => Auth::user()->hasRole(RoleName::Admin)
                ? User::query()->whereHas('role', fn ($query) => $query->where('name', RoleName::Seller))->with('sellerProfile')->get()->map(fn (User $user) => [
                    'id' => $user->id,
                    'name' => $user->sellerProfile?->store_name ?? $user->name,
                ])
                : [],
        ];
    }

    private function sellerId(?int $requestedSellerId): int
    {
        if (! Auth::user()->hasRole(RoleName::Admin)) {
            return Auth::id();
        }

        abort_unless(
            $requestedSellerId && User::query()->whereKey($requestedSellerId)->whereHas('role', fn ($query) => $query->where('name', RoleName::Seller))->exists(),
            422,
            'Selecciona un vendedor válido.',
        );

        return $requestedSellerId;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'producto';
        $slug = $base;
        $suffix = 2;

        while (Product::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
