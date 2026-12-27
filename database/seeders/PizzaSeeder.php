<?php

namespace Database\Seeders;

use App\Models\Pizza;
use Illuminate\Database\Seeder;

class PizzaSeeder extends Seeder
{
    public function run(): void
    {
        $pizzas = [
            [
                'name' => 'Margherita',
                'description' => 'Classic tomato, mozzarella, and fresh basil.',
                'price' => 1200.00,
                'image' => 'images/pizzas/margherita.jpg',
            ],
            [
                'name' => 'Pepperoni',
                'description' => 'Spicy pepperoni with mozzarella and tomato sauce.',
                'price' => 1500.00,
                'image' => 'images/pizzas/pepperoni.jpg',
            ],
            [
                'name' => 'Supreme Deluxe',
                'description' => 'Loaded with pepperoni, bell peppers, black olives, mushrooms, and basil.',
                'price' => 1800.00,
                'image' => 'images/pizzas/supreme.jpg',
            ],
            [
                'name' => 'Pizza Time Special',
                'description' => 'Crispy slice topped with olives, cherry tomatoes, herbs, and melted cheese.',
                'price' => 1650.00,
                'image' => 'images/pizzas/pizza-time.jpg',
            ],
            [
                'name' => 'Family Pizza Trio',
                'description' => 'Value combo of three assorted wood-fired pizzas for sharing.',
                'price' => 3200.00,
                'image' => 'images/pizzas/family-trio.jpg',
            ],
        ];

        foreach ($pizzas as $pizza) {
            Pizza::updateOrCreate(
                ['name' => $pizza['name']],
                [
                    'description' => $pizza['description'],
                    'price' => $pizza['price'],
                    'image' => $pizza['image'],
                ]
            );
        }
    }
}
