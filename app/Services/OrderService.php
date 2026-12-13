<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function query(User $user)
    {
        return Order::with(['user', 'products', 'payment', 'delivery'])
            ->when($user->role !== 'admin',
                fn ($query) => $query->where('user_id', $user->id));
    }

    public function ensureEditable(Order $order): void
    {
        abort_if(
            $order->status !== 'pending' ||
            $order->payment?->status === 'paid',
            409,
            'Замовлення не можна редагувати'
        );
    }

    public function syncProducts(Order $order, array $products): Order
    {
        return DB::transaction(function () use ($order, $products) {
            $this->ensureEditable($order);
            $items = [];
            $total = 0;

            foreach ($products as $item) {
                $product = Product::findOrFail($item['id']);
                $items[$product->id] = [
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                ];
                $total += $product->price * $item['quantity'];
            }

            $order->products()->sync($items);
            $order->update(['total_amount' => $total]);
            $order->payment()->update(['amount' => $total]);

            return $order->load(['products', 'payment', 'delivery']);
        });
    }

    public function create(array $data, array $items, float $total): Order
    {
        return DB::transaction(function () use ($data, $items, $total) {
            $order = Order::create([
                'user_id' => $data['user_id'],
                'contact_phone' => $data['contact_phone'],
                'status' => 'pending',
                'total_amount' => $total,
            ]);
            $order->products()->sync($items);

            return $order;
        });
    }

    public function delete(Order $order): bool
    {
        return DB::transaction(function () use ($order) {
            if ($order->status !== 'pending' ||
                ($order->payment && $order->payment->status !== 'pending')) {
                return false;
            }

            return (bool) $order->delete();
        });
    }

    public function prepareItems(array $data): array
    {
        $items = [];
        $total = 0;

        foreach ($data['selected_products'] as $id) {
            $product = Product::where('is_active', true)->findOrFail($id);
            $quantity = filter_var(
                $data['quantities'][$id] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($quantity === false || $quantity < 1 || $quantity > $product->stock) {
                throw ValidationException::withMessages([
                    'products' => 'Invalid product quantity: '.$product->name,
                ]);
            }

            $items[$id] = [
                'quantity' => $quantity,
                'unit_price' => $product->price,
            ];

            $total += $product->price * $quantity;
        }

        if ($total > 9999999999.99) {
            throw ValidationException::withMessages([
                'products' => 'Order total exceeds the allowed limit.',
            ]);
        }

        return [$items, $total];
    }
}
