<?php

namespace Database\Factories;

use App\Enums\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'sku' => $this->faker->unique()->numerify('####-####'),
            'price' => $this->faker->randomFloat(2, 5.00, 2000.00),
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'category' => $this->faker->randomElement(ProductCategory::cases()),
        ];
    }
}
