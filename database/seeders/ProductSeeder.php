<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Product::create([
            'code' => 'P001',
            'name' => 'Laptop',
            'quantity' => 10,
            'price' => 999.99,
            'description' => 'A high-performance laptop for work and gaming.'
        ]);

        \App\Models\Product::create([
            'code' => 'P002',
            'name' => 'Mouse',
            'quantity' => 50,
            'price' => 25.00,
            'description' => 'Wireless optical mouse.'
        ]);

        \App\Models\Product::create([
            'code' => 'P003',
            'name' => 'Keyboard',
            'quantity' => 30,
            'price' => 75.00,
            'description' => 'Mechanical keyboard with RGB lighting.'
        ]);
    }
}
