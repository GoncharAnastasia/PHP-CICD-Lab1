<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Cart;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ManagementService
{
    public function config(string $entity): array
    {
        return match ($entity) {
            'users' => [
                'model' => User::class,
                'title' => 'Користувачі',
                'fields' => [
                    'name' => 'Ім’я',
                    'email' => 'Електронна пошта',
                    'role' => 'Роль',
                ],
            ],
            'carts' => [
                'model' => Cart::class,
                'title' => 'Кошики',
                'fields' => [
                    'user_id' => 'Користувач',
                    'total_amount' => 'Загальна сума',
                ],
            ],
            'payments' => [
                'model' => Payment::class,
                'title' => 'Оплати',
                'fields' => [
                    'order_id' => 'Замовлення',
                    'method' => 'Спосіб оплати',
                    'amount' => 'Сума',
                    'status' => 'Статус',
                    'reference' => 'Номер транзакції',
                ],
            ],
            'deliveries' => [
                'model' => Delivery::class,
                'title' => 'Доставка',
                'fields' => [
                    'order_id' => 'Замовлення',
                    'method' => 'Спосіб доставки',
                    'address' => 'Адреса',
                    'tracking_number' => 'Номер відправлення',
                    'status' => 'Статус',
                ],
            ],
            default => abort(404),
        };
    }

    public function save(string $entity, $item, array $data): void
    {
        DB::transaction(function () use ($entity, $item, $data) {
            if ($entity === 'users') {
                if (empty($data['password'])) {
                    unset($data['password']);
                } else {
                    $data['password'] = bcrypt($data['password']);
                }

                if ($item->id === auth()->id()) {
                    $data['role'] = 'admin';
                }
            }

            if ($entity === 'payments') {
                if ($item->exists && $item->status === 'paid') {
                    abort(403, 'Оплачену транзакцію не можна змінювати.');
                }

                $data['amount'] = Order::findOrFail(
                    $data['order_id']
                )->total_amount;
            }

            if ($entity === 'carts') {
                $products = $data['selected_products'] ?? [];
                $quantities = $data['quantities'] ?? [];

                unset($data['selected_products'], $data['quantities']);

                $total = 0;
                $pivot = [];

                foreach ($products as $productId) {
                    $product = Product::findOrFail($productId);
                    $quantity = (int) ($quantities[$productId] ?? 1);

                    if (! $product->is_active || $quantity > $product->stock) {
                        throw ValidationException::withMessages([
                            'selected_products' => 'Товар недоступний або недостатньо залишків: '.$product->name,
                        ]);
                    }

                    $pivot[$productId] = [
                        'quantity' => $quantity,
                        'unit_price' => $product->price,
                    ];

                    $total += $quantity * $product->price;
                }

                if ($total > 9999999999.99) {
                    throw ValidationException::withMessages([
                        'selected_products' => 'Перевищено допустиму суму кошика.',
                    ]);
                }

                $data['total_amount'] = $total;

                $item->fill($data)->save();
                $item->products()->sync($pivot);

                return;
            }

            $item->fill($data)->save();
        });
    }

    public function delete(string $entity, $item): ?string
    {
        if ($entity === 'users' &&
            ($item->id === auth()->id() || $item->orders()->exists())) {
            return 'Цього користувача не можна видалити.';
        }

        if ($entity === 'payments' && $item->status === 'paid') {
            return 'Оплачену транзакцію не можна видалити.';
        }

        if ($entity === 'deliveries' && $item->status === 'delivered') {
            return 'Завершену доставку не можна видалити.';
        }

        DB::transaction(fn () => $item->delete());

        return null;
    }
}
