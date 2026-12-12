<?php

namespace Database\Factories;

use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition()
    {
        $types = [
            'admin',
            'doctor',
            'patient',
            'nurse',
            'accountant',
            'pharmacist',
            'laboratorist',
            'receptionist',
        ];

        return [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'national_id' => $this->faker->unique()->numberBetween(10000000000000, 99999999999999),
            'address' => $this->faker->streetAddress,
            'email' => $this->faker->unique()->safeEmail,
            'password' => Hash::make('password'),
            'picture' => 'https://picsum.photos/id/' . $this->faker->numberBetween(1, 999) . '/200/200',
            'blood_group' => 'O+',
            'birth_date' => $this->faker->date(),
            'gender' => 'male',
            'type' => $this->faker->randomElement($types),
            'phone' => $this->faker->numberBetween(1000000000, 9999999999),
            'mobile' => $this->faker->numberBetween(1000000000, 9999999999),
            'emergency' => $this->faker->numberBetween(1000000000, 9999999999),
        ];
    }
}