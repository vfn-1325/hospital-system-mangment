<?php

namespace Database\Factories;

use App\Medicine;
use App\MedicineCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class MedicineFactory extends Factory
{
    protected $model = Medicine::class;

    
    public function definition()
    {
        $purchasePrice = $this->faker->randomFloat(2, 100, 4000);

        $salePrice = $this->faker->randomFloat(
            2,
            $purchasePrice,
            5000
        );

        return [
            'name' => $this->faker->name,
            'instruction' => $this->faker->sentence,
            'category_id' => MedicineCategory::inRandomOrder()->value('id'),
            'purchase_price' => $purchasePrice,
            'sale_price' => $salePrice,
            'quantity' => $this->faker->numberBetween(1, 1000),
            'company' => $this->faker->company,
            'expire_date' => $this->faker->dateTimeBetween('+1 month', '+3 years')->format('Y-m-d'),
        ];
    }
}