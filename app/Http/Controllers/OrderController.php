<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(): JsonResponse
    {
        $orders = Order::with([
            'user',
            'products',
            'payment',
            'delivery',
        ])->when(auth()->user()->role !== 'admin',
            fn ($query) => $query->where('user_id', auth()->id())
        )->get();

        return response()->json([
            'status' => 'success',
            'data' => $orders,
        ]);
    }

    public function show(string $id): JsonResponse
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
            return response()->json([
                'status' => 'error',
                'message' => 'Замовлення не знайдено',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $order,
        ]);
    }

    public function syncProducts(Request $request, string $id): JsonResponse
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

        $validated = $request->validate([
            'products' => ['required', 'array', 'min:1'],
            'products.*.id' => ['required', 'distinct', 'exists:products,id'],
            'products.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $items = [];
        $total = 0;

        foreach ($validated['products'] as $item) {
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

        return response()->json([
            'status' => 'success',
            'data' => $order->load(['products', 'payment', 'delivery']),
        ]);
    }
}
