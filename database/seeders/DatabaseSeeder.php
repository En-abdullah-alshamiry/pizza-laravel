<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@pizza.com'],
            [
                'name' => 'Site Admin',
                'password' => 'admin123',
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@pizza.com'],
            [
                'name' => 'Saman Perera',
                'password' => 'password123',
                'role' => 'customer',
            ]
        );

        $this->call([
            PizzaSeeder::class,
        ]);
    }
}
