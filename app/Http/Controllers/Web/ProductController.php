<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private ProductService $service) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Product::class);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $this->service->all(),
            ]);
        }

        $items = $this->service->paginate(10, true);

        return view('products.index', compact('items'));
    }

    public function show(Request $request, Product $product)
    {
        $product->load(['category', 'user']);

        $this->authorize('view', $product);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $product->makeHidden('user'),
            ]);
        }

        return view('products.show', compact('product'));
    }

    public function create()
    {
        $this->authorize('create', Product::class);

        $categories = $this->service->categories();

        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $product = $this->service->create(
            $request->validated(),
            $request->user()->id
        );

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'created',
                'data' => $product->load('category'),
            ], 201);
        }

        return redirect()->route('products.index')
            ->with('success', 'Товар успішно створено!');
    }

    public function edit(Product $product)
    {

        $this->authorize('update', $product);

        $categories = $this->service->categories();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product = $this->service->update(
            $product,
            $request->validated()
        );

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'data' => $product->load('category'),
            ]);
        }

        return redirect()->route('products.index')
            ->with('success', 'Товар успішно оновлено!');
    }

    public function destroy(Product $product)
    {

        $this->authorize('delete', $product);

        if (! $this->service->delete($product)) {
            if (request()->expectsJson()) {
                return response()->json([
                    'message' => 'Неможливо видалити товар, який використовується у замовленнях або кошиках.',
                ], 409);
            }

            return redirect()->route('products.index')
                ->with('error', 'Неможливо видалити товар, який використовується у замовленнях або кошиках.');
        }

        if (request()->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->route('products.index')
            ->with('success', 'Товар успішно видалено!');
    }
}
