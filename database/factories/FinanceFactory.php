<?php

namespace Database\Factories;

use App\Finance;
use Illuminate\Database\Eloquent\Factories\Factory;

class FinanceFactory extends Factory
{
    protected $model = Finance::class;

    public function definition()
    {
        return [
            'total_money' => 5000,
        ];
    }
}