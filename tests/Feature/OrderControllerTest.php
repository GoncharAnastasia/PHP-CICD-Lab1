<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_orders(): void
    {
        $this->getJson('/orders')->assertUnauthorized();
    }

    public function test_user_can_view_own_order(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->getJson('/orders/'.$order->id)
            ->assertOk()
            ->assertJsonPath('data.id', $order->id);
    }

    public function test_user_cannot_view_another_users_order(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create();

        $this->actingAs($user)
            ->getJson('/orders/'.$order->id)
            ->assertNotFound();
    }

    public function test_admin_can_view_all_orders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Order::factory()->count(3)->create();

        $this->actingAs($admin)
            ->getJson('/orders')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_user_can_sync_order_products(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $product = Product::factory()->create([
            'price' => 1000,
            'stock' => 10,
        ]);

        $this->actingAs($user)
            ->putJson('/orders/'.$order->id.'/products', [
                'products' => [
                    ['id' => $product->id, 'quantity' => 3],
                ],
            ])->assertOk()
            ->assertJsonPath('data.total_amount', '3000.00');

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'total_amount' => 3000,
        ]);
    }

    public function test_paid_order_cannot_be_modified(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        Payment::factory()->create([
            'order_id' => $order->id,
            'status' => 'paid',
        ]);

        $product = Product::factory()->create();

        $this->actingAs($user)
            ->putJson('/orders/'.$order->id.'/products', [
                'products' => [
                    ['id' => $product->id, 'quantity' => 2],
                ],
            ])->assertStatus(409);
    }
}
