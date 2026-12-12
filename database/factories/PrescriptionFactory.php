<?php

namespace Database\Factories;

use App\Prescription;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PrescriptionFactory extends Factory
{
    protected $model = Prescription::class;

    public function definition()
    {
        return [
            'patient_id' => User::where('type', 'patient')
                ->inRandomOrder()
                ->value('id'),
            'doctor_id' => User::where('type', 'doctor')
                ->inRandomOrder()
                ->value('id'),
            'blood_pressure' => $this->faker->numberBetween(80, 200)
                . '/'
                . $this->faker->numberBetween(80, 200),
            'diabetes' => $this->faker->sentence,
            'symptoms' => $this->faker->sentence,
            'diagnosis' => $this->faker->sentence,
            'advice' => $this->faker->sentence,
            'date' => $this->faker->date(),
        ];
    }
}