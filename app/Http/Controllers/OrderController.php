<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Order\SyncOrderProductsRequest;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $service) {}

    public function index(Request $request)
    {
        $query = $this->service->query($request->user());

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

        $this->service->ensureEditable($order);

        $products = Product::with('category')
            ->orderBy('name')->get();

        return view('orders.edit', compact('order', 'products'));
    }

    public function syncProducts(SyncOrderProductsRequest $request, string $id)
    {
        $order = Order::findOrFail($id);
        $order = $this->service->syncProducts(
            $order,
            $request->validated()['products']
        );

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
