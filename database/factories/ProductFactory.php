<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'redeem_points' => 500,
            'price' => 50,
            'description' => fake()->sentence(),
            'image' => '/img/products/4.png',
        ];
    }
}
