<?php

namespace Tests\Unit;

use App\Services\ProductService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ProductServiceTest extends TestCase
{
    public function test_discounted_price(): void
    {
        $service = new ProductService;

        $this->assertSame(850.0, $service->calculateDiscountedPrice(1000, 15));
    }

    public function test_zero_discount(): void
    {
        $service = new ProductService;

        $this->assertSame(1000.0, $service->calculateDiscountedPrice(1000, 0));
    }

    public function test_full_discount(): void
    {
        $service = new ProductService;

        $this->assertSame(0.0, $service->calculateDiscountedPrice(1000, 100));
    }

    public function test_invalid_discount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new ProductService)->calculateDiscountedPrice(1000, 120);
    }

    public function test_negative_discount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new ProductService)->calculateDiscountedPrice(1000, -10);
    }
}
