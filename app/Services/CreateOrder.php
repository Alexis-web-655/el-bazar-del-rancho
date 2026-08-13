<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Notifications\OrderPlacedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class CreateOrder
{
    public function handle(User $buyer, Address $address): Order
    {
        return DB::transaction(function () use ($buyer, $address): Order {
            $cart = Cart::query()
                ->where('user_id', $buyer->id)
                ->with('items')
                ->lockForUpdate()
                ->first();

            if (! $cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'El carrito está vacío.']);
            }

            $productIds = $cart->items->pluck('product_id');
            $products = Product::query()->whereKey($productIds)->lockForUpdate()->get()->keyBy('id');

            if ($products->pluck('seller_id')->unique()->count() !== 1) {
                throw ValidationException::withMessages(['cart' => 'Cada pedido debe contener productos de un solo vendedor.']);
            }
            $subtotal = 0.0;

            foreach ($cart->items as $item) {
                $product = $products->get($item->product_id);

                if (! $product || $product->status !== ProductStatus::Published || $item->quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "No existe suficiente disponibilidad para {$product?->name}.",
                    ]);
                }

                $subtotal += (float) $product->price * $item->quantity;
            }

            $order = Order::query()->create([
                'buyer_id' => $buyer->id,
                'order_number' => $this->orderNumber(),
                'status' => OrderStatus::Pending,
                'subtotal' => $subtotal,
                'shipping_cost' => 0,
                'total' => $subtotal,
                'currency' => 'MXN',
                'placed_at' => now(),
            ]);

            foreach ($cart->items as $item) {
                $product = $products->get($item->product_id);
                $itemSubtotal = (float) $product->price * $item->quantity;

                $order->items()->create([
                    'product_id' => $product->id,
                    'seller_id' => $product->seller_id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $itemSubtotal,
                ]);

                $product->decrement('stock', $item->quantity);
                $product->increment('sales_count', $item->quantity);
            }

            $order->address()->create([
                'recipient_name' => $address->recipient_name,
                'phone' => $address->phone,
                'street' => $address->street,
                'exterior_number' => $address->exterior_number,
                'interior_number' => $address->interior_number,
                'neighborhood' => $address->neighborhood,
                'postal_code' => $address->postal_code,
                'municipality' => $address->municipality,
                'state' => $address->state->name,
                'country' => $address->country,
                'references' => $address->references,
            ]);

            $order->statusHistory()->create([
                'changed_by' => $buyer->id,
                'previous_status' => null,
                'new_status' => OrderStatus::Pending,
                'note' => 'Pedido generado por el comprador.',
            ]);

            $sellerIds = $order->items()->distinct()->pluck('seller_id');
            $recipients = User::query()->whereIn('id', $sellerIds)->get();

            Notification::send($recipients, new OrderPlacedNotification($order));
            $cart->items()->delete();

            return $order;
        });
    }

    private function orderNumber(): string
    {
        do {
            $number = 'EBR-'.now()->format('Ymd').'-'.str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);
        } while (Order::query()->where('order_number', $number)->exists());

        return $number;
    }
}
