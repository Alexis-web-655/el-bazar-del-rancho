<?php

namespace App\Http\Requests\Auth;

use App\Enums\RoleName;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->name),
            'email' => mb_strtolower(trim((string) $this->email)),
            'phone' => preg_replace('/\D+/', '', (string) $this->phone),
            'store_name' => trim((string) $this->store_name),
        ]);
    }

    public function rules(): array
    {
        return [
            'role' => ['required', Rule::in([RoleName::Buyer->value, RoleName::Seller->value])],
            'name' => ['required', 'string', 'max:120'],
            'store_name' => ['nullable', 'required_if:role,seller', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'regex:/^[0-9]{10}$/', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'role.required' => 'Selecciona un tipo de cuenta.',
            'role.in' => 'El tipo de cuenta seleccionado no es válido.',
            'name.required' => 'Ingresa tu nombre completo.',
            'store_name.required_if' => 'Ingresa el nombre de tu tienda.',
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'phone.required' => 'Ingresa tu teléfono.',
            'phone.regex' => 'El teléfono debe contener 10 dígitos.',
            'phone.unique' => 'Este teléfono ya está registrado.',
            'password.required' => 'Ingresa una contraseña.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'terms.accepted' => 'Debes aceptar el uso de tus datos.',
        ];
    }
}
