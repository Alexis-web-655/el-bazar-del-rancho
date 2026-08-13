<?php

namespace App\Http\Controllers\Seller;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Notifications\OrderStatusUpdatedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;

class OrderStatusController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth', 'role:seller', new Middleware('throttle:marketplace-write', only: ['update'])];
    }

    public function update(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $newStatus = OrderStatus::from($request->string('status')->toString());
        DB::transaction(function () use ($request, $order, $newStatus): void {
            $previousStatus = $order->status;
            $order->update(['status' => $newStatus, 'cancelled_at' => $newStatus === OrderStatus::Cancelled ? now() : null]);
            $order->statusHistory()->create(['changed_by' => $request->user()->id, 'previous_status' => $previousStatus, 'new_status' => $newStatus, 'note' => $request->validated('note')]);
            $order->buyer->notify(new OrderStatusUpdatedNotification($order));
        });

        return back()->with('success', 'Estado del envío actualizado.');
    }
}
