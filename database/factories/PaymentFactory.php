<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'method' => fake()->randomElement(['card', 'cash']),
            'amount' => fake()->randomFloat(2, 100, 5000),
            'status' => 'pending',
            'reference' => fake()->unique()->uuid(),
        ];
    }
}
