<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test users
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'credit' => 1500.00,
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'credit' => 2000.00,
        ]);

        // Create sample products
        Product::create([
            'name' => 'Laptop',
            'description' => 'High-performance laptop for professionals',
            'price' => 999.99,
        ]);

        Product::create([
            'name' => 'Smartphone',
            'description' => 'Latest model with advanced features',
            'price' => 699.99,
        ]);

        Product::create([
            'name' => 'Headphones',
            'description' => 'Noise-cancelling wireless headphones',
            'price' => 199.99,
        ]);

        Product::create([
            'name' => 'Tablet',
            'description' => '10-inch tablet for work and entertainment',
            'price' => 449.99,
        ]);

        Product::create([
            'name' => 'Smartwatch',
            'description' => 'Fitness tracking and notifications',
            'price' => 299.99,
        ]);
    }
}
