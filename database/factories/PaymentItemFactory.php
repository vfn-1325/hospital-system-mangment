<?php

namespace Database\Factories;

use App\PaymentItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentItemFactory extends Factory
{
    protected $model = PaymentItem::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'code' => 'P-' . $this->faker->unique()->numberBetween(1, 1000),
            'type' => 'Other',
            'price' => $this->faker->randomFloat(2, 1, 5000),
            'commission' => $this->faker->numberBetween(10, 100) . '%',
            'quantity' => $this->faker->numberBetween(100, 1000),
        ];
    }
}