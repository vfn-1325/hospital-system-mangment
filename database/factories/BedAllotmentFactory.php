<?php

namespace Database\Factories;

use App\Bed;
use App\User;
use App\BedAllotment;
use Illuminate\Database\Eloquent\Factories\Factory;

class BedAllotmentFactory extends Factory
{
    protected $model = BedAllotment::class;

    
    public function definition()
    {
        $startDate = $this->faker->dateTimeBetween('-1 year', '+1 year');

        $endDate = (clone $startDate)->modify(
            '+' . $this->faker->numberBetween(1, 30) . ' days'
        );

        return [
            'bed_id' => Bed::inRandomOrder()->value('id'),
            'patient_id' => User::where('type', 'patient')
                ->inRandomOrder()
                ->value('id'),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'start_time' => $this->faker->time(),
            'end_time' => $this->faker->time(),
            'status' => 'Up Coming Allotment',
        ];
    }
}
