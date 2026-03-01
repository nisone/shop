<?php

namespace Database\Factories;

use App\Enums\InventoryMovementType;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InventoryMovement>
 */
class InventoryMovementFactory extends Factory
{
    public function definition(): array
    {
        $before = fake()->numberBetween(0, 100);
        $change = fake()->numberBetween(1, 50);

        return [
            'product_id' => Product::factory(),
            'type' => fake()->randomElement(InventoryMovementType::cases()),
            'reference_type' => null,
            'reference_id' => null,
            'quantity_change' => $change,
            'quantity_before' => $before,
            'quantity_after' => $before + $change,
            'notes' => null,
            'user_id' => User::factory(),
        ];
    }
}
