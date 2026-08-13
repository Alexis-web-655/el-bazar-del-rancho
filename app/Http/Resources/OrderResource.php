<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'orderNumber' => $this->order_number,
            'buyer' => $this->buyer?->name,
            'status' => $this->status->value,
            'statusLabel' => $this->status->label(),
            'subtotal' => (float) $this->subtotal,
            'shippingCost' => (float) $this->shipping_cost,
            'total' => (float) $this->total,
            'currency' => $this->currency,
            'placedAt' => $this->placed_at->toISOString(),
            'placedAgo' => $this->placed_at->diffForHumans(),
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
                'id' => $item->id,
                'productName' => $item->product_name,
                'productSlug' => $item->product?->slug,
                'imageUrl' => $item->product?->primaryImage?->url,
                'quantity' => $item->quantity,
                'unitPrice' => (float) $item->unit_price,
                'subtotal' => (float) $item->subtotal,
            ])),
            'address' => $this->whenLoaded('address', fn () => [
                'recipientName' => $this->address->recipient_name,
                'phone' => $this->address->phone,
                'street' => $this->address->street,
                'exteriorNumber' => $this->address->exterior_number,
                'interiorNumber' => $this->address->interior_number,
                'neighborhood' => $this->address->neighborhood,
                'postalCode' => $this->address->postal_code,
                'municipality' => $this->address->municipality,
                'state' => $this->address->state,
                'country' => $this->address->country,
            ]),
        ];
    }
}
