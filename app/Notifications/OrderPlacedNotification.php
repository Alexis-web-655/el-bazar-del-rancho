<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderPlacedNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly Order $order) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Nuevo pedido',
            'message' => "Se generó el pedido {$this->order->order_number}.",
            'order_number' => $this->order->order_number,
            'url' => route('orders.show', $this->order),
        ];
    }
}
