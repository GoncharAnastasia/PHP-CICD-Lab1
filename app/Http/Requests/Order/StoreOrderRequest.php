<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'selected_products' => ['required', 'array', 'min:1'],
            'selected_products.*' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'quantities' => ['required', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Оберіть покупця.',
            'user_id.exists' => 'Покупця не знайдено.',
            'contact_phone.required' => 'Введіть контактний телефон.',
            'selected_products.required' => 'Оберіть хоча б один товар.',
            'selected_products.min' => 'Оберіть хоча б один товар.',
        ];
    }
}
