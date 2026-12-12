<?php

namespace Database\Factories;

use App\Bed;
use App\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class BedFactory extends Factory
{
    protected $model = Bed::class;

    public function definition()
    {
        return [
            'department_id' => Department::inRandomOrder()->value('id'),
            'code' => 'Bed' . $this->faker->unique()->numberBetween(1, 1000),
            'status' => 'available',
            'notes' => $this->faker->sentence,
        ];
    }
}