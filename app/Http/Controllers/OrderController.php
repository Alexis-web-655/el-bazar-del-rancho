<?php

namespace App\Http\Controllers;

use App\Enums\RoleName;
use App\Http\Requests\Order\CheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\CreateOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth', new Middleware('throttle:checkout', only: ['store'])];
    }

    public function index(): Response
    {
        Gate::authorize('viewAny', Order::class);
        $user = Auth::user();

        $orders = Order::query()
            ->when($user->hasRole(RoleName::Buyer), fn ($query) => $query->where('buyer_id', $user->id))
            ->when($user->hasRole(RoleName::Seller), fn ($query) => $query->whereHas('items', fn ($query) => $query->where('seller_id', $user->id)))
            ->with(['buyer', 'items.product.primaryImage'])
            ->latest('placed_at')
            ->get();

        return Inertia::render('Orders/Index', [
            'orders' => OrderResource::collection($orders)->resolve(),
        ]);
    }

    public function store(CheckoutRequest $request, CreateOrder $createOrder): RedirectResponse
    {
        $address = $request->user()->addresses()->with('state')->findOrFail($request->integer('address_id'));
        $order = $createOrder->handle($request->user(), $address);

        return to_route('orders.show', $order)->with('success', 'Pedido generado correctamente.');
    }

    public function show(Order $order): Response
    {
        Gate::authorize('view', $order);
        $order->load(['buyer', 'items.product.primaryImage', 'address', 'statusHistory.changedBy']);

        return Inertia::render('Orders/Show', [
            'order' => OrderResource::make($order)->resolve(),
            'history' => $order->statusHistory->map(fn ($item) => [
                'previousStatus' => $item->previous_status?->label(),
                'newStatus' => $item->new_status->label(),
                'changedBy' => $item->changedBy?->name,
                'note' => $item->note,
                'createdAt' => $item->created_at->toISOString(),
            ]),
        ]);
    }
}
