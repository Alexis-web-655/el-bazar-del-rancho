<?php

namespace App\Http\Requests\Order;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Order::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'address_id' => [
                'required',
                'integer',
                'exists:addresses,id',
                fn (string $attribute, mixed $value, \Closure $fail) => $this->user()?->addresses()->whereKey($value)->exists()
                    ?: $fail('La dirección seleccionada no pertenece a tu cuenta.'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'address_id.required' => 'Selecciona una dirección de entrega.',
            'address_id.exists' => 'La dirección seleccionada no existe.',
        ];
    }
}
