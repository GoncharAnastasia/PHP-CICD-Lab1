<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::factory()->count(5)->create();

        foreach ($categories as $category) {
            Product::factory()->count(4)->create([
                'category_id' => $category->id,
            ]);
        }

        $products = Product::all();
        $users = User::factory()->count(10)->create();

        foreach ($users as $user) {
            $cart = Cart::factory()->create([
                'user_id' => $user->id,
            ]);

            $total = 0;

            foreach ($products->random(3) as $product) {
                $quantity = fake()->numberBetween(1, 3);

                $cart->products()->attach($product->id, [
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                ]);

                $total += $quantity * $product->price;
            }

            $cart->update(['total_amount' => $total]);
        }

        foreach ($users as $user) {
            $order = Order::factory()->create([
                'user_id' => $user->id,
            ]);

            $total = 0;

            foreach ($products->random(2) as $product) {
                $quantity = fake()->numberBetween(1, 3);

                $order->products()->attach($product->id, [
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                ]);

                $total += $quantity * $product->price;
            }

            $order->update(['total_amount' => $total]);

            Payment::factory()->create([
                'order_id' => $order->id,
                'amount' => $total,
                'status' => 'paid',
            ]);

            Delivery::factory()->create([
                'order_id' => $order->id,
            ]);
        }
    }
}
