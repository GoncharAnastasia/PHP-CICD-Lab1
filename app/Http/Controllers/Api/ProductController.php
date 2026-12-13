<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Product::class);

        return ProductResource::collection(
            Product::with('category')
                ->latest('id')
                ->paginate(15)
        );
    }

    public function show(Product $product)
    {
        $this->authorize('view', $product);

        return new ProductResource(
            $product->load('category')
        );
    }

    public function store(Request $request)
    {
        $this->authorize('create', Product::class);

        $data = $request->validate($this->rules());

        $data['user_id'] = $request->user()->id;

        $product = Product::create($data);

        return (new ProductResource(
            $product->load('category')
        ))->response()->setStatusCode(201);
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $data = $request->validate(
            $this->rules($product)
        );

        $product->update($data);

        return new ProductResource(
            $product->load('category')
        );
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        if ($product->orders()->exists() || $product->carts()->exists()) {
            return response()->json([
                'message' => 'Неможливо видалити товар, пов’язаний із замовленнями або кошиками.',
            ], 409);
        }

        $product->delete();

        return response()->noContent();
    }

    private function rules(?Product $product = null): array
    {
        $skuRule = Rule::unique('products', 'sku');

        if ($product) {
            $skuRule->ignore($product->id);
        }

        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['required', 'string', 'max:255', $skuRule],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
