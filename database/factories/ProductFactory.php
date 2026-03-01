<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $prefix = strtoupper(substr(fake()->word(), 0, 3));
        $suffix = fake()->numerify('####');

        return [
            'category_id' => Category::factory(),
            'supplier_id' => Supplier::factory(),
            'name' => fake()->words(3, true),
            'sku' => $prefix.'-'.$suffix,
            'description' => fake()->sentence(),
            'cost_price' => fake()->randomFloat(2, 1, 500),
            'selling_price' => fake()->randomFloat(2, 5, 1000),
            'stock_quantity' => fake()->numberBetween(0, 200),
            'minimum_stock' => 5,
            'unit' => fake()->randomElement(['pcs', 'kg', 'ltr', 'box', 'pair']),
            'is_active' => true,
        ];
    }

    public function lowStock(): static
    {
        return $this->state([
            'stock_quantity' => 2,
            'minimum_stock' => 5,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state([
            'stock_quantity' => 0,
            'minimum_stock' => 5,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
