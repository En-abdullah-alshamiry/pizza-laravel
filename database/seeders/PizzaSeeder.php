<?php

namespace Database\Seeders;

use App\Models\Pizza;
use Illuminate\Database\Seeder;

class PizzaSeeder extends Seeder
{
    public function run(): void
    {
        Pizza::firstOrCreate(
            ['name' => 'Margherita'],
            [
                'description' => 'Classic tomato, mozzarella, and fresh basil.',
                'price' => 1200.00,
            ]
        );

        Pizza::firstOrCreate(
            ['name' => 'Pepperoni'],
            [
                'description' => 'Spicy pepperoni with mozzarella and tomato sauce.',
                'price' => 1500.00,
            ]
        );
    }
}
