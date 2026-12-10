<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeliveryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'method' => 'Nova Poshta',
            'address' => fake()->address(),
            'tracking_number' => fake()->unique()->numerify('##############'),
            'status' => 'pending',
        ];
    }
}
