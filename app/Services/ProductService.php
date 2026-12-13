<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendProductCreatedNotificationJob;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ProductService
{
    public function all()
    {
        return Product::with('category')->get();
    }

    public function paginate(int $perPage = 10, bool $withUser = false)
    {
        $relations = $withUser ? ['category', 'user'] : ['category'];

        return Product::with($relations)
            ->latest('id')
            ->paginate($perPage);
    }

    public function categories()
    {
        return Category::orderBy('name')->get();
    }

    public function create(array $data, int $userId): Product
    {
        return DB::transaction(function () use ($data, $userId) {
            $data['user_id'] = $userId;

            $product = Product::create($data);

            SendProductCreatedNotificationJob::dispatch($product->id)
                ->afterCommit();

            return $product->load('category');
        });
    }

    public function update(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $product->update($data);

            return $product->load('category');
        });
    }

    public function delete(Product $product): bool
    {
        return DB::transaction(function () use ($product) {
            if ($product->orders()->exists() || $product->carts()->exists()) {
                return false;
            }

            return (bool) $product->delete();
        });
    }

    public function calculateDiscountedPrice(
        float $price,
        float $discountPercent
    ): float {
        if ($discountPercent < 0 || $discountPercent > 100) {
            throw new InvalidArgumentException(
                'Discount must be between 0 and 100 percent.'
            );
        }

        return round($price * (1 - $discountPercent / 100), 2);
    }
}
