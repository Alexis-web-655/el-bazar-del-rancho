<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'icon' => $this->icon ?? 'bi-grid',
            'description' => $this->description ?? 'Explora los productos de esta categoría.',
            'position' => $this->position,
            'isActive' => $this->is_active,
            'productsCount' => $this->whenCounted('products'),
            'trashed' => $this->trashed(),
        ];
    }
}
