<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_edit_page_displays_the_product(): void
    {
        $product = Product::create([
            'name' => 'Sample product',
            'price' => 12.50,
            'stock' => 4,
            'description' => 'Product description',
            'image' => 'products/sample.jpg',
        ]);

        $this->get(route('products.edit', $product))
            ->assertOk()
            ->assertSee('Edit Product')
            ->assertSee('Sample product');
    }

    public function test_product_can_be_updated_without_replacing_its_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/sample.jpg', 'existing image');
        $product = Product::create([
            'name' => 'Sample product',
            'price' => 12.50,
            'stock' => 4,
            'description' => 'Product description',
            'image' => 'products/sample.jpg',
        ]);

        $this->put(route('products.update', $product), [
            'name' => 'Updated product',
            'price' => 15.75,
            'stock' => 8,
            'description' => 'Updated description',
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated product',
            'image' => 'products/sample.jpg',
        ]);
        Storage::disk('public')->assertExists('products/sample.jpg');
    }

    public function test_product_image_can_be_replaced(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/sample.jpg', 'existing image');
        $product = Product::create([
            'name' => 'Sample product',
            'price' => 12.50,
            'stock' => 4,
            'description' => 'Product description',
            'image' => 'products/sample.jpg',
        ]);

        $this->put(route('products.update', $product), [
            'name' => 'Sample product',
            'price' => 12.50,
            'stock' => 4,
            'description' => 'Product description',
            'image' => UploadedFile::fake()->createWithContent(
                'replacement.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lqkAAAAASUVORK5CYII=')
            ),
        ])->assertRedirect(route('products.index'));

        $product->refresh();
        $this->assertNotSame('products/sample.jpg', $product->image);
        Storage::disk('public')->assertMissing('products/sample.jpg');
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_product_can_be_deleted_and_its_image_is_removed(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/sample.jpg', 'existing image');
        $product = Product::create([
            'name' => 'Product to delete',
            'price' => 12.50,
            'stock' => 4,
            'description' => 'Product description',
            'image' => 'products/sample.jpg',
        ]);

        $this->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('success', 'Product berhasil dihapus.');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing('products/sample.jpg');
    }
}
