<?php

namespace Database\Factories;

use App\LapTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

class LapTemplateFactory extends Factory
{
    protected $model = LapTemplate::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'template' => $this->faker->text,
        ];
    }
}