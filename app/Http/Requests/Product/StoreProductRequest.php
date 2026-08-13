<?php

namespace App\Http\Requests\Product;

use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Product::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->name),
            'description' => trim((string) $this->description),
        ]);
    }

    public function rules(): array
    {
        $needsImage = $this->isMethod('post') || ! $this->route('product')?->images()->exists();

        return [
            'seller_id' => ['nullable', 'integer', 'exists:users,id'],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:1500'],
            'price' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::enum(ProductStatus::class)],
            'images' => [$needsImage ? 'required' : 'nullable', 'array', 'min:1', 'max:5'],
            'images.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Ingresa el nombre del producto.',
            'category_id.required' => 'Selecciona una categoría.',
            'category_id.exists' => 'La categoría seleccionada no existe.',
            'description.required' => 'Ingresa una descripción.',
            'price.required' => 'Ingresa el precio.',
            'price.numeric' => 'El precio debe ser un número.',
            'price.min' => 'El precio no puede ser negativo.',
            'stock.required' => 'Ingresa la existencia.',
            'stock.integer' => 'La existencia debe ser un número entero.',
            'stock.min' => 'La existencia no puede ser negativa.',
            'status.required' => 'Selecciona el estado del producto.',
            'images.required' => 'Selecciona al menos una imagen.',
            'images.max' => 'Puedes seleccionar un máximo de 5 imágenes.',
            'images.*.mimes' => 'Sólo se permiten imágenes JPG, PNG o WEBP.',
            'images.*.max' => 'Cada imagen puede pesar como máximo 5 MB.',
        ];
    }
}
