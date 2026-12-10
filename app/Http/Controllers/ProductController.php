<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private array $items = [
        ['id' => 1, 'name' => 'MacBook Air M3', 'category' => 'Ноутбуки', 'price' => 45999, 'quantity' => 5],
        ['id' => 2, 'name' => 'iPhone 17 Pro', 'category' => 'Смартфони', 'price' => 54999, 'quantity' => 8],
        ['id' => 3, 'name' => 'Logitech MX Master 3S', 'category' => 'Аксесуари', 'price' => 4299, 'quantity' => 12],
    ];

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->items,
        ], 200);
    }

    public function show(string $id): JsonResponse
    {
        foreach ($this->items as $item) {
            if ($item['id'] === (int) $id) {
                return response()->json([
                    'status' => 'success',
                    'data' => $item,
                ], 200);
            }
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Товар не знайдено',
        ], 404);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $product = [
            'id' => count($this->items) + 1,
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => (float) $validated['price'],
            'quantity' => (int) $validated['quantity'],
        ];

        $this->items[] = $product;

        return response()->json([
            'status' => 'created',
            'data' => $product,
        ], 201);
    }
}
