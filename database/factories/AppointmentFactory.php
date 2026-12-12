<?php

namespace Database\Factories;

use App\Appointment;
use App\User;
use App\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition()
    {
        return [
            'patient_id' => User::where('type', 'patient')->inRandomOrder()->value('id'),
            'doctor_id' => User::where('type', 'doctor')->inRandomOrder()->value('id'),
            'department_id' => Department::inRandomOrder()->value('id'),
            'date' => $this->faker->dateTimeBetween('-1 years', '+1 years')->format('Y-m-d'),
            'time' => $this->faker->time(),
            'status' => $this->faker->randomElement(['confirmed', 'pending']),
            'notes' => $this->faker->sentence,
        ];
    }
}