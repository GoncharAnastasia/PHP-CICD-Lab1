<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_list_is_available(): void
    {
        Product::factory()->count(3)->create();

        $this->getJson('/products')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(3, 'data');
    }

    public function test_product_can_be_found_by_id(): void
    {
        $product = Product::factory()->create();

        $this->getJson('/products/'.$product->id)
            ->assertOk()
            ->assertJsonPath('data.id', $product->id)
            ->assertJsonPath('data.category.id', $product->category_id);
    }

    public function test_missing_product_returns_404(): void
    {
        $this->getJson('/products/999')->assertNotFound();
    }

    public function test_post_without_header_is_forbidden(): void
    {
        $this->postJson('/products', [])
            ->assertForbidden()
            ->assertJsonPath('status', 'access_denied');
    }

    public function test_post_with_invalid_header_is_forbidden(): void
    {
        $this->withHeader('X-App-Client', 'Invalid')
            ->postJson('/products', [])
            ->assertForbidden();
    }

    public function test_product_can_be_created_with_valid_header(): void
    {
        $category = Category::factory()->create();

        $this->withHeader('X-App-Client', 'NovaShop-Admin')
            ->postJson('/products', [
                'name' => 'Samsung Galaxy S26',
                'category_id' => $category->id,
                'sku' => 'SAMSUNG-TEST',
                'price' => 35999,
                'stock' => 7,
            ])->assertCreated()
            ->assertHeader('X-Security-Policy', 'Enforced')
            ->assertJsonPath('status', 'created');

        $this->assertDatabaseHas('products', [
            'sku' => 'SAMSUNG-TEST',
            'stock' => 7,
        ]);
    }

    public function test_invalid_product_data_is_rejected(): void
    {
        $this->withHeader('X-App-Client', 'NovaShop-Admin')
            ->postJson('/products', [
                'name' => '',
                'price' => -100,
                'stock' => -5,
            ])->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name',
                'category_id',
                'sku',
                'price',
                'stock',
            ]);
    }
}
