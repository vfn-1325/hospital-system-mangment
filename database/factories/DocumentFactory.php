<?php

namespace Database\Factories;

use App\Document;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition()
    {
        return [
            'patient_id' => User::where('type', 'patient')
                ->inRandomOrder()
                ->value('id'),

            'doctor_id' => User::where('type', 'doctor')
                ->inRandomOrder()
                ->value('id'),

            'date' => $this->faker->date(),
            'description' => $this->faker->sentence,
            'doc' => 'patients_documents/T34J3Irn2u0xNKbt5HSe1vYaYnbOBS84gpT9IBIt.txt',
        ];
    }
}