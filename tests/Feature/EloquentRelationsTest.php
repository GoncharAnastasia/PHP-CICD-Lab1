<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EloquentRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_one_cart(): void
    {
        $user = User::factory()->create();
        $cart = Cart::factory()->create(['user_id' => $user->id]);

        $this->assertEquals($cart->id, $user->cart->id);
        $this->assertEquals($user->id, $cart->user->id);
    }

    public function test_category_has_many_products(): void
    {
        $category = Category::factory()->create();

        Product::factory()->count(3)->create([
            'category_id' => $category->id,
        ]);

        $this->assertCount(3, $category->products);
        $this->assertEquals(
            $category->id,
            $category->products->first()->category->id
        );
    }

    public function test_cart_products_many_to_many(): void
    {
        $cart = Cart::factory()->create();
        $product = Product::factory()->create();

        $cart->products()->attach($product->id, [
            'quantity' => 2,
            'unit_price' => $product->price,
        ]);

        $this->assertCount(1, $cart->products);
        $this->assertEquals(2, $cart->products->first()->pivot->quantity);
        $this->assertEquals($cart->id, $product->carts->first()->id);

        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_order_products_can_be_synced(): void
    {
        $order = Order::factory()->create();
        $first = Product::factory()->create();
        $second = Product::factory()->create();

        $order->products()->attach($first->id, [
            'quantity' => 1,
            'unit_price' => $first->price,
        ]);

        $order->products()->sync([
            $second->id => [
                'quantity' => 3,
                'unit_price' => $second->price,
            ],
        ]);

        $this->assertCount(1, $order->products);
        $this->assertEquals($second->id, $order->products->first()->id);
        $this->assertEquals(3, $order->products->first()->pivot->quantity);
    }

    public function test_order_has_payment_and_delivery(): void
    {
        $order = Order::factory()->create();

        $payment = Payment::factory()->create([
            'order_id' => $order->id,
        ]);

        $delivery = Delivery::factory()->create([
            'order_id' => $order->id,
        ]);

        $this->assertEquals($payment->id, $order->payment->id);
        $this->assertEquals($delivery->id, $order->delivery->id);
        $this->assertEquals($order->id, $payment->order->id);
        $this->assertEquals($order->id, $delivery->order->id);
    }
}
