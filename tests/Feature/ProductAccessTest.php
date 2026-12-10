<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProductAccessTest extends TestCase
{
    public function test_products_list_is_available(): void
    {
        $response = $this->getJson('/products');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonCount(3, 'data');
    }

    public function test_product_can_be_found_by_id(): void
    {
        $response = $this->getJson('/products/1');

        $response->assertOk()
            ->assertJsonPath('data.id', 1);
    }

    public function test_missing_product_returns_404(): void
    {
        $this->getJson('/products/999')
            ->assertNotFound();
    }

    public function test_post_without_header_is_forbidden(): void
    {
        $this->postJson('/products', [
            'name' => 'Samsung Galaxy S26',
            'category' => 'Smartphones',
            'price' => 35999,
            'quantity' => 7,
        ])->assertForbidden()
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
        $response = $this->withHeader(
            'X-App-Client', 'NovaShop-Admin'
        )->postJson('/products', [
            'name' => 'Samsung Galaxy S26',
            'category' => 'Smartphones',
            'price' => 35999,
            'quantity' => 7,
        ]);

        $response->assertCreated()
            ->assertHeader('X-Security-Policy', 'Enforced')
            ->assertJsonPath('status', 'created')
            ->assertJsonPath('data.id', 4);
    }

    public function test_invalid_product_data_is_rejected(): void
    {
        $this->withHeader('X-App-Client', 'NovaShop-Admin')
            ->postJson('/products', [
                'name' => '',
                'category' => 'Smartphones',
                'price' => -100,
                'quantity' => -5,
            ])->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name', 'price', 'quantity',
            ]);
    }
}
