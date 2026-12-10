<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderManagementController extends Controller
{
    public function create()
    {
        $users = User::orderBy('name')->get();

        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('orders.create', compact('users', 'products'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => ['required', 'exists:users,id'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'selected_products' => ['required', 'array', 'min:1'],
            'selected_products.*' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'quantities' => ['required', 'array'],
        ], [
            'user_id.required' => 'Оберіть покупця.',
            'user_id.exists' => 'Покупця не знайдено.',
            'contact_phone.required' => 'Введіть контактний телефон.',
            'selected_products.required' => 'Оберіть хоча б один товар.',
            'selected_products.min' => 'Оберіть хоча б один товар.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('orders.create')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        $items = [];
        $total = 0;

        foreach ($data['selected_products'] as $id) {
            $product = Product::where('is_active', true)
                ->findOrFail($id);

            $quantity = filter_var(
                $data['quantities'][$id] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($quantity === false || $quantity < 1 ||
                $quantity > $product->stock) {
                return redirect()->route('orders.create')
                    ->withErrors([
                        'products' => 'Некоректна кількість товару: '.$product->name,
                    ])
                    ->withInput();
            }

            $items[$id] = [
                'quantity' => $quantity,
                'unit_price' => $product->price,
            ];

            $total += $product->price * $quantity;
        }

        if ($total > 9999999999.99) {
            return redirect()->route('orders.create')
                ->withErrors([
                    'products' => 'Перевищено допустиму суму замовлення.',
                ])
                ->withInput();
        }

        $order = DB::transaction(function () use ($data, $items, $total) {
            $order = Order::create([
                'user_id' => $data['user_id'],
                'contact_phone' => $data['contact_phone'],
                'status' => 'pending',
                'total_amount' => $total,
            ]);

            $order->products()->sync($items);

            return $order;
        });

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Замовлення успішно створено!');
    }

    public function destroy(string $id)
    {
        $order = Order::with('payment')->findOrFail($id);

        if ($order->status !== 'pending' ||
            ($order->payment && $order->payment->status !== 'pending')) {
            return redirect()->route('orders.index')
                ->with('error', 'Це замовлення не можна видалити.');
        }

        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Замовлення успішно видалено!');
    }
}
