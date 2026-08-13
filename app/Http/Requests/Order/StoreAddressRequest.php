<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class StoreAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'recipient_name' => trim((string) $this->recipient_name),
            'phone' => preg_replace('/\D+/', '', (string) $this->phone),
            'postal_code' => preg_replace('/\D+/', '', (string) $this->postal_code),
            'country' => 'Mexico',
            'is_default' => $this->boolean('is_default'),
        ]);
    }

    public function rules(): array
    {
        return [
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'label' => ['required', 'string', 'max:40'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^[0-9]{10}$/'],
            'street' => ['required', 'string', 'max:120'],
            'exterior_number' => ['required', 'string', 'max:15'],
            'interior_number' => ['nullable', 'string', 'max:15'],
            'neighborhood' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'regex:/^[0-9]{5}$/'],
            'municipality' => ['required', 'string', 'max:100'],
            'country' => ['required', 'in:Mexico'],
            'references' => ['nullable', 'string', 'max:500'],
            'is_default' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'state_id.required' => 'Selecciona un estado.',
            'recipient_name.required' => 'Ingresa el nombre de quien recibirá el pedido.',
            'phone.regex' => 'El teléfono debe contener 10 dígitos.',
            'street.required' => 'Ingresa la calle.',
            'exterior_number.required' => 'Ingresa el número exterior.',
            'neighborhood.required' => 'Ingresa la colonia.',
            'postal_code.regex' => 'El código postal debe contener 5 dígitos.',
            'municipality.required' => 'Ingresa el municipio.',
        ];
    }
}
