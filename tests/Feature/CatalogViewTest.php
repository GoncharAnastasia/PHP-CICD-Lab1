<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_displays_products_and_categories(): void
    {
        $category = Category::factory()->create([
            'name' => 'Ноутбуки',
        ]);

        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'MacBook Air M3',
            'is_active' => true,
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('MacBook Air M3')
            ->assertSee('Ноутбуки');
    }

    public function test_invalid_product_form_is_rejected(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->from(route('products.create'))
            ->post('/catalog/products', [])
            ->assertRedirect()
            ->assertSessionHasErrors([
                'name',
                'sku',
                'price',
                'category_id',
            ]);
    }

    public function test_admin_can_open_product_creation_form(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('products.create'))
            ->assertOk();
    }

    public function test_admin_can_delete_empty_category(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->delete(route('categories.destroy', $category->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_admin_can_delete_pending_order(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $order = Order::factory()->create([
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->delete(route('orders.destroy', $order->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('orders', [
            'id' => $order->id,
        ]);
    }

    public function test_admin_can_open_management_pages(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        foreach (['users', 'carts', 'payments', 'deliveries'] as $entity) {
            $this->get(route('entities.index', $entity))
                ->assertOk();

            $this->get(route('entities.create', $entity))
                ->assertOk();
        }
    }

    public function test_customer_cannot_access_management(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $this->actingAs($customer)
            ->get(route('entities.index', 'users'))
            ->assertForbidden();
    }
}
