<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class CatalogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'buscar' => trim((string) $this->buscar),
            'categoria' => trim((string) $this->categoria),
        ]);
    }

    public function rules(): array
    {
        return [
            'buscar' => ['nullable', 'string', 'max:100'],
            'categoria' => ['nullable', 'string', 'max:100'],
            'precio_minimo' => ['nullable', 'numeric', 'min:0'],
            'precio_maximo' => ['nullable', 'numeric', 'gte:precio_minimo'],
            'disponibles' => ['nullable', 'boolean'],
            'orden' => ['nullable', 'in:popular,price-asc,price-desc,name'],
        ];
    }

    public function messages(): array
    {
        return [
            'precio_minimo.min' => 'El precio mínimo no puede ser negativo.',
            'precio_maximo.gte' => 'El precio máximo debe ser mayor o igual al precio mínimo.',
            'orden.in' => 'El orden seleccionado no es válido.',
        ];
    }
}
