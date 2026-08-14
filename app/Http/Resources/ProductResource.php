<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => (float) $this->price,
            'stock' => $this->stock,
            'categoryId' => $this->category_id,
            'categorySlug' => $this->category?->slug,
            'categoryName' => $this->category?->name,
            'sellerId' => $this->seller_id,
            'seller' => $this->seller?->sellerProfile?->store_name ?? $this->seller?->name,
            'location' => $this->seller?->addresses?->first()?->municipality
                ? $this->seller->addresses->first()->municipality.', '.$this->seller->addresses->first()->state?->name
                : 'México',
            'imageUrl' => $this->primaryImage?->url,
            'imageUrls' => $this->whenLoaded('images', fn () => $this->images->pluck('url')->values()->all()),
            'viewsCount' => $this->views_count,
            'salesCount' => $this->sales_count,
            'popular' => $this->views_count > 0 || $this->sales_count > 0,
            'status' => $this->status->value,
            'publishedAt' => $this->published_at?->toISOString(),
            'trashed' => $this->trashed(),
        ];
    }
}
