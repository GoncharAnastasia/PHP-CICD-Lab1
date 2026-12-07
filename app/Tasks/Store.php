<?php

declare(strict_types=1);

namespace App\Tasks;

class Store
{
    public function __construct(
        public readonly int $store_id,
        public string $name,
        private array $products = []
    ) {}

    public function addProduct(Product $product): void
    {
        $this->products[$product->id] = $product;
    }

    public function removeProduct(int $id): void
    {
        unset($this->products[$id]);
    }

    public function searchProduct(string $name): array
    {
        return array_values(array_filter(
            $this->products,
            fn (Product $product): bool => mb_stripos($product->name, $name) !== false
        ));
    }

    public function getProducts(): array
    {
        return array_values($this->products);
    }
}
