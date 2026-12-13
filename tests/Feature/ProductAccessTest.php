<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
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

    public function test_guest_cannot_create_product(): void
    {
        $this->postJson('/api/v1/products', [])
            ->assertUnauthorized();
    }

    public function test_header_cannot_bypass_authentication(): void
    {
        $this->withHeader('X-App-Client', 'NovaShop-Admin')
            ->postJson('/products', [])
            ->assertUnauthorized();
    }

    public function test_authenticated_user_can_create_product(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/products', [
            'name' => 'Samsung Galaxy S26',
            'category_id' => $category->id,
            'sku' => 'SAMSUNG-TEST',
            'description' => 'Test product',
            'price' => 35999,
            'stock' => 7,
            'is_active' => true,
        ])->assertCreated()
            ->assertJsonPath('data.owner_id', $user->id);

        $this->assertDatabaseHas('products', [
            'sku' => 'SAMSUNG-TEST',
            'stock' => 7,
            'user_id' => $user->id,
        ]);
    }

    public function test_invalid_product_data_is_rejected(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/products', [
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

    public function test_user_cannot_delete_another_users_product(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();

        $product = Product::factory()->create([
            'user_id' => $owner->id,
        ]);

        Sanctum::actingAs($stranger);

        $this->deleteJson('/api/v1/products/'.$product->id)
            ->assertForbidden();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/products/create')
            ->assertRedirect(route('login'));
    }

    public function test_user_cannot_edit_another_users_product(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();

        $product = Product::factory()->create([
            'user_id' => $owner->id,
        ]);

        $this->actingAs($stranger)
            ->get('/products/'.$product->id.'/edit')
            ->assertForbidden();
    }
}
