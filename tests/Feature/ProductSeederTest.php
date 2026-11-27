<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_seeder_creates_sample_and_faker_products_without_duplicate_runs(): void
    {
        $this->seed(ProductSeeder::class);

        $this->assertSame(12, Product::count());
        $this->assertDatabaseHas('products', [
            'name' => 'Laptop ASUS ROG',
            'image' => 'assets/images/product-placeholder.svg',
        ]);
        $this->assertNotSame('', Product::whereNotIn('name', [
            'Laptop ASUS ROG',
            'Mouse Logitech Wireless',
        ])->firstOrFail()->name);

        $this->seed(ProductSeeder::class);

        $this->assertSame(12, Product::count());
    }

    public function test_product_seeder_fills_existing_database_without_replacing_products(): void
    {
        $existingProduct = Product::create([
            'name' => 'My existing product',
            'description' => 'Keep this product',
            'price' => 100,
            'stock' => 3,
            'image' => 'existing-product.jpg',
        ]);

        $this->seed(ProductSeeder::class);

        $this->assertSame(12, Product::count());
        $this->assertDatabaseHas('products', [
            'id' => $existingProduct->id,
            'name' => 'My existing product',
            'image' => 'existing-product.jpg',
        ]);
    }
}
