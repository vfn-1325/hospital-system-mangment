<?php

namespace Database\Factories;

use App\Expense;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseFactory extends Factory
{
    protected $model = Expense::class;

    public function definition()
    {
        return [
            'name' => $this->faker->sentence,
            'amount' => $this->faker->randomFloat(2, 1, 5000),
            'note' => $this->faker->sentence,
        ];
    }
}