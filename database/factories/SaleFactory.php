<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\SaleStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sale>
 */
class SaleFactory extends Factory
{
    public function definition(): array
    {
        $total = fake()->randomFloat(2, 10, 500);

        return [
            'invoice_number' => 'INV-'.now()->format('Ymd').'-'.fake()->unique()->numerify('####'),
            'status' => SaleStatus::Pending,
            'payment_method' => fake()->randomElement(PaymentMethod::cases()),
            'payment_status' => PaymentStatus::Unpaid,
            'amount_tendered' => null,
            'discount_amount' => 0,
            'total_amount' => $total,
            'notes' => null,
            'customer_name' => null,
            'customer_email' => null,
            'user_id' => User::factory(),
            'sold_at' => now(),
        ];
    }

    public function completed(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => SaleStatus::Completed,
                'payment_status' => PaymentStatus::Paid,
                'amount_tendered' => $attributes['total_amount'],
            ];
        });
    }

    public function today(): static
    {
        return $this->state(['sold_at' => now()]);
    }
}
