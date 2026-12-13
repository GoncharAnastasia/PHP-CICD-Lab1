<?php

namespace App\Http\Requests\Order;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Foundation\Http\FormRequest;

class SyncOrderProductsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $order = Order::findOrFail($this->route('id'));
        $user = $this->user();

        $allowed = $user && ($user->role === 'admin' ||
            (int) $order->user_id === (int) $user->id);

        if ($allowed) {
            app(OrderService::class)->ensureEditable($order);
        }

        return $allowed;
    }

    protected function prepareForValidation(): void
    {
        if ($this->expectsJson()) {
            return;
        }

        $selected = $this->input('selected_products', []);
        $quantities = $this->input('quantities', []);
        $products = [];

        if (is_array($selected) && is_array($quantities)) {
            foreach ($selected as $id) {
                if (is_scalar($id)) {
                    $products[] = [
                        'id' => $id,
                        'quantity' => $quantities[$id] ?? null,
                    ];
                }
            }
        }

        $this->merge(['products' => $products]);
    }

    public function rules(): array
    {
        return [
            'products' => ['required', 'array', 'min:1'],
            'products.*.id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'products.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}
