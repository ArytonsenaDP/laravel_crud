<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'image' => 'assets/images/product-placeholder.svg',
            'name' => $this->faker->randomElement([
                'Kopi Arabika',
                'Teh Hijau',
                'Headphone Bluetooth',
                'Mouse Wireless',
                'Keyboard Mechanical',
                'Tas Ransel',
                'Botol Minum',
                'Lampu Meja',
                'Power Bank',
                'Speaker Portable',
            ]).' '.$this->faker->randomElement([
                'Premium',
                'Original',
                'Edisi Baru',
                'Seri Pro',
            ]),
            'description' => $this->faker->randomElement([
                'Produk pilihan dengan kualitas terbaik untuk kebutuhan sehari-hari.',
                'Dibuat dengan bahan berkualitas dan nyaman digunakan.',
                'Pilihan tepat dengan harga terjangkau dan garansi resmi.',
                'Produk praktis dengan desain modern dan tahan lama.',
            ]),
            'price' => $this->faker->numberBetween(10000, 5000000),
            'stock' => $this->faker->numberBetween(0, 100),
        ];
    }
}