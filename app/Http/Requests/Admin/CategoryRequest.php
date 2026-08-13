<?php

namespace App\Http\Requests\Admin;

use App\Enums\RoleName;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole(RoleName::Admin) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->name),
            'slug' => Str::slug(trim((string) $this->name)),
            'description' => trim((string) $this->description),
            'icon' => trim((string) $this->icon),
            'position' => $this->route('category')?->position
                ?? ((int) Category::withTrashed()->max('position') + 1),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $categoryId = $this->route('category')?->id;

        return [
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($categoryId)],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['required', Rule::in([
                'bi-grid', 'bi-tv', 'bi-laptop', 'bi-phone', 'bi-tablet', 'bi-headphones', 'bi-camera', 'bi-speaker',
                'bi-house', 'bi-lamp', 'bi-cup-hot', 'bi-basket', 'bi-bag', 'bi-handbag', 'bi-watch', 'bi-gem',
                'bi-bicycle', 'bi-trophy', 'bi-dribbble', 'bi-heart-pulse', 'bi-controller', 'bi-dpad', 'bi-joystick',
                'bi-car-front', 'bi-truck', 'bi-tools', 'bi-fuel-pump', 'bi-book', 'bi-journal-bookmark', 'bi-pencil',
                'bi-music-note-beamed', 'bi-palette', 'bi-film', 'bi-camera-reels', 'bi-flower1', 'bi-tree', 'bi-paw',
                'bi-briefcase', 'bi-backpack', 'bi-box-seam', 'bi-gift', 'bi-stars', 'bi-shop', 'bi-cart', 'bi-tag',
            ])],
            'position' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Ingresa el nombre de la categoría.',
            'slug.unique' => 'La URL de esta categoría ya está en uso.',
            'position.required' => 'Ingresa la posición de la categoría.',
            'description.max' => 'La descripción no debe exceder los 1000 caracteres.'
        ];
    }
}
