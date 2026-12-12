<?php

namespace Database\Factories;

use App\TimeSchedule;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TimeScheduleFactory extends Factory
{
    protected $model = TimeSchedule::class;

    public function definition()
    {
        $days = [
            'sunday',
            'monday',
            'tuesday',
            'wednesday',
            'thursday',
            'friday',
            'saturday',
        ];

        $durations = [5, 10, 15, 20, 30, 45, 60];

        $weekNumber = $this->faker->numberBetween(0, 6);

        $startHour = $this->faker->numberBetween(7, 16);
        $startMinute = $this->faker->randomElement([0, 15, 30, 45]);

        $startTime = sprintf('%02d:%02d:00', $startHour, $startMinute);

        $endTime = date(
            'H:i:s',
            strtotime($startTime) + 3600
        );

        return [
            'week_day' => $days[$weekNumber],
            'week_num' => $weekNumber,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'duration' => (string) $this->faker->randomElement($durations),
            'user_id' => User::inRandomOrder()->value('id'),
        ];
    }
}