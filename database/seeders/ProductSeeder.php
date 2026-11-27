<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $samples = [
            [
                'name' => 'Laptop ASUS ROG',
                'description' => 'Laptop gaming performa tinggi',
                'price' => 15000000,
                'stock' => 10,
            ],
            [
                'name' => 'Mouse Logitech Wireless',
                'description' => 'Mouse ergonomis tanpa kabel',
                'price' => 350000,
                'stock' => 25,
            ],
        ];

        foreach ($samples as $sample) {
            Product::firstOrCreate(
                ['name' => $sample['name']],
                ['image' => 'assets/images/product-placeholder.svg'] + $sample
            );
        }

        Product::factory()->count(max(0, 12 - Product::count()))->create();
    }
}