<?php

namespace App\Http\Requests\Seller;

use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('updateStatus', $this->route('order')) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['note' => trim((string) $this->note)]);
    }

    public function rules(): array
    {
        return ['status' => ['required', Rule::enum(OrderStatus::class)], 'note' => ['nullable', 'string', 'max:255']];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            $current = $this->route('order')->status;
            $next = OrderStatus::tryFrom((string) $this->status);
            $allowed = match ($current) {
                OrderStatus::Pending => [OrderStatus::Confirmed, OrderStatus::Cancelled],
                OrderStatus::Confirmed => [OrderStatus::Preparing, OrderStatus::Cancelled],
                OrderStatus::Preparing => [OrderStatus::Shipped, OrderStatus::Cancelled],
                OrderStatus::Shipped => [OrderStatus::Delivered],
                default => [],
            };
            if ($next && ! in_array($next, $allowed, true)) {
                $validator->errors()->add('status', 'El cambio seleccionado no corresponde al flujo del envío.');
            }
        }];
    }
}
