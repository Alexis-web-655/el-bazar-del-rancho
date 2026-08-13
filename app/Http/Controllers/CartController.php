<?php

namespace App\Http\Controllers;

use App\Enums\ProductStatus;
use App\Http\Requests\Cart\StoreCartItemRequest;
use App\Http\Requests\Cart\UpdateCartItemRequest;
use App\Http\Resources\ProductResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\State;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth', 'role:buyer', new Middleware('throttle:marketplace-write', except: ['index'])];
    }

    public function index(): Response
    {
        $user = request()->user();
        $cart = Cart::query()->firstOrCreate(['user_id' => $user->id]);
        $cart->load(['items.product.category', 'items.product.seller.sellerProfile', 'items.product.seller.addresses.state', 'items.product.primaryImage']);

        return Inertia::render('Cart/Index', [
            'items' => $cart->items->map(fn (CartItem $item) => [
                'id' => $item->id,
                'quantity' => $item->quantity,
                'product' => ProductResource::make($item->product)->resolve(),
            ]),
            'addresses' => $user->addresses()->with('state')->get()->map(fn ($address) => [
                'id' => $address->id,
                'label' => $address->label,
                'summary' => "{$address->street} {$address->exterior_number}, {$address->neighborhood}, {$address->municipality}, {$address->state->name}, C.P. {$address->postal_code}",
                'isDefault' => $address->is_default,
            ]),
            'states' => State::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StoreCartItemRequest $request, Product $product): RedirectResponse
    {
        abort_unless($product->status === ProductStatus::Published && $product->stock > 0, 422, 'Este producto no está disponible.');

        $cart = Cart::query()->firstOrCreate(['user_id' => $request->user()->id]);
        $differentSeller = $cart->items()
            ->whereHas('product', fn ($query) => $query->where('seller_id', '!=', $product->seller_id))
            ->exists();

        if ($differentSeller) {
            return back()->withErrors([
                'cart' => 'Termina o vacía el pedido actual antes de comprar a otro vendedor.',
            ]);
        }

        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);
        $quantity = ($item->exists ? $item->quantity : 0) + $request->integer('quantity');

        if ($quantity > $product->stock) {
            return back()->withErrors(['quantity' => 'La cantidad solicitada supera la existencia disponible.']);
        }

        $item->quantity = $quantity;
        $item->save();

        return back()->with('success', 'Producto agregado al carrito.');
    }

    public function update(UpdateCartItemRequest $request, CartItem $cartItem): RedirectResponse
    {
        $this->ensureOwnership($cartItem, $request->user()->id);
        $cartItem->load('product');

        if ($request->integer('quantity') > $cartItem->product->stock) {
            return back()->withErrors(['quantity' => 'La cantidad solicitada supera la existencia disponible.']);
        }

        $cartItem->update(['quantity' => $request->integer('quantity')]);

        return back()->with('success', 'Cantidad actualizada.');
    }

    public function destroy(CartItem $cartItem): RedirectResponse
    {
        $this->ensureOwnership($cartItem, request()->user()->id);
        $cartItem->delete();

        return back()->with('success', 'Producto eliminado del carrito.');
    }

    private function ensureOwnership(CartItem $cartItem, int $userId): void
    {
        abort_unless($cartItem->cart()->where('user_id', $userId)->exists(), 403);
    }
}
