<?php

namespace Database\Factories;

use App\DayoffSchedule;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DayoffScheduleFactory extends Factory
{
    protected $model = DayoffSchedule::class;

    public function definition()
    {
        return [
            'user_id' => User::inRandomOrder()->value('id'),
            'date' => $this->faker->date(),
        ];
    }
}