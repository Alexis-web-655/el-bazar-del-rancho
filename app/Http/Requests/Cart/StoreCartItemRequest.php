<?php

namespace App\Http\Requests\Cart;

use Illuminate\Foundation\Http\FormRequest;

class StoreCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['quantity' => (int) $this->input('quantity', 1)]);
    }

    public function rules(): array
    {
        return ['quantity' => ['required', 'integer', 'min:1', 'max:99']];
    }

    public function messages(): array
    {
        return [
            'quantity.required' => 'Selecciona una cantidad.',
            'quantity.integer' => 'La cantidad debe ser un número entero.',
            'quantity.min' => 'La cantidad mínima es uno.',
            'quantity.max' => 'La cantidad máxima permitida es 99.',
        ];
    }
}
