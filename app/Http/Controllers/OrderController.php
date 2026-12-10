<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with([
            'user',
            'products',
            'payment',
            'delivery',
        ])->when(auth()->user()->role !== 'admin',
            fn ($query) => $query->where('user_id', auth()->id())
        );

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $query->get(),
            ]);
        }

        $items = $query->latest('id')->paginate(10);

        return view('orders.index', compact('items'));
    }

    public function show(Request $request, string $id)
    {
        $order = Order::with([
            'user',
            'products.category',
            'payment',
            'delivery',
        ])->when(auth()->user()->role !== 'admin',
            fn ($query) => $query->where('user_id', auth()->id())
        )->find($id);

        if (! $order) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Замовлення не знайдено',
                ], 404);
            }

            abort(404);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $order,
            ]);
        }

        return view('orders.show', compact('order'));
    }

    public function edit(string $id)
    {
        $order = Order::with(['products', 'user', 'payment'])
            ->findOrFail($id);

        abort_unless(
            auth()->user()->role === 'admin' ||
            (int) $order->user_id === (int) auth()->id(),
            403
        );

        abort_if(
            $order->status !== 'pending' ||
            $order->payment?->status === 'paid',
            409,
            'Замовлення не можна редагувати'
        );

        $products = Product::with('category')
            ->orderBy('name')->get();

        return view('orders.edit', compact('order', 'products'));
    }

    public function syncProducts(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        abort_unless(
            auth()->user()->role === 'admin' ||
            (int) $order->user_id === (int) auth()->id(),
            403
        );

        abort_if(
            $order->status !== 'pending' ||
            $order->payment?->status === 'paid',
            409,
            'Замовлення не можна редагувати'
        );

        if (! $request->expectsJson()) {
            $selected = $request->input('selected_products', []);
            $quantities = $request->input('quantities', []);

            if (! is_array($selected) || ! is_array($quantities)) {
                return redirect()->route('orders.edit', $id)
                    ->withErrors(['products' => 'Некоректний список товарів.'])
                    ->withInput();
            }

            $products = [];

            foreach ($selected as $productId) {
                if (! is_scalar($productId)) {
                    continue;
                }

                $products[] = [
                    'id' => $productId,
                    'quantity' => $quantities[$productId] ?? null,
                ];
            }

            $request->merge(['products' => $products]);
        }

        $validator = Validator::make($request->all(), [
            'products' => ['required', 'array', 'min:1'],
            'products.*.id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'products.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'products.required' => 'Оберіть хоча б один товар.',
            'products.min' => 'Оберіть хоча б один товар.',
            'products.*.id.exists' => 'Обраний товар не існує.',
            'products.*.quantity.required' => 'Вкажіть кількість товару.',
            'products.*.quantity.integer' => 'Кількість повинна бути цілим числом.',
            'products.*.quantity.min' => 'Кількість повинна бути не меншою за 1.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return redirect()->route('orders.edit', $id)
                ->withErrors($validator)
                ->withInput();
        }

        $items = [];
        $total = 0;

        foreach ($validator->validated()['products'] as $item) {
            $product = Product::findOrFail($item['id']);

            $items[$product->id] = [
                'quantity' => $item['quantity'],
                'unit_price' => $product->price,
            ];

            $total += $product->price * $item['quantity'];
        }

        DB::transaction(function () use ($order, $items, $total) {
            $order->products()->sync($items);

            $order->update(['total_amount' => $total]);

            $order->payment()->update(['amount' => $total]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $order->load([
                    'products',
                    'payment',
                    'delivery',
                ]),
            ]);
        }

        return redirect()->route('orders.show', $id)
            ->with('success', 'Замовлення успішно оновлено!');
    }
}
