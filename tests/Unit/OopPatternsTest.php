<?php

declare(strict_types=1);

use App\Core\Database;
use App\Core\EntityFactory;
use App\Models\Legacy\Product;
use App\Models\Legacy\User;
use App\Services\ConsoleLogger;
use App\Services\EntityService;
use App\Tasks\DepartmentHead;
use App\Tasks\Product as StoreProduct;
use App\Tasks\Store;
use App\Tasks\Triangle;
use PHPUnit\Framework\TestCase;

final class OopPatternsTest extends TestCase
{
    public function test_singleton(): void
    {
        ob_start();

        $first = Database::getInstance();
        $second = Database::getInstance();

        ob_end_clean();

        $this->assertSame($first, $second);
    }

    public function test_product_factory(): void
    {
        $product = EntityFactory::createEntity('product', [
            'id' => 'P001',
            'createdAt' => '2026-12-08',
            'name' => 'MacBook Air M3',
            'price' => 45999.0,
        ]);

        $this->assertInstanceOf(Product::class, $product);
    }

    public function test_user_factory(): void
    {
        $user = EntityFactory::createEntity('user', [
            'id' => 'U001',
            'createdAt' => '2026-12-08',
            'name' => 'Customer',
            'email' => 'customer@novashop.ua',
        ]);

        $this->assertInstanceOf(User::class, $user);
    }

    public function test_json_export(): void
    {
        $product = new Product(
            'P001',
            '2026-12-08',
            'MacBook Air M3',
            45999.0
        );

        $data = json_decode($product->exportToJson(), true);

        $this->assertSame('MacBook Air M3', $data['name']);
        $this->assertEquals(45999, $data['price']);
    }

    public function test_dependency_injection(): void
    {
        $service = new EntityService(new ConsoleLogger);

        $product = new Product(
            'P001',
            '2026-12-08',
            'MacBook Air M3',
            45999.0
        );

        ob_start();
        $service->processEntity($product);
        $output = ob_get_clean();

        $this->assertStringContainsString('[CONSOLE]', $output);
        $this->assertStringContainsString('MacBook Air M3', $output);
    }

    public function test_store_operations(): void
    {
        $store = new Store(1, 'NovaShop');

        $store->addProduct(new StoreProduct(1, 'iPhone', 59999));
        $store->addProduct(new StoreProduct(2, 'AirPods', 10999));

        $this->assertCount(2, $store->getProducts());
        $this->assertCount(1, $store->searchProduct('iPhone'));

        $store->removeProduct(2);

        $this->assertCount(1, $store->getProducts());
    }

    public function test_inheritance(): void
    {
        $head = new DepartmentHead(
            'Ірина',
            45,
            'КН-41',
            'PHP',
            'Комп’ютерних наук'
        );

        $this->assertStringContainsString(
            'Комп’ютерних наук',
            $head->getRoleDetails()
        );
    }

    public function test_triangle(): void
    {
        $triangle = new Triangle(3, 4, 5);

        $this->assertEquals(12, $triangle->getPerimeter());
        $this->assertEquals(6, $triangle->getArea());
    }

    public function test_invalid_triangle(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Triangle(1, 2, 10);
    }
}
