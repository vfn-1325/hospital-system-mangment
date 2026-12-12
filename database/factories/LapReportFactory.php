<?php

namespace Database\Factories;

use App\LapReport;
use App\User;
use App\LapTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

class LapReportFactory extends Factory
{
    protected $model = LapReport::class;

    public function definition()
    {
        return [
            'date' => $this->faker->date(),
            'time' => $this->faker->time(),
            'patient_id' => User::where('type', 'patient')
                ->inRandomOrder()
                ->value('id'),
            'doctor_id' => User::where('type', 'doctor')
                ->inRandomOrder()
                ->value('id'),
            'template_id' => LapTemplate::inRandomOrder()->value('id'),
            'report' => $this->faker->text,
        ];
    }
}