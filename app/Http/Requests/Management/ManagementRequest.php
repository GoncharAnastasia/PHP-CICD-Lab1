<?php

namespace App\Http\Requests\Management;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ManagementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $entity = $this->route('entity');
        $id = $this->route('id');

        return match ($entity) {
            'users' => [
                'name' => ['required', 'string', 'max:255'],
                'email' => [
                    'required', 'email', 'max:255',
                    Rule::unique('users')->ignore($id),
                ],
                'password' => [
                    $id ? 'nullable' : 'required',
                    'string', 'min:8', 'max:72',
                ],
                'role' => ['required', 'in:admin,customer'],
            ],
            'carts' => [
                'user_id' => [
                    'required', 'exists:users,id',
                    Rule::unique('carts')->ignore($id),
                ],
                'selected_products' => ['nullable', 'array'],
                'selected_products.*' => [
                    'integer', 'distinct', 'exists:products,id',
                ],
                'quantities' => ['nullable', 'array'],
                'quantities.*' => ['integer', 'min:1', 'max:10000'],
            ],
            'payments' => [
                'order_id' => [
                    'required', 'exists:orders,id',
                    Rule::unique('payments')->ignore($id),
                ],
                'method' => ['required', 'in:card,cash,bank_transfer'],
                'status' => ['required', 'in:pending,paid,failed'],
                'reference' => [
                    'nullable', 'string', 'max:255',
                    Rule::unique('payments')->ignore($id),
                ],
            ],
            'deliveries' => [
                'order_id' => [
                    'required', 'exists:orders,id',
                    Rule::unique('deliveries')->ignore($id),
                ],
                'method' => ['required', 'in:courier,nova_poshta,pickup'],
                'address' => ['required', 'string', 'max:1000'],
                'status' => ['required', 'in:pending,shipped,delivered'],
                'tracking_number' => [
                    'nullable', 'string', 'max:255',
                    Rule::unique('deliveries')->ignore($id),
                ],
            ],
        };

    }
}
