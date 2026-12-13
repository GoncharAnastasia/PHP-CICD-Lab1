<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;

class ProductApiController extends Controller
{
    public function __construct(private ProductService $service) {}

    public function index()
    {
        $this->authorize('viewAny', Product::class);

        return ProductResource::collection(
            $this->service->paginate(15)
        );
    }

    public function show(Product $product)
    {
        $this->authorize('view', $product);

        return new ProductResource(
            $product->load('category')
        );
    }

    public function store(StoreProductRequest $request)
    {
        $product = $this->service->create($request->validated(), $request->user()->id);

        return (new ProductResource(
            $product->load('category')
        ))->response()->setStatusCode(201);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product = $this->service->update($product, $request->validated());

        return new ProductResource(
            $product->load('category')
        );
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        if (! $this->service->delete($product)) {
            return response()->json([
                'message' => 'Неможливо видалити товар, пов’язаний із замовленнями або кошиками.',
            ], 409);
        }

        return response()->noContent();
    }
}
