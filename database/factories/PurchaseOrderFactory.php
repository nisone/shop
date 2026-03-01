<?php

namespace Database\Factories;

use App\Enums\PurchaseOrderStatus;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PurchaseOrder>
 */
class PurchaseOrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'supplier_id' => Supplier::factory(),
            'invoice_number' => 'PO-'.now()->format('Ymd').'-'.fake()->unique()->numerify('####'),
            'status' => PurchaseOrderStatus::Draft,
            'ordered_at' => null,
            'received_at' => null,
            'notes' => null,
            'total_amount' => 0,
            'user_id' => User::factory(),
        ];
    }

    public function ordered(): static
    {
        return $this->state([
            'status' => PurchaseOrderStatus::Ordered,
            'ordered_at' => now()->subDays(2),
        ]);
    }

    public function received(): static
    {
        return $this->state([
            'status' => PurchaseOrderStatus::Received,
            'ordered_at' => now()->subDays(5),
            'received_at' => now()->subDay(),
        ]);
    }
}
