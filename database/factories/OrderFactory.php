<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Pizza;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'pizza_id' => Pizza::factory(),
            'quantity' => fake()->numberBetween(1, 5),
            'status' => 'pending',
        ];
    }
}
