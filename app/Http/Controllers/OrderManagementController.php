<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Order\StoreOrderRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;

class OrderManagementController extends Controller
{
    public function __construct(private OrderService $service) {}

    public function create()
    {
        $users = User::orderBy('name')->get();

        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('orders.create', compact('users', 'products'));
    }

    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();

        [$items, $total] = $this->service->prepareItems($data);

        $order = $this->service->create($data, $items, $total);

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Замовлення успішно створено!');
    }

    public function destroy(string $id)
    {
        $order = Order::with('payment')->findOrFail($id);

        if (! $this->service->delete($order)) {
            return redirect()->route('orders.index')
                ->with('error', 'Це замовлення не можна видалити.');
        }

        return redirect()->route('orders.index')
            ->with('success', 'Замовлення успішно видалено!');
    }
}
